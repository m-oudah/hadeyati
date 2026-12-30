<?php

namespace App\Livewire;

use App\Models\ActivityLog;
use App\Models\Order;
use App\Services\BlindOtpService;
use Illuminate\Pagination\LengthAwarePaginator;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.dashboard')]
class DistributorPortal extends Component
{
    use WithPagination;

    public array $otpInputs = [];
    public array $otpErrors = [];
    public ?string $search = '';
    public ?int $viewingOrderId = null;
    public ?string $feedbackMessage = null;
    public bool $feedbackSuccess = false;

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function viewOrder(int $orderId): void
    {
        // Strictly scope to this distributor's orders (IDOR protection)
        $exists = Order::query()
            ->whereKey($orderId)
            ->where('distributor_id', auth()->id())
            ->exists();

        if ($exists) {
            $this->viewingOrderId = $orderId;
        }
    }

    public function closeOrderModal(): void
    {
        $this->viewingOrderId = null;
    }

    public function verifyDelivery(int $orderId, BlindOtpService $blindOtpService): void
    {
        $order = Order::query()
            ->with(['verification', 'beneficiary'])
            ->where('distributor_id', auth()->id())
            ->where('delivery_status', 'out_for_delivery')
            ->findOrFail($orderId);
        $cleanOtp = substr(preg_replace('/\D+/', '', (string) ($this->otpInputs[$orderId] ?? '')), 0, 6);

        unset($this->otpErrors[$orderId]);

        if (in_array($order->delivery_status, ['delivered_otp', 'delivered_exception'], true)) {
            $this->feedbackSuccess = true;
            $this->feedbackMessage = app()->getLocale() === 'ar'
                ? "تم تسليم الطلب (#{$order->order_number}) مسبقاً."
                : "Order #{$order->order_number} has already been delivered.";
            return;
        }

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
            // BlindOtpService::verifyOtp already updates delivery_status='delivered_otp', delivered_at,
            // increments Blind Pool benefits_count, and updates OrganizationBatch delivered_count,
            // which automatically reflects in AdminOrderShow (/admin/orders/{id}).
            unset($this->otpInputs[$orderId], $this->otpErrors[$orderId]);
            $this->feedbackSuccess = true;
            $this->feedbackMessage = app()->getLocale() === 'ar'
                ? "✓ تم التحقق من الكود وتأكيد تسليم الطلب (#{$order->order_number}) بنجاح."
                : "✓ Code verified and order #{$order->order_number} delivered successfully.";

            ActivityLog::record(
                'orders',
                'order.distributor_otp_delivered',
                "تأكيد تسليم الطلب #{$order->order_number} عبر نقطة التوزيع (" . auth()->user()->name . ") بتوثيق رمز الاستلام SMS Code",
                "Order #{$order->order_number} delivered by distribution point (" . auth()->user()->name . ") via SMS Code",
                $order
            );
            return;
        }

        // Code mismatch or invalid verification
        $errorText = app()->getLocale() === 'ar'
            ? 'الكود غير صحيح يرجى التأكد منه.'
            : 'Invalid code, please double-check it.';

        // Preserve lockout/expiry/missing-otp messages if specifically applicable, otherwise show exact mismatch message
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
        $user = auth()->user();

        $allOrders = Order::query()
            ->with(['governorate', 'city', 'pickupPoint', 'items.item', 'beneficiary', 'verification'])
            ->whereNull('organization_batch_id')
            ->where('payment_status', 'paid')
            ->where('distributor_id', $user->id)
            ->whereIn('delivery_status', ['out_for_delivery', 'delivered_otp', 'delivered_exception'])
            ->where(function ($q) {
                if (\Illuminate\Support\Facades\Schema::hasColumn('orders', 'delivery_method')) {
                    $q->whereNull('delivery_method')
                        ->orWhere('delivery_method', '!=', 'parcel_delivery');
                }
            })
            ->orderByRaw("CASE WHEN delivery_status IN ('delivered_otp', 'delivered_exception') THEN 1 ELSE 0 END ASC")
            ->latest()
            ->get();

        $pendingCount = $allOrders->whereNotIn('delivery_status', ['delivered_otp', 'delivered_exception'])->count();
        $completedCount = $allOrders->whereIn('delivery_status', ['delivered_otp', 'delivered_exception'])->count();

        $filtered = $allOrders;
        $searchTerm = mb_strtolower(trim((string) $this->search));
        if ($searchTerm !== '') {
            $filtered = $filtered->filter(function (Order $o) use ($searchTerm) {
                $itemNames = $o->items->map(fn ($i) => $i->item_name_ar_snapshot . ' ' . $i->item_name_en_snapshot)->implode(' ');
                $haystack = mb_strtolower(implode(' ', [
                    (string) $o->order_number,
                    (string) $o->resolveRecipientPhoneForSms(),
                    (string) ($o->governorate?->name_ar ?? ''),
                    (string) ($o->governorate?->name_en ?? ''),
                    $itemNames,
                ]));
                return str_contains($haystack, $searchTerm);
            })->values();
        }

        $perPage = 10;
        $page = max(1, (int) $this->getPage());
        $orders = new LengthAwarePaginator(
            $filtered->forPage($page, $perPage)->values(),
            $filtered->count(),
            $perPage,
            $page,
            ['path' => request()->url(), 'pageName' => 'page']
        );

        $viewingOrder = null;
        if ($this->viewingOrderId) {
            $viewingOrder = Order::query()
                ->with(['governorate', 'city', 'pickupPoint', 'items.item.basketItems', 'packaging', 'beneficiary', 'verification'])
                ->where('distributor_id', $user->id)
                ->find($this->viewingOrderId);
        }

        return view('livewire.distributor-portal', [
            'orders' => $orders,
            'pendingCount' => $pendingCount,
            'completedCount' => $completedCount,
            'viewingOrder' => $viewingOrder,
        ]);
    }
}
