@extends('layouts.dashboard')

@section('content')
@php
    $isAr = app()->getLocale() === 'ar';
    $totalNis = round((float) $batch->total_amount_usd * $nisRate, 2);
@endphp
<div class="space-y-6">
    <!-- Top Breadcrumb & Actions -->
    <nav aria-label="Breadcrumb" class="bg-white rounded-2xl border border-sanad-border px-5 py-3.5 flex flex-wrap items-center justify-between gap-3 shadow-sm">
        <ol class="flex items-center gap-2 text-xs sm:text-sm font-bold">
            <li>
                <a href="{{ route('organization.dashboard', ['tab' => 'batches']) }}" class="text-slate-500 hover:text-sanad-primary transition">
                    {{ $isAr ? 'إدارة الحملات' : 'Manage Campaigns' }}
                </a>
            </li>
            <li class="text-slate-300">/</li>
            <li class="text-sanad-primary font-black">{{ $batch->title }}</li>
        </ol>

        <div class="flex flex-wrap items-center gap-2">
            @if($batch->payment_status !== 'paid' && $batch->total_recipients > 0)
                <form method="POST" action="{{ route('organization.batches.pay', $batch) }}" class="inline">
                    @csrf
                    <button class="px-4 py-2 rounded-xl bg-sanad-emerald text-white text-xs font-extrabold hover:bg-sanad-emeraldDark transition shadow-sm">
                        ✓ {{ $isAr ? 'اعتماد الدفع وإصدار OTP' : 'Pay & Issue OTPs' }}
                    </button>
                </form>
            @endif
            <a href="{{ route('organization.batches.export', $batch) }}"
               class="px-4 py-2 rounded-xl bg-sanad-primary text-white text-xs font-extrabold hover:bg-sanad-primaryDark transition shadow-sm">
                ⬇ {{ $isAr ? 'تصدير تقرير الإغلاق CSV' : 'Export Closure CSV' }}
            </a>
            <a href="{{ route('organization.dashboard', ['tab' => 'batches']) }}"
               class="px-4 py-2 rounded-xl border border-sanad-border bg-sanad-surface text-xs font-extrabold text-sanad-slate hover:border-sanad-primary transition">
                {{ $isAr ? '← العودة لإدارة الحملات' : '← Back to Campaigns' }}
            </a>
        </div>
    </nav>

    <!-- Campaign Header Banner -->
    <div class="bg-white rounded-3xl border border-sanad-border overflow-hidden shadow-sm">
        <div class="px-6 py-5 bg-gradient-to-l from-sanad-primaryDark to-sanad-primary text-white flex flex-wrap items-center justify-between gap-4">
            <div class="space-y-1.5">
                <div class="flex flex-wrap items-center gap-2.5">
                    <h1 class="text-xl sm:text-2xl font-black">{{ $batch->title }}</h1>
                    <span class="px-3 py-0.5 rounded-full text-xs font-extrabold {{ $batch->payment_status === 'paid' ? 'bg-sanad-emerald text-white' : 'bg-sanad-gold text-white' }}">
                        {{ $batch->payment_status === 'paid' ? ($isAr ? 'مدفوعة ومعتمدة' : 'Paid') : ($isAr ? 'بانتظار اعتماد الدفع' : 'Pending Payment') }}
                    </span>
                </div>
                <div class="text-xs text-white/80 flex flex-wrap items-center gap-x-4 gap-y-1">
                    <span>{{ $isAr ? 'رمز الحملة:' : 'Code:' }} <strong class="ltr-num">{{ $batch->batch_code }}</strong></span>
                    <span>{{ $isAr ? 'تاريخ الإنشاء:' : 'Created:' }} <strong class="ltr-num">{{ $batch->created_at?->format('Y-m-d H:i') }}</strong></span>
                    <span>{{ $isAr ? 'نسبة الإنجاز:' : 'Progress:' }} <strong class="ltr-num">{{ $batch->completionPercentage() }}%</strong></span>
                </div>
            </div>

            <div class="text-end bg-white/10 border border-white/15 rounded-2xl px-5 py-3">
                <div class="text-[11px] font-bold text-white/75">{{ $isAr ? 'إجمالي قيمة الحملة' : 'Campaign Total' }}</div>
                <div class="text-2xl font-black ltr-num">₪{{ number_format($totalNis, 2) }}</div>
            </div>
        </div>

        <!-- Compact KPI Strip -->
        <div class="p-5 grid grid-cols-2 lg:grid-cols-4 gap-3 bg-sanad-surface/60 border-b border-sanad-border">
            <div class="bg-white rounded-2xl border border-sanad-border px-4 py-3">
                <div class="text-[11px] font-bold text-slate-500">{{ $isAr ? 'إجمالي المستفيدين' : 'Total Beneficiaries' }}</div>
                <div class="text-xl font-black text-sanad-primary mt-0.5 ltr-num">{{ $batch->total_recipients }}</div>
            </div>
            <div class="bg-white rounded-2xl border border-sanad-border px-4 py-3">
                <div class="text-[11px] font-bold text-slate-500">{{ $isAr ? 'تم التسليم' : 'Delivered' }}</div>
                <div class="text-xl font-black text-sanad-emerald mt-0.5 ltr-num">{{ $deliveredCount }}</div>
            </div>
            <div class="bg-white rounded-2xl border border-sanad-border px-4 py-3">
                <div class="text-[11px] font-bold text-slate-500">{{ $isAr ? 'قيد التسليم' : 'Pending Delivery' }}</div>
                <div class="text-xl font-black text-sanad-gold mt-0.5 ltr-num">{{ $pendingCount }}</div>
            </div>
            <div class="bg-white rounded-2xl border border-sanad-border px-4 py-3">
                <div class="text-[11px] font-bold text-slate-500">{{ $isAr ? 'محافظات التوزيع' : 'Governorates' }}</div>
                <div class="text-xl font-black text-sanad-primary mt-0.5 ltr-num">{{ $govNames->count() }}</div>
            </div>
        </div>

        <!-- Distributed Items, Governorates & Field Distributors -->
        <div class="p-5 grid grid-cols-1 md:grid-cols-3 gap-4 text-xs">
            <div class="rounded-2xl border border-sanad-border bg-sanad-surface/50 p-4 space-y-2">
                <div class="font-black text-sanad-primary">🎁 {{ $isAr ? 'الأصناف / السلال الموزعة' : 'Distributed Items / Baskets' }}</div>
                <div class="flex flex-wrap gap-1.5">
                    @forelse($itemNames as $iName)
                        <span class="px-2.5 py-1 rounded-full bg-sanad-primaryLight text-sanad-primary font-extrabold">{{ $iName }}</span>
                    @empty
                        <span class="text-slate-400">—</span>
                    @endforelse
                </div>
            </div>

            <div class="rounded-2xl border border-sanad-border bg-sanad-surface/50 p-4 space-y-2">
                <div class="font-black text-sanad-primary">📍 {{ $isAr ? 'محافظات التوزيع' : 'Distribution Governorates' }}</div>
                <div class="flex flex-wrap gap-1.5">
                    @forelse($govNames as $gName)
                        <span class="px-2.5 py-1 rounded-lg bg-white border border-sanad-border text-slate-700 font-bold">{{ $gName }}</span>
                    @empty
                        <span class="text-slate-400">—</span>
                    @endforelse
                </div>
            </div>

            <div class="rounded-2xl border border-sanad-border bg-sanad-surface/50 p-4 space-y-2">
                <div class="font-black text-sanad-primary">🏪 {{ $isAr ? 'الموزعون الميدانيون المعتمدون' : 'Assigned Field Distributors' }}</div>
                <div class="flex flex-wrap gap-1.5">
                    @forelse($distributorNames as $dName)
                        <span class="px-2.5 py-1 rounded-lg bg-sanad-emeraldLight text-sanad-emerald font-extrabold">{{ $dName }}</span>
                    @empty
                        <span class="text-slate-400">{{ $isAr ? 'غير مسند بعد' : 'Not assigned yet' }}</span>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- Campaign Beneficiaries & Orders Table -->
    <div class="bg-white rounded-2xl border border-sanad-border overflow-hidden shadow-sm">
        <div class="px-6 py-4 border-b border-sanad-border flex flex-wrap items-center justify-between gap-2">
            <span class="font-black text-sanad-primary text-sm">
                👨‍👩‍👧‍👦 {{ $isAr ? 'كشف المستفيدين والطلبات ضمن هذه الحملة' : 'Beneficiaries & Orders in This Campaign' }}
                <span class="text-xs text-slate-400 font-bold ltr-num">({{ $batch->orders->count() }})</span>
            </span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-xs sm:text-sm">
                <thead class="bg-sanad-surface text-xs text-slate-500">
                    <tr>
                        <th class="px-4 py-3 text-start">{{ $isAr ? 'رقم الطلب' : 'Order #' }}</th>
                        <th class="px-4 py-3 text-start">{{ $isAr ? 'المستفيد / الأسرة' : 'Beneficiary' }}</th>
                        <th class="px-4 py-3 text-start">{{ $isAr ? 'رقم الجوال' : 'Phone' }}</th>
                        <th class="px-4 py-3 text-start">{{ $isAr ? 'المحافظة' : 'Governorate' }}</th>
                        <th class="px-4 py-3 text-start">{{ $isAr ? 'الموزع الميداني' : 'Distributor' }}</th>
                        <th class="px-4 py-3 text-center">{{ $isAr ? 'التاريخ' : 'Date' }}</th>
                        <th class="px-4 py-3 text-center">{{ $isAr ? 'حالة التسليم' : 'Delivery Status' }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-sanad-border">
                    @forelse($batch->orders as $ord)
                        @php
                            $st = match($ord->delivery_status) {
                                'delivered_otp' => ['bg-sanad-emeraldLight text-sanad-emerald', $isAr ? '✓ تم التسليم (OTP)' : '✓ Delivered (OTP)'],
                                'delivered_exception' => ['bg-sanad-emeraldLight text-sanad-emerald', $isAr ? '✓ تم التسليم (استثنائي)' : '✓ Delivered (Exc.)'],
                                'assigned', 'out_for_delivery' => ['bg-sanad-goldLight text-sanad-goldDark', $isAr ? '📦 لدى الموزع' : '📦 With Distributor'],
                                'cancelled' => ['bg-red-50 text-red-600', $isAr ? 'ملغي' : 'Cancelled'],
                                default => ['bg-sanad-primaryLight text-sanad-primary', $isAr ? 'قيد التجهيز' : 'Pending'],
                            };
                        @endphp
                        <tr class="hover:bg-sanad-surface/50 transition">
                            <td class="px-4 py-3 font-extrabold text-sanad-primary">
                                <span class="ltr-num">{{ $ord->order_number }}</span>
                            </td>
                            <td class="px-4 py-3 font-bold text-slate-800">
                                {{ $ord->donorSafeRecipientLabel() }}
                            </td>
                            <td class="px-4 py-3 text-xs font-bold text-slate-600">
                                <span class="ltr-num">{{ $ord->isBlindPool() ? ($isAr ? 'محمي الخصوصية' : 'Protected') : ($ord->recipient_phone_encrypted ?? '—') }}</span>
                            </td>
                            <td class="px-4 py-3">{{ $ord->governorate?->localized('name') ?? '—' }}</td>
                            <td class="px-4 py-3 text-xs font-bold text-sanad-primary">{{ $ord->distributor?->name ?? '—' }}</td>
                            <td class="px-4 py-3 text-center text-xs text-slate-500">
                                <span class="ltr-num">{{ ($ord->delivered_at ?? $ord->created_at)?->format('Y-m-d H:i') }}</span>
                            </td>
                            <td class="px-4 py-3 text-center">
                                <span class="px-2.5 py-1 rounded-full text-xs font-extrabold {{ $st[0] }}">
                                    {{ $st[1] }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-10 text-center text-slate-400 text-xs">
                                {{ $isAr ? 'لا توجد طلبات مسجلة داخل هذه الحملة.' : 'No orders recorded in this campaign.' }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
