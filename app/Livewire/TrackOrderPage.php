<?php

namespace App\Livewire;

use App\Models\Order;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class TrackOrderPage extends Component
{
    public string $orderNumber = '';
    public ?array $trackedOrder = null;
    public ?string $errorMessage = null;

    public function mount(): void
    {
        $prefill = trim((string) request('order', ''));
        if ($prefill !== '') {
            $this->orderNumber = preg_replace('/[^0-9A-Za-z\-]/', '', $prefill);
            $this->searchOrder();
        }
    }

    public function searchOrder(): void
    {
        $this->errorMessage = null;
        $this->trackedOrder = null;

        $isAr = app()->getLocale() === 'ar';
        $clean = ltrim(trim($this->orderNumber), '#');
        $clean = preg_replace('/[^0-9A-Za-z\-]/', '', $clean);
        $this->orderNumber = $clean;

        if ($clean === '' || strlen($clean) < 5) {
            $this->errorMessage = $isAr
                ? 'يرجى إدخال رقم طلب صحيح (مثال: 2026120001).'
                : 'Please enter a valid order number (e.g. 2026120001).';
            return;
        }

        // Rate limit lookups per IP to prevent order number enumeration
        $rateKey = 'track-order:' . request()->ip();
        if (RateLimiter::tooManyAttempts($rateKey, 20)) {
            $seconds = RateLimiter::availableIn($rateKey);
            $this->errorMessage = $isAr
                ? "تم تجاوز الحد المسموح للبحث. يرجى المحاولة بعد {$seconds} ثانية."
                : "Too many lookup attempts. Please try again in {$seconds} seconds.";
            return;
        }
        RateLimiter::hit($rateKey, 60);

        $order = Order::query()
            ->with(['governorate', 'city', 'items', 'packaging', 'distributor.governorate', 'pickupPoint'])
            ->where('order_number', $clean)
            ->first();

        if (!$order) {
            $this->errorMessage = $isAr
                ? 'لم يتم العثور على طلب بهذا الرقم. يرجى التأكد من رقم الطلب الموجود في وصل الفاتورة.'
                : 'No order found with that number. Please check your invoice receipt.';
            return;
        }

        // Build strictly privacy-safe public summary (NEVER expose recipient name, phone, address, or donor email)
        $isCancelled = $order->delivery_status === 'cancelled';
        $isDelivered = in_array($order->delivery_status, ['delivered_otp', 'delivered_exception'], true);
        $isWithDistributor = $order->delivery_status === 'out_for_delivery';
        $isPaid = $order->payment_status === 'paid';

        $stageIndex = match (true) {
            $isCancelled => 0,
            $isDelivered => 4,
            $isWithDistributor => 3,
            $order->delivery_status === 'assigned' => 2,
            $isPaid => 1,
            default => 0,
        };

        $statusLabel = match (true) {
            $isCancelled => $isAr ? 'طلب ملغي' : 'Cancelled',
            $isDelivered => $isAr ? 'تم التسليم للمستفيد بنجاح' : 'Delivered Successfully',
            $isWithDistributor => $isAr ? 'جاهز للاستلام / لدى الموزع المعتمد' : 'Ready for Pickup / With Distributor',
            $order->delivery_status === 'assigned' => $isAr ? 'تم التجهيز والتغليف' : 'Prepared & Packaged',
            $isPaid => $isAr ? 'تم استلام الطلب والدفع — قيد التجهيز' : 'Payment Confirmed — Preparing',
            default => $isAr ? 'بانتظار تأكيد الدفع' : 'Pending Payment',
        };

        // Delivery method & distributor / pickup location (privacy-safe — never reveals recipient private address)
        $isParcelDelivery = $order->delivery_method === 'parcel_delivery';
        $deliveryMethodLabel = $isParcelDelivery
            ? ($isAr ? 'توصيل طرد مباشر عبر مندوب التوصيل' : 'Direct Parcel Delivery via Courier')
            : ($order->pickupPoint
                ? ($isAr ? 'استلام من نقطة استلام معتمدة' : 'Pickup from Accredited Point')
                : ($isAr ? 'استلام عبر موزع ميداني / متجر معتمد' : 'Pickup via Accredited Distributor / Store'));

        $distributorName = $order->distributor?->name;
        $distributorAddress = trim((string) ($order->distributor?->organization_name ?? ''));
        $pickupName = $order->pickupPoint?->localized('name');
        $pickupAddress = $order->pickupPoint?->localized('address');
        $courierName = trim((string) ($order->delivery_courier_name ?? ''));

        $deliveryPlaceTitle = null;
        $deliveryPlaceSubtitle = null;

        if ($isParcelDelivery) {
            $deliveryPlaceTitle = $courierName !== ''
                ? ($isAr ? "مندوب التوصيل: {$courierName}" : "Courier: {$courierName}")
                : ($distributorName
                    ? ($isAr ? "عبر الموزع: {$distributorName}" : "Via Distributor: {$distributorName}")
                    : ($isAr ? 'فريق التوصيل الميداني المعتمد' : 'Accredited Field Delivery Team'));
            $deliveryPlaceSubtitle = implode(' — ', array_filter([
                $order->governorate?->localized('name'),
                $order->city?->localized('name'),
            ]));
        } elseif ($pickupName) {
            $deliveryPlaceTitle = $pickupName;
            $deliveryPlaceSubtitle = $pickupAddress ?: implode(' — ', array_filter([
                $order->governorate?->localized('name'),
                $order->city?->localized('name'),
            ]));
            if ($distributorName && $distributorName !== $pickupName) {
                $deliveryPlaceSubtitle = trim(($deliveryPlaceSubtitle ? $deliveryPlaceSubtitle . ' • ' : '') . ($isAr ? "الموزع: {$distributorName}" : "Distributor: {$distributorName}"));
            }
        } elseif ($distributorName) {
            $deliveryPlaceTitle = $distributorName;
            $deliveryPlaceSubtitle = $distributorAddress !== ''
                ? $distributorAddress
                : ($order->distributor?->governorate?->localized('name') ?? $order->governorate?->localized('name'));
        } else {
            $deliveryPlaceTitle = $order->governorate?->localized('name') ?? '—';
            $deliveryPlaceSubtitle = $order->city?->localized('name');
        }

        $this->trackedOrder = [
            'order_number' => $order->order_number,
            'created_at' => $order->created_at?->format('Y-m-d H:i'),
            'paid_at' => $order->paid_at?->format('Y-m-d H:i'),
            'delivered_at' => $order->delivered_at?->format('Y-m-d H:i'),
            'governorate' => $order->governorate?->localized('name') ?? '—',
            'packaging' => $order->packaging
                ? ($isAr ? $order->packaging->packaging_name_ar_snapshot : $order->packaging->packaging_name_en_snapshot)
                : ($isAr ? 'تغليف إهداء كريم' : 'Dignified Gift Packaging'),
            'is_paid' => $isPaid,
            'is_cancelled' => $isCancelled,
            'is_delivered' => $isDelivered,
            'is_with_distributor' => $isWithDistributor,
            'is_parcel_delivery' => $isParcelDelivery,
            'delivery_method_label' => $deliveryMethodLabel,
            'delivery_place_title' => $deliveryPlaceTitle,
            'delivery_place_subtitle' => $deliveryPlaceSubtitle,
            'stage_index' => $stageIndex,
            'status_label' => $statusLabel,
            'items' => $order->items->map(fn ($oi) => [
                'name' => $oi->localizedSnapshotName(),
                'quantity' => (int) $oi->quantity,
            ])->all(),
        ];
    }

    public function render()
    {
        return view('livewire.track-order-page');
    }
}
