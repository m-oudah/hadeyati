<?php

namespace App\Livewire;

use App\Services\CurrencyService;
use App\Services\GiftBagService;
use Livewire\Attributes\On;
use Livewire\Component;

class NavbarGiftBag extends Component
{
    public bool $open = false;

    #[On('gift-bag-updated')]
    public function refreshBag(): void
    {
        // Re-render triggered automatically
    }

    public function toggleOpen(): void
    {
        $this->open = !$this->open;
    }

    public function close(): void
    {
        $this->open = false;
    }

    public function increment(int $itemId, GiftBagService $giftBag): void
    {
        $giftBag->increment($itemId);
        $this->dispatch('gift-bag-updated');
    }

    public function decrement(int $itemId, GiftBagService $giftBag): void
    {
        $giftBag->decrement($itemId);
        $this->dispatch('gift-bag-updated');
    }

    public function remove(int $itemId, GiftBagService $giftBag): void
    {
        $giftBag->remove($itemId);
        $this->dispatch('gift-bag-updated');
    }

    public function clearBag(GiftBagService $giftBag): void
    {
        $giftBag->clear();
        $this->dispatch('gift-bag-updated');
    }

    public function render(GiftBagService $giftBag, CurrencyService $currencyService)
    {
        $entries = $giftBag->entries();
        $totalCount = $giftBag->totalCount();
        $totalUsd = $giftBag->totalUsd();

        return view('livewire.navbar-gift-bag', [
            'entries' => $entries,
            'totalCount' => $totalCount,
            'totalUsd' => $totalUsd,
            'currencyService' => $currencyService,
        ]);
    }
}
