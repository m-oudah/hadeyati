<?php

namespace App\Services;

use App\Models\CartItem;
use App\Models\Item;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;

/**
 * Unified Gift Bag / Shopping Cart Service:
 * - For logged-in users: backed directly by `cart_items` (status = 'unpaid') so
 *   the Navbar Gift Icon and /my-cart Shopping Cart are 100% unified.
 * - For guests: backed by session (`hadeyati_gift_bag`) and merged into `cart_items` upon login/register.
 */
class GiftBagService
{
    public const SESSION_KEY = 'hadeyati_gift_bag';
    public const CHECKOUT_STATE_KEY = 'hadeyati_gift_bag_checkout_state';

    protected function useDatabaseCart(): bool
    {
        return auth()->check() && Schema::hasTable('cart_items');
    }

    /**
     * @return array<int, int> [item_id => qty]
     */
    public function raw(): array
    {
        if ($this->useDatabaseCart()) {
            $rows = CartItem::query()
                ->where('user_id', auth()->id())
                ->where('status', CartItem::STATUS_UNPAID)
                ->get(['item_id', 'quantity']);

            $map = [];
            foreach ($rows as $row) {
                $id = (int) $row->item_id;
                $qty = max(1, (int) $row->quantity);
                $map[$id] = min(50, ($map[$id] ?? 0) + $qty);
            }

            return $map;
        }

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
    protected function saveSession(array $bag): void
    {
        session([self::SESSION_KEY => $bag]);
    }

    public function add(int $itemId, int $qty = 1): void
    {
        $item = Item::query()->whereKey($itemId)->where('is_active', true)->first();
        if (!$item) {
            return;
        }

        $addQty = max(1, $qty);

        if ($this->useDatabaseCart()) {
            $existing = CartItem::query()
                ->where('user_id', auth()->id())
                ->where('item_id', $item->id)
                ->where('status', CartItem::STATUS_UNPAID)
                ->latest('updated_at')
                ->first();

            $unitUsd = round((float) $item->effectivePriceUsd(null), 2);

            if ($existing) {
                $newQty = min(50, max(1, (int) $existing->quantity) + $addQty);
                $effectiveUnit = ((float) $existing->unit_price_usd) > 0 ? (float) $existing->unit_price_usd : $unitUsd;
                $existing->update([
                    'quantity' => $newQty,
                    'unit_price_usd' => $effectiveUnit,
                    'subtotal_usd' => round($effectiveUnit * $newQty, 2),
                ]);
            } else {
                $payload = [
                    'user_id' => auth()->id(),
                    'item_id' => $item->id,
                    'quantity' => min(50, $addQty),
                    'unit_price_usd' => $unitUsd,
                    'subtotal_usd' => round($unitUsd * min(50, $addQty), 2),
                    'status' => CartItem::STATUS_UNPAID,
                    'customer_email' => auth()->user()?->email,
                ];
                if (Schema::hasColumn('cart_items', 'current_step')) {
                    $payload['current_step'] = 1;
                }
                CartItem::query()->create($payload);
            }

            return;
        }

        $bag = $this->raw();
        $bag[$itemId] = min(50, ($bag[$itemId] ?? 0) + $addQty);
        $this->saveSession($bag);
    }

    public function increment(int $itemId): void
    {
        if ($this->useDatabaseCart()) {
            $existing = CartItem::query()
                ->where('user_id', auth()->id())
                ->where('item_id', $itemId)
                ->where('status', CartItem::STATUS_UNPAID)
                ->latest('updated_at')
                ->first();

            if ($existing) {
                $newQty = min(50, max(1, (int) $existing->quantity) + 1);
                $unitUsd = (float) $existing->unit_price_usd;
                $existing->update([
                    'quantity' => $newQty,
                    'subtotal_usd' => round($unitUsd * $newQty, 2),
                ]);
            }

            return;
        }

        $bag = $this->raw();
        if (!isset($bag[$itemId])) {
            return;
        }
        $bag[$itemId] = min(50, $bag[$itemId] + 1);
        $this->saveSession($bag);
    }

    public function decrement(int $itemId): void
    {
        if ($this->useDatabaseCart()) {
            $existing = CartItem::query()
                ->where('user_id', auth()->id())
                ->where('item_id', $itemId)
                ->where('status', CartItem::STATUS_UNPAID)
                ->latest('updated_at')
                ->first();

            if (!$existing) {
                return;
            }

            if ((int) $existing->quantity <= 1) {
                $existing->update(['status' => CartItem::STATUS_REMOVED]);
            } else {
                $newQty = (int) $existing->quantity - 1;
                $unitUsd = (float) $existing->unit_price_usd;
                $existing->update([
                    'quantity' => $newQty,
                    'subtotal_usd' => round($unitUsd * $newQty, 2),
                ]);
            }

            return;
        }

        $bag = $this->raw();
        if (!isset($bag[$itemId])) {
            return;
        }
        if ($bag[$itemId] <= 1) {
            unset($bag[$itemId]);
        } else {
            $bag[$itemId]--;
        }
        $this->saveSession($bag);
    }

    public function remove(int $itemId): void
    {
        if ($this->useDatabaseCart()) {
            CartItem::query()
                ->where('user_id', auth()->id())
                ->where('item_id', $itemId)
                ->where('status', CartItem::STATUS_UNPAID)
                ->update(['status' => CartItem::STATUS_REMOVED]);
            return;
        }

        $bag = $this->raw();
        unset($bag[$itemId]);
        $this->saveSession($bag);
    }

    public function clear(): void
    {
        if ($this->useDatabaseCart()) {
            CartItem::query()
                ->where('user_id', auth()->id())
                ->where('status', CartItem::STATUS_UNPAID)
                ->update(['status' => CartItem::STATUS_REMOVED]);
        }

        session()->forget([self::SESSION_KEY, self::CHECKOUT_STATE_KEY]);
    }

    public function markAllPaid(int $orderId): void
    {
        if ($this->useDatabaseCart()) {
            CartItem::query()
                ->where('user_id', auth()->id())
                ->where('status', CartItem::STATUS_UNPAID)
                ->update([
                    'status' => CartItem::STATUS_PAID,
                    'order_id' => $orderId,
                ]);
        }

        session()->forget([self::SESSION_KEY, self::CHECKOUT_STATE_KEY]);
    }

    /**
     * Synchronize the unified Gift Bag (DB cart_items for logged-in users, session for guests)
     * whenever the user edits, increments, decrements, adds, or removes items on /gift?from_bag=1.
     *
     * @param array<int, array<string, mixed>> $components
     */
    public function syncFromCustomComponents(array $components): void
    {
        $desiredMap = [];
        foreach ($components as $comp) {
            $rawId = (string) ($comp['id'] ?? '');
            if (preg_match('/^(?:bag|addon|base)-(\d+)$/', $rawId, $m)) {
                $itemId = (int) $m[1];
                $qty = max(1, (int) ($comp['qty'] ?? 1));
                if ($itemId > 0) {
                    $desiredMap[$itemId] = min(50, ($desiredMap[$itemId] ?? 0) + $qty);
                }
            }
        }

        if ($this->useDatabaseCart()) {
            $existingRows = CartItem::query()
                ->where('user_id', auth()->id())
                ->where('status', CartItem::STATUS_UNPAID)
                ->latest('updated_at')
                ->get();

            $byItemId = [];
            foreach ($existingRows as $row) {
                if (!isset($byItemId[$row->item_id])) {
                    $byItemId[$row->item_id] = $row;
                } else {
                    // Deduplicate any extra rows for the same item
                    $row->update(['status' => CartItem::STATUS_REMOVED]);
                }
            }

            // Mark removed items as STATUS_REMOVED
            foreach ($byItemId as $itemId => $row) {
                if (!isset($desiredMap[$itemId])) {
                    $row->update(['status' => CartItem::STATUS_REMOVED]);
                }
            }

            // Update existing items or create newly added items
            foreach ($desiredMap as $itemId => $qty) {
                if (isset($byItemId[$itemId])) {
                    $row = $byItemId[$itemId];
                    $unitUsd = ((float) $row->unit_price_usd) > 0
                        ? round((float) $row->unit_price_usd, 2)
                        : round((float) (Item::query()->find($itemId)?->effectivePriceUsd(null) ?? 0), 2);
                    $row->update([
                        'quantity' => $qty,
                        'unit_price_usd' => $unitUsd,
                        'subtotal_usd' => round($unitUsd * $qty, 2),
                    ]);
                } else {
                    $item = Item::query()->whereKey($itemId)->where('is_active', true)->first();
                    if ($item) {
                        $unitUsd = round((float) $item->effectivePriceUsd(null), 2);
                        $payload = [
                            'user_id' => auth()->id(),
                            'item_id' => $item->id,
                            'quantity' => $qty,
                            'unit_price_usd' => $unitUsd,
                            'subtotal_usd' => round($unitUsd * $qty, 2),
                            'status' => CartItem::STATUS_UNPAID,
                            'customer_email' => auth()->user()?->email,
                        ];
                        if (Schema::hasColumn('cart_items', 'current_step')) {
                            $payload['current_step'] = 1;
                        }
                        CartItem::query()->create($payload);
                    }
                }
            }

            return;
        }

        $this->saveSession($desiredMap);
    }

    /**
     * Save checkout wizard step & form state for /gift?from_bag=1 so returning users resume seamlessly.
     */
    public function saveCheckoutProgress(int $step, int $quantity, array $state): void
    {
        $payload = [
            'current_step' => max(1, min(5, $step)),
            'quantity' => max(1, min(50, $quantity)),
            'state' => $state,
            'updated_at' => now()->timestamp,
        ];

        session([self::CHECKOUT_STATE_KEY => $payload]);

        if ($this->useDatabaseCart()) {
            $update = [];
            if (Schema::hasColumn('cart_items', 'current_step')) {
                $update['current_step'] = $payload['current_step'];
            }
            if (Schema::hasColumn('cart_items', 'checkout_state_json')) {
                $update['checkout_state_json'] = array_merge($state, ['bagQuantity' => $payload['quantity']]);
            }
            if (!empty($update)) {
                // Must update via Eloquent model instances (not Builder::update) so array casts encode to JSON
                $rows = CartItem::query()
                    ->where('user_id', auth()->id())
                    ->where('status', CartItem::STATUS_UNPAID)
                    ->get();

                foreach ($rows as $row) {
                    $row->update($update);
                }
            }
        }
    }

    /**
     * Retrieve saved checkout progress for /gift?from_bag=1 (from session or DB cart_items).
     *
     * @return array{current_step: int, quantity: int, state: array<string, mixed>}|null
     */
    public function getCheckoutProgress(): ?array
    {
        $fromSession = session(self::CHECKOUT_STATE_KEY);
        if (is_array($fromSession) && !empty($fromSession['state'])) {
            return [
                'current_step' => (int) ($fromSession['current_step'] ?? 1),
                'quantity' => max(1, (int) ($fromSession['quantity'] ?? 1)),
                'state' => is_array($fromSession['state']) ? $fromSession['state'] : [],
            ];
        }

        if ($this->useDatabaseCart() && Schema::hasColumn('cart_items', 'checkout_state_json')) {
            $row = CartItem::query()
                ->where('user_id', auth()->id())
                ->where('status', CartItem::STATUS_UNPAID)
                ->whereNotNull('checkout_state_json')
                ->latest('updated_at')
                ->first();

            if ($row && is_array($row->checkout_state_json) && !empty($row->checkout_state_json)) {
                return [
                    'current_step' => (int) ($row->current_step ?? 1),
                    'quantity' => max(1, (int) ($row->checkout_state_json['bagQuantity'] ?? 1)),
                    'state' => $row->checkout_state_json,
                ];
            }
        }

        return null;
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
        if ($this->useDatabaseCart()) {
            $cartRows = CartItem::query()
                ->with(['item.category'])
                ->where('user_id', auth()->id())
                ->where('status', CartItem::STATUS_UNPAID)
                ->latest('updated_at')
                ->get();

            $grouped = [];
            foreach ($cartRows as $row) {
                $item = $row->item;
                if (!$item || !$item->is_active) {
                    continue;
                }
                $qty = max(1, (int) $row->quantity);
                $unitUsd = ((float) $row->unit_price_usd) > 0
                    ? round((float) $row->unit_price_usd, 2)
                    : round((float) $item->effectivePriceUsd(null), 2);

                if (isset($grouped[$item->id])) {
                    $grouped[$item->id]['qty'] += $qty;
                    $grouped[$item->id]['line_total_usd'] = round($grouped[$item->id]['unit_price_usd'] * $grouped[$item->id]['qty'], 2);
                } else {
                    $grouped[$item->id] = [
                        'item' => $item,
                        'qty' => $qty,
                        'unit_price_usd' => $unitUsd,
                        'line_total_usd' => round($unitUsd * $qty, 2),
                    ];
                }
            }

            return collect(array_values($grouped));
        }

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
            $this->saveSession($bag);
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
