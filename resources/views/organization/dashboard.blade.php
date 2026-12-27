@extends('layouts.dashboard')

@section('content')
@php $isAr = app()->getLocale() === 'ar'; @endphp
<div class="space-y-6">
    <!-- Organization Workspace Tabs -->
    <div class="bg-white rounded-2xl border border-sanad-border p-2 flex flex-wrap items-center justify-between gap-2 shadow-sm">
        <div class="flex flex-wrap gap-1.5">
            <a href="{{ route('organization.dashboard', ['tab' => 'batches']) }}"
               class="px-4 py-2 rounded-xl text-xs font-extrabold transition {{ $activeTab === 'batches' ? 'bg-sanad-primary text-white shadow-sm' : 'text-slate-600 hover:bg-sanad-surface' }}">
                ▤ {{ $isAr ? 'إدارة الحملات' : 'Manage Campaigns' }} ({{ $kpis['batches'] }})
            </a>
            <a href="{{ route('organization.dashboard', ['tab' => 'beneficiaries']) }}"
               class="px-4 py-2 rounded-xl text-xs font-extrabold transition {{ $activeTab === 'beneficiaries' ? 'bg-sanad-emerald text-white shadow-sm' : 'text-slate-600 hover:bg-sanad-surface' }}">
                ✓ {{ $isAr ? 'المستفيدين وسجل الاستفادة' : 'Beneficiaries & History' }} ({{ $kpis['beneficiaries_unique'] }})
            </a>
            <a href="{{ route('organization.dashboard', ['tab' => 'candidates']) }}"
               class="px-4 py-2 rounded-xl text-xs font-extrabold transition {{ $activeTab === 'candidates' ? 'bg-sanad-gold text-white shadow-sm' : 'text-slate-600 hover:bg-sanad-surface' }}">
                {{ $isAr ? 'مرشحين' : 'Candidates' }} ({{ $kpis['candidates_count'] }})
            </a>
        </div>
        <a href="{{ route('organization.campaigns.create') }}"
           class="px-4 py-2 rounded-xl bg-gradient-to-r from-sanad-primary to-sanad-emerald text-white text-xs font-extrabold shadow-sm hover:opacity-95 transition">
            + {{ $isAr ? 'إنشاء حملة جديدة' : 'Create Campaign' }}
        </a>
    </div>

    <!-- Organization KPIs -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl border border-sanad-border p-5">
            <div class="text-xs font-bold text-slate-500">{{ $isAr ? 'إجمالي الدفعات' : 'Total Batches' }}</div>
            <div class="text-3xl font-black text-sanad-primary mt-1 ltr-num">{{ $kpis['batches'] }}</div>
        </div>
        <div class="bg-white rounded-2xl border border-sanad-border p-5">
            <div class="text-xs font-bold text-slate-500">{{ $isAr ? 'المستفيدون المسجلون' : 'Served Beneficiaries' }}</div>
            <div class="text-3xl font-black text-sanad-slate mt-1 ltr-num">{{ $kpis['beneficiaries_unique'] }}</div>
        </div>
        <div class="bg-white rounded-2xl border border-sanad-border p-5">
            <div class="text-xs font-bold text-slate-500">{{ $isAr ? 'تسليم موثق (Blind OTP)' : 'Blind OTP Verified' }}</div>
            <div class="text-3xl font-black text-sanad-emerald mt-1 ltr-num">{{ $kpis['delivered_otp'] }}</div>
        </div>
        <div class="bg-white rounded-2xl border border-sanad-border p-5">
            <div class="text-xs font-bold text-slate-500">{{ $isAr ? 'مرشحون للاستفادة الجديدة' : 'Active Candidates' }}</div>
            <div class="text-3xl font-black text-sanad-gold mt-1 ltr-num">{{ $kpis['candidates_count'] }}</div>
        </div>
    </div>

    {{-- ==================== TAB 1: MANAGE CAMPAIGNS ("إدارة الحملات") ==================== --}}
    @if($activeTab === 'batches')
        <!-- Campaigns Table -->
        <div class="bg-white rounded-2xl border border-sanad-border overflow-hidden shadow-sm">
            <div class="px-6 py-4 border-b border-sanad-border flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 class="font-black text-sanad-primary text-sm sm:text-base">
                        ▤ {{ $isAr ? 'إدارة الحملات — سجل حملات التوزيع' : 'Manage Campaigns — Distribution Registry' }}
                    </h2>
                    <p class="text-xs text-slate-500 mt-0.5">
                        {{ $isAr ? 'عرض كافة الحملات التي قامت بها المؤسسة مع الأصناف الموزعة وعدد المستفيدين ومحافظات التوزيع.' : 'All organization campaigns with distributed items, beneficiaries count, and governorates.' }}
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
                            <th class="px-4 py-3 text-start">{{ $isAr ? 'محافظة / محافظات التوزيع' : 'Distribution Governorate(s)' }}</th>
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
                                                {{ $isAr ? 'اعتماد الدفع وOTP' : 'Pay & Issue OTPs' }}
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

    {{-- ==================== TAB 2: BENEFICIARIES & PREVIOUS BENEFIT HISTORY ==================== --}}
    @elseif($activeTab === 'beneficiaries')
        <div class="bg-white rounded-2xl border border-sanad-border overflow-hidden shadow-sm">
            <div class="px-6 py-4 border-b border-sanad-border flex flex-wrap items-center justify-between gap-2">
                <div>
                    <h2 class="font-extrabold text-sanad-primary text-sm">
                        {{ $isAr ? 'جدول المستفيدين وبيانات الاستفادة السابقة' : 'Beneficiaries & Previous Benefit History' }}
                    </h2>
                    <p class="text-xs text-slate-500 mt-0.5">
                        {{ $isAr ? 'يعرض سجل المستفيدين وعدد مرات الاستفادة السابقة وآخر صنف وتاريخ التسليم الموثق.' : 'Tracks served beneficiaries, previous benefit count, last delivered item, and verification status.' }}
                    </p>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-xs sm:text-sm">
                    <thead class="bg-sanad-surface text-xs text-slate-500">
                        <tr>
                            <th class="px-4 py-3 text-start">{{ $isAr ? 'المستفيد' : 'Beneficiary' }}</th>
                            <th class="px-4 py-3 text-start">{{ $isAr ? 'الجوال' : 'Phone' }}</th>
                            <th class="px-4 py-3 text-start">{{ $isAr ? 'المحافظة' : 'Governorate' }}</th>
                            <th class="px-4 py-3 text-center">{{ $isAr ? 'مرات الاستفادة السابقة' : 'Previous Benefits' }}</th>
                            <th class="px-4 py-3 text-start">{{ $isAr ? 'آخر استفادة (الصنف والدفعة)' : 'Last Benefit (Item & Batch)' }}</th>
                            <th class="px-4 py-3 text-center">{{ $isAr ? 'تاريخ آخر استفادة' : 'Last Benefit Date' }}</th>
                            <th class="px-4 py-3 text-end">{{ $isAr ? 'حالة التوثيق' : 'Verification' }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-sanad-border">
                        @forelse($beneficiaryHistory as $ben)
                            <tr>
                                <td class="px-4 py-3 font-extrabold text-sanad-primary">
                                    {{ $ben['label'] }}
                                </td>
                                <td class="px-4 py-3 text-xs font-bold text-slate-600 ltr-num">
                                    {{ $ben['phone'] ?? ($isAr ? 'محمي الخصوصية' : 'Privacy Protected') }}
                                </td>
                                <td class="px-4 py-3">{{ $ben['governorate'] }}</td>
                                <td class="px-4 py-3 text-center">
                                    <span class="px-2.5 py-0.5 rounded-full bg-sanad-primaryLight text-sanad-primary font-black text-xs ltr-num">
                                        {{ $ben['benefits_count'] }}
                                    </span>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="font-bold text-sanad-slate">{{ $ben['last_item'] }}</div>
                                    <div class="text-[11px] text-slate-400 ltr-num">{{ $ben['batch_code'] }}</div>
                                </td>
                                <td class="px-4 py-3 text-center text-xs text-slate-600 ltr-num">
                                    {{ $ben['last_date']?->format('Y-m-d') }}
                                </td>
                                <td class="px-4 py-3 text-end">
                                    @if($ben['delivery_status'] === 'delivered_otp')
                                        <span class="px-2.5 py-1 rounded-full bg-sanad-emeraldLight text-sanad-emerald text-xs font-bold">✓ Blind OTP</span>
                                    @elseif($ben['delivery_status'] === 'delivered_exception')
                                        <span class="px-2.5 py-1 rounded-full bg-sanad-goldLight text-sanad-goldDark text-xs font-bold">{{ $isAr ? 'تسليم استثنائي' : 'Exception' }}</span>
                                    @else
                                        <span class="px-2.5 py-1 rounded-full bg-slate-100 text-slate-600 text-xs font-bold">{{ $ben['delivery_status'] }}</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="px-4 py-8 text-center text-slate-400 text-xs">{{ $isAr ? 'لا توجد استفادات مسجلة بعد.' : 'No previous benefits recorded yet.' }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    {{-- ==================== TAB 3: CANDIDATES (NOMINATED FOR NEW BENEFITS) ==================== --}}
    @elseif($activeTab === 'candidates')
        <!-- Candidates Table (Adding & Excel Import/Export moved to dedicated /organization/candidates/create page) -->
        <div class="bg-white rounded-2xl border border-sanad-border overflow-hidden shadow-sm">
            <div class="px-6 py-4 border-b border-sanad-border flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 class="font-black text-sanad-primary text-sm sm:text-base">
                        👤 {{ $isAr ? 'قائمة المرشحين المطروحين للاستفادة الجديدة' : 'Candidates Nominated for New Benefits' }}
                        <span class="text-xs text-slate-400 font-bold ltr-num">({{ $candidates->count() }})</span>
                    </h2>
                    <p class="text-xs text-slate-500 mt-0.5">
                        {{ $isAr ? 'بيانات الأسر المرشحة الخاصة بالمؤسسة (مشفّرة بالكامل ومستقلة عن سجل إدارة المنصة).' : 'Organization-private candidate families (encrypted & isolated from platform pool).' }}
                    </p>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <a href="{{ route('organization.candidates.export') }}"
                       class="px-3.5 py-2 rounded-xl bg-sanad-emeraldLight text-sanad-emerald border border-sanad-emerald/30 text-xs font-extrabold hover:bg-sanad-emerald hover:text-white transition">
                        ⬇ {{ $isAr ? 'تصدير Excel' : 'Export Excel' }}
                    </a>
                    <a href="{{ route('organization.candidates.create') }}"
                       class="px-4 py-2 rounded-xl bg-sanad-gold text-white text-xs font-extrabold hover:bg-sanad-goldDark transition shadow-sm">
                        + {{ $isAr ? 'إضافة مرشح / استيراد Excel' : 'Add Candidate / Import Excel' }}
                    </a>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-xs sm:text-sm">
                    <thead class="bg-sanad-surface text-xs text-slate-500">
                        <tr>
                            <th class="px-4 py-3 text-start">{{ $isAr ? 'اسم رب الأسرة والهوية' : 'Head Name & ID' }}</th>
                            <th class="px-4 py-3 text-start">{{ $isAr ? 'رقم التواصل' : 'Phone' }}</th>
                            <th class="px-4 py-3 text-start">{{ $isAr ? 'المحافظة والعنوان التفصيلي' : 'Governorate & Address' }}</th>
                            <th class="px-4 py-3 text-center">{{ $isAr ? 'الأفراد' : 'Size' }}</th>
                            <th class="px-4 py-3 text-center">{{ $isAr ? 'الأولوية' : 'Priority' }}</th>
                            <th class="px-4 py-3 text-start">{{ $isAr ? 'ملاحظات' : 'Notes' }}</th>
                            <th class="px-4 py-3 text-center">{{ $isAr ? 'الحالة' : 'Status' }}</th>
                            <th class="px-4 py-3 text-end">{{ $isAr ? 'إجراءات' : 'Actions' }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-sanad-border">
                        @forelse($candidates as $cand)
                            @php
                                $prioBadge = match($cand->priority ?? 'medium') {
                                    'high' => ['bg-red-50 text-red-700 border border-red-200', $isAr ? 'عالية / عاجلة' : 'High'],
                                    'low' => ['bg-sanad-emeraldLight text-sanad-emerald', $isAr ? 'عادية' : 'Normal'],
                                    default => ['bg-sanad-goldLight text-sanad-goldDark', $isAr ? 'متوسطة' : 'Medium'],
                                };
                                $badge = match($cand->status) {
                                    'approved' => ['bg-sanad-emeraldLight text-sanad-emerald', $isAr ? 'معتمد' : 'Approved'],
                                    'converted_to_order' => ['bg-sanad-primaryLight text-sanad-primary', $isAr ? 'تم التحويل لطلب' : 'Converted'],
                                    'rejected' => ['bg-red-50 text-red-600', $isAr ? 'مستبعد' : 'Rejected'],
                                    default => ['bg-sanad-goldLight text-sanad-goldDark', $isAr ? 'مرشح جديد' : 'Nominated'],
                                };
                            @endphp
                            <tr class="hover:bg-sanad-surface/50 transition">
                                <td class="px-4 py-3 text-start">
                                    <div class="font-extrabold text-sanad-primary">{{ $cand->full_name_encrypted }}</div>
                                    @if(!empty($cand->national_id_encrypted))
                                        <div class="text-[11px] text-slate-500 mt-0.5"><span class="ltr-num font-bold">🪪 {{ $cand->national_id_encrypted }}</span></div>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-xs font-bold text-slate-600">
                                    <span class="ltr-num">{{ $cand->phone_encrypted }}</span>
                                </td>
                                <td class="px-4 py-3 text-start">
                                    <div class="font-bold text-slate-800">{{ $cand->governorate?->localized('name') ?? '—' }}</div>
                                    <div class="text-[11px] text-slate-500 mt-0.5 line-clamp-1">{{ $cand->address_encrypted ?: '—' }}</div>
                                </td>
                                <td class="px-4 py-3 text-center font-black text-sanad-primary">
                                    <span class="ltr-num">{{ $cand->family_size }}</span>
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-extrabold {{ $prioBadge[0] }}">
                                        {{ $prioBadge[1] }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-xs text-slate-500 max-w-[180px] truncate">
                                    {{ $cand->vulnerability_note ?: '—' }}
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <span class="px-2.5 py-1 rounded-full text-xs font-bold {{ $badge[0] }}">{{ $badge[1] }}</span>
                                </td>
                                <td class="px-4 py-3 text-end space-x-1 rtl:space-x-reverse">
                                    @if($cand->status !== 'converted_to_order')
                                        @if($cand->status === 'nominated')
                                            <form method="POST" action="{{ route('organization.candidates.status', $cand) }}" class="inline">
                                                @csrf
                                                <input type="hidden" name="status" value="approved">
                                                <button class="px-2.5 py-1 rounded-lg bg-sanad-emeraldLight text-sanad-emerald text-xs font-bold hover:bg-sanad-emerald hover:text-white transition">
                                                    {{ $isAr ? 'اعتماد' : 'Approve' }}
                                                </button>
                                            </form>
                                        @endif
                                        @if($cand->status !== 'rejected')
                                            <form method="POST" action="{{ route('organization.candidates.status', $cand) }}" class="inline">
                                                @csrf
                                                <input type="hidden" name="status" value="rejected">
                                                <button class="px-2.5 py-1 rounded-lg bg-red-50 text-red-600 text-xs font-bold hover:bg-red-100 transition">
                                                    {{ $isAr ? 'استبعاد' : 'Reject' }}
                                                </button>
                                            </form>
                                        @endif
                                    @else
                                        <span class="text-xs font-bold text-slate-400">✓</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="8" class="px-4 py-10 text-center text-slate-400 text-xs">{{ $isAr ? 'لا يوجد مرشحون مضافون حالياً. اضغط «+ إضافة مرشح / استيراد Excel» للبدء.' : 'No candidates nominated yet.' }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</div>
@endsection
