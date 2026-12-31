<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Governorate;
use App\Models\Item;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\View\View;

class CustomerDashboardController extends Controller
{
    public function index(Request $request): RedirectResponse
    {
        if ($request->query('tab') === 'beneficiaries') {
            return redirect()->route('customer.beneficiaries');
        }

        return redirect()->route('customer.orders', $request->except('tab'));
    }

    public function orders(Request $request): View
    {
        return $this->renderSection($request, 'orders');
    }

    public function beneficiaries(Request $request): View
    {
        return $this->renderSection($request, 'beneficiaries');
    }

    protected function renderSection(Request $request, string $activeTab): View
    {
        $user = $request->user();

        // Orders linked strictly by authenticated donor_id (prevents unverified email takeover)
        $allOrders = Order::query()
            ->with(['governorate', 'city', 'pickupPoint', 'items', 'packaging', 'beneficiary'])
            ->where('donor_id', $user->id)
            ->latest()
            ->get();

        // Group recipients from this customer's purchases (Privacy-safe for Blind Pool!)
        $allBeneficiaries = $allOrders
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

        $nisRate = max(0.01, (float) app(\App\Services\CurrencyService::class)->getRate('ILS')->rate_from_usd);

        $kpis = [
            'total_orders' => $allOrders->count(),
            'delivered' => $allOrders->whereIn('delivery_status', ['delivered_otp', 'delivered_exception'])->count(),
            'in_progress' => $allOrders->whereIn('delivery_status', ['pending', 'assigned', 'out_for_delivery'])->count(),
            'beneficiaries_count' => $allBeneficiaries->count(),
            'wallet_balance_nis' => $user->walletBalanceNis($nisRate),
        ];

        // Filters & Search
        $search = trim((string) $request->query('q', ''));
        $filterStatus = (string) $request->query('status', 'all');
        $filterGovernorate = $request->query('governorate') ? (int) $request->query('governorate') : null;
        $sortBy = (string) $request->query('sort', 'newest');
        $perPage = 10;

        // Filter & Paginate Orders
        $filteredOrders = $allOrders;
        if ($filterStatus !== 'all' && $filterStatus !== '') {
            $filteredOrders = $filteredOrders->filter(function (Order $order) use ($filterStatus) {
                return match ($filterStatus) {
                    'delivered' => in_array($order->delivery_status, ['delivered_otp', 'delivered_exception'], true),
                    'in_progress' => in_array($order->delivery_status, ['pending', 'assigned', 'out_for_delivery'], true),
                    default => $order->delivery_status === $filterStatus,
                };
            });
        }
        if ($filterGovernorate) {
            $filteredOrders = $filteredOrders->where('governorate_id', $filterGovernorate);
        }
        if ($search !== '') {
            $needle = mb_strtolower($search);
            $filteredOrders = $filteredOrders->filter(function (Order $order) use ($needle) {
                if (str_contains(mb_strtolower((string) $order->order_number), $needle)) {
                    return true;
                }
                if (str_contains(mb_strtolower($order->donorSafeRecipientLabel()), $needle)) {
                    return true;
                }
                foreach ($order->items as $it) {
                    if (str_contains(mb_strtolower((string) $it->item_name_ar_snapshot . ' ' . (string) $it->item_name_en_snapshot), $needle)) {
                        return true;
                    }
                }
                return false;
            });
        }

        $filteredOrders = match ($sortBy) {
            'oldest' => $filteredOrders->sortBy('created_at')->values(),
            'amount_desc' => $filteredOrders->sortByDesc('total_charged')->values(),
            'amount_asc' => $filteredOrders->sortBy('total_charged')->values(),
            default => $filteredOrders->sortByDesc('created_at')->values(),
        };

        $ordersPage = max(1, (int) $request->query('page', 1));
        $orders = new LengthAwarePaginator(
            $filteredOrders->forPage($ordersPage, $perPage)->values(),
            $filteredOrders->count(),
            $perPage,
            $ordersPage,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        // Filter & Paginate Beneficiaries
        $filteredBeneficiaries = $allBeneficiaries;
        if ($filterGovernorate) {
            $filteredBeneficiaries = $filteredBeneficiaries->where('governorate_id', $filterGovernorate);
        }
        if ($search !== '') {
            $needle = mb_strtolower($search);
            $filteredBeneficiaries = $filteredBeneficiaries->filter(function (array $b) use ($needle) {
                return str_contains(mb_strtolower((string) $b['label']), $needle)
                    || str_contains(mb_strtolower((string) ($b['phone'] ?? '')), $needle)
                    || str_contains(mb_strtolower((string) $b['last_item']), $needle);
            });
        }
        $filteredBeneficiaries = $filteredBeneficiaries->values();
        $benPage = max(1, (int) $request->query('bpage', 1));
        $beneficiaries = new LengthAwarePaginator(
            $filteredBeneficiaries->forPage($benPage, $perPage)->values(),
            $filteredBeneficiaries->count(),
            $perPage,
            $benPage,
            ['path' => $request->url(), 'pageName' => 'bpage', 'query' => $request->query()]
        );

        $governorates = Governorate::query()->where('is_active', true)->orderBy('sort_order')->get();

        return view('customer.dashboard', compact(
            'activeTab',
            'orders',
            'beneficiaries',
            'kpis',
            'governorates',
            'search',
            'filterStatus',
            'filterGovernorate',
            'sortBy'
        ));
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

        if ($order->organization_batch_id !== null) {
            return redirect()
                ->route('customer.orders.show', $order)
                ->with('error', app()->getLocale() === 'ar'
                    ? 'لا يمكن إلغاء طلب تابع لحملة مؤسسة.'
                    : 'Organization campaign orders cannot be cancelled.');
        }

        $didCancel = \Illuminate\Support\Facades\DB::transaction(function () use ($order) {
            $locked = Order::query()->with('items')->whereKey($order->id)->lockForUpdate()->first();
            if (!$locked || $locked->delivery_status !== 'pending') {
                return false;
            }

            $locked->delivery_status = 'cancelled';

            if ($locked->orders_counted_at !== null) {
                foreach ($locked->items as $ordItem) {
                    if ($ordItem->item_id) {
                        Item::query()
                            ->whereKey($ordItem->item_id)
                            ->where('orders_count', '>=', $ordItem->quantity)
                            ->decrement('orders_count', $ordItem->quantity);
                    }
                }
                $locked->orders_counted_at = null;
            }

            $locked->save();
            return true;
        });

        if (!$didCancel) {
            return redirect()
                ->route('customer.orders.show', $order)
                ->with('error', app()->getLocale() === 'ar'
                    ? 'لا يمكن إلغاء الطلب بعد انتقاله إلى المرحلة الثانية (تم التجهيز) أو ما بعدها.'
                    : 'This order can no longer be cancelled because it has already entered Stage 2 (Preparation/Dispatch).');
        }

        $order->refresh();
        $refundedUsd = $order->refundToDonorWalletIfEligible();
        $nisRate = max(0.01, (float) app(\App\Services\CurrencyService::class)->getRate('ILS')->rate_from_usd);
        $refundedNis = round($refundedUsd * $nisRate, 2);

        ActivityLog::record(
            'orders',
            'order.cancelled_by_customer',
            "إلغاء الطلب رقم {$order->order_number} من قِبل الزبون ({$request->user()->name})" . ($refundedNis > 0 ? " وإعادة مبلغ ₪{$refundedNis} إلى رصيده" : ''),
            "Order #{$order->order_number} cancelled by customer ({$request->user()->name})",
            $order
        );

        $msg = $refundedNis > 0
            ? (app()->getLocale() === 'ar'
                ? "تم إلغاء الطلب (#{$order->order_number}) بنجاح، وتمت إعادة مبلغ ₪" . number_format($refundedNis, 2) . ' إلى رصيد حسابك ويمكنك الشراء به مجدداً.'
                : "Order #{$order->order_number} cancelled and ₪" . number_format($refundedNis, 2) . ' has been credited back to your balance.')
            : (app()->getLocale() === 'ar'
                ? "تم إلغاء الطلب (#{$order->order_number}) بنجاح."
                : "Order #{$order->order_number} has been cancelled successfully.");

        return redirect()
            ->route('customer.orders.show', $order)
            ->with('status', $msg);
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
