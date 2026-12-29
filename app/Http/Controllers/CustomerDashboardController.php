<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Item;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CustomerDashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $activeTab = in_array($request->query('tab'), ['orders', 'beneficiaries'], true)
            ? $request->query('tab')
            : 'orders';

        // Orders linked strictly by authenticated donor_id (prevents unverified email takeover)
        $orders = Order::query()
            ->with(['governorate', 'city', 'pickupPoint', 'items', 'packaging', 'beneficiary'])
            ->where('donor_id', $user->id)
            ->latest()
            ->get();

        // Group recipients from this customer's purchases (Privacy-safe for Blind Pool!)
        $beneficiaries = $orders
            ->groupBy(function (Order $order) {
                if ($order->isBlindPool()) {
                    return 'pool:' . ($order->beneficiary_pool_id ?? $order->id);
                }
                return 'phone:' . ($order->recipient_phone_encrypted ?? $order->id);
            })
            ->map(function ($group) {
                /** @var Order $latest */
                $latest = $group->first();
                return [
                    'label' => $latest->donorSafeRecipientLabel(),
                    'is_blind_pool' => $latest->isBlindPool(),
                    'phone' => $latest->isBlindPool() ? null : $latest->recipient_phone_encrypted,
                    'address' => $latest->isBlindPool() ? null : $latest->recipient_address_encrypted,
                    'governorate' => $latest->governorate?->localized('name') ?? '—',
                    'governorate_id' => $latest->governorate_id,
                    'gifts_count' => $group->count(),
                    'last_item' => $latest->items->first()?->localizedSnapshotName() ?? '—',
                    'last_date' => $latest->delivered_at ?? $latest->created_at,
                    'delivery_status' => $latest->delivery_status,
                ];
            })
            ->values();

        $kpis = [
            'total_orders' => $orders->count(),
            'delivered' => $orders->whereIn('delivery_status', ['delivered_otp', 'delivered_exception'])->count(),
            'in_progress' => $orders->whereIn('delivery_status', ['pending', 'assigned', 'out_for_delivery'])->count(),
            'beneficiaries_count' => $beneficiaries->count(),
        ];

        return view('customer.dashboard', compact('activeTab', 'orders', 'beneficiaries', 'kpis'));
    }

    public function showOrder(Request $request, Order $order): View
    {
        $this->authorizeCustomerOrder($request, $order);

        $order->load(['governorate', 'city', 'pickupPoint', 'items', 'packaging', 'beneficiary']);
        $canCancel = $order->delivery_status === 'pending';

        return view('customer.order-show', compact('order', 'canCancel'));
    }

    public function cancelOrder(Request $request, Order $order): RedirectResponse
    {
        $this->authorizeCustomerOrder($request, $order);

        if ($order->delivery_status !== 'pending') {
            return redirect()
                ->route('customer.orders.show', $order)
                ->with('error', app()->getLocale() === 'ar'
                    ? 'لا يمكن إلغاء الطلب بعد انتقاله إلى المرحلة الثانية (تم التجهيز) أو ما بعدها.'
                    : 'This order can no longer be cancelled because it has already entered Stage 2 (Preparation/Dispatch).');
        }

        $order->update([
            'delivery_status' => 'cancelled',
        ]);

        if ($order->orders_counted_at !== null) {
            foreach ($order->items as $ordItem) {
                if ($ordItem->item_id) {
                    Item::query()
                        ->whereKey($ordItem->item_id)
                        ->where('orders_count', '>=', $ordItem->quantity)
                        ->decrement('orders_count', $ordItem->quantity);
                }
            }
            $order->update(['orders_counted_at' => null]);
        }

        ActivityLog::record(
            'orders',
            'order.cancelled_by_customer',
            "إلغاء الطلب رقم {$order->order_number} من قِبل الزبون ({$request->user()->name})",
            "Order #{$order->order_number} cancelled by customer ({$request->user()->name})",
            $order
        );

        return redirect()
            ->route('customer.orders.show', $order)
            ->with('status', app()->getLocale() === 'ar'
                ? "تم إلغاء الطلب (#{$order->order_number}) بنجاح."
                : "Order #{$order->order_number} has been cancelled successfully.");
    }

    protected function authorizeCustomerOrder(Request $request, Order $order): void
    {
        $user = $request->user();
        if ($user->isAdmin()) {
            return;
        }

        $ownsById = $order->donor_id !== null && (int) $order->donor_id === (int) $user->id;

        if (!$ownsById) {
            abort(403, app()->getLocale() === 'ar' ? 'لا تملك صلاحية عرض هذا الطلب.' : 'You are not authorized to view this order.');
        }
    }
}
