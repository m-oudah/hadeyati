@php
    $isAr = app()->getLocale() === 'ar';
    $steps = [
        1 => $isAr ? 'عنوان الحملة والأصناف' : 'Title & Items',
        2 => $isAr ? 'العنوان والمحافظات' : 'Address & Governorates',
        3 => $isAr ? 'المستفيدون / Excel' : 'Beneficiaries / Excel',
        4 => $isAr ? 'آلية التسليم' : 'Delivery Mechanism',
        5 => $isAr ? 'الاعتماد النهائي' : 'Final Approval',
    ];
@endphp

<div class="w-full space-y-6">
    <!-- Top Breadcrumb -->
    <nav aria-label="Breadcrumb" class="bg-white rounded-2xl border border-sanad-border px-5 py-3.5 flex flex-wrap items-center justify-between gap-3 shadow-sm">
        <ol class="flex items-center gap-2 text-xs sm:text-sm font-bold">
            <li>
                <a href="{{ route('organization.dashboard', ['tab' => 'batches']) }}" class="text-slate-500 hover:text-sanad-primary transition">
                    {{ $isAr ? 'إدارة الحملات' : 'Manage Campaigns' }}
                </a>
            </li>
            <li class="text-slate-300">/</li>
            <li class="text-sanad-primary font-black">{{ $isAr ? 'إنشاء حملة جديدة' : 'Create New Campaign' }}</li>
        </ol>
        <a href="{{ route('organization.dashboard', ['tab' => 'batches']) }}"
           class="px-4 py-1.5 rounded-xl border border-sanad-border bg-sanad-surface text-xs font-extrabold text-sanad-slate hover:border-sanad-primary transition">
            {{ $isAr ? '← العودة لإدارة الحملات' : '← Back to Campaigns' }}
        </a>
    </nav>

    <!-- 5-Step Visual Progress Stepper -->
    <div class="bg-white rounded-2xl border border-sanad-border p-4 shadow-sm">
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-3">
            @foreach($steps as $num => $label)
                @php
                    $isDone = $currentStep > $num;
                    $isActive = $currentStep === $num;
                @endphp
                <button type="button"
                        @if($isDone) wire:click="goToStep({{ $num }})" @endif
                        class="rounded-2xl border p-3 flex items-center gap-3 text-start transition {{ $isActive ? 'border-sanad-gold bg-sanad-goldLight/60 ring-2 ring-sanad-gold/20' : ($isDone ? 'border-sanad-emerald/40 bg-sanad-emeraldLight/50 cursor-pointer hover:border-sanad-emerald' : 'border-sanad-border bg-sanad-surface/60 opacity-70 cursor-default') }}">
                    <span class="w-8 h-8 rounded-xl flex items-center justify-center text-xs font-black shrink-0 {{ $isActive ? 'bg-sanad-gold text-white' : ($isDone ? 'bg-sanad-emerald text-white' : 'bg-slate-200 text-slate-500') }}">
                        {{ $isDone ? '✓' : $num }}
                    </span>
                    <div class="min-w-0">
                        <div class="text-[10px] font-bold {{ $isActive ? 'text-sanad-goldDark' : ($isDone ? 'text-sanad-emerald' : 'text-slate-400') }}">
                            {{ $isAr ? "الخطوة {$num}" : "Step {$num}" }}
                        </div>
                        <div class="text-xs font-black {{ $isActive || $isDone ? 'text-sanad-primary' : 'text-slate-400' }} truncate">
                            {{ $label }}
                        </div>
                    </div>
                </button>
            @endforeach
        </div>
    </div>

    @if($notice)
        <div class="rounded-2xl bg-sanad-emeraldLight border border-sanad-emerald/40 text-sanad-emeraldDark px-4 py-3 text-sm font-bold">
            ✓ {{ $notice }}
        </div>
    @endif

    <!-- ==================== STEP 1: CAMPAIGN TITLE & ITEMS ==================== -->
    @if($currentStep === 1)
        <div class="bg-white rounded-3xl border border-sanad-border p-6 shadow-sm space-y-6">
            <div class="border-b border-sanad-border pb-4">
                <span class="text-xs font-extrabold text-sanad-gold">{{ $isAr ? 'الخطوة 1 من 5' : 'Step 1 of 5' }}</span>
                <h1 class="text-lg sm:text-xl font-black text-sanad-primary mt-0.5">
                    🎁 {{ $isAr ? 'عنوان الحملة وتحديد الصنف (أو الأصناف)' : 'Campaign Title & Select Item(s)' }}
                </h1>
                <p class="text-xs text-slate-500 mt-1">
                    {{ $isAr ? 'أدخل عنوان الحملة واختر صنفاً واحداً أو أكثر من السلال والأصناف المتاحة للتوزيع.' : 'Enter the campaign title and select one or more baskets/items to distribute.' }}
                </p>
            </div>

            <div>
                <label class="block text-xs font-extrabold text-slate-600 mb-1.5">{{ $isAr ? 'عنوان الحملة *' : 'Campaign Title *' }}</label>
                <input type="text" wire:model="campaignTitle"
                       placeholder="{{ $isAr ? 'مثال: حملة سلال الإغاثة العاجلة — ديسمبر 2026' : 'e.g. Emergency Relief Baskets Campaign' }}"
                       class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-4 py-3 text-sm font-semibold focus:border-sanad-primary focus:outline-none">
                @error('campaignTitle') <p class="text-xs text-red-600 font-bold mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div class="flex items-center gap-2 flex-wrap">
                        <label class="text-xs sm:text-sm font-black text-sanad-primary">
                            {{ $isAr ? 'اختر الأصناف أو السلال الجاهزة للحملة *' : 'Select Ready Baskets or Individual Items *' }}
                        </label>
                        <span class="px-2.5 py-0.5 rounded-full bg-sanad-primaryLight text-sanad-primary text-[11px] font-black ltr-num">
                            {{ $isAr ? 'محدّد:' : 'Selected:' }} {{ count($selectedItemIds) }}
                        </span>
                        @if(count($selectedItemIds) > 0)
                            <span class="px-2.5 py-0.5 rounded-full bg-sanad-emeraldLight text-sanad-emerald text-[11px] font-black ltr-num">
                                {{ $isAr ? 'قيمة الحصة للأسرة:' : 'Per Family:' }} ₪{{ number_format($unitSumNis, 2) }}
                            </span>
                            <button type="button" wire:click="clearSelectedItems"
                                    class="text-[11px] font-bold text-red-600 hover:underline">
                                {{ $isAr ? 'مسح التحديد' : 'Clear' }}
                            </button>
                        @endif
                    </div>
                </div>
                @error('selectedItemIds') <p class="text-xs text-red-600 font-bold">{{ $message }}</p> @enderror

                <!-- Search & Filters Bar (By Type: Basket / Single Item & Category) -->
                <div class="grid grid-cols-1 sm:grid-cols-12 gap-3 bg-sanad-surface p-3.5 rounded-2xl border border-sanad-border">
                    <div class="sm:col-span-5">
                        <input type="text" wire:model.live.debounce.250ms="itemSearch"
                               placeholder="🔍 {{ $isAr ? 'ابحث باسم الصنف، السلة، التصنيف أو الحجم...' : 'Search item, basket, category or size...' }}"
                               class="w-full rounded-xl border border-sanad-border bg-white px-3.5 py-2 text-xs font-semibold focus:border-sanad-primary focus:outline-none">
                    </div>
                    <div class="sm:col-span-3">
                        <select wire:model.live="itemTypeFilter" class="w-full rounded-xl border border-sanad-border bg-white px-3 py-2 text-xs font-bold text-sanad-primary">
                            <option value="all">{{ $isAr ? 'الكل (سلال وأصناف)' : 'All (Baskets & Items)' }}</option>
                            <option value="basket">{{ $isAr ? '🎁 سلال جاهزة فقط' : '🎁 Ready Baskets Only' }}</option>
                            <option value="single_item">{{ $isAr ? '📦 أصناف فردية فقط' : '📦 Individual Items Only' }}</option>
                        </select>
                    </div>
                    <div class="sm:col-span-2">
                        <select wire:model.live="itemCategoryFilterId" class="w-full rounded-xl border border-sanad-border bg-white px-3 py-2 text-xs font-bold">
                            <option value="">{{ $isAr ? 'كل التصنيفات' : 'All Categories' }}</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->localized('name') }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="sm:col-span-2">
                        <button type="button" wire:click="resetItemFilters"
                                class="w-full py-2 rounded-xl border border-sanad-border bg-white text-xs font-bold text-slate-600 hover:border-sanad-primary hover:text-sanad-primary transition">
                            ↺ {{ $isAr ? 'إعادة ضبط' : 'Reset' }}
                        </button>
                    </div>
                </div>

                <!-- Ready Baskets & Individual Items Table -->
                <div class="overflow-x-auto max-h-[420px] border border-sanad-border rounded-2xl">
                    <table class="w-full text-xs sm:text-sm">
                        <thead class="bg-sanad-surface text-xs text-slate-500 sticky top-0 z-10">
                            <tr>
                                <th class="px-4 py-3 text-center w-12">✓</th>
                                <th class="px-4 py-3 text-start">{{ $isAr ? 'الصنف / السلة' : 'Item / Basket' }}</th>
                                <th class="px-4 py-3 text-center">{{ $isAr ? 'النوع' : 'Type' }}</th>
                                <th class="px-4 py-3 text-start">{{ $isAr ? 'التصنيف' : 'Category' }}</th>
                                <th class="px-4 py-3 text-center">{{ $isAr ? 'الحجم / السعة' : 'Size' }}</th>
                                <th class="px-4 py-3 text-center">{{ $isAr ? 'السعر (NIS ₪)' : 'Price (₪)' }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-sanad-border bg-white">
                            @forelse($items as $it)
                                @php
                                    $isPicked = in_array($it->id, array_map('intval', $selectedItemIds), true);
                                    $isBasketRow = in_array($it->type, ['basket', 'custom_basket'], true);
                                @endphp
                                <tr class="transition {{ $isPicked ? 'bg-sanad-primaryLight/45' : 'hover:bg-sanad-surface/60' }}">
                                    <td class="px-4 py-2.5 text-center">
                                        <input type="checkbox" wire:model.live="selectedItemIds" value="{{ $it->id }}"
                                               class="w-4 h-4 rounded border-slate-300 text-sanad-primary focus:ring-sanad-primary cursor-pointer">
                                    </td>
                                    <td class="px-4 py-2.5 text-start">
                                        <div class="flex items-center gap-3">
                                            <img src="{{ $it->imageUrl() }}" alt="{{ $it->localized('name') }}"
                                                 class="w-10 h-10 rounded-xl object-cover border border-sanad-border shrink-0">
                                            <div>
                                                <div class="font-extrabold text-sanad-primary">{{ $it->localized('name') }}</div>
                                                @if($it->short_desc_ar && $isBasketRow)
                                                    <div class="text-[11px] text-slate-500 line-clamp-1">{{ $it->localized('short_desc') }}</div>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-2.5 text-center">
                                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-extrabold {{ $isBasketRow ? 'bg-sanad-goldLight text-sanad-goldDark' : 'bg-sanad-primaryLight text-sanad-primary' }}">
                                            {{ $isBasketRow ? ($isAr ? '🎁 سلة جاهزة' : '🎁 Basket') : ($isAr ? '📦 صنف فردي' : '📦 Item') }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-2.5 text-start text-xs font-bold text-slate-600">
                                        {{ $it->category?->localized('name') ?? '—' }}
                                    </td>
                                    <td class="px-4 py-2.5 text-center">
                                        @if($it->unit_size_ar || $it->unit_size_en)
                                            <span class="px-2 py-0.5 rounded-full bg-slate-100 border border-slate-200 text-[11px] font-bold text-slate-600">
                                                {{ $isAr ? ($it->unit_size_ar ?: $it->unit_size_en) : ($it->unit_size_en ?: $it->unit_size_ar) }}
                                            </span>
                                        @else
                                            <span class="text-slate-400 text-xs">—</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-2.5 text-center font-black text-sanad-emerald">
                                        <span class="ltr-num">₪{{ number_format(round((float) $it->price_usd * $nisRate, 2), 2) }}</span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-4 py-10 text-center text-slate-400 text-xs">
                                        {{ $isAr ? 'لا توجد سلال أو أصناف مطابقة لخيارات البحث والفلترة.' : 'No baskets or items match your filters.' }}
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="flex justify-end pt-4 border-t border-sanad-border">
                <button type="button" wire:click="nextStep"
                        class="px-7 py-2.5 rounded-xl bg-sanad-primary text-white text-xs sm:text-sm font-extrabold hover:bg-sanad-primaryDark transition shadow-sm">
                    {{ $isAr ? 'التالي: العنوان والمحافظات ←' : 'Next: Address & Governorates →' }}
                </button>
            </div>
        </div>

    <!-- ==================== STEP 2: ADDRESS & TARGET GOVERNORATES ==================== -->
    @elseif($currentStep === 2)
        <div class="bg-white rounded-3xl border border-sanad-border p-6 shadow-sm space-y-6">
            <div class="border-b border-sanad-border pb-4">
                <span class="text-xs font-extrabold text-sanad-gold">{{ $isAr ? 'الخطوة 2 من 5' : 'Step 2 of 5' }}</span>
                <h1 class="text-lg sm:text-xl font-black text-sanad-primary mt-0.5">
                    📍 {{ $isAr ? 'العنوان وتحديد محافظات التوزيع' : 'Distribution Address & Governorates' }}
                </h1>
                <p class="text-xs text-slate-500 mt-1">
                    {{ $isAr ? 'حدد محافظة واحدة أو عدة محافظات مستهدفة في قطاع غزة، وأدخل تفاصيل عنوان أو نقطة التوزيع.' : 'Select one or more target governorates in Gaza and specify the distribution location.' }}
                </p>
            </div>

            <div class="space-y-3">
                <label class="block text-xs font-extrabold text-sanad-primary">
                    {{ $isAr ? 'اختر محافظة أو محافظات التوزيع *' : 'Target Distribution Governorate(s) *' }}
                </label>
                @error('selectedGovernorateIds') <p class="text-xs text-red-600 font-bold">{{ $message }}</p> @enderror

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                    @foreach($governorates as $gov)
                        @php $isGovChecked = in_array($gov->id, array_map('intval', $selectedGovernorateIds), true); @endphp
                        <label class="flex items-center gap-3 p-4 rounded-2xl border cursor-pointer transition {{ $isGovChecked ? 'border-sanad-primary bg-sanad-primaryLight/60 ring-2 ring-sanad-primary/15 shadow-sm' : 'border-sanad-border bg-sanad-surface/50 hover:border-sanad-primary/50' }}">
                            <input type="checkbox" wire:model.live="selectedGovernorateIds" value="{{ $gov->id }}"
                                   class="w-4 h-4 rounded border-slate-300 text-sanad-primary focus:ring-sanad-primary">
                            <span class="text-sm font-black text-sanad-primary">{{ $gov->localized('name') }}</span>
                        </label>
                    @endforeach
                </div>
            </div>

            <div>
                <label class="block text-xs font-extrabold text-slate-600 mb-1.5">
                    {{ $isAr ? 'العنوان التفصيلي / منطقة التوزيع (اختياري)' : 'Detailed Distribution Address / Area (Optional)' }}
                </label>
                <textarea wire:model="distributionAddress" rows="3"
                          placeholder="{{ $isAr ? 'مثال: مركز توزيع المؤسسة - شارع الجلاء / أو توصيل لمنازل المستفيدين في الأحياء المحددة...' : 'e.g. Distribution hub address or neighborhood delivery details...' }}"
                          class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-4 py-3 text-sm font-medium focus:border-sanad-primary focus:outline-none"></textarea>
            </div>

            <div class="flex items-center justify-between pt-4 border-t border-sanad-border">
                <button type="button" wire:click="prevStep"
                        class="px-5 py-2.5 rounded-xl border border-sanad-border bg-white text-xs sm:text-sm font-extrabold text-slate-600 hover:border-sanad-primary transition">
                    {{ $isAr ? '→ السابق' : '← Previous' }}
                </button>
                <button type="button" wire:click="nextStep"
                        class="px-7 py-2.5 rounded-xl bg-sanad-primary text-white text-xs sm:text-sm font-extrabold hover:bg-sanad-primaryDark transition shadow-sm">
                    {{ $isAr ? 'التالي: تحديد المستفيدين ←' : 'Next: Select Beneficiaries →' }}
                </button>
            </div>
        </div>

    <!-- ==================== STEP 3: BENEFICIARIES (REGISTRY OR EXCEL MATCHING) ==================== -->
    @elseif($currentStep === 3)
        <div class="bg-white rounded-3xl border border-sanad-border p-6 shadow-sm space-y-5">
            <div class="border-b border-sanad-border pb-4 flex flex-wrap items-center justify-between gap-3">
                <div>
                    <span class="text-xs font-extrabold text-sanad-gold">{{ $isAr ? 'الخطوة 3 من 5' : 'Step 3 of 5' }}</span>
                    <h1 class="text-lg sm:text-xl font-black text-sanad-primary mt-0.5">
                        👨‍👩‍👧‍👦 {{ $isAr ? 'تحديد بيانات المستفيدين (من جدول الأسر أو استيراد Excel)' : 'Select Beneficiaries (Registry or Excel Import)' }}
                    </h1>
                </div>
                <span class="px-3.5 py-1.5 rounded-full bg-sanad-emeraldLight text-sanad-emerald text-xs font-black ltr-num">
                    {{ $isAr ? 'المحدّدون حالياً:' : 'Selected:' }} {{ count($selectedKeys) }}
                </span>
            </div>

            @error('selectedKeys')
                <div class="rounded-xl bg-red-50 border border-red-200 text-red-700 px-4 py-2.5 text-xs font-bold">{{ $message }}</div>
            @enderror

            <!-- Source Switcher Tabs -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <button type="button" wire:click="$set('recipientSourceMode', 'registry')"
                        class="p-4 rounded-2xl border text-start transition {{ $recipientSourceMode === 'registry' ? 'border-sanad-primary bg-sanad-primaryLight/60 ring-2 ring-sanad-primary/15' : 'border-sanad-border bg-sanad-surface/50 hover:border-sanad-primary/50' }}">
                    <div class="text-sm font-black text-sanad-primary">📋 {{ $isAr ? 'الاختيار من جدول أسر المؤسسة' : 'Choose from Organization Families' }}</div>
                    <div class="text-[11px] text-slate-500 mt-0.5">{{ $isAr ? 'تحديد المستفيدين من المرشحين والمستفيدين السابقين المسجلين لدى المؤسسة.' : 'Pick from candidates and previous beneficiaries.' }}</div>
                </button>
                <button type="button" wire:click="$set('recipientSourceMode', 'excel')"
                        class="p-4 rounded-2xl border text-start transition {{ $recipientSourceMode === 'excel' ? 'border-sanad-gold bg-sanad-goldLight/60 ring-2 ring-sanad-gold/20' : 'border-sanad-border bg-sanad-surface/50 hover:border-sanad-gold/50' }}">
                    <div class="text-sm font-black text-sanad-goldDark">⬆ {{ $isAr ? 'استيراد ملف Excel مع المطابقة التلقائية' : 'Import Excel File with Auto-Matching' }}</div>
                    <div class="text-[11px] text-slate-500 mt-0.5">{{ $isAr ? 'رفع ملف (.xlsx أو .csv) ومطابقة الأسماء مع الأسر المسجلة لمنع التكرار.' : 'Upload .xlsx / .csv and compare against existing families.' }}</div>
                </button>
            </div>

            @if($recipientSourceMode === 'excel')
                <!-- Excel Import & Matching Panel -->
                <div class="rounded-2xl border border-sanad-gold/50 bg-sanad-goldLight/20 p-5 space-y-4">
                    @if($wizardError)
                        <div class="rounded-xl bg-red-50 border border-red-200 text-red-700 px-4 py-2.5 text-xs font-bold">{{ $wizardError }}</div>
                    @endif

                    @if($excelStage === 1)
                        <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
                            <div class="md:col-span-8">
                                <label class="block text-xs font-extrabold text-slate-600 mb-1.5">
                                    {{ $isAr ? 'اختر أي ملف Excel (.xlsx أو .csv) — ستتمكن من تحديد وربط الأعمدة في الخطوة التالية' : 'Select any Excel (.xlsx / .csv) file — you can map its columns next' }}
                                </label>
                                <input type="file" wire:model="excelFile" accept=".xlsx,.csv,.txt"
                                       class="w-full rounded-xl border border-sanad-border bg-white px-3.5 py-2.5 text-xs">
                                @error('excelFile') <span class="text-xs text-red-600 font-bold mt-1 block">{{ $message }}</span> @enderror
                            </div>
                            <div class="md:col-span-4 flex items-center gap-2">
                                <button type="button" wire:click="analyzeUploadedFile" wire:loading.attr="disabled"
                                        class="flex-1 py-2.5 rounded-xl bg-sanad-primary text-white text-xs font-extrabold hover:bg-sanad-primaryDark transition">
                                    <span wire:loading.remove wire:target="analyzeUploadedFile">{{ $isAr ? 'قراءة أعمدة الملف ←' : 'Read File Columns →' }}</span>
                                    <span wire:loading wire:target="analyzeUploadedFile">{{ $isAr ? 'جاري قراءة الملف...' : 'Reading file...' }}</span>
                                </button>
                                <a href="{{ route('organization.template') }}" class="px-3 py-2.5 rounded-xl border border-sanad-border bg-white text-xs font-bold text-sanad-primary hover:bg-sanad-surface">
                                    ⬇ {{ $isAr ? 'نموذج' : 'Sample' }}
                                </a>
                            </div>
                        </div>

                    @elseif($excelStage === 2)
                        <!-- Adaptive Column Mapping Stage -->
                        <div class="space-y-4">
                            <div class="flex flex-wrap items-center justify-between gap-3 bg-white rounded-xl p-3.5 border border-sanad-border">
                                <div>
                                    <div class="text-xs sm:text-sm font-black text-sanad-primary">
                                        🔀 {{ $isAr ? 'مطابقة أعمدة الملف المرفوع مع حقول المستفيدين' : 'Map Uploaded Columns to Beneficiary Fields' }}
                                    </div>
                                    <div class="text-[11px] text-slate-500 mt-0.5">
                                        {{ $isAr ? 'اختر العمود المقابل لكل حقل من أعمدة ملف Excel الذي قمت برفعه (تم التعرّف التلقائي المبدئي ويمكنك التعديل).' : 'Match each field to the corresponding column in your Excel file.' }}
                                    </div>
                                </div>
                                <label class="inline-flex items-center gap-2 text-xs font-extrabold text-sanad-primary cursor-pointer bg-sanad-surface px-3 py-1.5 rounded-xl border border-sanad-border">
                                    <input type="checkbox" wire:model.live="excelHasHeaderRow" class="rounded border-slate-300 text-sanad-primary focus:ring-sanad-primary">
                                    <span>{{ $isAr ? 'الصف الأول يحتوي على عناوين الأعمدة' : 'First row contains column headers' }}</span>
                                </label>
                            </div>

                            <!-- Column Mapping Selectors -->
                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 bg-white rounded-2xl p-4 border border-sanad-border">
                                <div>
                                    <label class="block text-[11px] font-extrabold text-sanad-primary mb-1">
                                        {{ $isAr ? 'اسم المستفيد *' : 'Recipient Name *' }}
                                    </label>
                                    <select wire:model="mapNameCol" class="w-full rounded-xl border border-sanad-primary/40 bg-sanad-surface px-3 py-2 text-xs font-bold focus:border-sanad-primary focus:outline-none">
                                        <option value="">{{ $isAr ? '— اختر العمود —' : '— Select Column —' }}</option>
                                        @foreach($excelHeaders as $colIdx => $colLabel)
                                            <option value="{{ $colIdx }}">{{ $colLabel }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div>
                                    <label class="block text-[11px] font-extrabold text-sanad-primary mb-1">
                                        {{ $isAr ? 'رقم الجوال *' : 'Mobile Number *' }}
                                    </label>
                                    <select wire:model="mapPhoneCol" class="w-full rounded-xl border border-sanad-primary/40 bg-sanad-surface px-3 py-2 text-xs font-bold focus:border-sanad-primary focus:outline-none">
                                        <option value="">{{ $isAr ? '— اختر العمود —' : '— Select Column —' }}</option>
                                        @foreach($excelHeaders as $colIdx => $colLabel)
                                            <option value="{{ $colIdx }}">{{ $colLabel }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div>
                                    <label class="block text-[11px] font-bold text-slate-600 mb-1">
                                        {{ $isAr ? 'رقم الهوية (اختياري)' : 'National ID (Optional)' }}
                                    </label>
                                    <select wire:model="mapNationalIdCol" class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3 py-2 text-xs font-semibold focus:border-sanad-primary focus:outline-none">
                                        <option value="">{{ $isAr ? '— غير موجود —' : '— Not Mapped —' }}</option>
                                        @foreach($excelHeaders as $colIdx => $colLabel)
                                            <option value="{{ $colIdx }}">{{ $colLabel }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div>
                                    <label class="block text-[11px] font-bold text-slate-600 mb-1">
                                        {{ $isAr ? 'المحافظة (اختياري)' : 'Governorate (Optional)' }}
                                    </label>
                                    <select wire:model="mapGovernorateCol" class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3 py-2 text-xs font-semibold focus:border-sanad-primary focus:outline-none">
                                        <option value="">{{ $isAr ? '— استخدام المحافظة المختارة —' : '— Default Gov —' }}</option>
                                        @foreach($excelHeaders as $colIdx => $colLabel)
                                            <option value="{{ $colIdx }}">{{ $colLabel }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div>
                                    <label class="block text-[11px] font-bold text-slate-600 mb-1">
                                        {{ $isAr ? 'العنوان (اختياري)' : 'Address (Optional)' }}
                                    </label>
                                    <select wire:model="mapAddressCol" class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3 py-2 text-xs font-semibold focus:border-sanad-primary focus:outline-none">
                                        <option value="">{{ $isAr ? '— غير موجود —' : '— Not Mapped —' }}</option>
                                        @foreach($excelHeaders as $colIdx => $colLabel)
                                            <option value="{{ $colIdx }}">{{ $colLabel }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <!-- Live Preview of First 3 Data Rows -->
                            @php
                                $previewRows = $excelHasHeaderRow ? array_slice($excelRawRows, 1, 3) : array_slice($excelRawRows, 0, 3);
                            @endphp
                            @if(!empty($previewRows))
                                <div class="rounded-xl border border-sanad-border bg-white overflow-hidden">
                                    <div class="px-3.5 py-2 bg-sanad-surface border-b border-sanad-border text-[11px] font-extrabold text-slate-500">
                                        👁 {{ $isAr ? 'معاينة أول 3 صفوف من الملف المرفوع:' : 'Preview of first 3 rows from your file:' }}
                                    </div>
                                    <div class="overflow-x-auto">
                                        <table class="w-full text-[11px]">
                                            <thead class="bg-sanad-surface/60 text-slate-500 border-b border-sanad-border">
                                                <tr>
                                                    @foreach($excelHeaders as $colLabel)
                                                        <th class="px-3 py-2 text-start font-extrabold whitespace-nowrap">{{ $colLabel }}</th>
                                                    @endforeach
                                                </tr>
                                            </thead>
                                            <tbody class="divide-y divide-sanad-border/70">
                                                @foreach($previewRows as $pRow)
                                                    <tr>
                                                        @foreach($pRow as $cell)
                                                            <td class="px-3 py-2 text-slate-700 whitespace-nowrap">{{ $cell !== '' ? $cell : '—' }}</td>
                                                        @endforeach
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            @endif

                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <button type="button" wire:click="$set('excelStage', 1)"
                                        class="px-4 py-2 rounded-xl border border-sanad-border bg-white text-xs font-bold text-slate-600 hover:border-sanad-primary transition">
                                    → {{ $isAr ? 'تغيير الملف' : 'Change File' }}
                                </button>
                                <button type="button" wire:click="applyColumnMappingAndCompare" wire:loading.attr="disabled"
                                        class="px-6 py-2.5 rounded-xl bg-sanad-primary text-white text-xs font-extrabold hover:bg-sanad-primaryDark transition shadow-sm">
                                    <span wire:loading.remove wire:target="applyColumnMappingAndCompare">✓ {{ $isAr ? 'تطبيق اختيار الأعمدة ومطابقة الأسماء' : 'Apply Mapping & Match Rows' }}</span>
                                    <span wire:loading wire:target="applyColumnMappingAndCompare">{{ $isAr ? 'جاري المطابقة...' : 'Matching...' }}</span>
                                </button>
                            </div>
                        </div>

                    @else
                        <div class="flex flex-wrap items-center justify-between gap-2 bg-white rounded-xl p-3 border border-sanad-border">
                            <div class="flex flex-wrap gap-1.5 text-[11px] font-bold">
                                <span class="px-2.5 py-0.5 rounded-full bg-sanad-emeraldLight text-sanad-emerald">● {{ $isAr ? 'جديد' : 'New' }}</span>
                                <span class="px-2.5 py-0.5 rounded-full bg-sanad-goldLight text-sanad-goldDark">● {{ $isAr ? 'مستفيد سابق' : 'Previous' }}</span>
                                <span class="px-2.5 py-0.5 rounded-full bg-sanad-primaryLight text-sanad-primary">● {{ $isAr ? 'مرشح مسجل' : 'Candidate' }}</span>
                                <span class="px-2.5 py-0.5 rounded-full bg-red-50 text-red-600">● {{ $isAr ? 'مكرر / خطأ' : 'Duplicate' }}</span>
                            </div>
                            <div class="flex gap-1.5">
                                <button type="button" wire:click="wizardSelectOnlyNew" class="px-3 py-1 rounded-lg bg-sanad-emerald text-white text-xs font-bold">{{ $isAr ? 'تحديد الجدد فقط' : 'New Only' }}</button>
                                <button type="button" wire:click="wizardSelectAllValid" class="px-3 py-1 rounded-lg border border-sanad-border text-sanad-primary text-xs font-bold">{{ $isAr ? 'كل الصالحين' : 'All Valid' }}</button>
                            </div>
                        </div>

                        <div class="overflow-x-auto max-h-64 border border-sanad-border rounded-xl bg-white">
                            <table class="w-full text-xs">
                                <thead class="bg-sanad-surface text-slate-500 sticky top-0">
                                    <tr>
                                        <th class="px-3 py-2 text-center">✓</th>
                                        <th class="px-3 py-2 text-start">{{ $isAr ? 'الاسم' : 'Name' }}</th>
                                        <th class="px-3 py-2 text-start">{{ $isAr ? 'الجوال' : 'Phone' }}</th>
                                        <th class="px-3 py-2 text-start">{{ $isAr ? 'المحافظة' : 'Governorate' }}</th>
                                        <th class="px-3 py-2 text-start">{{ $isAr ? 'نتيجة المطابقة' : 'Match Result' }}</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-sanad-border">
                                    @foreach($comparedRows as $idx => $row)
                                        @php
                                            $isBlocked = in_array($row['match_status'], ['invalid', 'duplicate_in_file'], true);
                                            $pill = match($row['match_status']) {
                                                'new' => 'bg-sanad-emeraldLight text-sanad-emerald',
                                                'previous_beneficiary' => 'bg-sanad-goldLight text-sanad-goldDark',
                                                'existing_candidate' => 'bg-sanad-primaryLight text-sanad-primary',
                                                default => 'bg-red-50 text-red-600',
                                            };
                                        @endphp
                                        <tr class="transition {{ $isBlocked ? 'opacity-60 bg-red-50/30' : 'cursor-pointer select-none hover:bg-sanad-surface/60' }}"
                                            @if(!$isBlocked)
                                                onclick="if (event.target.tagName !== 'INPUT') { const cb = this.querySelector('input[type=checkbox]'); if (cb) cb.click(); }"
                                            @endif>
                                            <td class="px-3 py-2 text-center">
                                                @if(!$isBlocked)
                                                    <input type="checkbox" wire:model.live="wizardSelectedIndices" value="{{ $idx }}" class="rounded border-sanad-border text-sanad-emerald cursor-pointer">
                                                @else
                                                    <span class="text-red-500 font-bold">✕</span>
                                                @endif
                                            </td>
                                            <td class="px-3 py-2 font-bold text-sanad-primary">{{ $row['name'] ?: '—' }}</td>
                                            <td class="px-3 py-2 font-bold ltr-num">{{ $row['phone'] }}</td>
                                            <td class="px-3 py-2">{{ $row['governorate_name'] }}</td>
                                            <td class="px-3 py-2"><span class="px-2 py-0.5 rounded-full font-bold {{ $pill }}">{{ $row['match_note'] }}</span></td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div class="flex items-center gap-2">
                                <button type="button" wire:click="$set('excelStage', 2)" class="px-4 py-2 rounded-xl border border-sanad-border bg-white text-xs font-bold text-sanad-primary hover:bg-sanad-surface">{{ $isAr ? '← تعديل اختيار الأعمدة' : '← Adjust Columns' }}</button>
                                <button type="button" wire:click="$set('excelStage', 1)" class="px-4 py-2 rounded-xl border border-sanad-border bg-white text-xs font-bold text-slate-600">{{ $isAr ? 'رفع ملف آخر' : 'Upload Another' }}</button>
                            </div>
                            <button type="button" wire:click="mergeWizardSelection" class="px-5 py-2 rounded-xl bg-sanad-emerald text-white text-xs font-extrabold">
                                ✓ {{ $isAr ? 'دمج الأسماء المختارة في الحملة' : 'Merge Selected' }} ({{ count($wizardSelectedIndices) }})
                            </button>
                        </div>
                    @endif
                </div>
            @else
                <!-- Organization Families Registry Table -->
                <div class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-center">
                    <div class="sm:col-span-4">
                        <select wire:model.live="filterSource" class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3 py-2 text-xs font-bold">
                            <option value="all">{{ $isAr ? 'كل المصادر (مرشحين + سابقين + Excel)' : 'All Sources' }}</option>
                            <option value="candidate">{{ $isAr ? 'مرشحين جدد فقط' : 'Candidates Only' }}</option>
                            <option value="previous_beneficiary">{{ $isAr ? 'مستفيدين سابقين فقط' : 'Previous Beneficiaries' }}</option>
                            <option value="imported">{{ $isAr ? 'مستوردين من Excel' : 'Imported from Excel' }}</option>
                        </select>
                    </div>
                    <div class="sm:col-span-5">
                        <input type="text" wire:model.live.debounce.250ms="search" placeholder="🔍 {{ $isAr ? 'بحث بالاسم أو الجوال...' : 'Search name or phone...' }}"
                               class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3.5 py-2 text-xs font-semibold">
                    </div>
                    <div class="sm:col-span-3 flex gap-1.5">
                        <button type="button" wire:click="selectAllFiltered" class="flex-1 py-2 rounded-xl bg-sanad-primaryLight text-sanad-primary text-xs font-extrabold hover:bg-sanad-primary hover:text-white transition">
                            {{ $isAr ? 'تحديد الكل' : 'Select All' }}
                        </button>
                        <button type="button" wire:click="clearSelection" class="px-3 py-2 rounded-xl border border-sanad-border text-xs font-bold text-slate-500">✕</button>
                    </div>
                </div>

                <div class="overflow-x-auto max-h-80 border border-sanad-border rounded-2xl">
                    <table class="w-full text-xs sm:text-sm">
                        <thead class="bg-sanad-surface text-xs text-slate-500 sticky top-0">
                            <tr>
                                <th class="px-4 py-2.5 text-center w-10">✓</th>
                                <th class="px-4 py-2.5 text-start">{{ $isAr ? 'الاسم' : 'Recipient' }}</th>
                                <th class="px-4 py-2.5 text-start">{{ $isAr ? 'الجوال' : 'Phone' }}</th>
                                <th class="px-4 py-2.5 text-start">{{ $isAr ? 'المحافظة' : 'Governorate' }}</th>
                                <th class="px-4 py-2.5 text-center">{{ $isAr ? 'المصدر' : 'Source' }}</th>
                                <th class="px-4 py-2.5 text-center">{{ $isAr ? 'استفادات سابقة' : 'Prev.' }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-sanad-border">
                            @forelse($filteredPool as $row)
                                @php $isChecked = in_array($row['key'], $selectedKeys, true); @endphp
                                <tr class="transition cursor-pointer select-none {{ $isChecked ? 'bg-sanad-emeraldLight/40' : 'hover:bg-sanad-surface/60' }}"
                                    onclick="if (event.target.tagName !== 'INPUT') { const cb = this.querySelector('input[type=checkbox]'); if (cb) cb.click(); }">
                                    <td class="px-4 py-2.5 text-center">
                                        <input type="checkbox" wire:model.live="selectedKeys" value="{{ $row['key'] }}"
                                               class="w-4 h-4 rounded border-sanad-border text-sanad-emerald focus:ring-sanad-emerald cursor-pointer">
                                    </td>
                                    <td class="px-4 py-2.5 font-extrabold text-sanad-primary">{{ $row['name'] }}</td>
                                    <td class="px-4 py-2.5 text-xs font-bold text-slate-600 ltr-num">{{ $row['phone'] }}</td>
                                    <td class="px-4 py-2.5">{{ $row['governorate_name'] }}</td>
                                    <td class="px-4 py-2.5 text-center">
                                        @if($row['source'] === 'imported')
                                            <span class="px-2 py-0.5 rounded-full bg-sanad-goldLight text-sanad-goldDark text-[11px] font-extrabold">Excel</span>
                                        @elseif($row['source'] === 'candidate')
                                            <span class="px-2 py-0.5 rounded-full bg-sanad-emeraldLight text-sanad-emerald text-[11px] font-extrabold">{{ $isAr ? 'مرشح جديد' : 'Candidate' }}</span>
                                        @else
                                            <span class="px-2 py-0.5 rounded-full bg-sanad-primaryLight text-sanad-primary text-[11px] font-extrabold">{{ $isAr ? 'مستفيد سابق' : 'Previous' }}</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-2.5 text-center font-black ltr-num">{{ $row['previous_count'] }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-4 py-8 text-center text-slate-400 text-xs">
                                        {{ $isAr ? 'لا توجد أسر مطابقة للمحافظات المختارة. يمكنك التبديل إلى «استيراد ملف Excel» لإضافة مستفيدين.' : 'No matching families in selected governorates. Switch to Excel Import to upload a list.' }}
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            @endif

            <div class="flex items-center justify-between pt-4 border-t border-sanad-border">
                <button type="button" wire:click="prevStep"
                        class="px-5 py-2.5 rounded-xl border border-sanad-border bg-white text-xs sm:text-sm font-extrabold text-slate-600 hover:border-sanad-primary transition">
                    {{ $isAr ? '→ السابق' : '← Previous' }}
                </button>
                <button type="button" wire:click="nextStep"
                        class="px-7 py-2.5 rounded-xl bg-sanad-primary text-white text-xs sm:text-sm font-extrabold hover:bg-sanad-primaryDark transition shadow-sm">
                    {{ $isAr ? 'التالي: آلية التسليم ←' : 'Next: Delivery Mechanism →' }}
                </button>
            </div>
        </div>

    <!-- ==================== STEP 4: DELIVERY MECHANISM ("آلية التسليم") ==================== -->
    @elseif($currentStep === 4)
        <div class="bg-white rounded-3xl border border-sanad-border p-6 shadow-sm space-y-6">
            <div class="border-b border-sanad-border pb-4">
                <span class="text-xs font-extrabold text-sanad-gold">{{ $isAr ? 'الخطوة 4 من 5' : 'Step 4 of 5' }}</span>
                <h1 class="text-lg sm:text-xl font-black text-sanad-primary mt-0.5">
                    🏪 {{ $isAr ? 'آلية التسليم' : 'Delivery Mechanism' }}
                </h1>
                <p class="text-xs text-slate-500 mt-1">
                    {{ $isAr ? 'حدد الموزع الميداني / المتجر المعتمد لتسليم الحملة، واختر ما إذا كنت ترغب بإرسال رسائل SMS للمستفيدين.' : 'Select the field distributor and choose whether to notify beneficiaries via SMS.' }}
                </p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-5 items-stretch">
                <!-- Right Box (RTL): Delivery via Field Distributor -->
                <div class="rounded-2xl border border-sanad-primary/25 bg-sanad-primaryLight/35 p-5 space-y-4 flex flex-col justify-between">
                    <div class="space-y-4">
                        <div class="flex items-center gap-2 text-sm font-black text-sanad-primary">
                            <span>🏪</span>
                            <span>{{ $isAr ? 'التسليم عبر موزع ميداني / متجر معتمد' : 'Handover via Field Distributor / Partner Store' }}</span>
                        </div>
                        <div>
                            <label class="block text-xs font-extrabold text-slate-600 mb-1.5">{{ $isAr ? 'اختر الموزع الميداني المسؤول عن التسليم *' : 'Select Field Distributor *' }}</label>
                            <select wire:model.live="distributorId"
                                    class="w-full rounded-xl border border-sanad-border bg-white px-4 py-3 text-sm font-bold text-sanad-primary focus:border-sanad-primary focus:outline-none">
                                <option value="">{{ $isAr ? '— اختر الموزع الميداني / المتجر المعتمد —' : '— Select Field Distributor —' }}</option>
                                @foreach($distributors as $dist)
                                    <option value="{{ $dist->id }}">
                                        {{ $dist->name }}@if($dist->organization_name) ({{ $dist->organization_name }})@endif
                                    </option>
                                @endforeach
                            </select>
                            @error('distributorId') <p class="text-xs text-red-600 font-bold mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>

                <!-- Left Box (RTL): SMS Notification Option (Distinct Darker Card + Toggle Switch + Inactive State) -->
                @php $smsActive = $hasSmsPermission && $sendSms; @endphp
                <div class="rounded-2xl border p-5 space-y-4 transition-all duration-300 {{ $smsActive ? 'bg-gradient-to-br from-[#083D37] to-[#0F6A5F] border-[#083D37] text-white shadow-md' : 'bg-slate-100 border-slate-200 text-slate-500 opacity-75' }}">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <div class="flex items-center gap-2 text-sm font-black {{ $smsActive ? 'text-white' : 'text-slate-500' }}">
                                <span>💬</span>
                                <span>{{ $isAr ? 'إرسال رسائل SMS تلقائية للمستفيدين' : 'Send Automatic SMS to Beneficiaries' }}</span>
                            </div>
                            <p class="text-xs mt-1 leading-relaxed {{ $smsActive ? 'text-white/80' : 'text-slate-400' }}">
                                @if($hasSmsPermission)
                                    {{ $smsActive
                                        ? ($isAr ? 'مفعّل — سيتم إشعار كل أسرة مستفيدة عبر رسالة نصية SMS بتفاصيل استلام الطرد.' : 'Enabled — each beneficiary will receive an SMS with pickup details.')
                                        : ($isAr ? 'معطّل — لن يتم إرسال رسائل SMS تلقائية لهذه الحملة.' : 'Disabled — no automatic SMS will be sent for this campaign.') }}
                                @else
                                    {{ $isAr ? 'خدمة رسائل SMS غير مفعّلة لصلاحيات حساب المؤسسة حالياً (تُفعّل من إدارة المنصة).' : 'SMS service permission is not enabled for this organization account.' }}
                                @endif
                            </p>
                        </div>

                        <!-- Toggle Switch Button -->
                        <button type="button"
                                role="switch"
                                aria-checked="{{ $smsActive ? 'true' : 'false' }}"
                                @if($hasSmsPermission) wire:click="$toggle('sendSms')" @endif
                                @disabled(!$hasSmsPermission)
                                class="relative inline-flex h-7 w-12 shrink-0 items-center rounded-full transition-colors duration-200 focus:outline-none focus:ring-2 focus:ring-sanad-gold/60 {{ !$hasSmsPermission ? 'cursor-not-allowed bg-slate-300' : ($smsActive ? 'cursor-pointer bg-sanad-gold' : 'cursor-pointer bg-slate-300') }}">
                            <span class="sr-only">{{ $isAr ? 'تفعيل أو تعطيل رسائل SMS' : 'Toggle SMS Notifications' }}</span>
                            <span class="inline-block h-5 w-5 transform rounded-full bg-white shadow-md transition-transform duration-200 {{ $smsActive ? ($isAr ? '-translate-x-6' : 'translate-x-6') : ($isAr ? '-translate-x-1' : 'translate-x-1') }}"></span>
                        </button>
                    </div>

                    <div class="{{ !$smsActive ? 'pointer-events-none opacity-60' : '' }}">
                        <label class="block text-xs font-extrabold mb-1.5 {{ $smsActive ? 'text-white/90' : 'text-slate-400' }}">
                            {{ $isAr ? 'نص رسالة SMS المرسلة للمستفيدين' : 'SMS Message Body' }}
                        </label>
                        <textarea wire:model="smsMessage" rows="3" @disabled(!$smsActive)
                                  class="w-full rounded-xl border px-4 py-2.5 text-xs sm:text-sm font-medium focus:outline-none transition {{ $smsActive ? 'border-white/25 bg-white/95 text-sanad-slate focus:border-sanad-gold' : 'border-slate-200 bg-slate-200/70 text-slate-400 cursor-not-allowed' }}"></textarea>
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-between pt-4 border-t border-sanad-border">
                <button type="button" wire:click="prevStep"
                        class="px-5 py-2.5 rounded-xl border border-sanad-border bg-white text-xs sm:text-sm font-extrabold text-slate-600 hover:border-sanad-primary transition">
                    {{ $isAr ? '→ السابق' : '← Previous' }}
                </button>
                <button type="button" wire:click="nextStep"
                        class="px-7 py-2.5 rounded-xl bg-sanad-primary text-white text-xs sm:text-sm font-extrabold hover:bg-sanad-primaryDark transition shadow-sm">
                    {{ $isAr ? 'التالي: الاعتماد النهائي ←' : 'Next: Final Approval →' }}
                </button>
            </div>
        </div>

    <!-- ==================== STEP 5: FINAL APPROVAL ("الاعتماد النهائي") ==================== -->
    @elseif($currentStep === 5)
        <div class="bg-white rounded-3xl border border-sanad-border p-6 shadow-sm space-y-6">
            <div class="border-b border-sanad-border pb-4 flex flex-wrap items-center justify-between gap-3">
                <div>
                    <span class="text-xs font-extrabold text-sanad-gold">{{ $isAr ? 'الخطوة 5 من 5' : 'Step 5 of 5' }}</span>
                    <h1 class="text-lg sm:text-xl font-black text-sanad-primary mt-0.5">
                        ✓ {{ $isAr ? 'الاعتماد النهائي ومراجعة كافة تفاصيل الحملة' : 'Final Approval & Complete Campaign Review' }}
                    </h1>
                    <p class="text-xs text-slate-500 mt-1">
                        {{ $isAr ? 'راجع كافة التفاصيل (الأصناف، المحافظات، المستفيدين، وآلية التسليم) قبل اعتماد وإطلاق الحملة.' : 'Review all campaign items, recipients, and delivery details before launching.' }}
                    </p>
                </div>
                <div class="rounded-2xl bg-sanad-goldLight border border-sanad-gold/40 px-5 py-2.5 text-end">
                    <div class="text-[11px] font-bold text-sanad-goldDark">{{ $isAr ? 'التكلفة التقديرية للأصناف' : 'Est. Items Cost' }}</div>
                    <div class="text-xl font-black text-sanad-primary ltr-num">{{ $estimatedIls }}</div>
                </div>
            </div>

            <!-- 1. Campaign Header, Governorates & Delivery Mechanism Summary -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
                <div class="rounded-2xl border border-sanad-border bg-sanad-surface/60 p-4 space-y-2.5">
                    <div class="flex items-center justify-between border-b border-sanad-border pb-2">
                        <span class="text-xs font-black text-sanad-primary">📍 {{ $isAr ? 'عنوان الحملة ومحافظات التوزيع' : 'Campaign & Governorates' }}</span>
                        <button type="button" wire:click="goToStep(2)" class="text-[11px] font-extrabold text-sanad-goldDark hover:underline">
                            ✏ {{ $isAr ? 'تعديل' : 'Edit' }}
                        </button>
                    </div>
                    <div class="text-xs space-y-1.5">
                        <div><span class="text-slate-500 font-bold">{{ $isAr ? 'عنوان الحملة:' : 'Title:' }}</span> <strong class="text-sanad-primary">{{ $campaignTitle }}</strong></div>
                        <div>
                            <span class="text-slate-500 font-bold">{{ $isAr ? 'المحافظات:' : 'Governorates:' }}</span>
                            <div class="flex flex-wrap gap-1 mt-1">
                                @foreach($selectedGovernorates as $gov)
                                    <span class="px-2.5 py-0.5 rounded-lg bg-white border border-sanad-border text-[11px] font-bold text-sanad-primary">{{ $gov->localized('name') }}</span>
                                @endforeach
                            </div>
                        </div>
                        @if(trim($distributionAddress) !== '')
                            <div><span class="text-slate-500 font-bold">{{ $isAr ? 'العنوان التفصيلي:' : 'Address:' }}</span> <span class="font-semibold text-slate-700">{{ $distributionAddress }}</span></div>
                        @endif
                    </div>
                </div>

                <div class="rounded-2xl border border-sanad-border bg-sanad-surface/60 p-4 space-y-2.5">
                    <div class="flex items-center justify-between border-b border-sanad-border pb-2">
                        <span class="text-xs font-black text-sanad-primary">🏪 {{ $isAr ? 'آلية التسليم وإشعارات SMS' : 'Delivery Mechanism & SMS' }}</span>
                        <button type="button" wire:click="goToStep(4)" class="text-[11px] font-extrabold text-sanad-goldDark hover:underline">
                            ✏ {{ $isAr ? 'تعديل' : 'Edit' }}
                        </button>
                    </div>
                    <div class="text-xs space-y-1.5">
                        <div>
                            <span class="text-slate-500 font-bold">{{ $isAr ? 'آلية التسليم:' : 'Mechanism:' }}</span>
                            <strong class="text-sanad-primary">{{ $isAr ? 'عبر موزع ميداني / متجر معتمد' : 'Field Distributor / Partner Store' }}</strong>
                        </div>
                        <div>
                            <span class="text-slate-500 font-bold">{{ $isAr ? 'الموزع المعتمد:' : 'Distributor:' }}</span>
                            <strong class="text-sanad-emerald">{{ $selectedDistributor?->name ?? '—' }}</strong>
                        </div>
                        <div>
                            <span class="text-slate-500 font-bold">{{ $isAr ? 'رسائل SMS:' : 'SMS:' }}</span>
                            @if($hasSmsPermission && $sendSms)
                                <span class="px-2 py-0.5 rounded-full bg-sanad-emeraldLight text-sanad-emerald font-extrabold">{{ $isAr ? '✓ مفعّلة (سيتم الإرسال تلقائياً)' : '✓ Enabled' }}</span>
                                <div class="mt-1 p-2 rounded-xl bg-white border border-sanad-border text-[11px] text-slate-600">{{ $smsMessage }}</div>
                            @else
                                <span class="px-2 py-0.5 rounded-full bg-slate-100 text-slate-500 font-bold">{{ $isAr ? 'غير مفعّلة' : 'Disabled' }}</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- 2. Selected Items / Baskets Review Table with Direct "تعديل الأصناف المحددة" Button -->
            <div class="rounded-2xl border border-sanad-border overflow-hidden">
                <div class="px-4 py-3 bg-sanad-primaryLight/60 border-b border-sanad-border flex flex-wrap items-center justify-between gap-2">
                    <span class="text-xs sm:text-sm font-black text-sanad-primary">
                        🎁 {{ $isAr ? 'الأصناف والسلال المحددة للحملة' : 'Selected Campaign Items & Baskets' }}
                        <span class="text-xs font-bold text-slate-500 ltr-num">({{ $selectedItems->count() }})</span>
                    </span>
                    <button type="button" wire:click="goToStep(1)"
                            class="px-3.5 py-1.5 rounded-xl bg-white border border-sanad-primary/30 text-sanad-primary text-xs font-extrabold hover:bg-sanad-primary hover:text-white transition">
                        ✏ {{ $isAr ? 'تعديل الأصناف المحددة' : 'Edit Selected Items' }}
                    </button>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-xs sm:text-sm">
                        <thead class="bg-sanad-surface text-xs text-slate-500">
                            <tr>
                                <th class="px-4 py-2.5 text-start">{{ $isAr ? 'الصنف / السلة' : 'Item / Basket' }}</th>
                                <th class="px-4 py-2.5 text-center">{{ $isAr ? 'النوع' : 'Type' }}</th>
                                <th class="px-4 py-2.5 text-center">{{ $isAr ? 'الحجم / السعة' : 'Size' }}</th>
                                <th class="px-4 py-2.5 text-end">{{ $isAr ? 'السعر للأسرة (₪)' : 'Price / Family (₪)' }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-sanad-border bg-white">
                            @foreach($selectedItems as $it)
                                @php $isBasketRow = in_array($it->type, ['basket', 'custom_basket'], true); @endphp
                                <tr>
                                    <td class="px-4 py-2.5 font-extrabold text-sanad-primary">{{ $it->localized('name') }}</td>
                                    <td class="px-4 py-2.5 text-center">
                                        <span class="px-2 py-0.5 rounded-full text-[11px] font-bold {{ $isBasketRow ? 'bg-sanad-goldLight text-sanad-goldDark' : 'bg-sanad-primaryLight text-sanad-primary' }}">
                                            {{ $isBasketRow ? ($isAr ? 'سلة جاهزة' : 'Basket') : ($isAr ? 'صنف فردي' : 'Item') }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-2.5 text-center text-xs text-slate-500">{{ $it->unit_size_ar ?: '—' }}</td>
                                    <td class="px-4 py-2.5 text-end font-black text-sanad-emerald">
                                        <span class="ltr-num">₪{{ number_format(round((float) $it->price_usd * $nisRate, 2), 2) }}</span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="bg-sanad-surface border-t border-sanad-border">
                            <tr>
                                <td colspan="3" class="px-4 py-2.5 font-black text-sanad-primary text-xs">{{ $isAr ? 'إجمالي قيمة الحصة لكل أسرة' : 'Total Unit Cost per Family' }}</td>
                                <td class="px-4 py-2.5 text-end font-black text-sanad-primary text-sm">
                                    <span class="ltr-num">₪{{ number_format($unitSumNis, 2) }}</span>
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <!-- 3. Selected Beneficiaries Review Table -->
            <div class="rounded-2xl border border-sanad-border overflow-hidden">
                <div class="px-4 py-3 bg-sanad-emeraldLight/60 border-b border-sanad-border flex flex-wrap items-center justify-between gap-2">
                    <span class="text-xs sm:text-sm font-black text-sanad-emeraldDark">
                        👨‍👩‍👧‍👦 {{ $isAr ? 'المستفيدون المعتمدون في الحملة' : 'Selected Beneficiaries' }}
                        <span class="text-xs font-bold ltr-num">({{ count($selectedRecipients) }})</span>
                    </span>
                    <button type="button" wire:click="goToStep(3)"
                            class="px-3.5 py-1.5 rounded-xl bg-white border border-sanad-emerald/35 text-sanad-emerald text-xs font-extrabold hover:bg-sanad-emerald hover:text-white transition">
                        ✏ {{ $isAr ? 'تعديل المستفيدين' : 'Edit Beneficiaries' }}
                    </button>
                </div>
                <div class="overflow-x-auto max-h-60">
                    <table class="w-full text-xs">
                        <thead class="bg-sanad-surface text-slate-500 sticky top-0">
                            <tr>
                                <th class="px-4 py-2.5 text-start">{{ $isAr ? 'اسم المستفيد / الأسرة' : 'Beneficiary Name' }}</th>
                                <th class="px-4 py-2.5 text-start">{{ $isAr ? 'رقم الجوال' : 'Phone' }}</th>
                                <th class="px-4 py-2.5 text-start">{{ $isAr ? 'المحافظة' : 'Governorate' }}</th>
                                <th class="px-4 py-2.5 text-center">{{ $isAr ? 'المصدر' : 'Source' }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-sanad-border bg-white">
                            @foreach($selectedRecipients as $rec)
                                <tr>
                                    <td class="px-4 py-2 font-extrabold text-sanad-primary">{{ $rec['name'] }}</td>
                                    <td class="px-4 py-2 font-bold text-slate-600 ltr-num">{{ $rec['phone'] }}</td>
                                    <td class="px-4 py-2">{{ $rec['governorate_name'] }}</td>
                                    <td class="px-4 py-2 text-center">
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-sanad-surface border border-sanad-border text-slate-600">
                                            {{ $rec['source'] === 'imported' ? 'Excel' : ($rec['source'] === 'candidate' ? ($isAr ? 'مرشح' : 'Candidate') : ($isAr ? 'مستفيد سابق' : 'Previous')) }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-3 pt-4 border-t border-sanad-border">
                <div class="flex items-center gap-2">
                    <button type="button" wire:click="prevStep"
                            class="px-5 py-2.5 rounded-xl border border-sanad-border bg-white text-xs sm:text-sm font-extrabold text-slate-600 hover:border-sanad-primary transition">
                        {{ $isAr ? '→ السابق' : '← Previous' }}
                    </button>
                    <button type="button" wire:click="goToStep(1)"
                            class="px-4 py-2.5 rounded-xl border border-sanad-primary/30 bg-sanad-primaryLight/50 text-xs font-extrabold text-sanad-primary hover:bg-sanad-primary hover:text-white transition">
                        ✏ {{ $isAr ? 'العودة لتعديل الأصناف' : 'Edit Items' }}
                    </button>
                </div>
                <button type="button" wire:click="createCampaign" wire:loading.attr="disabled"
                        class="px-8 py-3 rounded-xl bg-sanad-emerald text-white text-xs sm:text-sm font-extrabold hover:bg-sanad-emeraldDark transition shadow-md">
                    <span wire:loading.remove wire:target="createCampaign">✓ {{ $isAr ? 'اعتماد وإنشاء الحملة الآن' : 'Confirm & Launch Campaign' }}</span>
                    <span wire:loading wire:target="createCampaign">{{ $isAr ? 'جاري الإنشاء...' : 'Creating...' }}</span>
                </button>
            </div>
        </div>
    @endif
</div>
