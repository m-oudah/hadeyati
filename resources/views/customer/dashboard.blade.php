@extends('layouts.dashboard')

@section('content')
@php $isAr = app()->getLocale() === 'ar'; @endphp
<div class="space-y-6">
    <!-- Customer KPIs (Including Available Wallet Balance Card) -->
    <div class="grid grid-cols-2 lg:grid-cols-5 gap-4">
        <div class="bg-gradient-to-br from-sanad-primary to-sanad-emerald text-white rounded-2xl border border-sanad-primary p-5 shadow-sm col-span-2 lg:col-span-1">
            <div class="text-xs font-bold text-white/85 flex items-center gap-1.5">
                <span>💰</span>
                <span>{{ $isAr ? 'الرصيد المتاح' : 'Available Balance' }}</span>
            </div>
            <div class="text-3xl font-black text-white mt-1 ltr-num">₪{{ number_format((float) ($kpis['wallet_balance_nis'] ?? 0), 2) }}</div>
            <div class="text-[11px] font-semibold text-white/80 mt-1">
                {{ ($kpis['wallet_balance_nis'] ?? 0) > 0
                    ? ($isAr ? 'متاح للشراء به مجدداً' : 'Ready to use at checkout')
                    : ($isAr ? 'رصيد الطلبات الملغاة يعود هنا' : 'Cancelled order refunds appear here') }}
            </div>
        </div>
        <div class="bg-white rounded-2xl border border-sanad-border p-5">
            <div class="text-xs font-bold text-slate-500">{{ $isAr ? 'إجمالي مشترياتي' : 'Total Purchases' }}</div>
            <div class="text-3xl font-black text-sanad-primary mt-1 ltr-num">{{ $kpis['total_orders'] }}</div>
        </div>
        <div class="bg-white rounded-2xl border border-sanad-border p-5">
            <div class="text-xs font-bold text-slate-500">{{ $isAr ? 'تم تسليمها بنجاح' : 'Delivered' }}</div>
            <div class="text-3xl font-black text-sanad-emerald mt-1 ltr-num">{{ $kpis['delivered'] }}</div>
        </div>
        <div class="bg-white rounded-2xl border border-sanad-border p-5">
            <div class="text-xs font-bold text-slate-500">{{ $isAr ? 'قيد التجهيز / التوصيل' : 'In Progress' }}</div>
            <div class="text-3xl font-black text-sanad-gold mt-1 ltr-num">{{ $kpis['in_progress'] }}</div>
        </div>
        <div class="bg-white rounded-2xl border border-sanad-border p-5">
            <div class="text-xs font-bold text-slate-500">{{ $isAr ? 'المستفيدون من إهداءاتي' : 'Recipients Gifted' }}</div>
            <div class="text-3xl font-black text-sanad-primary mt-1 ltr-num">{{ $kpis['beneficiaries_count'] }}</div>
        </div>
    </div>

    {{-- ==================== TAB 1: MY PURCHASES & LIVE TRACKING ==================== --}}
    @if($activeTab === 'orders')
        <!-- Search & Filter Bar -->
        <form method="GET" action="{{ route('customer.orders') }}" class="bg-white rounded-2xl border border-sanad-border p-4 shadow-sm">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 items-end">
                <div class="lg:col-span-4">
                    <label class="block text-[11px] font-bold text-slate-500 mb-1">{{ $isAr ? 'بحث برقم الطلب، السلة، أو المستفيد' : 'Search Order #, Item, or Recipient' }}</label>
                    <input type="text" name="q" value="{{ $search }}"
                           placeholder="🔍 {{ $isAr ? 'ابحث برقم الطلب أو اسم الصنف أو المستفيد...' : 'Search order #, basket, recipient...' }}"
                           class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3.5 py-2 text-xs font-semibold focus:border-sanad-primary focus:outline-none">
                </div>
                <div class="lg:col-span-2">
                    <label class="block text-[11px] font-bold text-slate-500 mb-1">{{ $isAr ? 'حالة التوصيل' : 'Delivery Status' }}</label>
                    <select name="status" class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3 py-2 text-xs font-bold focus:border-sanad-primary focus:outline-none">
                        <option value="all" @selected($filterStatus === 'all')>{{ $isAr ? 'جميع الحالات' : 'All Statuses' }}</option>
                        <option value="pending" @selected($filterStatus === 'pending')>{{ $isAr ? 'قيد المراجعة والتجهيز' : 'Pending' }}</option>
                        <option value="assigned" @selected($filterStatus === 'assigned')>{{ $isAr ? 'تم التجهيز' : 'Prepared' }}</option>
                        <option value="out_for_delivery" @selected($filterStatus === 'out_for_delivery')>{{ $isAr ? 'بالطريق للتسليم' : 'Out for Delivery' }}</option>
                        <option value="delivered" @selected($filterStatus === 'delivered')>{{ $isAr ? 'تم التسليم' : 'Delivered' }}</option>
                        <option value="cancelled" @selected($filterStatus === 'cancelled')>{{ $isAr ? 'ملغى' : 'Cancelled' }}</option>
                    </select>
                </div>
                <div class="lg:col-span-2">
                    <label class="block text-[11px] font-bold text-slate-500 mb-1">{{ $isAr ? 'المحافظة' : 'Governorate' }}</label>
                    <select name="governorate" class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3 py-2 text-xs font-bold focus:border-sanad-primary focus:outline-none">
                        <option value="">{{ $isAr ? 'كل المحافظات' : 'All Governorates' }}</option>
                        @foreach($governorates as $gov)
                            <option value="{{ $gov->id }}" @selected($filterGovernorate === $gov->id)>{{ $gov->localized('name') }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="lg:col-span-2">
                    <label class="block text-[11px] font-bold text-slate-500 mb-1">{{ $isAr ? 'الترتيب' : 'Sort By' }}</label>
                    <select name="sort" class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3 py-2 text-xs font-bold focus:border-sanad-primary focus:outline-none">
                        <option value="newest" @selected($sortBy === 'newest')>{{ $isAr ? 'الأحدث أولاً' : 'Newest First' }}</option>
                        <option value="oldest" @selected($sortBy === 'oldest')>{{ $isAr ? 'الأقدم أولاً' : 'Oldest First' }}</option>
                        <option value="amount_desc" @selected($sortBy === 'amount_desc')>{{ $isAr ? 'الأعلى قيمة' : 'Highest Amount' }}</option>
                        <option value="amount_asc" @selected($sortBy === 'amount_asc')>{{ $isAr ? 'الأقل قيمة' : 'Lowest Amount' }}</option>
                    </select>
                </div>
                <div class="lg:col-span-2 flex items-center gap-2">
                    <button type="submit"
                            class="flex-1 py-2 rounded-xl bg-sanad-primary text-white text-xs font-extrabold hover:bg-sanad-primaryDark transition shadow-sm">
                        {{ $isAr ? 'تصفية' : 'Filter' }}
                    </button>
                    @if($search !== '' || $filterStatus !== 'all' || $filterGovernorate || $sortBy !== 'newest')
                        <a href="{{ route('customer.orders') }}"
                           class="px-3 py-2 rounded-xl border border-sanad-border bg-sanad-surface text-xs font-bold text-slate-600 hover:border-sanad-primary hover:text-sanad-primary transition"
                           title="{{ $isAr ? 'إعادة ضبط' : 'Reset' }}">
                            ↺
                        </a>
                    @endif
                </div>
            </div>
        </form>

        <div class="bg-white rounded-2xl border border-sanad-border overflow-hidden shadow-sm">
            <div class="px-6 py-4 border-b border-sanad-border flex flex-wrap items-center justify-between gap-2">
                <span class="font-extrabold text-sanad-primary text-sm">
                    {{ $isAr ? 'سجل مشترياتي وتتبع حالة التوصيل' : 'Purchase History & Live Delivery Status' }}
                </span>
                <span class="text-xs font-bold text-slate-400 ltr-num">({{ $orders->total() }})</span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-xs sm:text-sm">
                    <thead class="bg-sanad-surface text-xs text-slate-500">
                        <tr>
                            <th class="px-4 py-3 text-start">{{ $isAr ? 'رقم الطلب' : 'Order #' }}</th>
                            <th class="px-4 py-3 text-start">{{ $isAr ? 'تاريخ الطلب' : 'Order Date' }}</th>
                            <th class="px-4 py-3 text-start">{{ $isAr ? 'السلة / الأصناف' : 'Basket / Items' }}</th>
                            <th class="px-4 py-3 text-start">{{ $isAr ? 'المستفيد والمحافظة' : 'Recipient & Gov' }}</th>
                            <th class="px-4 py-3 text-center">{{ $isAr ? 'المبلغ المدفوع' : 'Paid' }}</th>
                            <th class="px-4 py-3 text-center">{{ $isAr ? 'حالة التوصيل' : 'Delivery Status' }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-sanad-border">
                        @forelse($orders as $order)
                            @php
                                $statusMap = match($order->delivery_status) {
                                    'delivered_otp', 'delivered_exception' => ['bg-sanad-emeraldLight text-sanad-emerald', $isAr ? '✓ تم التسليم' : '✓ Delivered'],
                                    'out_for_delivery' => ['bg-sanad-goldLight text-sanad-goldDark', $isAr ? '● بالطريق للتسليم' : '● Out for Delivery'],
                                    'assigned' => ['bg-sky-50 text-sky-700', $isAr ? '● تم التجهيز' : '● Prepared'],
                                    'cancelled' => ['bg-red-50 text-red-600', $isAr ? '✕ ملغى' : '✕ Cancelled'],
                                    default => ['bg-slate-100 text-slate-600', $isAr ? 'قيد المراجعة والتجهيز' : 'Pending Preparation'],
                                };
                                $detailsUrl = route('customer.orders.show', $order);
                            @endphp
                            <tr class="hover:bg-sanad-surface/50 transition">
                                <td class="px-4 py-3">
                                    <a href="{{ $detailsUrl }}"
                                       title="{{ $isAr ? 'عرض تفاصيل الطلب ووصل الفاتورة' : 'View order details & invoice' }}"
                                       class="inline-flex items-center gap-1.5 font-extrabold text-sanad-primary hover:text-sanad-gold hover:underline ltr-num">
                                        <span>#{{ $order->order_number }}</span>
                                    </a>
                                </td>
                                <td class="px-4 py-3 text-xs font-semibold text-slate-500 ltr-num whitespace-nowrap">
                                    {{ $order->created_at?->format('Y-m-d H:i') }}
                                </td>
                                <td class="px-4 py-3 font-bold text-sanad-slate">
                                    @foreach($order->items as $it)
                                        <div>{{ $it->localizedSnapshotName() }} (×<span class="ltr-num">{{ $it->quantity }}</span>)</div>
                                    @endforeach
                                </td>
                                <td class="px-4 py-3">
                                    <div class="font-bold text-sanad-primary">{{ $order->donorSafeRecipientLabel() }}</div>
                                    <div class="text-[11px] text-slate-500">{{ $order->governorate?->localized('name') }}</div>
                                </td>
                                <td class="px-4 py-3 text-center font-black ltr-num">
                                    {{ number_format((float) $order->total_charged, 2) }} {{ $order->currency }}
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <a href="{{ $detailsUrl }}" class="inline-block px-2.5 py-1 rounded-full text-xs font-extrabold hover:opacity-85 transition {{ $statusMap[0] }}">
                                        {{ $statusMap[1] }}
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-10 text-center text-slate-400 text-xs space-y-2">
                                    <div>{{ $search !== '' || $filterStatus !== 'all' || $filterGovernorate ? ($isAr ? 'لا توجد طلبات مطابقة لخيارات البحث والفلترة.' : 'No orders match your search or filters.') : ($isAr ? 'لم تقم بأي عملية إهداء بعد.' : 'You have no purchases yet.') }}</div>
                                    @if($search === '' && $filterStatus === 'all' && !$filterGovernorate)
                                        <a href="{{ route('gifts.index') }}" class="inline-block px-4 py-2 rounded-xl bg-sanad-gold text-white font-extrabold">
                                            🎁 {{ $isAr ? 'ابدأ أول إهداء الآن' : 'Send Your First Gift' }}
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($orders->hasPages())
                <div class="px-6 py-4 border-t border-sanad-border bg-sanad-surface/50">
                    {{ $orders->links('vendor.pagination.hadeyati') }}
                </div>
            @endif
        </div>

    {{-- ==================== TAB 2: BENEFICIARIES FROM MY PURCHASES ==================== --}}
    @else
        <div class="bg-white rounded-2xl border border-sanad-border overflow-hidden shadow-sm">
            <div class="px-6 py-4 border-b border-sanad-border">
                <h2 class="font-extrabold text-sanad-primary text-sm">
                    {{ $isAr ? 'سجل المستفيدين من مشترياتي' : 'Recipients Gifted Through My Purchases' }}
                </h2>
                <p class="text-xs text-slate-500 mt-0.5">
                    {{ $isAr ? 'يعرض بيانات المستفيدين المحددين الذين أهديتهم سابقاً، مع حفظ خصوصية أسر الصدقة الخفية (Blind Pool).' : 'Lists specific recipients you gifted previously, while protecting Blind Pool family privacy.' }}
                </p>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-xs sm:text-sm">
                    <thead class="bg-sanad-surface text-xs text-slate-500">
                        <tr>
                            <th class="px-4 py-3 text-start">{{ $isAr ? 'المستفيد' : 'Recipient' }}</th>
                            <th class="px-4 py-3 text-start">{{ $isAr ? 'الجوال' : 'Phone' }}</th>
                            <th class="px-4 py-3 text-start">{{ $isAr ? 'المحافظة' : 'Governorate' }}</th>
                            <th class="px-4 py-3 text-center">{{ $isAr ? 'عدد الهدايا' : 'Gifts Sent' }}</th>
                            <th class="px-4 py-3 text-start">{{ $isAr ? 'آخر هدية وتاريخها' : 'Last Gift & Date' }}</th>
                            <th class="px-4 py-3 text-end">{{ $isAr ? 'إعادة الإهداء' : 'Repeat Gift' }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-sanad-border">
                        @forelse($beneficiaries as $ben)
                            <tr>
                                <td class="px-4 py-3 font-extrabold text-sanad-primary">{{ $ben['label'] }}</td>
                                <td class="px-4 py-3 text-xs font-bold text-slate-600 ltr-num">
                                    {{ $ben['phone'] ?? ($isAr ? 'محمي الخصوصية' : 'Privacy Protected') }}
                                </td>
                                <td class="px-4 py-3">{{ $ben['governorate'] }}</td>
                                <td class="px-4 py-3 text-center">
                                    <span class="px-2.5 py-0.5 rounded-full bg-sanad-primaryLight text-sanad-primary font-black text-xs ltr-num">
                                        {{ $ben['gifts_count'] }}
                                    </span>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="font-bold text-sanad-slate">{{ $ben['last_item'] }}</div>
                                    <div class="text-[11px] text-slate-400 ltr-num">{{ $ben['last_date']?->format('Y-m-d') }}</div>
                                </td>
                                <td class="px-4 py-3 text-end">
                                    <a href="{{ route('gift.checkout', ['governorate' => $ben['governorate_id'], 'mode' => $ben['is_blind_pool'] ? 'blind_pool' : 'specific_recipient']) }}"
                                       class="inline-block px-3.5 py-1.5 rounded-xl bg-sanad-gold text-white text-xs font-extrabold hover:bg-sanad-goldDark transition">
                                        🎁 {{ $isAr ? 'أهدِ مجدداً' : 'Gift Again' }}
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-8 text-center text-slate-400 text-xs">
                                    {{ $isAr ? 'لا يوجد مستفيدون مسجلون من مشترياتك بعد.' : 'No recipients recorded yet.' }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($beneficiaries->hasPages())
                <div class="px-6 py-4 border-t border-sanad-border bg-sanad-surface/50">
                    {{ $beneficiaries->links('vendor.pagination.hadeyati') }}
                </div>
            @endif
        </div>
    @endif
</div>
@endsection
