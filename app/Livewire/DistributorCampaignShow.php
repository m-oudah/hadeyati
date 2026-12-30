<?php

namespace App\Livewire;

use App\Models\ActivityLog;
use App\Models\Order;
use App\Models\OrganizationBatch;
use App\Services\BlindOtpService;
use Illuminate\Pagination\LengthAwarePaginator;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.dashboard')]
class DistributorCampaignShow extends Component
{
    use WithPagination;

    public OrganizationBatch $batch;
    public array $otpInputs = [];
    public array $otpErrors = [];
    public string $search = '';
    public string $filterStatus = 'all'; // all | pending | delivered
    public ?string $feedbackMessage = null;
    public bool $feedbackSuccess = false;

    public function mount(OrganizationBatch $batch): void
    {
        $distributorId = (int) auth()->id();

        $hasAssignedPaidOrders = $batch->payment_status === 'paid'
            && Order::query()
                ->where('organization_batch_id', $batch->id)
                ->where('distributor_id', $distributorId)
                ->where('payment_status', 'paid')
                ->exists();

        abort_unless($hasAssignedPaidOrders, 403);

        $this->batch = $batch->load(['organization', 'governorate', 'city']);
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedFilterStatus(): void
    {
        $this->resetPage();
    }

    public function verifyDelivery(int $orderId, BlindOtpService $blindOtpService): void
    {
        $order = Order::query()
            ->with(['verification', 'beneficiary'])
            ->where('organization_batch_id', $this->batch->id)
            ->where('distributor_id', auth()->id())
            ->where('payment_status', 'paid')
            ->whereIn('delivery_status', ['assigned', 'out_for_delivery'])
            ->findOrFail($orderId);

        $cleanOtp = substr(preg_replace('/\D+/', '', (string) ($this->otpInputs[$orderId] ?? '')), 0, 6);
        unset($this->otpErrors[$orderId]);

        if (strlen($cleanOtp) < 6) {
            $msg = app()->getLocale() === 'ar'
                ? 'الكود غير صحيح يرجى التأكد منه (يجب إدخال 6 أرقام).'
                : 'Invalid code, please check it (6 digits required).';
            $this->otpErrors[$orderId] = $msg;
            $this->feedbackSuccess = false;
            $this->feedbackMessage = $msg;
            return;
        }

        $result = $blindOtpService->verifyOtp($order, $cleanOtp, auth()->user());

        if ($result['success']) {
            unset($this->otpInputs[$orderId], $this->otpErrors[$orderId]);
            $this->batch = $this->batch->fresh(['organization', 'governorate', 'city']);
            $this->feedbackSuccess = true;
            $this->feedbackMessage = app()->getLocale() === 'ar'
                ? "✓ تم التحقق من الكود وتأكيد تسليم طرد الحملة (#{$order->order_number}) بنجاح."
                : "✓ Code verified and campaign package #{$order->order_number} delivered successfully.";

            ActivityLog::record(
                'orders',
                'order.distributor_campaign_otp_delivered',
                "تأكيد تسليم طلب حملة المؤسسة #{$order->order_number} ضمن الحملة ({$this->batch->title}) عبر الموزع (" . auth()->user()->name . ")",
                "Campaign order #{$order->order_number} delivered by distributor (" . auth()->user()->name . ") via SMS Code",
                $order
            );
            return;
        }

        $errorText = app()->getLocale() === 'ar'
            ? 'الكود غير صحيح يرجى التأكد منه.'
            : 'Invalid code, please double-check it.';

        $rawMsg = (string) ($result['message'] ?? '');
        if (str_contains($rawMsg, 'مقفل') || str_contains($rawMsg, 'تجاوز') || str_contains($rawMsg, 'صلاحية') || str_contains($rawMsg, 'لم يتم إصدار')) {
            $errorText = $rawMsg;
        }

        $this->otpErrors[$orderId] = $errorText;
        $this->feedbackSuccess = false;
        $this->feedbackMessage = $errorText;
    }

    public function render()
    {
        $distributorId = (int) auth()->id();

        $allMyOrders = Order::query()
            ->with(['governorate', 'items.item.basketItems', 'verification'])
            ->where('organization_batch_id', $this->batch->id)
            ->where('distributor_id', $distributorId)
            ->where('payment_status', 'paid')
            ->where('delivery_status', '!=', 'cancelled')
            ->orderByRaw("CASE WHEN delivery_status IN ('delivered_otp', 'delivered_exception') THEN 1 ELSE 0 END ASC")
            ->latest()
            ->get();

        $totalAssigned = $allMyOrders->count();
        $deliveredCount = $allMyOrders->whereIn('delivery_status', ['delivered_otp', 'delivered_exception'])->count();
        $pendingCount = max(0, $totalAssigned - $deliveredCount);

        // Resolve campaign items once from the first order
        $campaignItems = collect();
        $firstOrder = $allMyOrders->first();
        if ($firstOrder && $firstOrder->items->isNotEmpty()) {
            $campaignItems = $firstOrder->items->map(fn ($oi) => [
                'name' => $oi->localizedSnapshotName(),
                'photo' => $oi->item?->imageUrl(),
                'quantity' => (int) $oi->quantity,
                'components' => !empty($oi->custom_components_json) && is_array($oi->custom_components_json)
                    ? $oi->custom_components_json
                    : ($oi->item && $oi->item->basketItems->isNotEmpty()
                        ? $oi->item->basketItems->map(fn ($bi) => [
                            'label_ar' => $bi->label_ar,
                            'label_en' => $bi->label_en,
                            'qty' => $bi->quantity,
                        ])->all()
                        : []),
            ]);
        }

        $filtered = $allMyOrders;
        if ($this->filterStatus === 'pending') {
            $filtered = $filtered->whereNotIn('delivery_status', ['delivered_otp', 'delivered_exception'])->values();
        } elseif ($this->filterStatus === 'delivered') {
            $filtered = $filtered->whereIn('delivery_status', ['delivered_otp', 'delivered_exception'])->values();
        }

        $searchTerm = mb_strtolower(trim($this->search));
        if ($searchTerm !== '') {
            $filtered = $filtered->filter(function (Order $o) use ($searchTerm) {
                $haystack = mb_strtolower(implode(' ', array_filter([
                    (string) $o->order_number,
                    (string) $o->recipient_name_encrypted,
                    (string) $o->resolveRecipientPhoneForSms(),
                    (string) ($o->governorate?->name_ar ?? ''),
                    (string) ($o->governorate?->name_en ?? ''),
                ])));
                return str_contains($haystack, $searchTerm);
            })->values();
        }

        $perPage = 15;
        $page = max(1, (int) $this->getPage());
        $orders = new LengthAwarePaginator(
            $filtered->forPage($page, $perPage)->values(),
            $filtered->count(),
            $perPage,
            $page,
            ['path' => request()->url(), 'pageName' => 'page']
        );

        return view('livewire.distributor-campaign-show', [
            'orders' => $orders,
            'totalAssigned' => $totalAssigned,
            'deliveredCount' => $deliveredCount,
            'pendingCount' => $pendingCount,
            'campaignItems' => $campaignItems,
        ]);
    }
}
