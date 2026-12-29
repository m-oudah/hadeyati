@extends('layouts.dashboard')

@section('content')
@php $isAr = app()->getLocale() === 'ar'; @endphp
<div class="space-y-6">
    <!-- Compact Organization KPIs -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3.5">
        <div class="bg-white rounded-2xl border border-sanad-border p-4 shadow-sm">
            <div class="text-xs font-bold text-slate-500">{{ $isAr ? 'إجمالي الحملات' : 'Total Campaigns' }}</div>
            <div class="text-2xl font-black text-sanad-primary mt-1 ltr-num">{{ $kpis['batches'] }}</div>
        </div>
        <div class="bg-white rounded-2xl border border-sanad-border p-4 shadow-sm">
            <div class="text-xs font-bold text-slate-500">{{ $isAr ? 'إجمالي المستفيدين بالحملات' : 'Campaign Recipients' }}</div>
            <div class="text-2xl font-black text-sanad-slate mt-1 ltr-num">{{ $kpis['recipients'] }}</div>
        </div>
        <div class="bg-white rounded-2xl border border-sanad-border p-4 shadow-sm">
            <div class="text-xs font-bold text-slate-500">{{ $isAr ? 'الطرود المُسلّمة' : 'Delivered Parcels' }}</div>
            <div class="text-2xl font-black text-sanad-emerald mt-1 ltr-num">{{ $kpis['delivered_total'] }}</div>
        </div>
        <div class="bg-white rounded-2xl border border-sanad-border p-4 shadow-sm">
            <div class="text-xs font-bold text-slate-500">{{ $isAr ? 'المستفيدون والمرشحون' : 'All Beneficiaries' }}</div>
            <div class="text-2xl font-black text-sanad-gold mt-1 ltr-num">{{ $kpis['beneficiaries_total'] }}</div>
        </div>
    </div>

    {{-- ==================== VIEW 1: MANAGE CAMPAIGNS ("إدارة الحملات") ==================== --}}
    @if($activeTab === 'batches')
        <div class="bg-white rounded-2xl border border-sanad-border overflow-hidden shadow-sm">
            <div class="px-6 py-4 border-b border-sanad-border flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h1 class="font-black text-sanad-primary text-sm sm:text-base">
                        ▤ {{ $isAr ? 'إدارة الحملات — سجل حملات التوزيع' : 'Manage Campaigns — Distribution Registry' }}
                    </h1>
                    <p class="text-xs text-slate-500 mt-0.5">
                        {{ $isAr ? 'عرض كافة الحملات السابقة التي نفذتها المؤسسة مع إمكانية إنشاء حملة جديدة.' : 'All previous organization campaigns with quick campaign creation.' }}
                    </p>
                </div>
                <a href="{{ route('organization.campaigns.create') }}"
                   class="px-5 py-2.5 rounded-xl bg-sanad-gold text-white text-xs font-extrabold hover:bg-sanad-goldDark transition shadow-sm">
                    + {{ $isAr ? 'إنشاء حملة جديدة' : 'Create New Campaign' }}
                </a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-xs sm:text-sm">
                    <thead class="bg-sanad-surface text-xs text-slate-500">
                        <tr>
                            <th class="px-4 py-3 text-start">{{ $isAr ? 'عنوان الحملة' : 'Campaign Title' }}</th>
                            <th class="px-4 py-3 text-start">{{ $isAr ? 'الصنف الموزع' : 'Distributed Item(s)' }}</th>
                            <th class="px-4 py-3 text-center">{{ $isAr ? 'عدد المستفيدين' : 'Beneficiaries' }}</th>
                            <th class="px-4 py-3 text-start">{{ $isAr ? 'محافظة / محافظات التوزيع' : 'Governorate(s)' }}</th>
                            <th class="px-4 py-3 text-center">{{ $isAr ? 'نسبة الإنجاز' : 'Progress' }}</th>
                            <th class="px-4 py-3 text-end">{{ $isAr ? 'إجراءات' : 'Actions' }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-sanad-border">
                        @forelse($batches as $batch)
                            @php
                                $itemNames = $batch->orders
                                    ->flatMap(fn ($o) => $o->items)
                                    ->map(fn ($oi) => $oi->localizedSnapshotName())
                                    ->filter()
                                    ->unique()
                                    ->values();

                                $govNames = $batch->orders
                                    ->map(fn ($o) => $o->governorate?->localized('name'))
                                    ->filter()
                                    ->unique()
                                    ->values();
                                if ($govNames->isEmpty() && $batch->governorate) {
                                    $govNames = collect([$batch->governorate->localized('name')]);
                                }
                            @endphp
                            <tr class="hover:bg-sanad-surface/50 transition">
                                <td class="px-4 py-3 text-start">
                                    <a href="{{ route('organization.batches.show', $batch) }}"
                                       class="font-extrabold text-sanad-primary hover:text-sanad-gold hover:underline block">
                                        {{ $batch->title }}
                                    </a>
                                    <div class="text-[11px] text-slate-400 font-bold ltr-num mt-0.5">
                                        {{ $batch->batch_code }} • {{ $batch->created_at?->format('Y-m-d') }}
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-start">
                                    @if($itemNames->isNotEmpty())
                                        <div class="flex flex-wrap gap-1">
                                            @foreach($itemNames as $iName)
                                                <span class="px-2.5 py-0.5 rounded-full bg-sanad-primaryLight text-sanad-primary text-[11px] font-bold">
                                                    {{ $iName }}
                                                </span>
                                            @endforeach
                                        </div>
                                    @else
                                        <span class="text-xs text-slate-400">—</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full bg-sanad-goldLight text-sanad-goldDark text-xs font-black ltr-num">
                                        {{ $batch->total_recipients }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-start">
                                    @if($govNames->isNotEmpty())
                                        <div class="flex flex-wrap gap-1">
                                            @foreach($govNames as $gName)
                                                <span class="px-2.5 py-0.5 rounded-lg bg-sanad-surface border border-sanad-border text-[11px] font-bold text-slate-700">
                                                    📍 {{ $gName }}
                                                </span>
                                            @endforeach
                                        </div>
                                    @else
                                        <span class="text-xs text-slate-400">—</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    <div class="w-28 mx-auto">
                                        <div class="h-2 rounded-full bg-sanad-surface border border-sanad-border overflow-hidden">
                                            <div class="h-full bg-sanad-emerald" style="width: {{ $batch->completionPercentage() }}%"></div>
                                        </div>
                                        <div class="text-[10px] text-center font-bold text-slate-500 mt-0.5 ltr-num">
                                            {{ $batch->completionPercentage() }}% ({{ $batch->delivered_count }}/{{ $batch->total_recipients }})
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-end space-x-1.5 rtl:space-x-reverse">
                                    <a href="{{ route('organization.batches.show', $batch) }}" class="inline-block px-3 py-1.5 rounded-lg bg-sanad-primaryLight text-sanad-primary text-xs font-extrabold hover:bg-sanad-primary hover:text-white transition">
                                        👁 {{ $isAr ? 'التفاصيل' : 'Details' }}
                                    </a>
                                    @if($batch->payment_status !== 'paid' && $batch->total_recipients > 0)
                                        <form method="POST" action="{{ route('organization.batches.pay', $batch) }}" class="inline">
                                            @csrf
                                            <button class="px-3 py-1.5 rounded-lg bg-sanad-emerald text-white text-xs font-bold hover:bg-sanad-emeraldDark transition">
                                                {{ $isAr ? 'اعتماد الدفع' : 'Confirm Payment' }}
                                            </button>
                                        </form>
                                    @endif
                                    <a href="{{ route('organization.batches.export', $batch) }}" class="inline-block px-3 py-1.5 rounded-lg border border-sanad-border text-xs font-bold text-sanad-primary hover:bg-sanad-surface transition">
                                        ⬇ {{ $isAr ? 'تقرير CSV' : 'Closure CSV' }}
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-12 text-center text-slate-400 text-xs">
                                    {{ $isAr ? 'لا توجد حملات مسجلة بعد. اضغط «+ إنشاء حملة جديدة» للبدء.' : 'No campaigns yet. Click Create New Campaign to begin.' }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    {{-- ==================== VIEW 2: UNIFIED BENEFICIARIES MANAGEMENT ("إدارة المستفيدين") ==================== --}}
    @else
        <div x-data="{ q: '' }" class="bg-white rounded-2xl border border-sanad-border overflow-hidden shadow-sm">
            <!-- Header & Action Buttons (Add / Import Excel / Export Excel / Print & PDF) -->
            <div class="px-6 py-4 border-b border-sanad-border flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h1 class="font-black text-sanad-primary text-sm sm:text-base">
                        👨‍👩‍👧‍👦 {{ $isAr ? 'إدارة المستفيدين (المرشحون والمستفيدون سابقاً)' : 'Manage Beneficiaries (Candidates & Served)' }}
                    </h1>
                    <p class="text-xs text-slate-500 mt-0.5">
                        {{ $isAr ? 'سجل موحّد يشمل كافة بيانات الأسر المرشحة والمستفيدة سابقاً مع عدد مرات الاستفادة.' : 'Unified directory of all nominated and previously served families with benefit counts.' }}
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <a href="{{ route('organization.candidates.create') }}"
                       class="px-4 py-2 rounded-xl bg-sanad-gold text-white text-xs font-extrabold hover:bg-sanad-goldDark transition shadow-sm">
                        + {{ $isAr ? 'إضافة / استيراد Excel' : 'Add / Import Excel' }}
                    </a>
                    <a href="{{ route('organization.candidates.export') }}"
                       class="px-4 py-2 rounded-xl bg-sanad-emerald text-white text-xs font-extrabold hover:bg-sanad-emeraldDark transition shadow-sm">
                        ⬇ {{ $isAr ? 'تصدير Excel' : 'Export Excel' }}
                    </a>
                    <a href="{{ route('organization.beneficiaries.print') }}" target="_blank"
                       class="px-4 py-2 rounded-xl bg-sanad-primary text-white text-xs font-extrabold hover:bg-sanad-primaryDark transition shadow-sm">
                        🖨 {{ $isAr ? 'طباعة / تصدير PDF' : 'Print / Export PDF' }}
                    </a>
                </div>
            </div>

            <!-- Instant Search Bar -->
            <div class="px-6 py-3.5 bg-sanad-surface/60 border-b border-sanad-border flex flex-wrap items-center justify-between gap-3">
                <div class="relative w-full sm:w-96">
                    <span class="pointer-events-none absolute inset-y-0 start-3.5 flex items-center text-slate-400 text-xs">🔍</span>
                    <input type="text" x-model="q"
                           placeholder="{{ $isAr ? 'ابحث باسم رب الأسرة، رقم الهوية، الجوال، أو المحافظة...' : 'Search by name, national ID, phone, or governorate...' }}"
                           class="w-full rounded-xl border border-sanad-border bg-white ps-9 pe-4 py-2 text-xs font-semibold focus:border-sanad-primary focus:outline-none">
                </div>
                <div class="text-xs font-bold text-slate-500">
                    {{ $isAr ? 'إجمالي السجلات:' : 'Total Records:' }}
                    <span class="font-black text-sanad-primary ltr-num">{{ $unifiedBeneficiaries->count() }}</span>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-xs sm:text-sm">
                    <thead class="bg-sanad-surface text-xs text-slate-500 border-b border-sanad-border">
                        <tr>
                            <th class="px-4 py-3 text-start">{{ $isAr ? 'اسم رب الأسرة' : 'Head of Family' }}</th>
                            <th class="px-4 py-3 text-start">{{ $isAr ? 'رقم الهوية' : 'National ID' }}</th>
                            <th class="px-4 py-3 text-start">{{ $isAr ? 'رقم التواصل' : 'Phone' }}</th>
                            <th class="px-4 py-3 text-center">{{ $isAr ? 'الأفراد' : 'Size' }}</th>
                            <th class="px-4 py-3 text-start">{{ $isAr ? 'المحافظة والعنوان' : 'Governorate & Address' }}</th>
                            <th class="px-4 py-3 text-center">{{ $isAr ? 'مرات الاستفادة' : 'Benefits' }}</th>
                            <th class="px-4 py-3 text-center">{{ $isAr ? 'الحالة' : 'Status' }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-sanad-border">
                        @forelse($unifiedBeneficiaries as $ben)
                            @php
                                $bCount = (int) ($ben['benefits_count'] ?? 0);
                                $searchHaystack = mb_strtolower(implode(' ', [
                                    (string) ($ben['name'] ?? ''),
                                    (string) ($ben['national_id'] ?? ''),
                                    (string) ($ben['phone'] ?? ''),
                                    (string) ($ben['governorate'] ?? ''),
                                    (string) ($ben['address'] ?? ''),
                                    (string) ($ben['notes'] ?? ''),
                                ]));
                                $statusPill = match($ben['status']) {
                                    'served', 'converted_to_order' => ['bg-sanad-emeraldLight text-sanad-emerald', $isAr ? '✓ مستفيد سابق' : '✓ Served'],
                                    'approved' => ['bg-sanad-primaryLight text-sanad-primary', $isAr ? 'مرشح معتمد' : 'Approved'],
                                    'rejected' => ['bg-red-50 text-red-600', $isAr ? 'مرفوض' : 'Rejected'],
                                    default => ['bg-sanad-goldLight text-sanad-goldDark', $isAr ? 'مرشح' : 'Nominated'],
                                };
                            @endphp
                            <tr x-show="q.trim() === '' || {{ \Illuminate\Support\Js::from($searchHaystack) }}.includes(q.trim().toLowerCase())"
                                class="hover:bg-sanad-surface/50 transition">
                                <td class="px-4 py-3.5">
                                    <div class="font-extrabold text-sanad-primary">{{ $ben['name'] }}</div>
                                    @if(!empty($ben['notes']))
                                        <div class="text-[11px] text-slate-400 mt-0.5 truncate max-w-[220px]">{{ $ben['notes'] }}</div>
                                    @endif
                                </td>
                                <td class="px-4 py-3.5 font-bold text-slate-700 ltr-num">{{ $ben['national_id'] ?: '—' }}</td>
                                <td class="px-4 py-3.5 font-bold text-sanad-emerald ltr-num">{{ $ben['phone'] ?: ($isAr ? 'محمي الخصوصية' : 'Protected') }}</td>
                                <td class="px-4 py-3.5 text-center font-bold ltr-num">{{ $ben['family_size'] ?: '—' }}</td>
                                <td class="px-4 py-3.5">
                                    <div class="font-bold text-slate-800">{{ $ben['governorate'] }}</div>
                                    @if(!empty($ben['address']) && $ben['address'] !== '—')
                                        <div class="text-[11px] text-slate-500 truncate max-w-[220px]">{{ $ben['address'] }}</div>
                                    @endif
                                </td>
                                <td class="px-4 py-3.5 text-center">
                                    <span class="px-2.5 py-1 rounded-full text-xs font-black ltr-num {{ $bCount === 0 ? 'bg-slate-100 text-slate-600' : ($bCount <= 2 ? 'bg-sanad-emeraldLight text-sanad-emerald' : 'bg-sanad-goldLight text-sanad-goldDark') }}">
                                        {{ $bCount }} {{ $isAr ? 'مرة' : 'x' }}
                                    </span>
                                </td>
                                <td class="px-4 py-3.5 text-center">
                                    <span class="px-2.5 py-1 rounded-full text-[11px] font-extrabold {{ $statusPill[0] }}">
                                        {{ $statusPill[1] }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-12 text-center text-slate-400 text-xs">
                                    {{ $isAr ? 'لا توجد بيانات مستفيدين أو مرشحين بعد. اضغط «+ إضافة / استيراد Excel» للبدء.' : 'No beneficiaries or candidates yet.' }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</div>
@endsection
