@php
    $isAr = app()->getLocale() === 'ar';
    $printOrderUrl = route('admin.orders.print', $order);
    $isDelivered = in_array($order->delivery_status, ['delivered_otp', 'delivered_exception'], true);
    $isCancelled = $order->delivery_status === 'cancelled';

    $statusBadge = match(true) {
        $isCancelled => ['bg-red-50 text-red-700 border border-red-200', $isAr ? '✕ ملغي' : '✕ Cancelled'],
        $isDelivered => ['bg-sanad-emeraldLight text-sanad-emerald border border-sanad-emerald/30', $isAr ? '✓ تم التسليم' : '✓ Delivered'],
        $order->delivery_status === 'out_for_delivery' => ['bg-sanad-goldLight text-sanad-goldDark border border-sanad-gold/30', $isAr ? '🚚 قيد التوصيل' : '🚚 Out for Delivery'],
        $order->delivery_status === 'assigned' => ['bg-sky-50 text-sky-700 border border-sky-200', $isAr ? '📦 تم التجهيز' : '📦 Prepared'],
        default => ['bg-sanad-primaryLight text-sanad-primary border border-sanad-primary/25', $isAr ? 'طلب جديد' : 'New Order'],
    };

    $deliveryMethodLabel = match($order->delivery_method) {
        'parcel_delivery' => $isAr ? '🛵 توصيل ديليفري' : '🛵 Parcel Delivery',
        'supermarket_distributor' => $isAr ? '🏪 نقطة موزع (سوبرماركت)' : '🏪 Field Distributor',
        default => $order->distributor ? ($isAr ? '🏪 نقطة موزع (سوبرماركت)' : '🏪 Field Distributor') : ($isAr ? 'لم يحدد بعد' : 'Not set yet'),
    };

    $assignedCount = $order->isBlindPool() ? $assignedFamilies->count() : 0;
    $recName = $order->isBlindPool()
        ? ($assignedCount > 1
            ? $assignedFamilies->map(fn ($b) => $b->full_name_encrypted)->implode(' ، ')
            : ($assignedFamilies->first()?->full_name_encrypted ?? null))
        : $order->recipient_name_encrypted;
    $recPhone = $order->isBlindPool()
        ? ($assignedFamilies->first()?->phone_encrypted ?? null)
        : $order->recipient_phone_encrypted;
    $recGov = $order->isBlindPool()
        ? ($assignedFamilies->first()?->governorate?->localized('name') ?? $order->governorate?->localized('name'))
        : $order->governorate?->localized('name');
    $recCity = $order->isBlindPool()
        ? ($assignedFamilies->first()?->city?->localized('name') ?? $order->city?->localized('name'))
        : $order->city?->localized('name');
    $recAddress = $order->isBlindPool()
        ? ($assignedFamilies->first()?->address_encrypted ?? null)
        : $order->recipient_address_encrypted;

    $isPaidPackaging = $order->packaging && (float) $order->packaging->price_usd_snapshot > 0;

    $wizardSteps = [
        1 => $isAr ? 'محتويات السلة' : 'Basket Contents',
        2 => $isAr ? 'بيانات المستلم' : 'Recipient',
        3 => $isAr ? 'طريقة التغليف' : 'Packaging',
        4 => $isAr ? 'طريقة التوصيل' : 'Delivery',
        5 => $isAr ? 'تأكيد التسليم' : 'Confirmation',
    ];
@endphp

<div class="space-y-5">
    <!-- Top Breadcrumb & Quick Actions -->
    <nav aria-label="Breadcrumb" class="bg-white rounded-2xl border border-sanad-border px-5 py-3.5 flex flex-wrap items-center justify-between gap-3 shadow-sm">
        <ol class="flex items-center gap-2 text-xs sm:text-sm font-bold">
            <li>
                <a href="{{ route('admin.dashboard') }}" class="text-slate-500 hover:text-sanad-primary transition">
                    {{ $isAr ? 'الرئيسية' : 'Home' }}
                </a>
            </li>
            <li class="text-slate-300">/</li>
            <li>
                <a href="{{ route('admin.section', ['section' => 'orders']) }}" class="text-slate-500 hover:text-sanad-primary transition">
                    {{ $isAr ? 'الطلبات' : 'Orders' }}
                </a>
            </li>
            <li class="text-slate-300">/</li>
            <li class="text-sanad-primary font-black"><span class="ltr-num">#{{ $order->order_number }}</span></li>
        </ol>

        <div class="flex items-center gap-2">
            <a href="{{ $printOrderUrl }}" target="_blank"
               class="px-4 py-2 rounded-xl bg-sanad-primary text-white text-xs font-extrabold hover:bg-sanad-primaryDark transition shadow-sm">
                🖨 {{ $isAr ? 'طباعة الطلب' : 'Print Order' }}
            </a>
            <a href="{{ route('admin.section', ['section' => 'orders']) }}"
               class="px-4 py-2 rounded-xl border border-sanad-border bg-sanad-surface text-xs font-extrabold text-sanad-slate hover:border-sanad-primary transition">
                {{ $isAr ? '← العودة للقائمة' : '← Back' }}
            </a>
        </div>
    </nav>

    @if($notice)
        <div class="rounded-2xl bg-sanad-emeraldLight border border-sanad-emerald/35 text-sanad-emeraldDark px-5 py-3 text-sm font-bold shadow-sm">
            ✓ {{ $notice }}
        </div>
    @endif

    @if($errorNotice)
        <div class="rounded-2xl bg-red-50 border border-red-200 text-red-700 px-5 py-3 text-sm font-bold shadow-sm">
            ⚠ {{ $errorNotice }}
        </div>
    @endif

    <!-- Main Two-Column Layout: Right 2/3 (5-Step Preparation) + Left Sticky 1/3 (Read-Only Cart Summary) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <div class="lg:col-span-8 space-y-5">
            <!-- Order Card (Clean White Header — No Dark Green Band) -->
            <div class="bg-white rounded-3xl border border-sanad-border shadow-sm overflow-hidden">
                <!-- Clean White Top Info Bar -->
                <div class="px-6 py-4 bg-white border-b border-sanad-border flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <div class="flex flex-wrap items-center gap-2.5">
                            <span class="text-xs font-bold text-slate-400">{{ $isAr ? 'طلب رقم' : 'Order' }}</span>
                            <h1 class="text-xl sm:text-2xl font-black tracking-tight text-slate-900 ltr-num">#{{ $order->order_number }}</h1>
                            <span class="px-3 py-1 rounded-full text-xs font-extrabold {{ $statusBadge[0] }}">
                                {{ $statusBadge[1] }}
                            </span>
                            @if($order->isBlindPool())
                                <span class="px-3 py-1 rounded-full text-xs font-extrabold bg-sanad-goldLight text-sanad-goldDark border border-sanad-gold/30">
                                    🤲 {{ $isAr ? 'لا أعرف عائلة معينة' : 'Blind Pool' }}
                                </span>
                            @endif
                        </div>
                        <div class="text-xs text-slate-500 mt-1.5 flex flex-wrap items-center gap-x-4 gap-y-1 font-semibold">
                            <span>{{ $isAr ? 'الإنشاء:' : 'Created:' }} <strong class="text-slate-700 ltr-num">{{ $order->created_at?->format('Y-m-d H:i') }}</strong></span>
                            @if($order->paid_at)
                                <span>{{ $isAr ? 'الدفع:' : 'Paid:' }} <strong class="text-slate-700 ltr-num">{{ $order->paid_at->format('Y-m-d H:i') }}</strong></span>
                            @endif
                            @if($order->delivered_at)
                                <span>{{ $isAr ? 'التسليم:' : 'Delivered:' }} <strong class="text-sanad-emerald ltr-num">{{ $order->delivered_at->format('Y-m-d H:i') }}</strong></span>
                            @endif
                        </div>
                    </div>

                    <div class="text-end bg-sanad-surface border border-sanad-border rounded-2xl px-4 py-2.5">
                        <div class="text-[11px] font-bold text-slate-500">{{ $isAr ? 'إجمالي الطلب' : 'Order Total' }}</div>
                        <div class="text-xl font-black text-sanad-primary ltr-num">₪{{ number_format(round((float) $order->total_usd * $nisRate, 2), 2) }}</div>
                    </div>
                </div>

                <!-- Compact 5-Step Tabs Bar (Titles Only — No Long Descriptions) -->
                <div class="px-5 py-3.5 bg-sanad-surface/60 border-b border-sanad-border">
                    <div class="grid grid-cols-2 sm:grid-cols-5 gap-2">
                        @foreach($wizardSteps as $sNum => $sTitle)
                            @php
                                $isDone = !$isCancelled && ($activeStep > $sNum);
                                $isCurrent = !$isCancelled && ($activeStep === $sNum);
                                $canClickBack = $isDone && !$isDelivered && !$isCancelled;
                            @endphp
                            <div @if($canClickBack) wire:click="goBackToStep({{ $sNum }})" @endif
                                 class="rounded-xl px-3 py-2.5 border flex items-center gap-2 transition {{ $canClickBack ? 'cursor-pointer hover:border-sanad-emerald' : '' }} {{ $isDone ? 'bg-sanad-emeraldLight/70 border-sanad-emerald/40' : ($isCurrent ? 'bg-white border-sanad-gold shadow-xs ring-2 ring-sanad-gold/20' : 'bg-white/60 border-sanad-border opacity-60') }}">
                                <span class="w-6 h-6 rounded-lg flex items-center justify-center text-xs font-black shrink-0 {{ $isDone ? 'bg-sanad-emerald text-white' : ($isCurrent ? 'bg-sanad-gold text-white' : 'bg-slate-200 text-slate-500') }}">
                                    {{ $isDone ? '✓' : $sNum }}
                                </span>
                                <span class="text-xs font-black truncate {{ $isDone ? 'text-sanad-emeraldDark' : ($isCurrent ? 'text-sanad-primary' : 'text-slate-400') }}">
                                    {{ $sTitle }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- ==================== ACTIVE STEP WORKSPACE ==================== -->
                <div class="p-6">
                    @if($isCancelled)
                        <div class="rounded-2xl bg-red-50 border border-red-200 p-5">
                            <div class="text-base font-black text-red-700">✕ {{ $isAr ? 'هذا الطلب ملغي' : 'This Order is Cancelled' }}</div>
                            <p class="text-xs text-red-600 font-semibold mt-1">
                                {{ $isAr ? 'تم تحويل حالة الطلب إلى «ملغي» ولا يمكن تنفيذ أي خطوات إضافية عليه.' : 'This order has been cancelled.' }}
                            </p>
                        </div>

                    {{-- ===== STEP 1: CONFIRM BASKET CONTENTS ===== --}}
                    @elseif($activeStep === 1)
                        <div class="space-y-5">
                            <h2 class="text-base sm:text-lg font-black text-sanad-primary">
                                🎁 {{ $isAr ? 'الخطوة 1: تأكيد تجهيز محتويات السلة' : 'Step 1: Confirm Basket Contents' }}
                            </h2>

                            <!-- Clear Buyer-Cart Style Itemized List (Read-Only) -->
                            <div class="space-y-4">
                                @foreach($order->items as $ordItem)
                                    @php
                                        $itemImg = $ordItem->item?->imageUrl() ?? asset('images/fallback-basket.svg');
                                    @endphp
                                    <div class="rounded-2xl border border-sanad-border bg-white overflow-hidden">
                                        <div class="p-4 flex items-center justify-between gap-4 bg-sanad-surface/50 border-b border-sanad-border">
                                            <div class="flex items-center gap-3.5 min-w-0">
                                                <img src="{{ $itemImg }}" alt="{{ $ordItem->localizedSnapshotName() }}"
                                                     onerror="this.src='{{ asset('images/fallback-basket.svg') }}'"
                                                     class="w-16 h-16 rounded-xl object-cover border border-sanad-border shrink-0 bg-white">
                                                <div class="min-w-0">
                                                    <div class="text-sm sm:text-base font-black text-sanad-primary truncate">{{ $ordItem->localizedSnapshotName() }}</div>
                                                    <div class="text-xs text-slate-500 font-bold mt-0.5">
                                                        {{ $isAr ? 'الكمية:' : 'Qty:' }} <span class="text-sanad-primary font-black ltr-num">× {{ $ordItem->quantity }}</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="text-end shrink-0">
                                                <div class="text-base font-black text-sanad-emerald ltr-num">
                                                    ₪{{ number_format(round((float) $ordItem->line_total_usd_snapshot * $nisRate, 2), 2) }}
                                                </div>
                                            </div>
                                        </div>

                                        @if(!empty($ordItem->custom_components_json) && is_array($ordItem->custom_components_json))
                                            <div class="divide-y divide-sanad-border/70 px-4">
                                                @foreach($ordItem->custom_components_json as $cc)
                                                    <div class="py-2.5 flex items-center justify-between gap-3 text-xs sm:text-sm">
                                                        <div class="flex items-center gap-2 font-bold text-slate-700">
                                                            <span class="w-2 h-2 rounded-full bg-sanad-gold shrink-0"></span>
                                                            <span>{{ $isAr ? ($cc['label_ar'] ?? '') : ($cc['label_en'] ?? '') }}</span>
                                                            @if(!empty($cc['unit_label_ar']) || !empty($cc['unit_label_en']))
                                                                <span class="text-[11px] text-slate-400 font-semibold">({{ $isAr ? ($cc['unit_label_ar'] ?? '') : ($cc['unit_label_en'] ?? '') }})</span>
                                                            @endif
                                                        </div>
                                                        <span class="px-2.5 py-0.5 rounded-lg bg-sanad-surface border border-sanad-border text-xs font-black text-sanad-primary ltr-num shrink-0">
                                                            × {{ $cc['qty'] ?? 1 }}
                                                        </span>
                                                    </div>
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>
                                @endforeach
                            </div>

                            <label class="flex items-center gap-3 rounded-2xl bg-sanad-surface border border-sanad-emerald/40 px-4 py-3.5 cursor-pointer">
                                <input type="checkbox" wire:model="itemsConfirmed"
                                       class="w-4 h-4 rounded border-slate-300 text-sanad-emerald focus:ring-sanad-emerald">
                                <span class="text-xs sm:text-sm font-extrabold text-sanad-primary">
                                    {{ $isAr ? 'تم مراجعة وتجهيز جميع محتويات السلة والأصناف المطلوبة بدقة.' : 'All basket contents and items have been verified and prepared.' }}
                                </span>
                            </label>
                            @error('itemsConfirmed') <p class="text-xs text-red-600 font-bold">{{ $message }}</p> @enderror

                            <div class="flex justify-end">
                                <button type="button" wire:click="confirmStepOne"
                                        class="px-7 py-3 rounded-xl bg-sanad-gold text-white text-xs sm:text-sm font-extrabold hover:bg-sanad-goldDark transition shadow-sm">
                                    ✓ {{ $isAr ? 'تأكيد تجهيز المحتويات — التالي (بيانات المستلم)' : 'Confirm Contents — Next (Recipient)' }}
                                </button>
                            </div>
                        </div>

                    {{-- ===== STEP 2: RECIPIENT DETAILS OR BLIND POOL FAMILIES ===== --}}
                    @elseif($activeStep === 2)
                        <div class="space-y-5">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <h2 class="text-base sm:text-lg font-black text-sanad-primary">
                                    👨‍👩‍👧‍👦 {{ $order->isBlindPool() ? ($isAr ? 'الخطوة 2: تحديد الأسر المستفيدة' : 'Step 2: Select Beneficiary Families') : ($isAr ? 'الخطوة 2: تأكيد بيانات المستلم وعنوانه' : 'Step 2: Verify Recipient & Address') }}
                                </h2>
                                @if($order->isBlindPool())
                                    <button type="button" wire:click="openFamilyModal"
                                            class="px-4 py-2 rounded-xl bg-sanad-gold text-white text-xs font-extrabold hover:bg-sanad-goldDark transition shadow-sm">
                                        🔍 {{ $assignedFamilies->isNotEmpty() ? ($isAr ? 'تعديل / إضافة أسر' : 'Edit / Add Families') : ($isAr ? 'اختيار عائلة أو أكثر من السجل' : 'Select Families') }}
                                    </button>
                                @endif
                            </div>

                            @if($order->isBlindPool() && $assignedFamilies->isEmpty())
                                <div class="rounded-2xl bg-sanad-goldLight/40 border border-sanad-gold/50 p-6 text-center space-y-3">
                                    <div class="text-2xl">🤲</div>
                                    <div class="text-sm font-black text-sanad-goldDark">
                                        {{ $isAr ? 'لم يتم تحديد الأسر المستفيدة لهذا الطلب بعد' : 'No beneficiary families assigned yet' }}
                                    </div>
                                    <button type="button" wire:click="openFamilyModal"
                                            class="px-5 py-2.5 rounded-xl bg-sanad-gold text-white text-xs font-extrabold hover:bg-sanad-goldDark transition shadow-sm">
                                        🔍 {{ $isAr ? 'فتح سجل الأسر المرشحة' : 'Open Nominated Families' }}
                                    </button>
                                </div>
                            @elseif($order->isBlindPool())
                                <div class="space-y-3">
                                    @foreach($assignedFamilies as $fam)
                                        <div class="bg-sanad-surface/60 rounded-2xl border border-sanad-border p-4 relative">
                                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 text-xs pe-8">
                                                <div>
                                                    <div class="text-[11px] text-slate-400 font-bold">{{ $isAr ? 'اسم رب الأسرة' : 'Family Head' }}</div>
                                                    <div class="text-sm font-black text-sanad-primary mt-0.5">{{ $fam->full_name_encrypted }}</div>
                                                    <span class="inline-block mt-1 px-2 py-0.5 rounded-md bg-sanad-primaryLight text-sanad-primary text-[10px] font-black ltr-num">{{ $fam->code }}</span>
                                                </div>
                                                <div>
                                                    <div class="text-[11px] text-slate-400 font-bold">{{ $isAr ? 'رقم التواصل' : 'Phone' }}</div>
                                                    <div class="text-sm font-black text-sanad-emerald mt-0.5 ltr-num">{{ $fam->phone_encrypted ?: '—' }}</div>
                                                </div>
                                                <div>
                                                    <div class="text-[11px] text-slate-400 font-bold">{{ $isAr ? 'المحافظة / المدينة / الحي' : 'Gov / City / Neighborhood' }}</div>
                                                    <div class="font-extrabold text-slate-700 mt-0.5">
                                                        {{ $fam->governorate?->localized('name') ?? '—' }}@if($fam->city?->localized('name')) — {{ $fam->city->localized('name') }}@endif@if(!empty($fam->neighborhood)) — {{ $fam->neighborhood }}@endif
                                                    </div>
                                                </div>
                                                <div>
                                                    <div class="text-[11px] text-slate-400 font-bold">{{ $isAr ? 'أقرب معلم والعنوان التفصيلي' : 'Landmark & Address' }}</div>
                                                    <div class="font-bold text-slate-700 mt-0.5">
                                                        @if(!empty($fam->nearest_landmark))
                                                            <span class="text-sanad-primary">{{ $isAr ? 'قرب:' : 'Near:' }} {{ $fam->nearest_landmark }}</span>
                                                            @if($fam->address_encrypted) — @endif
                                                        @endif
                                                        {{ $fam->address_encrypted ?: (empty($fam->nearest_landmark) ? '—' : '') }}
                                                    </div>
                                                </div>
                                            </div>
                                            <button type="button" wire:click="removeAssignedFamily({{ $fam->id }})"
                                                    class="absolute top-3 end-3 w-7 h-7 rounded-lg bg-red-50 text-red-600 hover:bg-red-600 hover:text-white text-xs font-black transition flex items-center justify-center">
                                                ✕
                                            </button>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 text-xs sm:text-sm">
                                    <div class="bg-sanad-surface rounded-2xl border border-sanad-border p-4">
                                        <div class="text-[11px] text-slate-400 font-bold">{{ $isAr ? 'اسم المستلم' : 'Recipient Name' }}</div>
                                        <div class="font-black text-sanad-primary mt-1">{{ $recName ?: '—' }}</div>
                                    </div>
                                    <div class="bg-sanad-surface rounded-2xl border border-sanad-border p-4">
                                        <div class="text-[11px] text-slate-400 font-bold">{{ $isAr ? 'رقم التواصل' : 'Contact Phone' }}</div>
                                        <div class="font-black text-sanad-emerald mt-1 ltr-num">{{ $recPhone ?: '—' }}</div>
                                    </div>
                                    <div class="bg-sanad-surface rounded-2xl border border-sanad-border p-4">
                                        <div class="text-[11px] text-slate-400 font-bold">{{ $isAr ? 'المحافظة / المدينة / الحي' : 'Governorate / City / Neighborhood' }}</div>
                                        <div class="font-extrabold text-slate-700 mt-1">
                                            {{ $recGov ?: '—' }}@if($recCity) — {{ $recCity }}@endif@if(!empty($order->recipient_neighborhood)) — {{ $order->recipient_neighborhood }}@endif
                                        </div>
                                    </div>
                                    <div class="bg-sanad-surface rounded-2xl border border-sanad-border p-4">
                                        <div class="text-[11px] text-slate-400 font-bold">{{ $order->pickupPoint ? ($isAr ? 'نقطة الاستلام' : 'Pickup Point') : ($isAr ? 'أقرب معلم ووصف العنوان التفصيلي' : 'Landmark & Detailed Address') }}</div>
                                        <div class="font-bold text-slate-700 mt-1">
                                            @if($order->pickupPoint)
                                                {{ $order->pickupPoint->localized('name') }}
                                            @else
                                                @if(!empty($order->recipient_nearest_landmark))
                                                    <span class="text-sanad-primary">{{ $isAr ? 'قرب:' : 'Near:' }} {{ $order->recipient_nearest_landmark }}</span>
                                                    @if($recAddress) — @endif
                                                @endif
                                                {{ $recAddress ?: (empty($order->recipient_nearest_landmark) ? '—' : '') }}
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endif

                            @if(!$order->isBlindPool() || $assignedFamilies->isNotEmpty())
                                <label class="flex items-center gap-3 rounded-2xl bg-sanad-surface border border-sanad-emerald/40 px-4 py-3.5 cursor-pointer">
                                    <input type="checkbox" wire:model="recipientVerified"
                                           class="w-4 h-4 rounded border-slate-300 text-sanad-emerald focus:ring-sanad-emerald">
                                    <span class="text-xs sm:text-sm font-extrabold text-sanad-primary">
                                        {{ $isAr ? 'تم تأكيد بيانات المستلم ورقم التواصل والعنوان.' : 'Recipient details, phone, and address are verified.' }}
                                    </span>
                                </label>
                                @error('recipientVerified') <p class="text-xs text-red-600 font-bold">{{ $message }}</p> @enderror
                            @endif

                            <div class="flex flex-wrap items-center justify-between gap-3 pt-1">
                                <button type="button" wire:click="goBackToStep(1)"
                                        class="px-5 py-2.5 rounded-xl border border-sanad-border bg-white text-sanad-slate text-xs sm:text-sm font-extrabold hover:border-sanad-primary hover:text-sanad-primary transition">
                                    → {{ $isAr ? 'السابق (محتويات السلة)' : 'Back (Contents)' }}
                                </button>
                                <button type="button" wire:click="confirmStepTwo"
                                        @disabled($order->isBlindPool() && $assignedFamilies->isEmpty())
                                        class="px-7 py-3 rounded-xl text-xs sm:text-sm font-extrabold transition shadow-sm {{ ($order->isBlindPool() && $assignedFamilies->isEmpty()) ? 'bg-slate-200 text-slate-400 cursor-not-allowed' : 'bg-sanad-gold text-white hover:bg-sanad-goldDark' }}">
                                    ✓ {{ $isAr ? 'تأكيد بيانات المستلم — التالي (طريقة التغليف)' : 'Confirm Recipient — Next (Packaging)' }}
                                </button>
                            </div>
                        </div>

                    {{-- ===== STEP 3: PACKAGING DETAILS (READ-ONLY — CHOSEN BY BUYER) ===== --}}
                    @elseif($activeStep === 3)
                        <div class="space-y-5">
                            <h2 class="text-base sm:text-lg font-black text-sanad-primary">
                                🎀 {{ $isAr ? 'الخطوة 3: طريقة التغليف المعتمدة من المشتري' : 'Step 3: Buyer-Selected Packaging' }}
                            </h2>

                            <div class="rounded-2xl border-2 p-5 space-y-4 {{ $isPaidPackaging ? 'border-sanad-gold/50 bg-sanad-goldLight/40' : 'border-sanad-border bg-sanad-surface/60' }}">
                                <div class="flex flex-wrap items-center justify-between gap-3">
                                    <div class="flex items-center gap-3">
                                        <div class="w-12 h-12 rounded-2xl flex items-center justify-center text-xl shrink-0 {{ $isPaidPackaging ? 'bg-sanad-gold text-white shadow-sm' : 'bg-sanad-primaryLight text-sanad-primary' }}">
                                            {{ $isPaidPackaging ? '🎁' : '📦' }}
                                        </div>
                                        <div>
                                            <div class="text-xs font-bold text-slate-500">
                                                {{ $isPaidPackaging ? ($isAr ? 'خدمة تغليف مدفوعة (مختارة من المشتري)' : 'Paid Packaging Service (Selected by Buyer)') : ($isAr ? 'تغليف قياسي مجاني' : 'Standard Free Packaging') }}
                                            </div>
                                            <div class="text-base font-black text-sanad-primary mt-0.5">
                                                {{ $order->packaging ? ($isAr ? $order->packaging->packaging_name_ar_snapshot : $order->packaging->packaging_name_en_snapshot) : ($isAr ? 'تغليف قياسي' : 'Standard Packaging') }}
                                            </div>
                                        </div>
                                    </div>
                                    <span class="px-3.5 py-1.5 rounded-full text-xs font-black ltr-num {{ $isPaidPackaging ? 'bg-sanad-gold text-white' : 'bg-sanad-emeraldLight text-sanad-emerald' }}">
                                        {{ $isPaidPackaging ? ('₪' . number_format(round((float) $order->packaging->price_usd_snapshot * $nisRate, 2), 2)) : ($isAr ? 'مجاني' : 'Free') }}
                                    </span>
                                </div>

                                @if($isPaidPackaging && $order->gift_message)
                                    <div class="rounded-xl bg-white border border-sanad-gold/40 p-4">
                                        <div class="text-xs font-extrabold text-sanad-goldDark mb-1">💌 {{ $isAr ? 'رسالة بطاقة الإهداء المطلوب طباعتها وإرفاقها:' : 'Gift Card Message to Print & Attach:' }}</div>
                                        <p class="text-sm font-semibold text-slate-800 leading-relaxed">{{ $order->gift_message }}</p>
                                    </div>
                                @endif

                                <div class="flex flex-wrap items-center gap-4 text-xs font-bold text-slate-600 pt-2 border-t border-sanad-border/70">
                                    <span>
                                        🔒 {{ $isAr ? 'إخفاء اسم المرسل:' : 'Hide Sender:' }}
                                        <strong class="text-sanad-primary">{{ $order->hide_sender ? ($isAr ? 'نعم (صدقة خفية — بدون اسم المانح)' : 'Yes (Hide Donor Name)') : ($isAr ? 'لا — ' . ($order->donor_name ?: 'فاعل خير') : 'No') }}</strong>
                                    </span>
                                    <span class="text-slate-400">• {{ $isAr ? 'طريقة التغليف محددة من قِبل المشتري ولا تُعدّل من الإدارة.' : 'Packaging is locked to the buyer’s choice.' }}</span>
                                </div>
                            </div>

                            <div class="flex flex-wrap items-center justify-between gap-3 pt-1">
                                <button type="button" wire:click="goBackToStep(2)"
                                        class="px-5 py-2.5 rounded-xl border border-sanad-border bg-white text-sanad-slate text-xs sm:text-sm font-extrabold hover:border-sanad-primary hover:text-sanad-primary transition">
                                    → {{ $isAr ? 'السابق (بيانات المستلم)' : 'Back (Recipient)' }}
                                </button>
                                <button type="button" wire:click="confirmStepThree"
                                        class="px-7 py-3 rounded-xl bg-sanad-gold text-white text-xs sm:text-sm font-extrabold hover:bg-sanad-goldDark transition shadow-sm">
                                    ✓ {{ $isAr ? 'تم التغليف والتجهيز — التالي (طريقة التوصيل)' : 'Packaging Done — Next (Delivery)' }}
                                </button>
                            </div>
                        </div>

                    {{-- ===== STEP 4: DELIVERY METHOD (SUPERMARKET DISTRIBUTOR VS PARCEL DELIVERY) ===== --}}
                    @elseif($activeStep === 4)
                        <div class="space-y-5">
                            <h2 class="text-base sm:text-lg font-black text-sanad-primary">
                                🚚 {{ $isAr ? 'الخطوة 4: تحديد طريقة التوصيل' : 'Step 4: Select Delivery Method' }}
                            </h2>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <button type="button" wire:click="$set('deliveryMethod', 'supermarket_distributor')"
                                        class="p-4 rounded-2xl border text-start transition {{ $deliveryMethod === 'supermarket_distributor' ? 'bg-white border-sanad-primary ring-2 ring-sanad-primary/20 shadow-sm' : 'bg-sanad-surface/60 border-sanad-border hover:border-sanad-primary/50' }}">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="font-black text-sm text-sanad-primary">🏪 {{ $isAr ? 'نقطة موزع ميداني (سوبرماركت)' : 'Field Distributor (Supermarket)' }}</span>
                                        <span class="text-base {{ $deliveryMethod === 'supermarket_distributor' ? 'text-sanad-primary' : 'text-slate-300' }}">{{ $deliveryMethod === 'supermarket_distributor' ? '●' : '○' }}</span>
                                    </div>
                                </button>

                                <button type="button" wire:click="$set('deliveryMethod', 'parcel_delivery')"
                                        class="p-4 rounded-2xl border text-start transition {{ $deliveryMethod === 'parcel_delivery' ? 'bg-white border-sanad-gold ring-2 ring-sanad-gold/20 shadow-sm' : 'bg-sanad-surface/60 border-sanad-border hover:border-sanad-gold/50' }}">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="font-black text-sm text-sanad-goldDark">🛵 {{ $isAr ? 'توصيل ديليفري عبر خدمة الطرود' : 'Parcel Delivery Service' }}</span>
                                        <span class="text-base {{ $deliveryMethod === 'parcel_delivery' ? 'text-sanad-gold' : 'text-slate-300' }}">{{ $deliveryMethod === 'parcel_delivery' ? '●' : '○' }}</span>
                                    </div>
                                </button>
                            </div>

                            <div class="bg-sanad-surface/60 rounded-2xl border border-sanad-border p-4">
                                @if($deliveryMethod === 'supermarket_distributor')
                                    <label class="block text-xs font-extrabold text-sanad-primary mb-1.5">
                                        🏪 {{ $isAr ? 'اختر نقطة الموزع الميداني / السوبرماركت المعتمد *' : 'Select Supermarket / Field Distributor *' }}
                                    </label>
                                    <select wire:model="distributorId"
                                            class="w-full rounded-xl border border-sanad-border bg-white px-3.5 py-2.5 text-xs sm:text-sm font-bold text-sanad-primary focus:border-sanad-primary focus:outline-none">
                                        <option value="">{{ $isAr ? '— اختر اسم السوبرماركت / الموزع —' : '— Select Distributor —' }}</option>
                                        @foreach($distributors as $dist)
                                            <option value="{{ $dist->id }}">
                                                {{ $dist->name }}@if($dist->organization_name) ({{ $dist->organization_name }})@endif
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('distributorId') <p class="text-xs text-red-600 font-bold mt-1">{{ $message }}</p> @enderror
                                @else
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4"
                                         x-data="{ company: @js((string) ($deliveryCompany ?? '')) }">
                                        <div>
                                            <label class="block text-xs font-extrabold text-sanad-goldDark mb-1.5">
                                                🛵 {{ $isAr ? 'اختر شركة / خدمة التوصيل *' : 'Select Delivery Company *' }}
                                            </label>
                                            <select wire:model="deliveryCompany"
                                                    x-on:change="company = $event.target.value"
                                                    class="w-full rounded-xl border border-sanad-border bg-white px-3.5 py-2.5 text-xs sm:text-sm font-bold text-sanad-primary focus:border-sanad-gold focus:outline-none">
                                                <option value="">{{ $isAr ? '— اختر شركة التوصيل —' : '— Select Delivery Company —' }}</option>
                                                <option value="حمامة ديليفري">{{ $isAr ? 'حمامة ديليفري' : 'Hamama Delivery' }}</option>
                                                <option value="شركة طرود">{{ $isAr ? 'شركة طرود' : 'Torood Company' }}</option>
                                                <option value="ديليفري السريع">{{ $isAr ? 'ديليفري السريع' : 'Fast Delivery' }}</option>
                                                <option value="أخرى">{{ $isAr ? 'أخرى' : 'Other' }}</option>
                                            </select>
                                            @error('deliveryCompany') <p class="text-xs text-red-600 font-bold mt-1">{{ $message }}</p> @enderror
                                        </div>

                                        <div x-show="company === 'أخرى'" x-cloak>
                                            <label class="block text-xs font-extrabold text-sanad-goldDark mb-1.5">
                                                ✏️ {{ $isAr ? 'اسم شركة التوصيل الأخرى *' : 'Other Company Name *' }}
                                            </label>
                                            <input type="text" wire:model="customDeliveryCompany"
                                                   placeholder="{{ $isAr ? 'اكتب اسم شركة التوصيل...' : 'Enter company name...' }}"
                                                   class="w-full rounded-xl border border-sanad-border bg-white px-3.5 py-2.5 text-xs sm:text-sm font-bold text-sanad-slate focus:border-sanad-gold focus:outline-none">
                                            @error('customDeliveryCompany') <p class="text-xs text-red-600 font-bold mt-1">{{ $message }}</p> @enderror
                                        </div>

                                        <div>
                                            <label class="block text-xs font-extrabold text-slate-600 mb-1.5">
                                                👤 {{ $isAr ? 'اسم عامل التوصيل (إن وجد)' : 'Driver Name (Optional)' }}
                                            </label>
                                            <input type="text" wire:model="deliveryDriverName"
                                                   placeholder="{{ $isAr ? 'اختياري...' : 'Optional...' }}"
                                                   class="w-full rounded-xl border border-sanad-border bg-white px-3.5 py-2.5 text-xs sm:text-sm font-semibold text-sanad-slate focus:border-sanad-primary focus:outline-none">
                                        </div>

                                        <div>
                                            <label class="block text-xs font-extrabold text-slate-600 mb-1.5">
                                                📞 {{ $isAr ? 'رقم جوال عامل التوصيل (إن وجد)' : 'Driver Phone (Optional)' }}
                                            </label>
                                            <input type="tel" wire:model="deliveryDriverPhone" dir="ltr" placeholder="059xxxxxxx"
                                                   class="w-full rounded-xl border border-sanad-border bg-white px-3.5 py-2.5 text-xs sm:text-sm font-semibold text-sanad-slate focus:border-sanad-primary focus:outline-none">
                                        </div>
                                    </div>
                                @endif
                            </div>

                            <div class="flex flex-wrap items-center justify-between gap-3 pt-1">
                                <button type="button" wire:click="goBackToStep(3)"
                                        class="px-5 py-2.5 rounded-xl border border-sanad-border bg-white text-sanad-slate text-xs sm:text-sm font-extrabold hover:border-sanad-primary hover:text-sanad-primary transition">
                                    → {{ $isAr ? 'السابق (طريقة التغليف)' : 'Back (Packaging)' }}
                                </button>
                                <button type="button" wire:click="markHandedToDistributor"
                                        class="px-7 py-3 rounded-xl bg-sanad-gold text-white text-xs sm:text-sm font-extrabold hover:bg-sanad-goldDark transition shadow-sm">
                                    🚚 {{ $isAr ? 'تأكيد طريقة التوصيل — التالي (تأكيد التسليم)' : 'Confirm Delivery — Next' }}
                                </button>
                            </div>
                        </div>

                    {{-- ===== STEP 5: CONFIRM FINAL DELIVERY TO RECIPIENT ===== --}}
                    @elseif($activeStep === 5)
                        <div class="space-y-5">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <h2 class="text-base sm:text-lg font-black text-sanad-primary">
                                    ✓ {{ $isAr ? 'الخطوة 5: تأكيد تسليم الطلب للمستفيد' : 'Step 5: Confirm Final Delivery' }}
                                </h2>
                                <span class="px-3 py-1 rounded-full bg-sanad-goldLight text-sanad-goldDark text-xs font-extrabold">
                                    {{ $deliveryMethodLabel }}
                                </span>
                            </div>

                            <div class="rounded-2xl bg-sanad-surface border border-sanad-border px-4 py-3 flex flex-wrap items-center gap-x-5 gap-y-2 text-xs">
                                <div><span class="text-slate-500 font-bold">{{ $isAr ? 'المستلم:' : 'Recipient:' }}</span> <strong class="text-sanad-primary">{{ $recName ?: '—' }}</strong></div>
                                <div><span class="text-slate-500 font-bold">{{ $isAr ? 'الجوال:' : 'Phone:' }}</span> <strong class="text-sanad-emerald ltr-num">{{ $recPhone ?: '—' }}</strong></div>
                                @if($order->distributor)
                                    <div><span class="text-slate-500 font-bold">{{ $isAr ? 'الموزع:' : 'Distributor:' }}</span> <strong class="text-sanad-primary">{{ $order->distributor->name }}</strong></div>
                                @endif
                                @if(!empty($order->delivery_courier_name))
                                    <div><span class="text-slate-500 font-bold">{{ $isAr ? 'التوصيل:' : 'Courier:' }}</span> <strong class="text-sanad-goldDark">{{ $order->delivery_courier_name }}</strong></div>
                                @endif
                            </div>

                            <!-- Delivery Confirmation Options: Proof Photo | OTP Code | No Verification -->
                            <div>
                                <div class="text-xs font-extrabold text-slate-600 mb-2">
                                    {{ $isAr ? 'اختر طريقة تأكيد التسليم:' : 'Select Delivery Confirmation Method:' }}
                                </div>
                                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                                    <button type="button" wire:click="$set('deliveryConfirmationType', 'proof_photo')"
                                            class="p-4 rounded-2xl border-2 text-start transition {{ $deliveryConfirmationType === 'proof_photo' ? 'bg-white border-sanad-emerald ring-2 ring-sanad-emerald/15 shadow-xs' : 'bg-sanad-surface/60 border-sanad-border hover:border-sanad-emerald/50' }}">
                                        <div class="font-extrabold text-xs sm:text-sm text-sanad-emerald">
                                            {{ $deliveryConfirmationType === 'proof_photo' ? '●' : '○' }} 📷 {{ $isAr ? 'إرفاق صورة تسليم' : 'Attach Delivery Photo' }}
                                        </div>
                                        <p class="text-[11px] text-slate-500 mt-1">{{ $isAr ? 'رفع صورة إثبات تسليم الطرد' : 'Upload handover proof photo' }}</p>
                                    </button>

                                    <button type="button" wire:click="$set('deliveryConfirmationType', 'otp_code')"
                                            class="p-4 rounded-2xl border-2 text-start transition {{ $deliveryConfirmationType === 'otp_code' ? 'bg-white border-sanad-gold ring-2 ring-sanad-gold/15 shadow-xs' : 'bg-sanad-surface/60 border-sanad-border hover:border-sanad-gold/50' }}">
                                        <div class="font-extrabold text-xs sm:text-sm text-sanad-goldDark">
                                            {{ $deliveryConfirmationType === 'otp_code' ? '●' : '○' }} 🔐 {{ $isAr ? 'كود تحقق OTP' : 'OTP Verification Code' }}
                                        </div>
                                        <p class="text-[11px] text-slate-500 mt-1">{{ $isAr ? 'إدخال رمز SMS المرسل للمستفيد' : 'Verify recipient SMS code' }}</p>
                                    </button>

                                    <button type="button" wire:click="$set('deliveryConfirmationType', 'no_verification')"
                                            class="p-4 rounded-2xl border-2 text-start transition {{ $deliveryConfirmationType === 'no_verification' ? 'bg-white border-sanad-primary ring-2 ring-sanad-primary/15 shadow-xs' : 'bg-sanad-surface/60 border-sanad-border hover:border-sanad-primary/50' }}">
                                        <div class="font-extrabold text-xs sm:text-sm text-sanad-primary">
                                            {{ $deliveryConfirmationType === 'no_verification' ? '●' : '○' }} ✓ {{ $isAr ? 'بدون تحقق' : 'Without Verification' }}
                                        </div>
                                        <p class="text-[11px] text-slate-500 mt-1">{{ $isAr ? 'تأكيد التسليم مباشرة بدون صورة أو كود' : 'Confirm directly without photo/OTP' }}</p>
                                    </button>
                                </div>
                            </div>

                            @if($deliveryConfirmationType === 'proof_photo')
                                <div class="rounded-2xl bg-sanad-surface border border-dashed border-sanad-emerald/60 p-4 space-y-2.5">
                                    <label class="block text-xs font-extrabold text-sanad-emerald">
                                        📷 {{ $isAr ? 'إرفاق صورة التسليم (JPG / PNG / WebP) *' : 'Attach Delivery Photo *' }}
                                    </label>
                                    <input type="file" wire:model="deliveryProofPhoto" accept="image/*"
                                           class="block w-full text-xs text-slate-600 file:me-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-extrabold file:bg-sanad-emeraldLight file:text-sanad-emerald hover:file:bg-sanad-emerald hover:file:text-white transition">
                                    @error('deliveryProofPhoto') <p class="text-xs text-red-600 font-bold">{{ $message }}</p> @enderror
                                    @if($deliveryProofPhoto)
                                        <img src="{{ $deliveryProofPhoto->temporaryUrl() }}" alt="Preview" class="max-h-48 rounded-2xl border border-sanad-border object-cover">
                                    @endif
                                </div>
                            @elseif($deliveryConfirmationType === 'otp_code')
                                <div class="rounded-2xl bg-sanad-goldLight/40 border border-sanad-gold/50 p-4 space-y-2.5">
                                    <label class="block text-xs font-extrabold text-sanad-goldDark">
                                        🔐 {{ $isAr ? 'أدخل كود التحقق OTP المكون من 6 أرقام *' : 'Enter 6-digit OTP Verification Code *' }}
                                    </label>
                                    <input type="text" wire:model="deliveryOtpCode" dir="ltr" maxlength="6" inputmode="numeric"
                                           oninput="this.value = this.value.replace(/\D/g, '').slice(0, 6)"
                                           placeholder="••••••"
                                           class="w-full sm:w-56 rounded-xl border-2 border-sanad-gold/60 bg-white px-4 py-2.5 text-center text-base font-black tracking-[0.35em] focus:border-sanad-primary focus:outline-none">
                                    @error('deliveryOtpCode') <p class="text-xs text-red-600 font-bold">{{ $message }}</p> @enderror
                                </div>
                            @endif

                            <div>
                                <label class="block text-xs font-extrabold text-slate-600 mb-1.5">
                                    📝 {{ $isAr ? 'ملاحظات التسليم (اختياري)' : 'Delivery Notes (Optional)' }}
                                </label>
                                <textarea wire:model="deliveryProofNote" rows="2"
                                          placeholder="{{ $isAr ? 'اكتب أي ملاحظات حول التسليم أو المستفيد...' : 'Add any delivery notes...' }}"
                                          class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-4 py-2.5 text-xs sm:text-sm font-semibold focus:border-sanad-primary focus:outline-none"></textarea>
                            </div>

                            <div class="flex flex-wrap items-center justify-between gap-3 pt-1">
                                <button type="button" wire:click="goBackToStep(4)"
                                        class="px-5 py-2.5 rounded-xl border border-sanad-border bg-white text-sanad-slate text-xs sm:text-sm font-extrabold hover:border-sanad-primary hover:text-sanad-primary transition">
                                    → {{ $isAr ? 'السابق (طريقة التوصيل)' : 'Back (Delivery)' }}
                                </button>
                                <button type="button" wire:click="markDelivered" wire:loading.attr="disabled"
                                        class="px-7 py-3 rounded-xl bg-sanad-emerald text-white text-xs sm:text-sm font-extrabold hover:bg-sanad-emeraldDark transition shadow-sm">
                                    ✓ {{ $isAr ? 'تأكيد تسليم الطلب للمستفيد' : 'Confirm Order Delivered' }}
                                </button>
                            </div>
                        </div>

                    {{-- ===== COMPLETED ===== --}}
                    @else
                        <div class="rounded-2xl bg-sanad-emeraldLight/60 border border-sanad-emerald/35 p-5 flex flex-col md:flex-row items-start md:items-center justify-between gap-5">
                            <div class="space-y-1.5">
                                <div class="flex flex-wrap items-center gap-2">
                                    <div class="text-base font-black text-sanad-emeraldDark">✓ {{ $isAr ? 'تم تسليم الطلب للمستفيد وإغلاقه بنجاح' : 'Order Delivered & Closed Successfully' }}</div>
                                    @if($order->verification?->verification_method === 'blind_otp')
                                        <span class="px-2.5 py-0.5 rounded-full bg-sanad-emerald text-white text-[11px] font-extrabold">
                                            🔐 {{ $isAr ? 'موثّق برمز SMS Code (OTP)' : 'Verified via SMS Code (OTP)' }}
                                        </span>
                                    @endif
                                </div>
                                <div class="text-xs text-slate-600 font-bold flex flex-wrap gap-x-4 gap-y-1">
                                    <span>{{ $deliveryMethodLabel }}</span>
                                    @if($order->distributor)<span>🏪 {{ $order->distributor->name }}</span>@endif
                                    @if(!empty($order->delivery_courier_name))<span>🛵 {{ $order->delivery_courier_name }}</span>@endif
                                    <span>👤 {{ $recName ?: '—' }}</span>
                                    @if($order->delivered_at)<span class="ltr-num">🕒 {{ $order->delivered_at->format('Y-m-d H:i') }}</span>@endif
                                </div>
                                @if(!empty($order->delivery_proof_note))
                                    <div class="text-xs text-slate-700 pt-1"><strong>{{ $isAr ? 'ملاحظة:' : 'Note:' }}</strong> {{ $order->delivery_proof_note }}</div>
                                @endif
                            </div>
                            @if(!empty($order->delivery_proof_photo))
                                <a href="{{ asset($order->delivery_proof_photo) }}" target="_blank" class="shrink-0">
                                    <img src="{{ asset($order->delivery_proof_photo) }}" alt="Delivery Proof" class="w-32 h-22 object-cover rounded-2xl border-2 border-white shadow-md">
                                </a>
                            @endif
                        </div>
                    @endif
                </div>
            </div>

            @if(!$isDelivered && !$isCancelled && !$order->organization_batch_id)
                <div class="bg-white rounded-2xl border border-red-200 px-5 py-4 flex flex-wrap items-center justify-between gap-4 shadow-sm">
                    <div class="text-xs sm:text-sm font-black text-red-700">{{ $isAr ? 'إلغاء الطلب وتحويل حالته إلى ملغي' : 'Cancel this order' }}</div>
                    <button type="button" wire:click="cancelOrder"
                            wire:confirm="{{ $isAr ? 'هل أنت متأكد من إلغاء هذا الطلب وتحويل حالته إلى ملغي؟' : 'Are you sure you want to cancel this order?' }}"
                            class="px-5 py-2 rounded-xl bg-red-600 text-white text-xs font-extrabold hover:bg-red-700 transition shadow-sm">
                        ✕ {{ $isAr ? 'إلغاء الطلب' : 'Cancel Order' }}
                    </button>
                </div>
            @endif
        </div>

        <!-- ==================== FIXED STICKY LEFT 1/3 COLUMN: SHOPPING-CART STYLE READ-ONLY BREAKDOWN ==================== -->
        <aside class="lg:col-span-4 lg:sticky lg:top-20">
            <div class="bg-white rounded-3xl border border-sanad-border overflow-hidden shadow-sm">
                <!-- Clean White Header (No Dark Green Band) -->
                <div class="px-5 py-4 bg-white border-b border-sanad-border flex items-center justify-between gap-2">
                    <div class="font-black text-sm text-sanad-primary flex items-center gap-2">
                        <span>🛒</span>
                        <span>{{ $isAr ? 'محتويات السلة والطلب' : 'Order Cart Summary' }}</span>
                    </div>
                    <span class="px-2.5 py-0.5 rounded-full bg-sanad-primaryLight text-sanad-primary text-xs font-black ltr-num">
                        {{ $order->items->sum('quantity') }}
                    </span>
                </div>

                <!-- Detailed Cart List (Read-Only, No Quantity Edit) -->
                <div class="p-4 space-y-4">
                    @foreach($order->items as $ordItem)
                        @php $itemImg = $ordItem->item?->imageUrl() ?? asset('images/fallback-basket.svg'); @endphp
                        <div class="space-y-2.5 {{ !$loop->first ? 'pt-4 border-t border-sanad-border' : '' }}">
                            <div class="flex items-center gap-3">
                                <img src="{{ $itemImg }}" alt="{{ $ordItem->localizedSnapshotName() }}"
                                     onerror="this.src='{{ asset('images/fallback-basket.svg') }}'"
                                     class="w-14 h-14 rounded-xl object-cover border border-sanad-border shrink-0 bg-sanad-surface">
                                <div class="min-w-0 flex-1">
                                    <div class="text-sm font-black text-slate-900 leading-snug">{{ $ordItem->localizedSnapshotName() }}</div>
                                    <div class="flex items-center justify-between gap-2 mt-1 text-xs">
                                        <span class="font-bold text-slate-500">{{ $isAr ? 'الكمية:' : 'Qty:' }} <strong class="text-sanad-primary ltr-num">× {{ $ordItem->quantity }}</strong></span>
                                        <span class="font-black text-sanad-emerald ltr-num">₪{{ number_format(round((float) $ordItem->line_total_usd_snapshot * $nisRate, 2), 2) }}</span>
                                    </div>
                                </div>
                            </div>

                            @if(!empty($ordItem->custom_components_json) && is_array($ordItem->custom_components_json))
                                <ul class="rounded-2xl bg-sanad-surface border border-sanad-border/80 divide-y divide-sanad-border/70 px-3.5">
                                    @foreach($ordItem->custom_components_json as $cc)
                                        <li class="py-2 flex items-center justify-between gap-2 text-xs">
                                            <span class="font-bold text-slate-700 flex items-center gap-1.5">
                                                <span class="w-1.5 h-1.5 rounded-full bg-sanad-gold shrink-0"></span>
                                                <span>{{ $isAr ? ($cc['label_ar'] ?? '') : ($cc['label_en'] ?? '') }}</span>
                                            </span>
                                            <span class="font-black text-sanad-primary ltr-num shrink-0">× {{ $cc['qty'] ?? 1 }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>
                    @endforeach
                </div>

                <!-- Summary Totals -->
                <div class="px-5 py-4 bg-sanad-surface/80 border-t border-sanad-border space-y-2 text-xs sm:text-sm">
                    @if($order->packaging)
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-slate-600 font-bold">🎀 {{ $isAr ? $order->packaging->packaging_name_ar_snapshot : $order->packaging->packaging_name_en_snapshot }}</span>
                            <span class="font-extrabold text-slate-800 ltr-num">
                                {{ (float) $order->packaging->price_usd_snapshot > 0 ? ('₪' . number_format(round((float) $order->packaging->price_usd_snapshot * $nisRate, 2), 2)) : ($isAr ? 'مجاني' : 'Free') }}
                            </span>
                        </div>
                    @endif
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-slate-600 font-bold">{{ $isAr ? 'التوصيل' : 'Delivery' }}</span>
                        <span class="font-extrabold text-slate-800 ltr-num">₪{{ number_format(round((float) $order->delivery_fee_usd * $nisRate, 2), 2) }}</span>
                    </div>
                    <div class="pt-2.5 mt-1 border-t border-sanad-border flex items-center justify-between gap-2">
                        <span class="font-black text-slate-900">{{ $isAr ? 'الإجمالي النهائي' : 'Grand Total' }}</span>
                        <span class="font-black text-sanad-primary text-lg ltr-num">₪{{ number_format(round((float) $order->total_usd * $nisRate, 2), 2) }}</span>
                    </div>
                </div>
            </div>
        </aside>
    </div>

    {{-- ==================== BLIND POOL MULTI-SELECT FAMILY PICKER MODAL ==================== --}}
    @if($showFamilyModal && $order->isBlindPool())
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm"
             wire:click.self="closeFamilyModal" role="dialog" aria-modal="true">
            <div class="bg-white rounded-3xl border border-sanad-border shadow-2xl max-w-4xl w-full max-h-[88vh] flex flex-col overflow-hidden">
                <div class="px-6 py-4 bg-white border-b border-sanad-border flex items-center justify-between gap-3 shrink-0">
                    <div>
                        <h3 class="text-base sm:text-lg font-black text-sanad-primary">
                            👨‍👩‍👧‍👦 {{ $isAr ? 'تحديد الأسر المستفيدة (من الأقل استفادة للأكثر)' : 'Select Beneficiary Families' }}
                        </h3>
                        <p class="text-[11px] text-slate-500 font-semibold mt-0.5">
                            {{ $isAr ? "الحد الأقصى المسموح به: ({$maxAllowedFamilies}) أسرة." : "Maximum selectable: {$maxAllowedFamilies}." }}
                        </p>
                    </div>
                    <button type="button" wire:click="closeFamilyModal"
                            class="w-9 h-9 rounded-full bg-sanad-surface hover:bg-red-500 hover:text-white text-slate-600 font-black transition shrink-0">✕</button>
                </div>

                <div class="px-6 py-3.5 bg-sanad-surface border-b border-sanad-border grid grid-cols-1 sm:grid-cols-12 gap-3 shrink-0">
                    <div class="sm:col-span-8">
                        <input type="text" wire:model.live.debounce.250ms="familySearch"
                               placeholder="{{ $isAr ? '🔍 ابحث باسم الأسرة، الرمز، رقم التواصل أو العنوان...' : '🔍 Search families...' }}"
                               class="w-full rounded-xl border border-sanad-border bg-white px-4 py-2 text-xs sm:text-sm font-semibold focus:border-sanad-primary focus:outline-none">
                    </div>
                    <div class="sm:col-span-4">
                        <select wire:model.live="familyFilterGovId"
                                class="w-full rounded-xl border border-sanad-border bg-white px-3.5 py-2 text-xs sm:text-sm font-bold text-sanad-primary focus:border-sanad-primary focus:outline-none">
                            <option value="">{{ $isAr ? 'كل المحافظات' : 'All Governorates' }}</option>
                            @foreach($governorates as $gov)
                                <option value="{{ $gov->id }}">{{ $gov->localized('name') }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="flex-1 overflow-y-auto p-4 sm:p-5 space-y-3">
                    @if($familyModalError)
                        <div class="rounded-xl bg-red-50 border border-red-200 text-red-700 px-4 py-2.5 text-xs font-extrabold">⚠ {{ $familyModalError }}</div>
                    @endif
                    <div class="overflow-x-auto rounded-2xl border border-sanad-border">
                        <table class="w-full text-xs sm:text-sm">
                            <thead class="bg-sanad-surface text-xs text-slate-500 sticky top-0">
                                <tr>
                                    <th class="px-4 py-3 text-center w-12">✓</th>
                                    <th class="px-4 py-3 text-start">{{ $isAr ? 'الأسرة والرمز' : 'Family' }}</th>
                                    <th class="px-4 py-3 text-start">{{ $isAr ? 'المحافظة والعنوان' : 'Address' }}</th>
                                    <th class="px-4 py-3 text-start">{{ $isAr ? 'رقم التواصل' : 'Phone' }}</th>
                                    <th class="px-4 py-3 text-center">{{ $isAr ? 'مرات الاستفادة' : 'Benefits' }}</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-sanad-border bg-white">
                                @forelse($filteredFamilies as $ben)
                                    @php
                                        $bCount = (int) ($ben->benefits_count ?? 0);
                                        $isSelected = in_array((int) $ben->id, array_map('intval', $selectedFamilyIds), true);
                                        $limitReached = !$isSelected && count($selectedFamilyIds) >= $maxAllowedFamilies;
                                    @endphp
                                    <tr @if(!$limitReached) wire:click="toggleFamilySelection({{ $ben->id }})" @endif
                                        class="transition {{ $isSelected ? 'bg-sanad-emeraldLight/50 cursor-pointer' : ($limitReached ? 'opacity-50 cursor-not-allowed bg-slate-50' : 'cursor-pointer hover:bg-sanad-primaryLight/35') }}">
                                        <td class="px-4 py-3 text-center">
                                            <input type="checkbox" @checked($isSelected) readonly class="w-4 h-4 rounded border-slate-300 text-sanad-emerald pointer-events-none">
                                        </td>
                                        <td class="px-4 py-3">
                                            <div class="font-extrabold text-sanad-primary">{{ $ben->full_name_encrypted }}</div>
                                            <div class="text-[11px] text-slate-500"><span class="ltr-num font-bold">{{ $ben->code }}</span> • {{ $ben->family_size }} {{ $isAr ? 'أفراد' : 'members' }}</div>
                                        </td>
                                        <td class="px-4 py-3">
                                            <div class="font-extrabold text-slate-700">{{ $ben->governorate?->localized('name') ?? '—' }}</div>
                                            <div class="text-[11px] text-slate-500 max-w-[200px] truncate">{{ $ben->address_encrypted ?: '—' }}</div>
                                        </td>
                                        <td class="px-4 py-3 font-bold text-slate-700 ltr-num">{{ $ben->phone_encrypted ?: '—' }}</td>
                                        <td class="px-4 py-3 text-center">
                                            <span class="px-2.5 py-1 rounded-full text-xs font-black ltr-num {{ $bCount === 0 ? 'bg-sanad-emeraldLight text-sanad-emerald' : 'bg-sanad-primaryLight text-sanad-primary' }}">{{ $bCount }}</span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="5" class="px-4 py-8 text-center text-slate-400 text-xs">{{ $isAr ? 'لا توجد أسر مطابقة.' : 'No families found.' }}</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="px-6 py-4 bg-sanad-surface border-t border-sanad-border flex flex-wrap items-center justify-between gap-3 shrink-0">
                    <div class="text-xs sm:text-sm font-black text-sanad-primary">
                        {{ $isAr ? 'المحدد:' : 'Selected:' }}
                        <span class="px-2.5 py-0.5 rounded-full bg-sanad-emeraldLight text-sanad-emerald ltr-num ms-1">{{ count($selectedFamilyIds) }} / {{ $maxAllowedFamilies }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <button type="button" wire:click="closeFamilyModal" class="px-4 py-2 rounded-xl border border-sanad-border bg-white text-xs font-extrabold text-slate-600">{{ $isAr ? 'إلغاء' : 'Cancel' }}</button>
                        <button type="button" wire:click="saveSelectedFamiliesFromModal" @disabled(count($selectedFamilyIds) === 0)
                                class="px-6 py-2 rounded-xl text-xs sm:text-sm font-extrabold transition shadow-sm {{ count($selectedFamilyIds) === 0 ? 'bg-slate-200 text-slate-400 cursor-not-allowed' : 'bg-sanad-emerald text-white hover:bg-sanad-emeraldDark' }}">
                            ✓ {{ $isAr ? 'اعتماد الأسر المختارة' : 'Save Selected' }} (<span class="ltr-num">{{ count($selectedFamilyIds) }}</span>)
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
