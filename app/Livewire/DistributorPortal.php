<?php

namespace App\Livewire;

use App\Models\ActivityLog;
use App\Models\Order;
use App\Services\BlindOtpService;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.dashboard')]
class DistributorPortal extends Component
{
    public array $otpInputs = [];
    public array $otpErrors = [];
    public ?string $search = '';
    public ?string $feedbackMessage = null;
    public bool $feedbackSuccess = false;

    /**
     * Automatically verify OTP as soon as 6 digits are entered in any order row.
     */
    public function updatedOtpInputs($value, $orderId): void
    {
        $id = (int) $orderId;
        $clean = substr(preg_replace('/\D+/', '', (string) $value), 0, 6);
        $this->otpInputs[$id] = $clean;
        unset($this->otpErrors[$id]);

        if (strlen($clean) === 6) {
            $this->verifyDelivery($id, app(BlindOtpService::class));
        }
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
            $order->fresh()->recordBeneficiaryBenefitIfBlind();
            unset($this->otpInputs[$orderId], $this->otpErrors[$orderId]);
            $this->feedbackSuccess = true;
            $this->feedbackMessage = app()->getLocale() === 'ar'
                ? "✓ تم التحقق من الكود وتأكيد تسليم الطلب (#{$order->order_number}) بنجاح."
                : "✓ Code verified and order #{$order->order_number} delivered successfully.";

            ActivityLog::record(
                'orders',
                'order.distributor_otp_delivered',
                "تأكيد تسليم الطلب #{$order->order_number} عبر نقطة التوزيع (" . auth()->user()->name . ") بتوثيق OTP",
                "Order #{$order->order_number} delivered by distribution point (" . auth()->user()->name . ") via OTP",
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

        $orders = Order::query()
            ->with(['governorate', 'city', 'pickupPoint', 'items', 'beneficiary', 'verification'])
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
            ->take(60)
            ->get();

        $searchTerm = mb_strtolower(trim((string) $this->search));
        if ($searchTerm !== '') {
            $orders = $orders->filter(function (Order $o) use ($searchTerm) {
                $haystack = mb_strtolower(implode(' ', [
                    (string) $o->order_number,
                    (string) $o->resolveRecipientPhoneForSms(),
                    (string) ($o->governorate?->name_ar ?? ''),
                    (string) ($o->governorate?->name_en ?? ''),
                ]));
                return str_contains($haystack, $searchTerm);
            })->values();
        }

        $pendingCount = $orders->whereNotIn('delivery_status', ['delivered_otp', 'delivered_exception'])->count();
        $completedCount = $orders->whereIn('delivery_status', ['delivered_otp', 'delivered_exception'])->count();

        return view('livewire.distributor-portal', [
            'orders' => $orders,
            'pendingCount' => $pendingCount,
            'completedCount' => $completedCount,
        ]);
    }
}
