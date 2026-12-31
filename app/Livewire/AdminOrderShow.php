<?php

namespace App\Livewire;

use App\Models\ActivityLog;
use App\Models\BeneficiaryPool;
use App\Models\Governorate;
use App\Models\Order;
use App\Models\User;
use App\Services\BlindOtpService;
use App\Services\CurrencyService;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('layouts.dashboard')]
class AdminOrderShow extends Component
{
    use WithFileUploads;

    public Order $order;
    public int $activeStep = 1; // 1: Contents, 2: Recipient/Families, 3: Packaging, 4: Delivery Method, 5: Final Delivery

    public $distributorId = null;
    public $beneficiaryId = null;

    // Step 1: Confirm Basket Contents
    public bool $itemsConfirmed = false;

    // Step 2: Recipient / Blind Pool Multi-Family Verification
    public bool $showFamilyModal = false;
    public $familySearch = '';
    public $familyFilterGovId = null;
    /** @var array<int, int> */
    public array $selectedFamilyIds = [];
    public $familyModalError = null;
    public bool $recipientVerified = false;

    // Step 4: Delivery Method (Supermarket Distributor vs Parcel Delivery)
    public $deliveryMethod = 'supermarket_distributor'; // supermarket_distributor | parcel_delivery
    public $deliveryCompany = '';
    public $customDeliveryCompany = '';
    public $deliveryDriverName = '';
    public $deliveryDriverPhone = '';
    public $deliveryCourierName = '';

    // Step 5: Final Delivery Confirmation Options (proof_photo | otp_code | no_verification) + Notes
    public $deliveryConfirmationType = 'no_verification'; // proof_photo | otp_code | no_verification
    public $deliveryOtpCode = '';
    public bool $hasDeliveryPhoto = false;
    public $deliveryProofPhoto = null;
    public $deliveryProofNote = '';

    public $notice = null;
    public $errorNotice = null;

    public function mount(Order $order): void
    {
        abort_unless(auth()->user()?->hasPermission('admin.orders'), 403);

        $this->order = $order->load([
            'governorate',
            'city',
            'pickupPoint',
            'distributor',
            'donor',
            'beneficiary.governorate',
            'beneficiary.city',
            'batch',
            'items.item',
            'packaging.packagingType',
            'verification',
        ]);

        $this->distributorId = $this->order->distributor_id;
        $this->beneficiaryId = $this->order->beneficiary_pool_id;
        $this->selectedFamilyIds = $this->order->assignedBeneficiaries()->pluck('id')->map(fn ($id) => (int) $id)->values()->all();
        $this->deliveryMethod = in_array($this->order->delivery_method, ['supermarket_distributor', 'parcel_delivery'], true)
            ? $this->order->delivery_method
            : 'supermarket_distributor';
        $this->deliveryCourierName = (string) ($this->order->delivery_courier_name ?? '');
        $this->hydrateDeliveryCompanyFields($this->deliveryCourierName);
        $this->deliveryProofNote = (string) ($this->order->delivery_proof_note ?? '');

        $this->syncActiveStepFromStatus();
    }

    protected function syncActiveStepFromStatus(): void
    {
        if ($this->order->delivery_status === 'cancelled') {
            $this->activeStep = 0;
        } elseif ($this->isDelivered()) {
            $this->activeStep = 6; // Completed
        } elseif ($this->order->delivery_status === 'out_for_delivery') {
            $this->itemsConfirmed = true;
            $this->recipientVerified = true;
            $this->activeStep = 5;
        } elseif ($this->order->delivery_status === 'assigned') {
            $this->itemsConfirmed = true;
            $this->recipientVerified = true;
            $this->activeStep = 4;
        } else {
            $savedStep = Schema::hasColumn('orders', 'preparation_step')
                ? max(1, min(3, (int) ($this->order->preparation_step ?? 1)))
                : 1;
            $this->activeStep = $savedStep;
            $this->itemsConfirmed = $savedStep >= 2;
            $this->recipientVerified = $savedStep >= 3;
        }
    }

    protected function hydrateDeliveryCompanyFields(?string $summary): void
    {
        $summary = trim((string) $summary);
        if ($summary === '') {
            return;
        }

        $known = ['حمامة ديليفري', 'شركة طرود', 'ديليفري السريع'];
        $parts = array_map('trim', explode('—', $summary));
        $first = $parts[0] ?? '';

        if (in_array($first, $known, true)) {
            $this->deliveryCompany = $first;
            $this->customDeliveryCompany = '';
        } elseif ($first !== '') {
            $this->deliveryCompany = 'أخرى';
            $this->customDeliveryCompany = $first;
        }

        foreach (array_slice($parts, 1) as $part) {
            if (str_starts_with($part, 'المندوب:') || str_starts_with($part, 'Driver:')) {
                $this->deliveryDriverName = trim(preg_replace('/^(المندوب:|Driver:)/u', '', $part));
            } elseif (str_starts_with($part, 'جوال:') || str_starts_with($part, 'Phone:')) {
                $this->deliveryDriverPhone = trim(preg_replace('/^(جوال:|Phone:)/u', '', $part));
            }
        }
    }

    protected function maxAllowedFamilies(): int
    {
        $qty = (int) $this->order->items->sum('quantity');
        return max(1, $qty);
    }

    /**
     * Step 1 -> Step 2: Confirm Basket Contents Prepared.
     */
    public function confirmStepOne(): void
    {
        $this->notice = null;
        $this->errorNotice = null;

        if (!$this->isPendingPreparation()) {
            return;
        }

        $this->validate([
            'itemsConfirmed' => 'accepted',
        ], [
            'itemsConfirmed.accepted' => app()->getLocale() === 'ar'
                ? 'يرجى تأكيد تجهيز محتويات السلة والأصناف قبل الانتقال للخطوة التالية.'
                : 'Please confirm all basket contents are prepared before continuing.',
        ]);

        if (Schema::hasColumn('orders', 'preparation_step')) {
            $this->order->update(['preparation_step' => 2]);
            $this->refreshOrder();
        }
        $this->activeStep = 2;
    }

    /**
     * Step 2 -> Step 3: Confirm Recipient / Assigned Blind Pool Families.
     */
    public function confirmStepTwo(): void
    {
        $this->notice = null;
        $this->errorNotice = null;

        if (!$this->isPendingPreparation()) {
            return;
        }

        if ($this->order->isBlindPool() && $this->order->assignedBeneficiaries()->isEmpty()) {
            $this->errorNotice = app()->getLocale() === 'ar'
                ? 'يرجى اختيار أسرة مستفيدة واحدة على الأقل قبل الانتقال للخطوة التالية.'
                : 'Please select at least one beneficiary family before continuing.';
            return;
        }

        $this->validate([
            'recipientVerified' => 'accepted',
        ], [
            'recipientVerified.accepted' => app()->getLocale() === 'ar'
                ? 'يرجى تأكيد مراجعة بيانات المستلم وعنوانه قبل الانتقال للخطوة التالية.'
                : 'Please confirm recipient details and address before continuing.',
        ]);

        if (Schema::hasColumn('orders', 'preparation_step')) {
            $this->order->update(['preparation_step' => 3]);
            $this->refreshOrder();
        }
        $this->activeStep = 3;
    }

    /**
     * Step 3 -> Step 4: Confirm Packaging (Read-Only from Buyer) & Mark Order Prepared ('assigned').
     */
    public function confirmStepThree(): void
    {
        $this->notice = null;
        $this->errorNotice = null;

        if (!$this->isPendingPreparation()) {
            return;
        }

        if ($this->order->isBlindPool() && $this->order->assignedBeneficiaries()->isEmpty()) {
            $this->activeStep = 2;
            $this->errorNotice = app()->getLocale() === 'ar'
                ? 'يرجى اختيار أسرة مستفيدة أولاً.'
                : 'Please select a beneficiary family first.';
            return;
        }

        $step3Data = [
            'delivery_status' => 'assigned',
        ];
        if (Schema::hasColumn('orders', 'preparation_step')) {
            $step3Data['preparation_step'] = 4;
        }
        $this->order->update($step3Data);
        $this->refreshOrder();
        $this->activeStep = 4;

        ActivityLog::record(
            'orders',
            'order.prepared',
            "تأكيد تجهيز وتغليف الطلب #{$this->order->order_number} والانتقال لتحديد طريقة التوصيل",
            "Confirmed preparation & packaging for order #{$this->order->order_number}",
            $this->order
        );

        $this->notice = app()->getLocale() === 'ar'
            ? 'تم تأكيد التجهيز والتغليف بنجاح. حدّد الآن طريقة التوصيل في الخطوة الرابعة.'
            : 'Preparation and packaging confirmed. Select the delivery method in Step 4.';
    }

    /**
     * Step 4 -> Step 5: Confirm Delivery Method (Supermarket Distributor vs Parcel Delivery).
     */
    public function markHandedToDistributor(): void
    {
        $this->notice = null;
        $this->errorNotice = null;

        if ($this->order->delivery_status !== 'assigned') {
            $this->errorNotice = app()->getLocale() === 'ar'
                ? 'يجب إتمام الخطوات السابقة أولاً قبل تحديد طريقة التوصيل.'
                : 'Previous steps must be completed before selecting delivery method.';
            return;
        }

        $rules = [
            'deliveryMethod' => 'required|in:supermarket_distributor,parcel_delivery',
            'distributorId' => $this->deliveryMethod === 'supermarket_distributor'
                ? 'required|exists:users,id'
                : 'nullable|exists:users,id',
            'deliveryCompany' => $this->deliveryMethod === 'parcel_delivery'
                ? 'required|string|max:100'
                : 'nullable|string|max:100',
            'customDeliveryCompany' => ($this->deliveryMethod === 'parcel_delivery' && trim((string) $this->deliveryCompany) === 'أخرى')
                ? 'required|string|max:100'
                : 'nullable|string|max:100',
            'deliveryDriverName' => 'nullable|string|max:100',
            'deliveryDriverPhone' => 'nullable|string|max:30',
        ];

        $this->validate($rules, [
            'deliveryMethod.required' => app()->getLocale() === 'ar'
                ? 'يرجى اختيار طريقة التوصيل.'
                : 'Please choose a delivery method.',
            'distributorId.required' => app()->getLocale() === 'ar'
                ? 'يرجى اختيار اسم الموزع الميداني / السوبرماركت المعتمد.'
                : 'Please select a field distributor / supermarket.',
            'deliveryCompany.required' => app()->getLocale() === 'ar'
                ? 'يرجى اختيار شركة / خدمة التوصيل من القائمة.'
                : 'Please select a delivery company from the list.',
            'customDeliveryCompany.required' => app()->getLocale() === 'ar'
                ? 'يرجى كتابة اسم شركة التوصيل الأخرى.'
                : 'Please specify the delivery company name.',
        ]);

        $resolvedCourierSummary = null;
        if ($this->deliveryMethod === 'parcel_delivery') {
            $companyLabel = trim((string) $this->deliveryCompany) === 'أخرى'
                ? trim((string) $this->customDeliveryCompany)
                : trim((string) $this->deliveryCompany);

            $parts = [$companyLabel];
            if (trim((string) $this->deliveryDriverName) !== '') {
                $parts[] = (app()->getLocale() === 'ar' ? 'المندوب: ' : 'Driver: ') . trim((string) $this->deliveryDriverName);
            }
            if (trim((string) $this->deliveryDriverPhone) !== '') {
                $parts[] = (app()->getLocale() === 'ar' ? 'جوال: ' : 'Phone: ') . trim((string) $this->deliveryDriverPhone);
            }
            $resolvedCourierSummary = mb_substr(implode(' — ', array_filter($parts)), 0, 120);
            $this->deliveryCourierName = $resolvedCourierSummary;
        }

        $distId = is_numeric($this->distributorId) ? (int) $this->distributorId : null;
        $updateData = [
            'distributor_id' => $distId ?: $this->order->distributor_id,
            'delivery_status' => 'out_for_delivery',
        ];

        if (Schema::hasColumn('orders', 'preparation_step')) {
            $updateData['preparation_step'] = 5;
        }

        if (Schema::hasColumn('orders', 'delivery_method')) {
            $updateData['delivery_method'] = $this->deliveryMethod;
        }
        if (Schema::hasColumn('orders', 'delivery_courier_name')) {
            $updateData['delivery_courier_name'] = $resolvedCourierSummary;
        }

        $this->order->update($updateData);
        $this->refreshOrder();
        $this->activeStep = 5;

        $methodLabelAr = $this->deliveryMethod === 'parcel_delivery'
            ? ('توصيل ديليفري' . ($this->deliveryCourierName ? " ({$this->deliveryCourierName})" : ''))
            : ('نقطة موزع ميداني / سوبرماركت' . ($this->order->distributor?->name ? " ({$this->order->distributor->name})" : ''));

        ActivityLog::record(
            'orders',
            'order.handed_to_distributor',
            "تحديد طريقة التوصيل للطلب #{$this->order->order_number}: {$methodLabelAr}",
            "Set delivery method for order #{$this->order->order_number}: {$this->deliveryMethod}",
            $this->order
        );

        $this->notice = app()->getLocale() === 'ar'
            ? "تم تحديد طريقة التوصيل بنجاح ({$methodLabelAr}). يمكنك الآن تأكيد التسليم النهائي."
            : 'Delivery method confirmed. You can now confirm final delivery.';
    }

    /**
     * Step 5 -> Completed: Confirm Final Delivery via selected method:
     * - proof_photo: Attach delivery photo
     * - otp_code: Verify 6-digit SMS OTP code
     * - no_verification: Confirm directly without photo/OTP
     * + optional delivery notes for all options.
     */
    public function markDelivered(BlindOtpService $blindOtpService): void
    {
        $this->notice = null;
        $this->errorNotice = null;

        if ($this->isDelivered()) {
            return;
        }

        if ($this->order->delivery_status !== 'out_for_delivery') {
            $this->errorNotice = app()->getLocale() === 'ar'
                ? 'لا يجوز تخطي المراحل! يجب إتمام تحديد طريقة التوصيل أولاً.'
                : 'Cannot skip stages! Complete delivery dispatch first.';
            return;
        }

        $mode = in_array((string) $this->deliveryConfirmationType, ['proof_photo', 'otp_code', 'no_verification'], true)
            ? (string) $this->deliveryConfirmationType
            : 'no_verification';

        $rules = [
            'deliveryProofNote' => 'nullable|string|max:500',
        ];
        if ($mode === 'proof_photo') {
            $rules['deliveryProofPhoto'] = 'required|image|mimes:jpg,jpeg,png,webp|max:5120';
        } elseif ($mode === 'otp_code') {
            $this->deliveryOtpCode = substr(preg_replace('/\D+/', '', (string) $this->deliveryOtpCode), 0, 6);
            $rules['deliveryOtpCode'] = 'required|digits:6';
        }

        $this->validate($rules, [
            'deliveryProofPhoto.required' => app()->getLocale() === 'ar'
                ? 'يرجى إرفاق صورة التسليم عند اختيار «إرفاق صورة تسليم».'
                : 'Please attach a delivery proof photo.',
            'deliveryProofPhoto.image' => app()->getLocale() === 'ar'
                ? 'يجب أن يكون الملف المرفق صورة صالحة (JPG / PNG / WebP).'
                : 'The attachment must be a valid image.',
            'deliveryProofPhoto.max' => app()->getLocale() === 'ar'
                ? 'حجم الصورة يجب ألا يتجاوز 5 ميجابايت.'
                : 'Image size must not exceed 5MB.',
            'deliveryOtpCode.required' => app()->getLocale() === 'ar'
                ? 'يرجى إدخال كود التحقق OTP المكون من 6 أرقام.'
                : 'Please enter the 6-digit OTP code.',
            'deliveryOtpCode.digits' => app()->getLocale() === 'ar'
                ? 'كود التحقق OTP يجب أن يتكون من 6 أرقام.'
                : 'OTP code must be 6 digits.',
        ]);

        // Option 1: Verify via SMS OTP Code
        if ($mode === 'otp_code') {
            $result = $blindOtpService->verifyOtp($this->order, (string) $this->deliveryOtpCode, auth()->user());
            if (!$result['success']) {
                $this->addError('deliveryOtpCode', $result['message'] ?? (app()->getLocale() === 'ar' ? 'كود التحقق غير صحيح يرجى التأكد منه.' : 'Invalid OTP code.'));
                return;
            }

            if (Schema::hasColumn('orders', 'delivery_proof_note') && trim((string) $this->deliveryProofNote) !== '') {
                $this->order->update(['delivery_proof_note' => trim((string) $this->deliveryProofNote)]);
            }

            $this->deliveryOtpCode = '';
            $this->refreshOrder();
            $this->activeStep = 6;

            ActivityLog::record(
                'orders',
                'order.delivered',
                "تأكيد تسليم الطلب #{$this->order->order_number} للمستفيد عبر كود تحقق OTP",
                "Marked order #{$this->order->order_number} as delivered via OTP code",
                $this->order
            );

            $this->notice = app()->getLocale() === 'ar'
                ? 'تم التحقق من كود OTP وتأكيد تسليم الطلب وإغلاقه بنجاح.'
                : 'OTP verified and order marked as delivered.';
            return;
        }

        // Option 2 (proof_photo) or Option 3 (no_verification)
        $photoPath = null;
        if ($mode === 'proof_photo' && $this->deliveryProofPhoto) {
            $dir = public_path('uploads/delivery-proofs');
            if (!File::isDirectory($dir)) {
                File::makeDirectory($dir, 0755, true);
            }
            $ext = strtolower($this->deliveryProofPhoto->guessExtension() ?: 'jpg');
            if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true)) {
                $ext = 'jpg';
            }
            $filename = 'proof-' . $this->order->id . '-' . Str::random(8) . '.' . $ext;
            File::copy($this->deliveryProofPhoto->getRealPath(), $dir . DIRECTORY_SEPARATOR . $filename);
            $photoPath = 'uploads/delivery-proofs/' . $filename;
        }

        $data = [
            'delivery_status' => 'delivered_otp',
            'delivered_at' => $this->order->delivered_at ?? now(),
        ];

        if (Schema::hasColumn('orders', 'preparation_step')) {
            $data['preparation_step'] = 6;
        }

        if (Schema::hasColumn('orders', 'delivery_proof_photo') && $photoPath) {
            $data['delivery_proof_photo'] = $photoPath;
        }
        if (Schema::hasColumn('orders', 'delivery_proof_note') && trim((string) $this->deliveryProofNote) !== '') {
            $data['delivery_proof_note'] = trim((string) $this->deliveryProofNote);
        }

        $this->order->update($data);
        $this->order->recordBeneficiaryBenefitIfBlind();
        if ($this->order->organization_batch_id) {
            \App\Models\OrganizationBatch::query()->find($this->order->organization_batch_id)?->recalculateProgress();
        }
        $this->deliveryProofPhoto = null;

        $this->refreshOrder();
        $this->activeStep = 6;

        $modeDescAr = $mode === 'proof_photo' ? 'مع إرفاق صورة تسليم' : 'بدون تحقق';
        ActivityLog::record(
            'orders',
            'order.delivered',
            "تأكيد تسليم الطلب #{$this->order->order_number} للمستفيد بنجاح ({$modeDescAr})",
            "Marked order #{$this->order->order_number} as delivered ({$mode})",
            $this->order
        );

        $this->notice = app()->getLocale() === 'ar'
            ? 'تم تأكيد تسليم الطلب للمستفيد وإغلاق الطلب بنجاح.'
            : 'Order delivery confirmed and closed successfully.';
    }

    /**
     * Go back to any earlier step (1..4) to edit data.
     */
    public function goBackToStep(int $targetStep): void
    {
        $this->notice = null;
        $this->errorNotice = null;

        if ($this->isDelivered() || $this->order->delivery_status === 'cancelled') {
            return;
        }

        if ($targetStep < 1 || $targetStep >= $this->activeStep) {
            return;
        }

        if ($targetStep <= 3 && in_array($this->order->delivery_status, ['assigned', 'out_for_delivery'], true)) {
            $backData = ['delivery_status' => 'pending'];
            if (Schema::hasColumn('orders', 'preparation_step')) {
                $backData['preparation_step'] = $targetStep;
            }
            $this->order->update($backData);
            $this->refreshOrder();
            $this->itemsConfirmed = $targetStep >= 2;
            $this->recipientVerified = $targetStep >= 3;
        } elseif ($targetStep <= 3) {
            if (Schema::hasColumn('orders', 'preparation_step')) {
                $this->order->update(['preparation_step' => $targetStep]);
                $this->refreshOrder();
            }
            $this->itemsConfirmed = $targetStep >= 2;
            $this->recipientVerified = $targetStep >= 3;
        } elseif ($targetStep === 4 && $this->order->delivery_status === 'out_for_delivery') {
            $backData = ['delivery_status' => 'assigned'];
            if (Schema::hasColumn('orders', 'preparation_step')) {
                $backData['preparation_step'] = 4;
            }
            $this->order->update($backData);
            $this->refreshOrder();
            $this->distributorId = $this->order->distributor_id;
            $this->deliveryCourierName = (string) ($this->order->delivery_courier_name ?? '');
            $this->hydrateDeliveryCompanyFields($this->deliveryCourierName);
        }

        $this->activeStep = $targetStep;
    }

    public function openFamilyModal(): void
    {
        if (!$this->isPendingPreparation()) {
            return;
        }
        $this->familySearch = '';
        $this->familyFilterGovId = null;
        $this->familyModalError = null;
        $this->selectedFamilyIds = $this->order->assignedBeneficiaries()->pluck('id')->map(fn ($id) => (int) $id)->values()->all();
        $this->showFamilyModal = true;
        $this->errorNotice = null;
    }

    public function closeFamilyModal(): void
    {
        $this->showFamilyModal = false;
        $this->familyModalError = null;
    }

    public function toggleFamilySelection(int $familyId): void
    {
        if (!$this->order->isBlindPool() || !$this->isPendingPreparation()) {
            return;
        }

        $this->familyModalError = null;
        $maxAllowed = $this->maxAllowedFamilies();
        $ids = array_values(array_unique(array_map('intval', $this->selectedFamilyIds)));

        if (in_array($familyId, $ids, true)) {
            $ids = array_values(array_diff($ids, [$familyId]));
        } else {
            if (count($ids) >= $maxAllowed) {
                $this->familyModalError = app()->getLocale() === 'ar'
                    ? "لا يمكن اختيار أكثر من ({$maxAllowed}) أسرة لأن عدد السلال / الأصناف المشتراة في هذا الطلب هو ({$maxAllowed}) فقط."
                    : "Maximum selectable families is {$maxAllowed} (matches purchased baskets/items).";
                return;
            }
            $ids[] = $familyId;
        }
        $this->selectedFamilyIds = $ids;
    }

    public function saveSelectedFamiliesFromModal(BlindOtpService $blindOtpService): void
    {
        if (!$this->order->isBlindPool() || !$this->isPendingPreparation()) {
            return;
        }

        $this->familyModalError = null;
        $maxAllowed = $this->maxAllowedFamilies();
        $ids = array_values(array_unique(array_filter(array_map('intval', $this->selectedFamilyIds))));
        if (empty($ids)) {
            $this->familyModalError = app()->getLocale() === 'ar'
                ? 'يرجى تحديد عائلة واحدة على الأقل قبل الاعتماد.'
                : 'Please select at least one family before saving.';
            return;
        }
        if (count($ids) > $maxAllowed) {
            $this->familyModalError = app()->getLocale() === 'ar'
                ? "الحد الأقصى المسموح به هو ({$maxAllowed}) أسرة وفقاً لعدد السلال / الأصناف المشتراة في الطلب."
                : "Maximum allowed families is {$maxAllowed}.";
            return;
        }

        $families = BeneficiaryPool::query()->with(['governorate', 'city'])->whereIn('id', $ids)->get()->keyBy('id');
        $validIds = collect($ids)->filter(fn (int $id) => $families->has($id))->values()->all();
        if (empty($validIds)) {
            return;
        }

        $primary = $families->get($validIds[0]);
        $updateData = [
            'beneficiary_pool_id' => $primary->id,
            'governorate_id' => $primary->governorate_id,
            'city_id' => $primary->city_id,
        ];
        if (Schema::hasColumn('orders', 'assigned_beneficiary_ids')) {
            $updateData['assigned_beneficiary_ids'] = $validIds;
        }

        $this->order->update($updateData);
        if ($this->order->payment_status === 'paid') {
            $blindOtpService->issueOtp($this->order->fresh(['beneficiary']));
        }

        $this->beneficiaryId = $primary->id;
        $this->selectedFamilyIds = $validIds;
        $this->showFamilyModal = false;
        $this->refreshOrder();

        $codesList = collect($validIds)->map(fn (int $id) => $families->get($id)?->code)->filter()->implode(', ');
        $count = count($validIds);

        ActivityLog::record(
            'orders',
            'order.blind_family_assigned',
            "تعيين {$count} أسرة ({$codesList}) للطلب {$this->order->order_number}",
            "Assigned {$count} family(ies) ({$codesList}) to order {$this->order->order_number}",
            $this->order
        );

        $this->notice = app()->getLocale() === 'ar'
            ? "تم تعيين {$count} أسرة مستفيدة بنجاح ({$codesList})."
            : "Assigned {$count} family(ies) successfully ({$codesList}).";
    }

    public function removeAssignedFamily(int $familyId): void
    {
        if (!$this->order->isBlindPool() || !$this->isPendingPreparation()) {
            return;
        }

        $currentIds = $this->order->assignedBeneficiaries()->pluck('id')->map(fn ($id) => (int) $id)->values()->all();
        $remaining = array_values(array_diff($currentIds, [$familyId]));

        $updateData = [
            'beneficiary_pool_id' => $remaining[0] ?? null,
        ];
        if (Schema::hasColumn('orders', 'assigned_beneficiary_ids')) {
            $updateData['assigned_beneficiary_ids'] = empty($remaining) ? null : $remaining;
        }

        $this->order->update($updateData);
        $this->beneficiaryId = $remaining[0] ?? null;
        $this->selectedFamilyIds = $remaining;
        $this->refreshOrder();
    }

    public function cancelOrder(): void
    {
        $this->notice = null;
        $this->errorNotice = null;

        if ($this->order->organization_batch_id !== null) {
            $this->errorNotice = app()->getLocale() === 'ar'
                ? 'لا يمكن إلغاء طلب فرعي تابع لحملة مؤسسة.'
                : 'Cannot cancel a child order belonging to an organization campaign.';
            return;
        }

        if ($this->isDelivered() || $this->order->delivery_status === 'cancelled') {
            return;
        }

        $didCancel = \Illuminate\Support\Facades\DB::transaction(function () {
            $locked = Order::query()->with('items')->whereKey($this->order->id)->lockForUpdate()->first();
            if (
                !$locked
                || $locked->organization_batch_id !== null
                || in_array($locked->delivery_status, ['delivered_otp', 'delivered_exception', 'cancelled'], true)
            ) {
                return false;
            }

            $locked->delivery_status = 'cancelled';

            if ($locked->orders_counted_at !== null) {
                foreach ($locked->items as $ordItem) {
                    if ($ordItem->item_id) {
                        \App\Models\Item::query()
                            ->whereKey($ordItem->item_id)
                            ->where('orders_count', '>=', $ordItem->quantity)
                            ->decrement('orders_count', $ordItem->quantity);
                    }
                }
                $locked->orders_counted_at = null;
            }

            $locked->save();
            return true;
        });

        if (!$didCancel) {
            return;
        }

        $this->refreshOrder();
        $refundedUsd = $this->order->refundToDonorWalletIfEligible();
        $nisRate = max(0.01, (float) app(CurrencyService::class)->getRate('ILS')->rate_from_usd);
        $refundedNis = round($refundedUsd * $nisRate, 2);

        $this->refreshOrder();
        $this->activeStep = 0;

        ActivityLog::record(
            'orders',
            'order.cancelled',
            "إلغاء الطلب رقم {$this->order->order_number} وتحويل حالته إلى (ملغي)" . ($refundedNis > 0 ? " وإعادة مبلغ ₪{$refundedNis} إلى رصيد المشتري" : ''),
            "Cancelled order #{$this->order->order_number}",
            $this->order
        );

        $this->notice = $refundedNis > 0
            ? (app()->getLocale() === 'ar'
                ? "تم إلغاء الطلب (#{$this->order->order_number}) وإعادة مبلغ ₪" . number_format($refundedNis, 2) . ' إلى رصيد حساب المشتري بنجاح.'
                : "Order #{$this->order->order_number} cancelled and ₪" . number_format($refundedNis, 2) . ' refunded to customer balance.')
            : (app()->getLocale() === 'ar'
                ? "تم إلغاء الطلب (#{$this->order->order_number}) وتحويل حالته إلى: ملغي."
                : "Order #{$this->order->order_number} has been cancelled.");
    }

    protected function isPendingPreparation(): bool
    {
        return !$this->isDelivered()
            && $this->order->delivery_status !== 'cancelled'
            && !in_array($this->order->delivery_status, ['assigned', 'out_for_delivery'], true);
    }

    protected function isDelivered(): bool
    {
        return in_array($this->order->delivery_status, ['delivered_otp', 'delivered_exception'], true);
    }

    protected function refreshOrder(): void
    {
        $this->order = $this->order->fresh([
            'governorate',
            'city',
            'pickupPoint',
            'distributor',
            'donor',
            'beneficiary.governorate',
            'beneficiary.city',
            'batch',
            'items.item',
            'packaging.packagingType',
            'verification',
        ]);
    }

    public function render()
    {
        $nisRate = max(0.01, (float) app(CurrencyService::class)->getRate('ILS')->rate_from_usd);

        $filteredFamilies = collect();
        if ($this->showFamilyModal && $this->order->isBlindPool()) {
            $hasBenefitsCol = Schema::hasColumn('beneficiary_pool', 'benefits_count');
            $query = BeneficiaryPool::query()
                ->with(['governorate', 'city'])
                ->where('is_active', true);

            if ($this->familyFilterGovId) {
                $query->where('governorate_id', $this->familyFilterGovId);
            }

            if ($hasBenefitsCol) {
                $query->orderBy('benefits_count', 'asc')->orderBy('id', 'asc');
            } else {
                $query->orderBy('id', 'asc');
            }

            $all = $query->get();

            $search = mb_strtolower(trim((string) $this->familySearch));
            if ($search !== '') {
                $all = $all->filter(function (BeneficiaryPool $b) use ($search) {
                    $haystack = mb_strtolower(implode(' ', [
                        (string) $b->code,
                        (string) $b->full_name_encrypted,
                        (string) $b->phone_encrypted,
                        (string) $b->address_encrypted,
                        (string) $b->notes,
                        (string) ($b->governorate?->name_ar ?? ''),
                        (string) ($b->governorate?->name_en ?? ''),
                    ]));
                    return str_contains($haystack, $search);
                })->values();
            }

            $filteredFamilies = $all;
        }

        return view('livewire.admin-order-show', [
            'nisRate' => $nisRate,
            'distributors' => User::query()->where('role', User::ROLE_DISTRIBUTOR)->where('is_active', true)->get(),
            'governorates' => Governorate::query()->orderBy('sort_order')->get(),
            'filteredFamilies' => $filteredFamilies,
            'assignedFamilies' => $this->order->isBlindPool() ? $this->order->assignedBeneficiaries() : collect(),
            'maxAllowedFamilies' => $this->maxAllowedFamilies(),
        ]);
    }
}
