<?php

namespace App\Livewire;

use App\Models\ActivityLog;
use App\Models\Order;
use App\Services\SmsService;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.dashboard')]
class DistributorSmsPage extends Component
{
    public array $selectedOrderIds = [];
    public ?string $search = '';
    public ?string $pickupAddress = '';
    public ?string $smsMessage = '';

    /** @var array<int, string> Map of order_id => timestamp of last sent reminder in session */
    public array $sentOrderLog = [];

    public ?string $notice = null;
    public ?string $errorNotice = null;

    public function mount(): void
    {
        $user = auth()->user();
        $storeName = $user->organization_name ?: $user->name;
        $govName = $user->governorate?->localized('name');

        $this->pickupAddress = trim($storeName . ($govName ? " — {$govName}" : ''));
        $this->smsMessage = app()->getLocale() === 'ar'
            ? "مرحباً، هديتكم الكريمة من منصة هديتي (طلب رقم {order_number}) جاهزة للاستلام الآن من: {pickup_address}. يرجى الحضور لاستلامها مع إحضار رمز الاستلام عبر الـ SMS (SMS Code) المرسل لكم سابقاً. أهلاً بكم."
            : "Hello, your gift from Hadeyati (Order #{order_number}) is ready for pickup at: {pickup_address}. Please bring your SMS Code sent earlier. Welcome!";
    }

    public function toggleSelectAll(): void
    {
        $allIds = $this->pendingOrdersQuery()->pluck('id')->map(fn ($id) => (int) $id)->values()->all();
        if (count($this->selectedOrderIds) >= count($allIds) && count($allIds) > 0) {
            $this->selectedOrderIds = [];
        } else {
            $this->selectedOrderIds = $allIds;
        }
    }

    public function sendSingleSms(int $orderId, SmsService $smsService): void
    {
        $this->notice = null;
        $this->errorNotice = null;

        $this->validate([
            'pickupAddress' => 'required|string|max:200',
            'smsMessage' => 'required|string|max:500',
        ], [
            'pickupAddress.required' => app()->getLocale() === 'ar'
                ? 'يرجى إدخال عنوان نقطة الاستلام قبل الإرسال.'
                : 'Please enter the pickup location address first.',
            'smsMessage.required' => app()->getLocale() === 'ar'
                ? 'يرجى كتابة نص رسالة التذكير قبل الإرسال.'
                : 'Please enter the reminder SMS message first.',
        ]);

        $order = $this->pendingOrdersQuery()->whereKey($orderId)->first();
        if (!$order) {
            $this->errorNotice = app()->getLocale() === 'ar'
                ? 'لم يتم العثور على هذا الطلب ضمن الطلبات بانتظار الاستلام.'
                : 'Order not found among pending pickup orders.';
            return;
        }

        $phones = $order->resolveAllRecipientPhonesForSms();
        if (empty($phones)) {
            $this->errorNotice = app()->getLocale() === 'ar'
                ? "لا يوجد رقم جوال مسجل للمستفيد في الطلب (#{$order->order_number})."
                : "No recipient mobile phone found for order #{$order->order_number}.";
            return;
        }

        $body = $this->buildMessageForOrder($order);
        foreach ($phones as $phone) {
            $smsService->sendPickupReminder($phone, $order->order_number, $body);
        }
        $this->sentOrderLog[$order->id] = now()->format('H:i');

        ActivityLog::record(
            'sms',
            'sms.distributor_pickup_reminder',
            "إرسال رسالة تذكير بالاستلام للطلب #{$order->order_number} من نقطة التوزيع (" . auth()->user()->name . ")",
            "Sent pickup reminder SMS for order #{$order->order_number} from (" . auth()->user()->name . ")",
            $order
        );

        $phonesText = implode(' ، ', $phones);
        $this->notice = app()->getLocale() === 'ar'
            ? "✓ تم إرسال رسالة التذكير بالاستلام بنجاح للطلب (#{$order->order_number}) على الرقم {$phonesText}."
            : "✓ Pickup reminder SMS sent successfully for order #{$order->order_number} to {$phonesText}.";
    }

    public function sendBulkSms(SmsService $smsService): void
    {
        $this->notice = null;
        $this->errorNotice = null;

        $ids = array_values(array_unique(array_filter(array_map('intval', $this->selectedOrderIds))));
        if (empty($ids)) {
            $this->errorNotice = app()->getLocale() === 'ar'
                ? 'يرجى تحديد مستفيد واحد على الأقل من القائمة لإرسال رسالة التذكير.'
                : 'Please select at least one recipient from the list.';
            return;
        }

        $this->validate([
            'pickupAddress' => 'required|string|max:200',
            'smsMessage' => 'required|string|max:500',
        ], [
            'pickupAddress.required' => app()->getLocale() === 'ar'
                ? 'يرجى إدخال عنوان نقطة الاستلام قبل الإرسال.'
                : 'Please enter the pickup location address first.',
            'smsMessage.required' => app()->getLocale() === 'ar'
                ? 'يرجى كتابة نص رسالة التذكير قبل الإرسال.'
                : 'Please enter the reminder SMS message first.',
        ]);

        $orders = $this->pendingOrdersQuery()->whereIn('id', $ids)->get();
        $sentCount = 0;

        foreach ($orders as $order) {
            $phones = $order->resolveAllRecipientPhonesForSms();
            if (empty($phones)) {
                continue;
            }
            $body = $this->buildMessageForOrder($order);
            foreach ($phones as $phone) {
                $smsService->sendPickupReminder($phone, $order->order_number, $body);
                $sentCount++;
            }
            $this->sentOrderLog[$order->id] = now()->format('H:i');
        }

        if ($sentCount === 0) {
            $this->errorNotice = app()->getLocale() === 'ar'
                ? 'لم يتم العثور على أرقام جوال صالحة للطلبات المحددة.'
                : 'No valid recipient mobile phones found for the selected orders.';
            return;
        }

        ActivityLog::record(
            'sms',
            'sms.distributor_bulk_pickup_reminder',
            "إرسال رسائل تذكير بالاستلام إلى {$sentCount} مستفيد من نقطة التوزيع (" . auth()->user()->name . ")",
            "Sent bulk pickup reminder SMS to {$sentCount} recipient(s) from (" . auth()->user()->name . ")"
        );

        $this->selectedOrderIds = [];
        $this->notice = app()->getLocale() === 'ar'
            ? "✓ تم إرسال رسالة التذكير بالاستلام وعنوان الاستلام بنجاح إلى ({$sentCount}) مستفيد."
            : "✓ Pickup reminder SMS sent successfully to {$sentCount} recipient(s).";
    }

    protected function buildMessageForOrder(Order $order): string
    {
        return str_replace(
            ['{order_number}', '{pickup_address}'],
            [$order->order_number, trim((string) $this->pickupAddress)],
            trim((string) $this->smsMessage)
        );
    }

    protected function pendingOrdersQuery()
    {
        $user = auth()->user();

        return Order::query()
            ->with(['governorate', 'city', 'items', 'beneficiary'])
            ->where('payment_status', 'paid')
            ->where('distributor_id', $user->id)
            ->where('delivery_status', 'out_for_delivery')
            ->where(function ($q) {
                if (\Illuminate\Support\Facades\Schema::hasColumn('orders', 'delivery_method')) {
                    $q->whereNull('delivery_method')
                        ->orWhere('delivery_method', '!=', 'parcel_delivery');
                }
            })
            ->latest();
    }

    public function render()
    {
        $orders = $this->pendingOrdersQuery()->take(60)->get();

        $searchTerm = mb_strtolower(trim((string) $this->search));
        if ($searchTerm !== '') {
            $orders = $orders->filter(function (Order $o) use ($searchTerm) {
                $name = $o->isBlindPool()
                    ? (string) ($o->beneficiary?->full_name_encrypted ?? '')
                    : (string) ($o->recipient_name_encrypted ?? '');
                $haystack = mb_strtolower(implode(' ', [
                    (string) $o->order_number,
                    $name,
                    (string) $o->resolveRecipientPhoneForSms(),
                    (string) ($o->governorate?->name_ar ?? ''),
                ]));
                return str_contains($haystack, $searchTerm);
            })->values();
        }

        $samplePreview = str_replace(
            ['{order_number}', '{pickup_address}'],
            [$orders->first()?->order_number ?? '2026120001', trim((string) $this->pickupAddress) ?: '—'],
            trim((string) $this->smsMessage)
        );

        return view('livewire.distributor-sms-page', [
            'pendingOrders' => $orders,
            'samplePreview' => $samplePreview,
        ]);
    }
}
