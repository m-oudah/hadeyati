@extends('layouts.dashboard')

@section('content')
@php
    $isAr = app()->getLocale() === 'ar';
    $isPaid = $batch->payment_status === 'paid';
    $totalNis = round((float) $batch->total_amount_usd * $nisRate, 2);
    $totalAssigned = $batch->orders->count();
    $pct = $totalAssigned > 0 ? (int) round(($deliveredCount / $totalAssigned) * 100) : 0;
@endphp

<div class="space-y-6">
    <!-- Top Bar / Breadcrumb & Actions -->
    <div class="bg-white rounded-2xl border border-sanad-border px-5 py-3.5 flex flex-wrap items-center justify-between gap-3 shadow-sm">
        <div class="flex items-center gap-2 text-xs sm:text-sm font-bold">
            <a href="{{ route('organization.batches') }}" class="text-slate-500 hover:text-sanad-primary transition">
                {{ $isAr ? 'إدارة الحملات' : 'Manage Campaigns' }}
            </a>
            <span class="text-slate-300">/</span>
            <span class="text-sanad-primary font-black">{{ $batch->title }}</span>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('organization.batches.export', $batch) }}"
               class="px-4 py-2 rounded-xl bg-sanad-primary text-white text-xs font-extrabold hover:bg-sanad-primaryDark transition shadow-sm">
                ⬇ {{ $isAr ? 'تصدير تقرير الإغلاق CSV' : 'Export Closure CSV' }}
            </a>
            <a href="{{ route('organization.batches') }}"
               class="px-4 py-2 rounded-xl border border-sanad-border bg-sanad-surface text-xs font-extrabold text-sanad-slate hover:border-sanad-primary transition">
                {{ $isAr ? '← العودة للحملات' : '← Back to Campaigns' }}
            </a>
        </div>
    </div>

    <!-- Campaign Header & Shared Basket / Items Card (Matching Distributor Campaign Show Style) -->
    <div class="bg-white rounded-3xl border border-sanad-border p-6 shadow-sm space-y-5">
        <div class="flex flex-wrap items-start justify-between gap-4 border-b border-sanad-border pb-4">
            <div class="space-y-2.5 flex-1 min-w-0">
                <div class="flex flex-wrap items-center gap-2">
                    <h1 class="text-xl sm:text-2xl font-black text-sanad-primary">{{ $batch->title }}</h1>
                    @if($pendingCount === 0 && $totalAssigned > 0)
                        <span class="px-3 py-1 rounded-full bg-sanad-emerald text-white text-xs font-extrabold">
                            ✓ {{ $isAr ? 'مكتملة التسليم' : 'Completed' }}
                        </span>
                    @elseif(!$isPaid)
                        <span class="px-3 py-1 rounded-full bg-sanad-goldLight border border-sanad-gold/40 text-sanad-goldDark text-xs font-extrabold">
                            ⏳ {{ $isAr ? 'بانتظار اعتماد الدفع من إدارة المنصة' : 'Awaiting Admin Payment Approval' }}
                        </span>
                    @else
                        <span class="px-3 py-1 rounded-full bg-sanad-gold text-white text-xs font-extrabold">
                            📦 {{ $isAr ? 'قيد التسليم' : 'In Progress' }}
                        </span>
                    @endif
                </div>

                <div class="text-xs text-slate-500 font-bold flex flex-wrap items-center gap-x-4 gap-y-1.5">
                    <span class="ltr-num">🔖 {{ $batch->batch_code }}</span>
                    <span class="ltr-num">🕒 {{ $batch->created_at?->format('Y-m-d H:i') }}</span>
                    @if($govNames->isNotEmpty())
                        <span>📍 {{ $isAr ? 'المحافظات:' : 'Governorates:' }} <strong class="text-sanad-primary">{{ $govNames->implode('، ') }}</strong></span>
                    @endif
                    @if($distributorNames->isNotEmpty())
                        <span>🏪 {{ $isAr ? 'الموزع المعتمد:' : 'Distributor:' }} <strong class="text-sanad-emerald">{{ $distributorNames->implode('، ') }}</strong></span>
                    @endif
                </div>

                @if($campaignItems->isNotEmpty())
                    <div class="pt-2">
                        <div class="text-[11px] font-extrabold text-slate-500 mb-1.5">
                            🎁 {{ $isAr ? 'السلة / الأصناف المخصصة لجميع مستفيدي هذه الحملة:' : 'Basket / Items allocated to all beneficiaries in this campaign:' }}
                        </div>
                        <div class="flex flex-wrap items-center gap-2">
                            @foreach($campaignItems as $ci)
                                <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-xl bg-sanad-primaryLight/70 border border-sanad-primary/20">
                                    @if(!empty($ci['photo']))
                                        <img src="{{ $ci['photo'] }}" alt="{{ $ci['name'] }}" class="w-7 h-7 rounded-lg object-cover border border-white shadow-sm shrink-0">
                                    @endif
                                    <span class="text-xs font-extrabold text-sanad-primary">{{ $ci['name'] }}</span>
                                    @if(($ci['quantity'] ?? 1) > 1)
                                        <span class="px-1.5 py-0.5 rounded-md bg-white text-sanad-primary text-[10px] font-black ltr-num">×{{ $ci['quantity'] }}</span>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            <!-- Campaign Total Value Box -->
            <div class="text-end bg-sanad-surface border border-sanad-border rounded-2xl px-5 py-3 shrink-0">
                <div class="text-[11px] font-bold text-slate-500">{{ $isAr ? 'إجمالي قيمة الحملة' : 'Campaign Total' }}</div>
                <div class="text-2xl font-black text-sanad-primary ltr-num mt-0.5">₪{{ number_format($totalNis, 2) }}</div>
                <div class="text-[11px] font-extrabold mt-0.5 {{ $isPaid ? 'text-sanad-emerald' : 'text-sanad-goldDark' }}">
                    {{ $isPaid ? ($isAr ? '✓ مدفوعة ومعتمدة' : '✓ Paid') : ($isAr ? '⏳ بانتظار الدفع' : '⏳ Pending Payment') }}
                </div>
            </div>
        </div>

        <!-- Progress KPIs -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="rounded-2xl bg-sanad-surface border border-sanad-border p-4">
                <div class="text-xs font-bold text-slate-500">{{ $isAr ? 'إجمالي المستفيدين' : 'Total Beneficiaries' }}</div>
                <div class="text-2xl font-black text-sanad-primary mt-1 ltr-num">{{ $batch->total_recipients }}</div>
            </div>
            <div class="rounded-2xl bg-sanad-surface border border-sanad-border p-4">
                <div class="text-xs font-bold text-slate-500">{{ $isAr ? 'تم تسليمها' : 'Delivered' }}</div>
                <div class="text-2xl font-black text-sanad-emerald mt-1 ltr-num">{{ $deliveredCount }}</div>
            </div>
            <div class="rounded-2xl bg-sanad-surface border border-sanad-border p-4">
                <div class="text-xs font-bold text-slate-500">{{ $isAr ? 'متبقي للتسليم' : 'Remaining' }}</div>
                <div class="text-2xl font-black text-sanad-gold mt-1 ltr-num">{{ $pendingCount }}</div>
            </div>
            <div class="rounded-2xl bg-sanad-surface border border-sanad-border p-4">
                <div class="text-xs font-bold text-slate-500">{{ $isAr ? 'نسبة الإنجاز' : 'Completion' }}</div>
                <div class="text-2xl font-black text-sanad-primary mt-1 ltr-num">{{ $pct }}%</div>
            </div>
        </div>
    </div>

    <!-- Campaign Beneficiaries & Delivery Status Table -->
    <div x-data="{
            q: '',
            statusFilter: 'all',
            matches(haystack, isDelivered) {
                const qv = this.q.trim().toLowerCase();
                if (qv !== '' && !haystack.includes(qv)) return false;
                if (this.statusFilter === 'delivered' && !isDelivered) return false;
                if (this.statusFilter === 'pending' && isDelivered) return false;
                return true;
            }
        }"
        class="bg-white rounded-3xl border border-sanad-border overflow-hidden shadow-sm">
        <div class="px-6 py-4 border-b border-sanad-border flex flex-wrap items-center justify-between gap-3">
            <h2 class="font-black text-sanad-primary text-sm sm:text-base">
                👨‍👩‍👧‍👦 {{ $isAr ? 'كشف المستفيدين وحالة التسليم ضمن هذه الحملة' : 'Campaign Beneficiaries & Delivery Status' }}
                <span class="text-xs text-slate-400 font-bold ltr-num">({{ $batch->orders->count() }})</span>
            </h2>

            <div class="flex flex-wrap items-center gap-2">
                <input type="text" x-model="q"
                       placeholder="{{ $isAr ? '🔍 ابحث باسم المستفيد، رقم الطلب أو الجوال...' : '🔍 Search recipient, order # or phone...' }}"
                       class="w-full sm:w-64 h-10 rounded-xl border border-sanad-border bg-sanad-surface px-3.5 text-xs font-semibold focus:border-sanad-primary focus:outline-none">
                <select x-model="statusFilter"
                        class="h-10 rounded-xl border border-sanad-border bg-sanad-surface px-3 text-xs font-bold text-sanad-primary focus:border-sanad-primary focus:outline-none">
                    <option value="all">{{ $isAr ? 'جميع الحالات' : 'All Statuses' }}</option>
                    <option value="pending">{{ $isAr ? 'بانتظار التسليم' : 'Pending Delivery' }}</option>
                    <option value="delivered">{{ $isAr ? 'تم التسليم' : 'Delivered' }}</option>
                </select>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-xs sm:text-sm">
                <thead class="bg-sanad-surface text-xs text-slate-500 border-b border-sanad-border">
                    <tr>
                        <th class="px-4 py-3.5 text-start">{{ $isAr ? 'رقم الطلب' : 'Order #' }}</th>
                        <th class="px-4 py-3.5 text-start">{{ $isAr ? 'المستفيد / الأسرة' : 'Beneficiary' }}</th>
                        <th class="px-4 py-3.5 text-start">{{ $isAr ? 'رقم الجوال' : 'Phone' }}</th>
                        <th class="px-4 py-3.5 text-start">{{ $isAr ? 'المحافظة والموزع' : 'Governorate & Distributor' }}</th>
                        <th class="px-4 py-3.5 text-center">{{ $isAr ? 'حالة التسليم' : 'Delivery Status' }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-sanad-border">
                    @forelse($batch->orders as $ord)
                        @php
                            $ordDelivered = in_array($ord->delivery_status, ['delivered_otp', 'delivered_exception'], true);
                            $ordCancelled = $ord->delivery_status === 'cancelled';
                            $recipientName = $ord->recipient_name_encrypted ?: ($ord->beneficiary?->full_name_encrypted ?: '—');
                            $recipientPhone = $ord->recipient_phone_encrypted ?: ($ord->beneficiary?->phone_encrypted ?: '—');
                            $rowClass = $ordDelivered
                                ? 'bg-emerald-50/75 hover:bg-emerald-50 border-s-4 border-s-sanad-emerald'
                                : ($ordCancelled ? 'bg-red-50/60 border-s-4 border-s-red-500' : 'bg-orange-50/80 hover:bg-orange-50 border-s-4 border-s-sanad-gold');
                            $haystack = mb_strtolower(implode(' ', array_filter([
                                (string) $ord->order_number,
                                (string) $recipientName,
                                (string) $recipientPhone,
                                (string) ($ord->governorate?->name_ar ?? ''),
                                (string) ($ord->governorate?->name_en ?? ''),
                                (string) ($ord->distributor?->name ?? ''),
                            ])));
                        @endphp
                        <tr x-show="matches({{ \Illuminate\Support\Js::from($haystack) }}, {{ $ordDelivered ? 'true' : 'false' }})"
                            class="transition {{ $rowClass }}">
                            <td class="px-4 py-4 align-top">
                                <div class="font-black text-sanad-primary ltr-num">#{{ $ord->order_number }}</div>
                                <div class="text-[11px] text-slate-500 mt-0.5 ltr-num">{{ $ord->created_at?->format('Y-m-d H:i') }}</div>
                            </td>

                            <td class="px-4 py-4 align-top font-extrabold text-sanad-primary">
                                {{ $recipientName }}
                            </td>

                            <td class="px-4 py-4 align-top">
                                <span class="font-black text-sanad-primary ltr-num text-sm">
                                    {{ $recipientPhone }}
                                </span>
                            </td>

                            <td class="px-4 py-4 align-top text-xs">
                                <div class="font-bold text-slate-700">{{ $ord->governorate?->localized('name') ?? '—' }}</div>
                                <div class="text-[11px] text-slate-500 mt-0.5">🏪 {{ $ord->distributor?->name ?? '—' }}</div>
                            </td>

                            <td class="px-4 py-4 align-top text-center">
                                @if($ordDelivered)
                                    <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-sanad-emerald text-white text-xs font-extrabold shadow-xs">
                                        <span>✓</span>
                                        <span>{{ $isAr ? 'تم التسليم بنجاح' : 'Delivered' }}</span>
                                    </div>
                                    @if($ord->delivered_at)
                                        <div class="text-[11px] text-emerald-800 font-bold mt-1.5 ltr-num">
                                            🕒 {{ $ord->delivered_at->format('Y-m-d H:i') }}
                                        </div>
                                    @endif
                                @elseif($ordCancelled)
                                    <span class="px-3 py-1 rounded-full bg-red-600 text-white text-xs font-extrabold">
                                        ✕ {{ $isAr ? 'ملغي' : 'Cancelled' }}
                                    </span>
                                @elseif(!$isPaid)
                                    <span class="px-3 py-1 rounded-full bg-slate-200 text-slate-600 text-xs font-extrabold">
                                        ⏳ {{ $isAr ? 'بانتظار اعتماد الدفع' : 'Pending Payment' }}
                                    </span>
                                @else
                                    <span class="px-3 py-1 rounded-full bg-sanad-gold text-white text-xs font-extrabold">
                                        📦 {{ $isAr ? 'بانتظار التسليم لدى الموزع' : 'Pending Handover' }}
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-12 text-center text-slate-400 text-xs font-semibold">
                                {{ $isAr ? 'لا توجد طلبات مستفيدين مرتبطة بهذه الحملة.' : 'No beneficiary orders in this campaign.' }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
