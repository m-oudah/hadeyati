<?php

namespace App\Livewire;

use App\Models\Item;
use App\Models\Order;
use App\Models\Setting;
use App\Services\CurrencyService;
use App\Services\GiftBagService;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Component;

#[Layout('layouts.app')]
class HomePage extends Component
{
    public ?int $selectedItemId = null;
    public ?string $bagToast = null;

    #[On('gift-bag-updated')]
    public function syncGiftBag(): void
    {
        // Keeps per-card bag counts in sync with navbar dropdown
    }

    public function addToGiftBag(int $itemId, GiftBagService $giftBag): void
    {
        $item = Item::query()->whereKey($itemId)->where('is_active', true)->first();
        if (!$item) {
            return;
        }

        $giftBag->add($item->id, 1);
        $this->dispatch('gift-bag-updated');

        $name = $item->localized('name');
        $this->bagToast = app()->getLocale() === 'ar'
            ? "تمت إضافة «{$name}» إلى الهدية."
            : "Added \"{$name}\" to your gift bag.";
    }

    public function dismissBagToast(): void
    {
        $this->bagToast = null;
    }

    public function showDetails(int $itemId): void
    {
        $this->selectedItemId = $itemId;
    }

    public function closeDetails(): void
    {
        $this->selectedItemId = null;
    }

    public function render(CurrencyService $currencyService, GiftBagService $giftBag)
    {
        $globalShowCounter = (bool) Setting::getValue('show_orders_counter_globally', true);

        // Display strictly 4 featured gift items in a single row on the Homepage
        $items = Item::query()
            ->with(['category', 'basketItems', 'governorateStocks.governorate'])
            ->where('is_active', true)
            ->orderByDesc('is_featured')
            ->orderBy('sort_order')
            ->take(4)
            ->get();

        $modalItem = $this->selectedItemId
            ? Item::query()->with(['category', 'basketItems.componentItem'])->find($this->selectedItemId)
            : null;

        // Privacy-safe live anonymized delivery feed (zero recipient PII exposed)
        $isAr = app()->getLocale() === 'ar';
        $liveFeed = Order::query()
            ->with(['governorate', 'items'])
            ->where('payment_status', 'paid')
            ->latest()
            ->take(3)
            ->get()
            ->map(function (Order $order) use ($isAr) {
                $govCode = $order->governorate?->code ?? 'gaza';
                $mapKey = $govCode === 'khan_yunis' ? 'khan' : $govCode;
                $itemName = $order->items->first()?->localizedSnapshotName() ?? ($isAr ? 'سلة إهداء كريمة' : 'Dignified Gift Basket');
                $govName = $order->governorate?->localized('name') ?? '';
                $modeLabel = $order->isBlindPool() ? ($isAr ? 'إهداء خفي' : 'Blind Pool') : $itemName;

                [$badge, $tone] = match ($order->delivery_status) {
                    'delivered_otp' => [$isAr ? 'تم التسليم ✓' : 'Delivered ✓', 'emerald'],
                    'delivered_exception' => [$isAr ? 'تسليم موثق ✓' : 'Verified ✓', 'emerald'],
                    'out_for_delivery' => [$isAr ? 'بالطريق' : 'In Transit', 'amber'],
                    default => [$isAr ? 'بانتظار SMS Code' : 'Awaiting SMS Code', 'orange'],
                };

                return [
                    'key' => $mapKey,
                    'title' => "{$modeLabel} — {$govName}",
                    'badge' => $badge,
                    'tone' => $tone,
                ];
            })
            ->values()
            ->all();

        if (count($liveFeed) < 3) {
            $liveFeed = [
                [
                    'key' => 'gaza',
                    'title' => $isAr ? 'سلة الكرامة العائلية — محافظة غزة (الرمال)' : 'Al-Karama Family Basket — Gaza (Al-Rimal)',
                    'badge' => $isAr ? 'بالطريق' : 'In Transit',
                    'tone' => 'amber',
                ],
                [
                    'key' => 'middle',
                    'title' => $isAr ? 'إهداء خفي (Blind Pool) — دير البلح والوسطى' : 'Discreet Blind Pool — Deir al-Balah',
                    'badge' => $isAr ? 'بانتظار SMS Code' : 'Awaiting SMS Code',
                    'tone' => 'orange',
                ],
                [
                    'key' => 'khan',
                    'title' => $isAr ? 'كيس طحين (25 كجم) — محافظة خانيونس' : 'White Flour Sack (25 kg) — Khan Yunis',
                    'badge' => $isAr ? 'تم التسليم ✓' : 'Delivered ✓',
                    'tone' => 'emerald',
                ],
            ];
        }

        return view('livewire.home-page', [
            'items' => $items,
            'modalItem' => $modalItem,
            'liveFeed' => $liveFeed,
            'globalShowCounter' => $globalShowCounter,
            'currency' => 'ILS',
            'currencyService' => $currencyService,
            'bagQuantities' => $giftBag->raw(),
            'totalGiftedCount' => (int) Item::query()->sum('orders_count'),
        ]);
    }
}
