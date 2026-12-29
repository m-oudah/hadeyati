<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Services\CurrencyService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(Request $request, CurrencyService $currencyService): View
    {
        $unpaidItems = collect();
        $paidItems = collect();

        if (Schema::hasTable('cart_items')) {
            $all = CartItem::query()
                ->with(['item', 'order'])
                ->where('user_id', $request->user()->id)
                ->whereIn('status', [CartItem::STATUS_UNPAID, CartItem::STATUS_PAID])
                ->latest('updated_at')
                ->get();

            $unpaidItems = $all->where('status', CartItem::STATUS_UNPAID)->values();
            $paidItems = $all->where('status', CartItem::STATUS_PAID)->take(10)->values();
        }

        $nisRate = max(0.01, (float) $currencyService->getRate('ILS')->rate_from_usd);

        return view('customer.cart', [
            'unpaidItems' => $unpaidItems,
            'paidItems' => $paidItems,
            'nisRate' => $nisRate,
        ]);
    }

    public function destroy(Request $request, CartItem $cartItem): RedirectResponse
    {
        abort_unless((int) $cartItem->user_id === (int) $request->user()->id, 403);

        if ($cartItem->status === CartItem::STATUS_UNPAID) {
            $cartItem->update(['status' => CartItem::STATUS_REMOVED]);
        }

        return redirect()->route('cart.index')->with(
            'status',
            app()->getLocale() === 'ar'
                ? 'تمت إزالة الصنف من سلة الشراء.'
                : 'Item removed from your shopping cart.'
        );
    }
}
