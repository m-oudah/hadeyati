<?php

namespace App\Services;

use App\Models\Item;
use Illuminate\Support\Collection;

class GiftBagService
{
    public const SESSION_KEY = 'hadeyati_gift_bag';

    /**
     * @return array<int, int> [item_id => qty]
     */
    public function raw(): array
    {
        $bag = session(self::SESSION_KEY, []);
        if (!is_array($bag)) {
            return [];
        }

        $clean = [];
        foreach ($bag as $id => $qty) {
            $intId = (int) $id;
            $intQty = (int) $qty;
            if ($intId > 0 && $intQty > 0) {
                $clean[$intId] = min(50, $intQty);
            }
        }

        return $clean;
    }

    /**
     * @param array<int, int> $bag
     */
    protected function save(array $bag): void
    {
        session([self::SESSION_KEY => $bag]);
    }

    public function add(int $itemId, int $qty = 1): void
    {
        $item = Item::query()->whereKey($itemId)->where('is_active', true)->first();
        if (!$item) {
            return;
        }

        $bag = $this->raw();
        $bag[$itemId] = min(50, ($bag[$itemId] ?? 0) + max(1, $qty));
        $this->save($bag);
    }

    public function increment(int $itemId): void
    {
        $bag = $this->raw();
        if (!isset($bag[$itemId])) {
            return;
        }
        $bag[$itemId] = min(50, $bag[$itemId] + 1);
        $this->save($bag);
    }

    public function decrement(int $itemId): void
    {
        $bag = $this->raw();
        if (!isset($bag[$itemId])) {
            return;
        }
        if ($bag[$itemId] <= 1) {
            unset($bag[$itemId]);
        } else {
            $bag[$itemId]--;
        }
        $this->save($bag);
    }

    public function remove(int $itemId): void
    {
        $bag = $this->raw();
        unset($bag[$itemId]);
        $this->save($bag);
    }

    public function clear(): void
    {
        session()->forget(self::SESSION_KEY);
    }

    public function totalCount(): int
    {
        return array_sum($this->raw());
    }

    public function quantityFor(int $itemId): int
    {
        return $this->raw()[$itemId] ?? 0;
    }

    /**
     * @return Collection<int, array{item: Item, qty: int, unit_price_usd: float, line_total_usd: float}>
     */
    public function entries(): Collection
    {
        $bag = $this->raw();
        if (empty($bag)) {
            return collect();
        }

        $items = Item::query()
            ->with('category')
            ->whereIn('id', array_keys($bag))
            ->where('is_active', true)
            ->get()
            ->keyBy('id');

        $entries = collect();
        $pruned = false;

        foreach ($bag as $itemId => $qty) {
            $item = $items->get($itemId);
            if (!$item) {
                unset($bag[$itemId]);
                $pruned = true;
                continue;
            }

            $unitUsd = round((float) $item->effectivePriceUsd(null), 2);
            $entries->push([
                'item' => $item,
                'qty' => $qty,
                'unit_price_usd' => $unitUsd,
                'line_total_usd' => round($unitUsd * $qty, 2),
            ]);
        }

        if ($pruned) {
            $this->save($bag);
        }

        return $entries;
    }

    public function totalUsd(): float
    {
        return round((float) $this->entries()->sum('line_total_usd'), 2);
    }

    /**
     * Convert bag entries into GiftCheckout's $customComponents structure.
     *
     * @return array<int, array{id: string, label_ar: string, label_en: string, unit_label_ar: string, unit_label_en: string, qty: int, unit_price_usd: float}>
     */
    public function toCustomComponents(): array
    {
        return $this->entries()->map(function (array $entry) {
            /** @var Item $item */
            $item = $entry['item'];
            $isBasket = in_array($item->type, ['basket', 'custom_basket'], true);
            return [
                'id' => 'bag-' . $item->id,
                'label_ar' => $item->name_ar,
                'label_en' => $item->name_en,
                'unit_label_ar' => $item->unit_size_ar ?: ($isBasket ? 'سلة جاهزة' : 'وحدة'),
                'unit_label_en' => $item->unit_size_en ?: ($isBasket ? 'Ready Basket' : 'Unit'),
                'qty' => $entry['qty'],
                'unit_price_usd' => $entry['unit_price_usd'],
            ];
        })->values()->all();
    }
}
