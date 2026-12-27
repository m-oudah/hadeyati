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
    public ?int $distributorId = null;
    public ?int $beneficiaryId = null;

    // Stage 1: Blind Pool Family Picker Popup Modal
    public bool $showFamilyModal = false;
    public string $familySearch = '';
    public ?int $familyFilterGovId = null;
    public bool $recipientVerified = false;

    // Stage 2: Optional Delivery Proof Photo & Note
    public bool $hasDeliveryPhoto = false;
    public $deliveryProofPhoto = null;
    public string $deliveryProofNote = '';

    public ?string $notice = null;
    public ?string $errorNotice = null;

    public function mount(Order $order): void
    {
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
            'packaging',
            'verification',
        ]);
        $this->distributorId = $this->order->distributor_id;
        $this->beneficiaryId = $this->order->beneficiary_pool_id;
        $this->deliveryProofNote = (string) ($this->order->delivery_proof_note ?? '');
    }

    public function openFamilyModal(): void
    {
        if ($this->isDelivered() || $this->isWithDistributor()) {
            return;
        }
        $this->familySearch = '';
        $this->familyFilterGovId = null;
        $this->showFamilyModal = true;
        $this->errorNotice = null;
    }

    public function closeFamilyModal(): void
    {
        $this->showFamilyModal = false;
    }

    public function selectFamilyFromModal(int $familyId, BlindOtpService $blindOtpService): void
    {
        if (!$this->order->isBlindPool() || $this->isDelivered() || $this->isWithDistributor()) {
            return;
        }

        $ben = BeneficiaryPool::query()->with(['governorate', 'city'])->find($familyId);
        if (!$ben) {
            return;
        }

        $this->order->update([
            'beneficiary_pool_id' => $ben->id,
            'governorate_id' => $ben->governorate_id,
            'city_id' => $ben->city_id,
        ]);

        if ($this->order->payment_status === 'paid') {
            $blindOtpService->issueOtp($this->order->fresh(['beneficiary']));
        }

        $this->beneficiaryId = $ben->id;
        $this->showFamilyModal = false;
        $this->errorNotice = null;
        $this->refreshOrder();

        ActivityLog::record(
            'orders',
            'order.blind_family_assigned',
            "تعيين العائلة ({$ben->code} — {$ben->full_name_encrypted}) للطلب {$this->order->order_number}",
            "Assigned family ({$ben->code}) to order {$this->order->order_number}",
            $this->order
        );

        $this->notice = app()->getLocale() === 'ar'
            ? "تم اختيار وتعيين الأسرة ({$ben->full_name_encrypted} — {$ben->code}) بنجاح. يمكنك الآن مراجعة بياناتها وتسليم الطلب للموزع."
            : "Assigned family ({$ben->code}) successfully. Review details and hand over to distributor.";
    }

    /**
     * Stage 1 -> Stage 2: Pending -> Handed to Distributor (strictly requires recipient/family + distributor).
     */
    public function markHandedToDistributor(): void
    {
        $this->notice = null;
        $this->errorNotice = null;

        if ($this->isDelivered() || $this->isWithDistributor()) {
            $this->errorNotice = app()->getLocale() === 'ar'
                ? 'تم اجتياز مرحلة التسليم للموزع مسبقاً.'
                : 'This order has already passed the distributor handover stage.';
            return;
        }

        if ($this->order->isBlindPool() && !$this->order->beneficiary_pool_id) {
            $this->errorNotice = app()->getLocale() === 'ar'
                ? 'لا يمكن التسليم للموزع قبل اختيار عائلة مستحقة لهذا الطلب (لا أعرف عائلة).'
                : 'You must select a verified family before handing this Blind Pool order to a distributor.';
            return;
        }

        $this->validate([
            'distributorId' => 'required|exists:users,id',
            'recipientVerified' => 'accepted',
        ], [
            'distributorId.required' => app()->getLocale() === 'ar'
                ? 'يرجى اختيار اسم الموزع / المتجر المعتمد قبل تأكيد التسليم للموزع.'
                : 'Please select a distributor / partner store first.',
            'recipientVerified.accepted' => app()->getLocale() === 'ar'
                ? 'يرجى تأكيد مراجعة بيانات المستلم ورقم التواصل قبل الانتقال للمرحلة التالية.'
                : 'Please confirm that recipient details and contact phone have been verified.',
        ]);

        $this->order->update([
            'distributor_id' => $this->distributorId,
            'delivery_status' => 'out_for_delivery',
        ]);

        $this->refreshOrder();
        ActivityLog::record(
            'orders',
            'order.handed_to_distributor',
            "المرحلة 1: تسليم الطلب {$this->order->order_number} للموزع ({$this->order->distributor?->name})",
            "Stage 1: Handed order {$this->order->order_number} to distributor ({$this->order->distributor?->name})",
            $this->order
        );

        $this->notice = app()->getLocale() === 'ar'
            ? "تم إتمام المرحلة الأولى بنجاح: تم تسليم الطلب للموزع ({$this->order->distributor?->name}). يمكنك الآن الانتقال لمرحلة التسليم النهائي."
            : 'Stage 1 completed: Order handed to distributor. You can now proceed to final delivery.';
    }

    /**
     * Stage 2 -> Stage 3: Handed to Distributor -> Delivered (strictly blocked if Stage 1 is not completed).
     */
    public function markDelivered(): void
    {
        $this->notice = null;
        $this->errorNotice = null;

        if ($this->isDelivered()) {
            return;
        }

        // Strict sequential rule: CANNOT skip Stage 1 (Handed to Distributor)
        if (!$this->isWithDistributor() || !$this->order->distributor_id) {
            $this->errorNotice = app()->getLocale() === 'ar'
                ? 'لا يجوز تخطي المرحلة الأولى! يجب أولاً تسليم الطلب إلى الموزع قبل تغيير الحالة إلى «تم التسليم».'
                : 'Cannot skip Stage 1! The order must be handed to a distributor before marking it as delivered.';
            return;
        }

        $rules = [
            'deliveryProofNote' => 'nullable|string|max:500',
        ];
        if ($this->hasDeliveryPhoto && $this->deliveryProofPhoto) {
            $rules['deliveryProofPhoto'] = 'image|max:5120';
        }
        $this->validate($rules, [
            'deliveryProofPhoto.image' => app()->getLocale() === 'ar'
                ? 'يجب أن يكون الملف المرفق صورة صالحة (JPG / PNG / WebP).'
                : 'The attachment must be a valid image.',
            'deliveryProofPhoto.max' => app()->getLocale() === 'ar'
                ? 'حجم الصورة يجب ألا يتجاوز 5 ميجابايت.'
                : 'Image size must not exceed 5MB.',
        ]);

        $photoPath = null;
        if ($this->hasDeliveryPhoto && $this->deliveryProofPhoto) {
            $dir = public_path('uploads/delivery-proofs');
            if (!File::isDirectory($dir)) {
                File::makeDirectory($dir, 0755, true);
            }
            $ext = strtolower($this->deliveryProofPhoto->getClientOriginalExtension() ?: 'jpg');
            $filename = 'proof-' . $this->order->id . '-' . Str::random(8) . '.' . $ext;
            File::copy($this->deliveryProofPhoto->getRealPath(), $dir . DIRECTORY_SEPARATOR . $filename);
            $photoPath = 'uploads/delivery-proofs/' . $filename;
        }

        $data = [
            'delivery_status' => 'delivered_otp',
            'delivered_at' => $this->order->delivered_at ?? now(),
        ];

        if (Schema::hasColumn('orders', 'delivery_proof_photo') && $photoPath) {
            $data['delivery_proof_photo'] = $photoPath;
        }
        if (Schema::hasColumn('orders', 'delivery_proof_note') && trim($this->deliveryProofNote) !== '') {
            $data['delivery_proof_note'] = trim($this->deliveryProofNote);
        }

        $this->order->update($data);
        $this->order->recordBeneficiaryBenefitIfBlind();
        $this->deliveryProofPhoto = null;

        $this->refreshOrder();
        ActivityLog::record(
            'orders',
            'order.delivered',
            "المرحلة 2: تأكيد تسليم الطلب {$this->order->order_number} بنجاح" . ($photoPath ? ' (مع إرفاق صورة التسليم)' : ''),
            "Stage 2: Marked order {$this->order->order_number} as delivered" . ($photoPath ? ' (with delivery photo)' : ''),
            $this->order
        );

        $this->notice = app()->getLocale() === 'ar'
            ? 'تم تأكيد التسليم النهائي وإغلاق الطلب بنجاح.'
            : 'Final delivery confirmed and order completed successfully.';
    }

    public function cancelOrder(): void
    {
        $this->notice = null;
        $this->errorNotice = null;

        if ($this->isDelivered()) {
            $this->errorNotice = app()->getLocale() === 'ar'
                ? 'لا يمكن إلغاء طلب تم تسليمه بالفعل.'
                : 'Cannot cancel an order that has already been delivered.';
            return;
        }

        if ($this->order->delivery_status === 'cancelled') {
            return;
        }

        $this->order->update([
            'delivery_status' => 'cancelled',
        ]);

        // Decrement storefront orders_count safely if this order was previously counted
        if ($this->order->orders_counted_at !== null) {
            foreach ($this->order->items as $ordItem) {
                if ($ordItem->item_id) {
                    \App\Models\Item::query()
                        ->whereKey($ordItem->item_id)
                        ->where('orders_count', '>=', $ordItem->quantity)
                        ->decrement('orders_count', $ordItem->quantity);
                }
            }
            $this->order->update(['orders_counted_at' => null]);
        }

        $this->refreshOrder();
        ActivityLog::record(
            'orders',
            'order.cancelled',
            "إلغاء الطلب رقم {$this->order->order_number} وتحويل حالته إلى (ملغي)",
            "Cancelled order #{$this->order->order_number}",
            $this->order
        );

        $this->notice = app()->getLocale() === 'ar'
            ? "تم إلغاء الطلب (#{$this->order->order_number}) وتحويل حالته إلى: ملغي."
            : "Order #{$this->order->order_number} has been cancelled.";
    }

    protected function isWithDistributor(): bool
    {
        return in_array($this->order->delivery_status, ['assigned', 'out_for_delivery'], true);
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
            'packaging',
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

            $search = mb_strtolower(trim($this->familySearch));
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
        ]);
    }
}
