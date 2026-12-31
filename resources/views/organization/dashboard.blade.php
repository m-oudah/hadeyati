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
        <div x-data="{ itemsModal: null }" class="bg-white rounded-2xl border border-sanad-border overflow-hidden shadow-sm">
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
                            <th class="px-4 py-3 text-center">{{ $isAr ? 'حالة الحملة' : 'Status' }}</th>
                            <th class="px-4 py-3 text-end">{{ $isAr ? 'إجراءات' : 'Actions' }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-sanad-border">
                        @forelse($batches as $batch)
                            @php
                                $isDraft = $batch->status === 'draft';
                                $draftState = is_array($batch->draft_state_json) ? $batch->draft_state_json : [];

                                $batchItemsList = collect();
                                $firstOrder = $batch->orders->first();
                                if ($firstOrder && $firstOrder->items->isNotEmpty()) {
                                    $batchItemsList = $firstOrder->items->map(function ($oi) use ($isAr) {
                                        $components = [];
                                        if (!empty($oi->custom_components_json) && is_array($oi->custom_components_json)) {
                                            foreach ($oi->custom_components_json as $cc) {
                                                $components[] = [
                                                    'label' => $isAr ? ($cc['label_ar'] ?? '') : ($cc['label_en'] ?? ''),
                                                    'qty' => (int) ($cc['qty'] ?? 1),
                                                ];
                                            }
                                        } elseif ($oi->item && $oi->item->basketItems->isNotEmpty()) {
                                            foreach ($oi->item->basketItems as $bi) {
                                                $components[] = [
                                                    'label' => $bi->localized('label'),
                                                    'qty' => (int) $bi->quantity,
                                                ];
                                            }
                                        }
                                        return [
                                            'name' => $oi->localizedSnapshotName(),
                                            'photo' => $oi->item?->imageUrl() ?? asset('images/fallback-basket.svg'),
                                            'qty' => (int) $oi->quantity,
                                            'is_basket' => in_array($oi->item?->type, ['basket', 'custom_basket'], true) || !empty($oi->custom_components_json),
                                            'components' => $components,
                                        ];
                                    })->values();
                                } elseif ($isDraft && !empty($draftState['selectedItemIds'])) {
                                    $batchItemsList = \App\Models\Item::query()
                                        ->with('basketItems')
                                        ->whereIn('id', array_map('intval', $draftState['selectedItemIds']))
                                        ->get()
                                        ->map(function ($it) {
                                            return [
                                                'name' => $it->localized('name'),
                                                'photo' => $it->imageUrl(),
                                                'qty' => 1,
                                                'is_basket' => in_array($it->type, ['basket', 'custom_basket'], true),
                                                'components' => $it->basketItems->map(fn ($bi) => [
                                                    'label' => $bi->localized('label'),
                                                    'qty' => (int) $bi->quantity,
                                                ])->all(),
                                            ];
                                        })->values();
                                }

                                $isSingleBasket = $batchItemsList->count() === 1 && (bool) ($batchItemsList->first()['is_basket'] ?? false);
                                $modalPayload = [
                                    'title' => $batch->title,
                                    'code' => $batch->batch_code,
                                    'items' => $batchItemsList->all(),
                                ];

                                $govNames = $batch->orders
                                    ->map(fn ($o) => $o->governorate?->localized('name'))
                                    ->filter()
                                    ->unique()
                                    ->values();
                                if ($govNames->isEmpty() && $isDraft && !empty($draftState['selectedGovernorateIds'])) {
                                    $govNames = \App\Models\Governorate::query()
                                        ->whereIn('id', array_map('intval', $draftState['selectedGovernorateIds']))
                                        ->get()
                                        ->map(fn ($g) => $g->localized('name'))
                                        ->values();
                                }
                                if ($govNames->isEmpty() && $batch->governorate) {
                                    $govNames = collect([$batch->governorate->localized('name')]);
                                }
                                $draftStep = max(1, min(5, (int) ($batch->current_step ?? 1)));
                            @endphp
                            <tr class="transition {{ $isDraft ? 'bg-orange-50/70 hover:bg-orange-50 border-s-4 border-s-sanad-gold' : 'hover:bg-sanad-surface/50' }}">
                                <td class="px-4 py-3 text-start">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <a href="{{ $isDraft ? route('organization.campaigns.create', ['draft' => $batch->id]) : route('organization.batches.show', $batch) }}"
                                           class="font-extrabold text-sanad-primary hover:text-sanad-gold hover:underline">
                                            {{ $batch->title }}
                                        </a>
                                        @if($isDraft)
                                            <span class="px-2.5 py-0.5 rounded-full bg-sanad-gold text-white text-[10px] font-extrabold">
                                                📝 {{ $isAr ? "مسودة — الخطوة {$draftStep} من 5" : "Draft — Step {$draftStep}/5" }}
                                            </span>
                                        @endif
                                    </div>
                                    <div class="text-[11px] text-slate-400 font-bold ltr-num mt-0.5">
                                        {{ $batch->batch_code }} • {{ $batch->created_at?->format('Y-m-d') }}
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-start">
                                    @if($batchItemsList->isEmpty())
                                        <span class="text-xs text-slate-400">—</span>
                                    @elseif($isSingleBasket)
                                        <button type="button"
                                                @click="itemsModal = {{ \Illuminate\Support\Js::from($modalPayload) }}"
                                                class="group inline-flex items-center gap-1.5 text-start px-3 py-1.5 rounded-xl bg-white border border-sanad-gold/40 hover:border-sanad-primary hover:bg-sanad-primaryLight/40 transition shadow-2xs">
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold bg-sanad-goldLight text-sanad-goldDark shrink-0">
                                                {{ $isAr ? 'سلة جاهزة' : 'Basket' }}
                                            </span>
                                            <span class="font-extrabold text-sanad-primary group-hover:underline text-xs">
                                                {{ $batchItemsList->first()['name'] }}
                                            </span>
                                        </button>
                                    @else
                                        <button type="button"
                                                @click="itemsModal = {{ \Illuminate\Support\Js::from($modalPayload) }}"
                                                class="group inline-flex items-center gap-1.5 text-start px-3 py-1.5 rounded-xl bg-white border border-sanad-primary/25 hover:border-sanad-primary hover:bg-sanad-primaryLight/40 transition shadow-2xs">
                                            <span class="font-extrabold text-sanad-primary group-hover:underline text-xs">
                                                {{ $isAr ? 'أصناف متنوعة' : 'Assorted Items' }}
                                            </span>
                                            <span class="px-2 py-0.5 rounded-full bg-sanad-primaryLight text-sanad-primary text-[10px] font-black ltr-num">
                                                {{ $batchItemsList->count() }}
                                            </span>
                                        </button>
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
                                    @if($isDraft)
                                        <div class="text-center text-xs text-slate-400 font-bold">—</div>
                                    @else
                                        <div class="w-28 mx-auto">
                                            <div class="h-2 rounded-full bg-sanad-surface border border-sanad-border overflow-hidden">
                                                <div class="h-full bg-sanad-emerald" style="width: {{ $batch->completionPercentage() }}%"></div>
                                            </div>
                                            <div class="text-[10px] text-center font-bold text-slate-500 mt-0.5 ltr-num">
                                                {{ $batch->completionPercentage() }}% ({{ $batch->delivered_count }}/{{ $batch->total_recipients }})
                                            </div>
                                        </div>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-center">
                                    @if($isDraft)
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-orange-100 text-orange-800 border border-orange-200 text-[11px] font-extrabold">
                                            📝 {{ $isAr ? "مسودة (خطوة {$draftStep}/5)" : "Draft (Step {$draftStep}/5)" }}
                                        </span>
                                    @elseif($batch->payment_status !== 'paid')
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-sanad-goldLight text-sanad-goldDark border border-sanad-gold/40 text-[11px] font-extrabold">
                                            ⏳ {{ $isAr ? 'بانتظار الدفع' : 'Pending Payment' }}
                                        </span>
                                    @elseif($batch->status === 'completed')
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-sanad-emerald text-white text-[11px] font-extrabold">
                                            ✓ {{ $isAr ? 'مكتملة' : 'Completed' }}
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-sanad-primary text-white text-[11px] font-extrabold">
                                            🚚 {{ $isAr ? 'قيد التوزيع' : 'In Progress' }}
                                        </span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-end space-x-1.5 rtl:space-x-reverse">
                                    @if($isDraft)
                                        <div class="inline-flex items-center gap-1.5">
                                            <a href="{{ route('organization.campaigns.create', ['draft' => $batch->id]) }}"
                                               class="inline-block px-3.5 py-1.5 rounded-lg bg-sanad-gold text-white text-xs font-extrabold hover:bg-sanad-goldDark transition shadow-xs">
                                                ✎ {{ $isAr ? 'استكمال الحملة' : 'Resume Draft' }}
                                            </a>
                                            <form method="POST" action="{{ route('organization.batches.destroy_draft', $batch) }}"
                                                  onsubmit="return confirm('{{ $isAr ? 'هل أنت متأكد من حذف هذه المسودة نهائياً؟' : 'Delete this draft permanently?' }}')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        title="{{ $isAr ? 'حذف المسودة' : 'Delete Draft' }}"
                                                        aria-label="{{ $isAr ? 'حذف المسودة' : 'Delete Draft' }}"
                                                        class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-red-50 text-red-600 border border-red-200 hover:bg-red-600 hover:text-white text-xs font-extrabold transition">
                                                    🗑
                                                </button>
                                            </form>
                                        </div>
                                    @else
                                        <a href="{{ route('organization.batches.show', $batch) }}"
                                           title="{{ $isAr ? 'عرض تفاصيل الحملة' : 'View Campaign Details' }}"
                                           aria-label="{{ $isAr ? 'عرض تفاصيل الحملة' : 'View Campaign Details' }}"
                                           class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-sanad-primaryLight text-sanad-primary text-sm font-extrabold hover:bg-sanad-primary hover:text-white transition">
                                            👁
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-12 text-center text-slate-400 text-xs">
                                    {{ $isAr ? 'لا توجد حملات مسجلة بعد. اضغط «+ إنشاء حملة جديدة» للبدء.' : 'No campaigns yet. Click Create New Campaign to begin.' }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Campaign Items Details Popup Modal -->
            <div x-show="itemsModal !== null" x-cloak
                 x-transition.opacity.duration.200ms
                 @click.self="itemsModal = null"
                 @keydown.escape.window="itemsModal = null"
                 class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm"
                 role="dialog" aria-modal="true">
                <div class="bg-white rounded-3xl border border-sanad-border shadow-2xl max-w-xl w-full max-h-[85vh] overflow-y-auto">
                    <div class="px-6 py-4 border-b border-sanad-border flex items-center justify-between gap-3 sticky top-0 bg-white z-10">
                        <div>
                            <h2 class="text-base font-black text-sanad-primary">
                                🎁 {{ $isAr ? 'تفاصيل الأصناف الموزعة في الحملة' : 'Campaign Distributed Items' }}
                            </h2>
                            <div class="text-xs text-slate-500 font-bold mt-0.5" x-text="itemsModal ? (itemsModal.title + ' — ' + itemsModal.code) : ''"></div>
                        </div>
                        <button type="button" @click="itemsModal = null"
                                class="w-8 h-8 rounded-full bg-sanad-surface text-slate-500 hover:bg-red-50 hover:text-red-600 font-black transition">
                            ✕
                        </button>
                    </div>

                    <div class="p-6 space-y-3">
                        <template x-for="(it, idx) in (itemsModal ? itemsModal.items : [])" :key="idx">
                            <div class="rounded-2xl border border-sanad-border overflow-hidden bg-white">
                                <div class="p-3.5 flex items-center justify-between gap-3 bg-sanad-surface/50">
                                    <div class="flex items-center gap-3 min-w-0">
                                        <img :src="it.photo" :alt="it.name"
                                             class="w-12 h-12 rounded-xl object-cover border border-sanad-border bg-white shrink-0">
                                        <div class="font-black text-sm text-sanad-primary truncate" x-text="it.name"></div>
                                    </div>
                                    <span class="px-2.5 py-1 rounded-xl bg-sanad-primary text-white text-xs font-black ltr-num shrink-0"
                                          x-text="'× ' + it.qty"></span>
                                </div>
                                <template x-if="it.components && it.components.length > 0">
                                    <div class="divide-y divide-sanad-border/60 px-4 bg-white border-t border-sanad-border/70">
                                        <template x-for="(comp, cIdx) in it.components" :key="cIdx">
                                            <div class="py-2 flex items-center justify-between gap-2 text-xs">
                                                <div class="flex items-center gap-2 font-bold text-slate-700">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-sanad-gold shrink-0"></span>
                                                    <span x-text="comp.label"></span>
                                                </div>
                                                <span class="px-2 py-0.5 rounded-lg bg-sanad-surface border border-sanad-border font-black text-sanad-primary ltr-num shrink-0"
                                                      x-text="'× ' + comp.qty"></span>
                                            </div>
                                        </template>
                                    </div>
                                </template>
                            </div>
                        </template>
                    </div>
                </div>
            </div>
        </div>

    {{-- ==================== VIEW 2: UNIFIED BENEFICIARIES MANAGEMENT ("إدارة المستفيدين") ==================== --}}
    @else
        @php
            $distinctGovs = $unifiedBeneficiaries
                ->pluck('governorate')
                ->filter(fn ($g) => is_string($g) && trim($g) !== '' && trim($g) !== '—')
                ->unique()
                ->values();
        @endphp
        <div x-data="{
                q: '',
                addrFilter: '',
                govFilter: '',
                benefitsFilter: 'all',
                sizeFilter: 'all',
                matchesRow(haystack, gov, addr, benefits, size) {
                    const qv = this.q.trim().toLowerCase();
                    if (qv !== '' && !haystack.includes(qv)) return false;

                    if (this.govFilter !== '' && gov !== this.govFilter) return false;

                    const av = this.addrFilter.trim().toLowerCase();
                    if (av !== '' && !(gov.toLowerCase() + ' ' + addr.toLowerCase()).includes(av)) return false;

                    if (this.benefitsFilter === '0' && benefits !== 0) return false;
                    if (this.benefitsFilter === '1_2' && !(benefits >= 1 && benefits <= 2)) return false;
                    if (this.benefitsFilter === '3_plus' && !(benefits >= 3)) return false;

                    if (this.sizeFilter === '1_3' && !(size >= 1 && size <= 3)) return false;
                    if (this.sizeFilter === '4_6' && !(size >= 4 && size <= 6)) return false;
                    if (this.sizeFilter === '7_plus' && !(size >= 7)) return false;

                    return true;
                },
                resetFilters() {
                    this.q = '';
                    this.govFilter = '';
                    this.addrFilter = '';
                    this.benefitsFilter = 'all';
                    this.sizeFilter = 'all';
                }
            }" class="bg-white rounded-2xl border border-sanad-border overflow-hidden shadow-sm">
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

            <!-- Instant Search & Filter Bar -->
            <div class="px-6 py-4 bg-sanad-surface/60 border-b border-sanad-border space-y-3">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 items-end">
                    <div class="lg:col-span-3">
                        <label class="block text-[11px] font-bold text-slate-500 mb-1">{{ $isAr ? 'بحث عام' : 'General Search' }}</label>
                        <div class="relative">
                            <span class="pointer-events-none absolute inset-y-0 start-3 flex items-center text-slate-400 text-xs">🔍</span>
                            <input type="text" x-model="q"
                                   placeholder="{{ $isAr ? 'الاسم، الهوية، الجوال...' : 'Name, ID, phone...' }}"
                                   class="w-full h-10 rounded-xl border border-sanad-border bg-white ps-8 pe-3 text-xs font-semibold focus:border-sanad-primary focus:outline-none">
                        </div>
                    </div>

                    <div class="lg:col-span-2">
                        <label class="block text-[11px] font-bold text-slate-500 mb-1">{{ $isAr ? 'المحافظة' : 'Governorate' }}</label>
                        <select x-model="govFilter"
                                class="w-full h-10 rounded-xl border border-sanad-border bg-white px-3 text-xs font-bold text-sanad-primary focus:border-sanad-primary focus:outline-none">
                            <option value="">{{ $isAr ? 'كل المحافظات' : 'All Governorates' }}</option>
                            @foreach($distinctGovs as $gName)
                                <option value="{{ $gName }}">{{ $gName }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="lg:col-span-2">
                        <label class="block text-[11px] font-bold text-slate-500 mb-1">{{ $isAr ? 'فلترة حسب العنوان' : 'Filter by Address' }}</label>
                        <input type="text" x-model="addrFilter"
                               placeholder="{{ $isAr ? 'المدينة، الحي، المعلم...' : 'City, neighborhood...' }}"
                               class="w-full h-10 rounded-xl border border-sanad-border bg-white px-3 text-xs font-semibold focus:border-sanad-primary focus:outline-none">
                    </div>

                    <div class="lg:col-span-2">
                        <label class="block text-[11px] font-bold text-slate-500 mb-1">{{ $isAr ? 'عدد مرات الاستفادة' : 'Benefits Count' }}</label>
                        <select x-model="benefitsFilter"
                                class="w-full h-10 rounded-xl border border-sanad-border bg-white px-3 text-xs font-bold text-sanad-primary focus:border-sanad-primary focus:outline-none">
                            <option value="all">{{ $isAr ? 'الكل' : 'All' }}</option>
                            <option value="0">{{ $isAr ? 'لم يستفد بعد (0)' : 'Never Benefited (0)' }}</option>
                            <option value="1_2">{{ $isAr ? '1 إلى 2 مرة' : '1 – 2 times' }}</option>
                            <option value="3_plus">{{ $isAr ? '3 مرات فأكثر' : '3+ times' }}</option>
                        </select>
                    </div>

                    <div class="lg:col-span-2">
                        <label class="block text-[11px] font-bold text-slate-500 mb-1">{{ $isAr ? 'عدد الأفراد' : 'Family Size' }}</label>
                        <select x-model="sizeFilter"
                                class="w-full h-10 rounded-xl border border-sanad-border bg-white px-3 text-xs font-bold text-sanad-primary focus:border-sanad-primary focus:outline-none">
                            <option value="all">{{ $isAr ? 'الكل' : 'All' }}</option>
                            <option value="1_3">{{ $isAr ? '1 – 3 أفراد' : '1 – 3 members' }}</option>
                            <option value="4_6">{{ $isAr ? '4 – 6 أفراد' : '4 – 6 members' }}</option>
                            <option value="7_plus">{{ $isAr ? '7 أفراد فأكثر' : '7+ members' }}</option>
                        </select>
                    </div>

                    <div class="lg:col-span-1">
                        <button type="button" @click="resetFilters()"
                                title="{{ $isAr ? 'إعادة ضبط الفلاتر' : 'Reset Filters' }}"
                                class="w-full h-10 inline-flex items-center justify-center rounded-xl border border-sanad-border bg-white text-xs font-extrabold text-slate-600 hover:border-sanad-primary hover:text-sanad-primary transition">
                            ↺ {{ $isAr ? 'مسح' : 'Reset' }}
                        </button>
                    </div>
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
                                $fSize = (int) ($ben['family_size'] ?? 0);
                                $govVal = (string) ($ben['governorate'] ?? '');
                                $addrVal = (string) ($ben['address'] ?? '');
                                $searchHaystack = mb_strtolower(implode(' ', [
                                    (string) ($ben['name'] ?? ''),
                                    (string) ($ben['national_id'] ?? ''),
                                    (string) ($ben['phone'] ?? ''),
                                    $govVal,
                                    $addrVal,
                                    (string) ($ben['notes'] ?? ''),
                                ]));
                                $statusPill = match($ben['status']) {
                                    'served', 'converted_to_order' => ['bg-sanad-emeraldLight text-sanad-emerald', $isAr ? '✓ مستفيد سابق' : '✓ Served'],
                                    'approved' => ['bg-sanad-primaryLight text-sanad-primary', $isAr ? 'مرشح معتمد' : 'Approved'],
                                    'rejected' => ['bg-red-50 text-red-600', $isAr ? 'مرفوض' : 'Rejected'],
                                    default => ['bg-sanad-goldLight text-sanad-goldDark', $isAr ? 'مرشح' : 'Nominated'],
                                };
                            @endphp
                            <tr x-show="matchesRow({{ \Illuminate\Support\Js::from($searchHaystack) }}, {{ \Illuminate\Support\Js::from($govVal) }}, {{ \Illuminate\Support\Js::from($addrVal) }}, {{ $bCount }}, {{ $fSize }})"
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
