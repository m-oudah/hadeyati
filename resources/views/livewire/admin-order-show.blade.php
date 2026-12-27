@php
    $isAr = app()->getLocale() === 'ar';
    $printOrderUrl = route('admin.orders.print', $order);
    $isDelivered = in_array($order->delivery_status, ['delivered_otp', 'delivered_exception'], true);
    $isCancelled = $order->delivery_status === 'cancelled';
    $isWithDistributor = in_array($order->delivery_status, ['assigned', 'out_for_delivery'], true);
    $currentStage = $isCancelled ? 0 : ($isDelivered ? 3 : ($isWithDistributor ? 2 : 1));

    $statusBadge = match(true) {
        $isCancelled => ['bg-red-600 text-white', $isAr ? '✕ ملغي' : '✕ Cancelled'],
        $currentStage === 3 => ['bg-sanad-emerald text-white', $isAr ? '✓ تم التسليم' : '✓ Delivered'],
        $currentStage === 2 => ['bg-sanad-gold text-white', $isAr ? '📦 تم التسليم للموزع' : '📦 Handed to Distributor'],
        default => ['bg-sanad-primaryLight text-sanad-primary border border-sanad-primary/25', $isAr ? 'طلب جديد — قيد التجهيز' : 'New Order — Pending'],
    };

    // Resolve recipient details cleanly
    $recName = $order->isBlindPool()
        ? ($order->beneficiary?->full_name_encrypted ?? null)
        : $order->recipient_name_encrypted;
    $recPhone = $order->isBlindPool()
        ? ($order->beneficiary?->phone_encrypted ?? null)
        : $order->recipient_phone_encrypted;
    $recGov = $order->isBlindPool()
        ? ($order->beneficiary?->governorate?->localized('name') ?? $order->governorate?->localized('name'))
        : $order->governorate?->localized('name');
    $recCity = $order->isBlindPool()
        ? ($order->beneficiary?->city?->localized('name') ?? $order->city?->localized('name'))
        : $order->city?->localized('name');
    $recAddress = $order->isBlindPool()
        ? ($order->beneficiary?->address_encrypted ?? null)
        : $order->recipient_address_encrypted;
@endphp

<div class="space-y-6">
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
                <a href="{{ route('admin.section', ['section' => $order->isBlindPool() ? 'blind-orders' : 'orders']) }}" class="text-slate-500 hover:text-sanad-primary transition">
                    {{ $order->isBlindPool() ? ($isAr ? 'طلبات لا أعرف عائلة' : 'Blind Pool Orders') : ($isAr ? 'الطلبات' : 'Orders') }}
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
            <a href="{{ route('admin.section', ['section' => $order->isBlindPool() ? 'blind-orders' : 'orders']) }}"
               class="px-4 py-2 rounded-xl border border-sanad-border bg-sanad-surface text-xs font-extrabold text-sanad-slate hover:border-sanad-primary transition">
                {{ $isAr ? '← العودة للقائمة' : '← Back' }}
            </a>
        </div>
    </nav>

    @if($notice)
        <div class="rounded-2xl bg-sanad-emeraldLight border border-sanad-emerald/35 text-sanad-emeraldDark px-5 py-3.5 text-sm font-bold shadow-sm">
            ✓ {{ $notice }}
        </div>
    @endif

    @if($errorNotice)
        <div class="rounded-2xl bg-red-50 border border-red-200 text-red-700 px-5 py-3.5 text-sm font-bold shadow-sm">
            ⚠ {{ $errorNotice }}
        </div>
    @endif

    <!-- Order Hero Summary + 3-Stage Strict Stepper -->
    <div class="bg-white rounded-3xl border border-sanad-border shadow-sm overflow-hidden">
        <!-- Header Band -->
        <div class="px-6 py-5 bg-gradient-to-l from-sanad-primaryDark to-sanad-primary text-white flex flex-wrap items-center justify-between gap-4">
            <div>
                <div class="flex flex-wrap items-center gap-2.5">
                    <span class="text-xs font-bold text-white/70">{{ $isAr ? 'طلب رقم' : 'Order' }}</span>
                    <h1 class="text-2xl font-black tracking-tight ltr-num">#{{ $order->order_number }}</h1>
                    <span class="px-3 py-1 rounded-full text-xs font-extrabold {{ $statusBadge[0] }}">
                        {{ $statusBadge[1] }}
                    </span>
                    @if($order->isBlindPool())
                        <span class="px-3 py-1 rounded-full text-xs font-extrabold bg-white/15 text-sanad-goldLight border border-white/20">
                            🤲 {{ $isAr ? 'لا أعرف عائلة معينة' : 'Blind Pool' }}
                        </span>
                    @endif
                </div>
                <div class="text-xs text-white/80 mt-2 flex flex-wrap items-center gap-x-4 gap-y-1">
                    <span>{{ $isAr ? 'الإنشاء:' : 'Created:' }} <strong class="ltr-num">{{ $order->created_at?->format('Y-m-d H:i') }}</strong></span>
                    @if($order->paid_at)
                        <span>{{ $isAr ? 'الدفع:' : 'Paid:' }} <strong class="ltr-num">{{ $order->paid_at->format('Y-m-d H:i') }}</strong></span>
                    @endif
                    @if($order->delivered_at)
                        <span>{{ $isAr ? 'التسليم:' : 'Delivered:' }} <strong class="ltr-num">{{ $order->delivered_at->format('Y-m-d H:i') }}</strong></span>
                    @endif
                </div>
            </div>

            <div class="text-end bg-white/10 border border-white/15 rounded-2xl px-5 py-3">
                <div class="text-[11px] font-bold text-white/75">{{ $isAr ? 'إجمالي قيمة الطلب' : 'Order Total' }}</div>
                <div class="text-2xl font-black ltr-num">₪{{ number_format(round((float) $order->total_usd * $nisRate, 2), 2) }}</div>
            </div>
        </div>

        <!-- Sequential 3-Stage Stepper -->
        <div class="px-6 py-5 bg-sanad-surface/70 border-b border-sanad-border">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                <!-- Stage 1 Pill -->
                <div class="rounded-2xl p-4 border flex items-center gap-3.5 transition {{ $currentStage > 1 ? 'bg-sanad-emeraldLight/70 border-sanad-emerald/40' : 'bg-white border-sanad-gold shadow-sm ring-2 ring-sanad-gold/20' }}">
                    <div class="w-10 h-10 rounded-xl flex items-center justify-center font-black text-sm shrink-0 {{ $currentStage > 1 ? 'bg-sanad-emerald text-white' : 'bg-sanad-gold text-white' }}">
                        {{ $currentStage > 1 ? '✓' : '1' }}
                    </div>
                    <div class="min-w-0">
                        <div class="text-[11px] font-extrabold {{ $currentStage > 1 ? 'text-sanad-emerald' : 'text-sanad-goldDark' }}">
                            {{ $isAr ? 'المرحلة الأولى' : 'Stage 1' }}
                        </div>
                        <div class="text-xs sm:text-sm font-black text-sanad-primary truncate">
                            {{ $isAr ? 'تأكيد المستلم والتسليم للموزع' : 'Verify Recipient & Hand to Distributor' }}
                        </div>
                    </div>
                </div>

                <!-- Stage 2 Pill -->
                <div class="rounded-2xl p-4 border flex items-center gap-3.5 transition {{ $currentStage > 2 ? 'bg-sanad-emeraldLight/70 border-sanad-emerald/40' : ($currentStage === 2 ? 'bg-white border-sanad-gold shadow-sm ring-2 ring-sanad-gold/20' : 'bg-slate-50 border-sanad-border opacity-70') }}">
                    <div class="w-10 h-10 rounded-xl flex items-center justify-center font-black text-sm shrink-0 {{ $currentStage > 2 ? 'bg-sanad-emerald text-white' : ($currentStage === 2 ? 'bg-sanad-gold text-white' : 'bg-slate-200 text-slate-500') }}">
                        {{ $currentStage > 2 ? '✓' : ($currentStage === 2 ? '2' : '🔒') }}
                    </div>
                    <div class="min-w-0">
                        <div class="text-[11px] font-extrabold {{ $currentStage > 2 ? 'text-sanad-emerald' : ($currentStage === 2 ? 'text-sanad-goldDark' : 'text-slate-400') }}">
                            {{ $isAr ? 'المرحلة الثانية' : 'Stage 2' }}
                        </div>
                        <div class="text-xs sm:text-sm font-black {{ $currentStage >= 2 ? 'text-sanad-primary' : 'text-slate-400' }} truncate">
                            {{ $isAr ? 'تأكيد التسليم النهائي (+ صورة اختيارية)' : 'Final Delivery (+ Optional Photo)' }}
                        </div>
                    </div>
                </div>

                <!-- Stage 3 Pill -->
                <div class="rounded-2xl p-4 border flex items-center gap-3.5 transition {{ $currentStage === 3 ? 'bg-sanad-emeraldLight border-sanad-emerald shadow-sm' : 'bg-slate-50 border-sanad-border opacity-70' }}">
                    <div class="w-10 h-10 rounded-xl flex items-center justify-center font-black text-sm shrink-0 {{ $currentStage === 3 ? 'bg-sanad-emerald text-white' : 'bg-slate-200 text-slate-500' }}">
                        {{ $currentStage === 3 ? '✓' : '3' }}
                    </div>
                    <div class="min-w-0">
                        <div class="text-[11px] font-extrabold {{ $currentStage === 3 ? 'text-sanad-emerald' : 'text-slate-400' }}">
                            {{ $isAr ? 'الإغلاق والتوثيق' : 'Completed' }}
                        </div>
                        <div class="text-xs sm:text-sm font-black {{ $currentStage === 3 ? 'text-sanad-emeraldDark' : 'text-slate-400' }} truncate">
                            {{ $isAr ? 'تم التسليم بالكامل' : 'Order Delivered' }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ==================== STAGE WORKSPACE ==================== -->
        <div class="p-6">
            @if($isCancelled)
                <div class="rounded-2xl bg-red-50 border border-red-200 p-5 flex items-center justify-between gap-4">
                    <div class="space-y-1">
                        <div class="text-base font-black text-red-700">
                            ✕ {{ $isAr ? 'هذا الطلب ملغي' : 'This Order is Cancelled' }}
                        </div>
                        <p class="text-xs text-red-600 font-semibold">
                            {{ $isAr ? 'تم تحويل حالة الطلب إلى «ملغي» ولا يمكن تنفيذ أي مراحل تسليم إضافية عليه.' : 'This order has been cancelled and no further delivery stages can be performed.' }}
                        </p>
                    </div>
                </div>
            {{-- ===== STAGE 1: Verify Recipient / Pick Blind Family + Assign Distributor ===== --}}
            @elseif($currentStage === 1)
                <div class="space-y-5">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <h2 class="text-base sm:text-lg font-black text-sanad-primary">
                                📦 {{ $isAr ? 'المرحلة 1: التحقق من بيانات المستلم وتسليم الطلب للموزع' : 'Stage 1: Verify Recipient & Hand Over to Distributor' }}
                            </h2>
                            <p class="text-xs text-slate-500 mt-0.5">
                                {{ $isAr ? 'يجب استكمال هذه المرحلة أولاً قبل إتاحة خيار «تم التسليم النهائي».' : 'This stage must be completed before Final Delivery is unlocked.' }}
                            </p>
                        </div>
                        <span class="px-3 py-1 rounded-full bg-slate-100 text-slate-500 text-[11px] font-extrabold">
                            🔒 {{ $isAr ? 'تم التسليم النهائي (مقفل حتى إتمام المرحلة 1)' : 'Final Delivery Locked' }}
                        </span>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
                        <!-- Step 1A: Recipient / Family Verification Panel -->
                        <div class="lg:col-span-7 rounded-2xl border {{ ($order->isBlindPool() && !$order->beneficiary) ? 'border-sanad-gold bg-sanad-goldLight/40' : 'border-sanad-primary/25 bg-sanad-primaryLight/30' }} p-5 space-y-4">
                            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-sanad-border/70 pb-3">
                                <div class="font-black text-sm text-sanad-primary">
                                    👨‍👩‍👧‍👦 {{ $isAr ? 'أولاً: بيانات الأسرة / المستلم للتأكد قبل التسليم' : '1. Recipient / Family Verification' }}
                                </div>
                                @if($order->isBlindPool())
                                    <button type="button" wire:click="openFamilyModal"
                                            class="px-3.5 py-1.5 rounded-xl bg-sanad-gold text-white text-xs font-extrabold hover:bg-sanad-goldDark transition shadow-sm">
                                        🔍 {{ $order->beneficiary ? ($isAr ? 'تغيير الأسرة المختارة' : 'Change Family') : ($isAr ? 'اختيار عائلة من السجل' : 'Select Family') }}
                                    </button>
                                @endif
                            </div>

                            @if($order->isBlindPool() && !$order->beneficiary)
                                <div class="rounded-2xl bg-white border border-sanad-gold/50 p-5 text-center space-y-3">
                                    <div class="text-2xl">🤲</div>
                                    <div class="text-sm font-black text-sanad-goldDark">
                                        {{ $isAr ? 'هذا الطلب من نوع «لا أعرف عائلة معينة» ولم يتم تعيين أسرة بعد' : 'No family assigned yet for this Blind Pool order' }}
                                    </div>
                                    <p class="text-xs text-slate-500 max-w-md mx-auto">
                                        {{ $isAr ? 'اضغط على الزر أدناه لفتح سجل الأسر الموثقة مرتبة من الأقل استفادة إلى الأكثر مع البحث والفلترة حسب المحافظة.' : 'Click below to pick a verified family sorted from least to most benefited.' }}
                                    </p>
                                    <button type="button" wire:click="openFamilyModal"
                                            class="px-5 py-2.5 rounded-xl bg-sanad-gold text-white text-xs font-extrabold hover:bg-sanad-goldDark transition shadow-sm">
                                        🔍 {{ $isAr ? 'فتح نافذة اختيار عائلة مستحقة' : 'Open Family Picker' }}
                                    </button>
                                </div>
                            @else
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                                    <div class="bg-white rounded-xl border border-sanad-border p-3">
                                        <div class="text-[11px] text-slate-400 font-bold">{{ $isAr ? 'اسم المستلم / رب الأسرة' : 'Recipient Name' }}</div>
                                        <div class="text-sm font-black text-sanad-primary mt-0.5">{{ $recName ?: '—' }}</div>
                                        @if($order->isBlindPool() && $order->beneficiary)
                                            <div class="mt-1 inline-flex items-center gap-1.5">
                                                <span class="px-2 py-0.5 rounded-md bg-sanad-primaryLight text-sanad-primary text-[10px] font-black ltr-num">{{ $order->beneficiary->code }}</span>
                                                <span class="px-2 py-0.5 rounded-md bg-sanad-goldLight text-sanad-goldDark text-[10px] font-black">
                                                    {{ $isAr ? 'مرات الاستفادة:' : 'Benefits:' }} <span class="ltr-num">{{ (int) ($order->beneficiary->benefits_count ?? 0) }}</span>
                                                </span>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="bg-white rounded-xl border border-sanad-border p-3">
                                        <div class="text-[11px] text-slate-400 font-bold">{{ $isAr ? 'رقم التواصل' : 'Contact Phone' }}</div>
                                        <div class="text-sm font-black text-sanad-emerald mt-0.5 ltr-num">{{ $recPhone ?: '—' }}</div>
                                    </div>
                                    <div class="bg-white rounded-xl border border-sanad-border p-3">
                                        <div class="text-[11px] text-slate-400 font-bold">{{ $isAr ? 'المحافظة والمدينة' : 'Governorate & City' }}</div>
                                        <div class="font-extrabold text-slate-700 mt-0.5">
                                            {{ $recGov ?: '—' }}@if($recCity) — {{ $recCity }}@endif
                                        </div>
                                    </div>
                                    <div class="bg-white rounded-xl border border-sanad-border p-3">
                                        <div class="text-[11px] text-slate-400 font-bold">{{ $order->pickupPoint ? ($isAr ? 'نقطة الاستلام' : 'Pickup Point') : ($isAr ? 'العنوان التفصيلي' : 'Detailed Address') }}</div>
                                        <div class="font-bold text-slate-700 mt-0.5">
                                            {{ $order->pickupPoint?->localized('name') ?? ($recAddress ?: '—') }}
                                        </div>
                                    </div>
                                </div>

                                <label class="flex items-center gap-2.5 bg-white rounded-xl border border-sanad-emerald/40 px-4 py-3 cursor-pointer">
                                    <input type="checkbox" wire:model="recipientVerified"
                                           class="w-4 h-4 rounded border-slate-300 text-sanad-emerald focus:ring-sanad-emerald">
                                    <span class="text-xs font-extrabold text-sanad-primary">
                                        {{ $isAr ? 'تم التحقق من بيانات المستلم (الأسرة) ورقم التواصل والتأكد من صحتها.' : 'I have verified the recipient details and contact phone number.' }}
                                    </span>
                                </label>
                                @error('recipientVerified') <p class="text-xs text-red-600 font-bold">{{ $message }}</p> @enderror
                            @endif
                        </div>

                        <!-- Step 1B: Assign Distributor & Confirm Stage 1 -->
                        <div class="lg:col-span-5 rounded-2xl border border-sanad-border bg-sanad-surface p-5 flex flex-col justify-between space-y-4">
                            <div class="space-y-3">
                                <div class="font-black text-sm text-sanad-primary border-b border-sanad-border pb-3">
                                    🏪 {{ $isAr ? 'ثانياً: تحديد الموزع / المتجر المعتمد' : '2. Select Partner Store / Distributor' }}
                                </div>
                                <div>
                                    <label class="block text-xs font-extrabold text-slate-600 mb-1.5">
                                        {{ $isAr ? 'اختر الموزع الذي سيستلم الطرد *' : 'Choose Distributor / Store *' }}
                                    </label>
                                    <select wire:model="distributorId"
                                            class="w-full rounded-xl border border-sanad-border bg-white px-3.5 py-2.5 text-xs sm:text-sm font-bold text-sanad-primary focus:border-sanad-primary focus:outline-none">
                                        <option value="">{{ $isAr ? '— اختر اسم الموزع / المتجر —' : '— Select Distributor —' }}</option>
                                        @foreach($distributors as $dist)
                                            <option value="{{ $dist->id }}">
                                                {{ $dist->name }}@if($dist->organization_name) ({{ $dist->organization_name }})@endif
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('distributorId') <p class="text-xs text-red-600 font-bold mt-1">{{ $message }}</p> @enderror
                                </div>
                            </div>

                            <div class="pt-3 border-t border-sanad-border space-y-2">
                                <button type="button" wire:click="markHandedToDistributor"
                                        @disabled($order->isBlindPool() && !$order->beneficiary)
                                        class="w-full py-3 px-4 rounded-xl text-xs sm:text-sm font-extrabold transition shadow-sm {{ ($order->isBlindPool() && !$order->beneficiary) ? 'bg-slate-200 text-slate-400 cursor-not-allowed' : 'bg-sanad-gold text-white hover:bg-sanad-goldDark' }}">
                                    📦 {{ $isAr ? 'تأكيد المرحلة 1: تغيير الحالة إلى «تم التسليم للموزع»' : 'Confirm Stage 1: Handed to Distributor' }}
                                </button>
                                @if($order->isBlindPool() && !$order->beneficiary)
                                    <p class="text-[11px] text-center text-sanad-goldDark font-bold">
                                        {{ $isAr ? 'يجب اختيار عائلة أولاً لتفعيل زر التسليم للموزع.' : 'Select a family first to enable this button.' }}
                                    </p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

            {{-- ===== STAGE 2: Handed to Distributor -> Confirm Final Delivery + Optional Photo ===== --}}
            @elseif($currentStage === 2)
                <div class="space-y-5">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <h2 class="text-base sm:text-lg font-black text-sanad-primary">
                                ✓ {{ $isAr ? 'المرحلة 2: تأكيد التسليم النهائي للمستفيد' : 'Stage 2: Confirm Final Delivery' }}
                            </h2>
                            <p class="text-xs text-slate-500 mt-0.5">
                                {{ $isAr ? 'تم تسليم الطلب للموزع بنجاح. عند استلام الأسرة للطرد يمكنك تأكيد التسليم النهائي مع خيار إرفاق صورة للتسليم (اختياري).' : 'Order is with the distributor. Confirm final delivery with an optional delivery proof photo.' }}
                            </p>
                        </div>
                        <span class="px-3.5 py-1.5 rounded-full bg-sanad-goldLight text-sanad-goldDark text-xs font-extrabold">
                            🏪 {{ $isAr ? 'الموزع المسند:' : 'Distributor:' }} {{ $order->distributor?->name ?? '—' }}
                        </span>
                    </div>

                    <!-- Verified Recipient Quick Strip -->
                    <div class="rounded-2xl bg-sanad-primaryLight/45 border border-sanad-primary/20 px-4 py-3 flex flex-wrap items-center gap-x-6 gap-y-2 text-xs">
                        <div><span class="text-slate-500 font-bold">{{ $isAr ? 'المستلم:' : 'Recipient:' }}</span> <strong class="text-sanad-primary">{{ $recName ?: '—' }}</strong></div>
                        <div><span class="text-slate-500 font-bold">{{ $isAr ? 'الجوال:' : 'Phone:' }}</span> <strong class="text-sanad-emerald ltr-num">{{ $recPhone ?: '—' }}</strong></div>
                        <div><span class="text-slate-500 font-bold">{{ $isAr ? 'المحافظة:' : 'Governorate:' }}</span> <strong class="text-slate-700">{{ $recGov ?: '—' }}</strong></div>
                    </div>

                    <!-- Optional Delivery Photo & Note Form -->
                    <div class="rounded-2xl border border-sanad-border bg-sanad-surface p-5 space-y-4">
                        <div class="font-black text-sm text-sanad-primary">
                            📷 {{ $isAr ? 'توثيق التسليم (خيار غير إجباري)' : 'Delivery Proof Options (Optional)' }}
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <button type="button" wire:click="$set('hasDeliveryPhoto', false)"
                                    class="p-4 rounded-2xl border text-start transition {{ !$hasDeliveryPhoto ? 'bg-white border-sanad-primary ring-2 ring-sanad-primary/15 shadow-sm' : 'bg-white/60 border-sanad-border hover:border-sanad-primary/50' }}">
                                <div class="font-extrabold text-xs sm:text-sm text-sanad-primary">
                                    {{ !$hasDeliveryPhoto ? '●' : '○' }} {{ $isAr ? 'بدون صورة تسليم' : 'No Delivery Photo' }}
                                </div>
                                <div class="text-[11px] text-slate-500 mt-1">
                                    {{ $isAr ? 'تأكيد التسليم وإغلاق الطلب مباشرة دون إرفاق صورة.' : 'Confirm delivery directly without uploading a photo.' }}
                                </div>
                            </button>

                            <button type="button" wire:click="$set('hasDeliveryPhoto', true)"
                                    class="p-4 rounded-2xl border text-start transition {{ $hasDeliveryPhoto ? 'bg-white border-sanad-emerald ring-2 ring-sanad-emerald/15 shadow-sm' : 'bg-white/60 border-sanad-border hover:border-sanad-emerald/50' }}">
                                <div class="font-extrabold text-xs sm:text-sm text-sanad-emerald">
                                    {{ $hasDeliveryPhoto ? '●' : '○' }} {{ $isAr ? '📷 إرفاق صورة للتسليم (اختياري)' : '📷 Attach Delivery Photo (Optional)' }}
                                </div>
                                <div class="text-[11px] text-slate-500 mt-1">
                                    {{ $isAr ? 'رفع صورة إثبات التسليم لحفظها داخل سجل الطلب.' : 'Upload a delivery proof photo to store with this order.' }}
                                </div>
                            </button>
                        </div>

                        @if($hasDeliveryPhoto)
                            <div class="rounded-2xl bg-white border border-dashed border-sanad-emerald/60 p-4 space-y-3">
                                <label class="block text-xs font-extrabold text-sanad-primary">
                                    {{ $isAr ? 'اختر صورة التسليم (JPG / PNG / WebP — حتى 5 ميجابايت):' : 'Choose Delivery Photo (max 5MB):' }}
                                </label>
                                <input type="file" wire:model="deliveryProofPhoto" accept="image/*"
                                       class="block w-full text-xs text-slate-600 file:me-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-extrabold file:bg-sanad-emeraldLight file:text-sanad-emerald hover:file:bg-sanad-emerald hover:file:text-white transition">
                                @error('deliveryProofPhoto') <p class="text-xs text-red-600 font-bold">{{ $message }}</p> @enderror

                                <div wire:loading wire:target="deliveryProofPhoto" class="text-xs font-bold text-sanad-goldDark">
                                    {{ $isAr ? 'جاري تجهيز معاينة الصورة...' : 'Preparing preview...' }}
                                </div>

                                @if($deliveryProofPhoto)
                                    <div class="pt-2">
                                        <img src="{{ $deliveryProofPhoto->temporaryUrl() }}" alt="Preview"
                                             class="max-h-52 rounded-2xl border border-sanad-border shadow-sm object-cover">
                                    </div>
                                @endif
                            </div>
                        @endif

                        <div>
                            <label class="block text-xs font-extrabold text-slate-600 mb-1">
                                {{ $isAr ? 'ملاحظات حول التسليم (اختياري)' : 'Delivery Note (Optional)' }}
                            </label>
                            <input type="text" wire:model="deliveryProofNote"
                                   placeholder="{{ $isAr ? 'مثال: تم التسليم يداً بيد للأسرة في الموعد المحدد...' : 'Optional delivery note...' }}"
                                   class="w-full rounded-xl border border-sanad-border bg-white px-3.5 py-2.5 text-xs sm:text-sm font-semibold focus:border-sanad-primary focus:outline-none">
                        </div>

                        <div class="flex justify-end pt-2">
                            <button type="button" wire:click="markDelivered" wire:loading.attr="disabled"
                                    class="px-6 py-3 rounded-xl bg-sanad-emerald text-white text-xs sm:text-sm font-extrabold hover:bg-sanad-emeraldDark transition shadow-sm">
                                ✓ {{ $isAr ? 'تأكيد المرحلة 2: تغيير الحالة إلى «تم التسليم»' : 'Confirm Stage 2: Mark as Delivered' }}
                            </button>
                        </div>
                    </div>
                </div>

            {{-- ===== STAGE 3: Delivered & Closed ===== --}}
            @else
                <div class="rounded-2xl bg-sanad-emeraldLight/60 border border-sanad-emerald/35 p-5 flex flex-col md:flex-row items-start md:items-center justify-between gap-5">
                    <div class="space-y-1.5">
                        <div class="inline-flex items-center gap-2 text-base font-black text-sanad-emeraldDark">
                            <span>✓</span>
                            <span>{{ $isAr ? 'تم استكمال جميع مراحل الطلب وتسليمه بنجاح' : 'Order Delivered & Closed Successfully' }}</span>
                        </div>
                        <div class="text-xs text-slate-600 font-bold flex flex-wrap gap-x-4 gap-y-1">
                            <span>🏪 {{ $isAr ? 'الموزع:' : 'Distributor:' }} <strong class="text-sanad-primary">{{ $order->distributor?->name ?? '—' }}</strong></span>
                            <span>👤 {{ $isAr ? 'المستلم:' : 'Recipient:' }} <strong class="text-sanad-primary">{{ $recName ?: '—' }}</strong></span>
                            @if($order->delivered_at)
                                <span>🕒 {{ $isAr ? 'وقت التسليم:' : 'Delivered At:' }} <strong class="ltr-num">{{ $order->delivered_at->format('Y-m-d H:i') }}</strong></span>
                            @endif
                        </div>
                        @if(!empty($order->delivery_proof_note))
                            <div class="text-xs text-slate-700 pt-1">
                                <span class="font-extrabold text-sanad-primary">{{ $isAr ? 'ملاحظة التسليم:' : 'Note:' }}</span>
                                {{ $order->delivery_proof_note }}
                            </div>
                        @endif
                    </div>

                    @if(!empty($order->delivery_proof_photo))
                        <a href="{{ asset($order->delivery_proof_photo) }}" target="_blank" class="shrink-0 group">
                            <img src="{{ asset($order->delivery_proof_photo) }}" alt="Delivery Proof"
                                 class="w-36 h-24 object-cover rounded-2xl border-2 border-white shadow-md group-hover:scale-105 transition">
                            <span class="block text-[11px] font-extrabold text-sanad-emerald text-center mt-1">
                                📷 {{ $isAr ? 'عرض صورة التسليم' : 'View Photo' }}
                            </span>
                        </a>
                    @endif
                </div>
            @endif
        </div>
    </div>

    <!-- Donor & Recipient Details Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-5 text-xs sm:text-sm">
        <div class="bg-white rounded-2xl border border-sanad-border p-5 space-y-2.5 shadow-sm">
            <div class="font-black text-sanad-primary text-sm border-b border-sanad-border pb-2.5">
                💳 {{ $isAr ? 'بيانات المانح والدفع' : 'Donor & Payment Info' }}
            </div>
            <div class="flex justify-between gap-2"><span class="text-slate-500">{{ $isAr ? 'اسم المانح' : 'Donor' }}</span><span class="font-bold">{{ $order->donor_name ?? '—' }}</span></div>
            <div class="flex justify-between gap-2"><span class="text-slate-500">{{ $isAr ? 'البريد الإلكتروني' : 'Email' }}</span><span class="font-bold ltr-num">{{ $order->donor_email ?? '—' }}</span></div>
            <div class="flex justify-between gap-2"><span class="text-slate-500">{{ $isAr ? 'بوابة الدفع' : 'Gateway' }}</span><span class="font-bold">{{ $order->payment_gateway ?? '—' }}</span></div>
            <div class="flex justify-between gap-2"><span class="text-slate-500">{{ $isAr ? 'المرجع المالي' : 'Payment Ref' }}</span><span class="font-bold ltr-num">{{ $order->payment_reference ?? '—' }}</span></div>
            <div class="flex justify-between gap-2"><span class="text-slate-500">{{ $isAr ? 'إخفاء اسم المرسل' : 'Hide Sender' }}</span><span class="font-bold">{{ $order->hide_sender ? ($isAr ? 'نعم (إهداء خفي)' : 'Yes') : ($isAr ? 'لا' : 'No') }}</span></div>
            @if($order->batch)
                <div class="flex justify-between gap-2"><span class="text-slate-500">{{ $isAr ? 'دفعة المؤسسة' : 'Org Batch' }}</span><span class="font-bold ltr-num">{{ $order->batch->batch_code }}</span></div>
            @endif
        </div>

        <div class="bg-white rounded-2xl border border-sanad-border p-5 space-y-2.5 shadow-sm">
            <div class="font-black text-sanad-primary text-sm border-b border-sanad-border pb-2.5">
                📍 {{ $isAr ? 'بيانات المستلم والتوصيل' : 'Recipient & Delivery Info' }}
            </div>
            <div class="flex justify-between gap-2">
                <span class="text-slate-500">{{ $isAr ? 'نمط الإهداء' : 'Mode' }}</span>
                <span class="font-extrabold text-sanad-goldDark">{{ $order->isBlindPool() ? ($isAr ? 'لا أعرف عائلة معينة (Blind Pool)' : 'Blind Pool') : ($isAr ? 'مستفيد محدد' : 'Specific Recipient') }}</span>
            </div>
            @if($order->isBlindPool() && $order->beneficiary)
                <div class="flex justify-between gap-2"><span class="text-slate-500">{{ $isAr ? 'رمز الأسرة' : 'Pool Code' }}</span><span class="font-black text-sanad-primary ltr-num">{{ $order->beneficiary->code }}</span></div>
            @endif
            <div class="flex justify-between gap-2"><span class="text-slate-500">{{ $isAr ? 'اسم المستلم' : 'Recipient' }}</span><span class="font-bold">{{ $recName ?: ($isAr ? 'لم يتم التعيين بعد' : 'Unassigned') }}</span></div>
            <div class="flex justify-between gap-2"><span class="text-slate-500">{{ $isAr ? 'رقم التواصل' : 'Phone' }}</span><span class="font-bold ltr-num">{{ $recPhone ?: '—' }}</span></div>
            <div class="flex justify-between gap-2"><span class="text-slate-500">{{ $isAr ? 'المحافظة' : 'Governorate' }}</span><span class="font-bold">{{ $recGov ?: '—' }}</span></div>
            @if($recCity)
                <div class="flex justify-between gap-2"><span class="text-slate-500">{{ $isAr ? 'المدينة / الحي' : 'City' }}</span><span class="font-bold">{{ $recCity }}</span></div>
            @endif
            @if($order->pickupPoint)
                <div class="flex justify-between gap-2"><span class="text-slate-500">{{ $isAr ? 'نقطة الاستلام' : 'Pickup Point' }}</span><span class="font-bold text-sanad-emerald">{{ $order->pickupPoint->localized('name') }}</span></div>
            @elseif($recAddress)
                <div class="flex justify-between gap-2"><span class="text-slate-500">{{ $isAr ? 'العنوان التفصيلي' : 'Address' }}</span><span class="font-semibold text-end">{{ $recAddress }}</span></div>
            @endif
            <div class="flex justify-between gap-2"><span class="text-slate-500">{{ $isAr ? 'الموزع / المتجر المسند' : 'Assigned Store' }}</span><span class="font-extrabold text-sanad-primary">{{ $order->distributor?->name ?? ($isAr ? 'غير مسند بعد' : 'Unassigned') }}</span></div>
        </div>
    </div>

    <!-- Purchased Items & Custom Components Breakdown -->
    <div class="bg-white rounded-2xl border border-sanad-border overflow-hidden shadow-sm">
        <div class="px-5 py-3.5 bg-sanad-primaryLight/70 font-black text-sm text-sanad-primary">
            🎁 {{ $isAr ? 'تفاصيل السلال والأصناف المشتراة' : 'Purchased Items & Custom Components' }}
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-xs sm:text-sm">
                <thead class="bg-sanad-surface text-xs text-slate-500">
                    <tr>
                        <th class="px-4 py-3 text-start">{{ $isAr ? 'الصنف / السلة' : 'Item' }}</th>
                        <th class="px-4 py-3 text-center">{{ $isAr ? 'الكمية' : 'Qty' }}</th>
                        <th class="px-4 py-3 text-end">{{ $isAr ? 'سعر الوحدة (₪)' : 'Unit (₪)' }}</th>
                        <th class="px-4 py-3 text-end">{{ $isAr ? 'الإجمالي (₪)' : 'Subtotal (₪)' }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-sanad-border">
                    @foreach($order->items as $ordItem)
                        <tr>
                            <td class="px-4 py-3">
                                <div class="font-extrabold text-sanad-primary">{{ $ordItem->localizedSnapshotName() }}</div>
                                @if(!empty($ordItem->custom_components_json) && is_array($ordItem->custom_components_json))
                                    <div class="mt-1.5 flex flex-wrap gap-1.5">
                                        @foreach($ordItem->custom_components_json as $cc)
                                            <span class="px-2 py-0.5 rounded-md bg-sanad-surface border border-sanad-border text-[11px] font-bold text-slate-600">
                                                {{ $isAr ? ($cc['label_ar'] ?? '') : ($cc['label_en'] ?? '') }} × {{ $cc['qty'] ?? 1 }}
                                            </span>
                                        @endforeach
                                    </div>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-center font-bold"><span class="ltr-num">{{ $ordItem->quantity }}</span></td>
                            <td class="px-4 py-3 text-end"><span class="ltr-num">₪{{ number_format(round((float) $ordItem->unit_price_usd_snapshot * $nisRate, 2), 2) }}</span></td>
                            <td class="px-4 py-3 text-end font-black"><span class="ltr-num">₪{{ number_format(round((float) $ordItem->line_total_usd_snapshot * $nisRate, 2), 2) }}</span></td>
                        </tr>
                    @endforeach
                    @if($order->packaging)
                        <tr>
                            <td class="px-4 py-3 font-semibold text-slate-700">
                                {{ $isAr ? 'التغليف: ' : 'Packaging: ' }}{{ $isAr ? $order->packaging->packaging_name_ar_snapshot : $order->packaging->packaging_name_en_snapshot }}
                            </td>
                            <td class="px-4 py-3 text-center"><span class="ltr-num">1</span></td>
                            <td class="px-4 py-3 text-end"><span class="ltr-num">₪{{ number_format(round((float) $order->packaging->price_usd_snapshot * $nisRate, 2), 2) }}</span></td>
                            <td class="px-4 py-3 text-end font-bold"><span class="ltr-num">₪{{ number_format(round((float) $order->packaging->price_usd_snapshot * $nisRate, 2), 2) }}</span></td>
                        </tr>
                    @endif
                    <tr>
                        <td colspan="3" class="px-4 py-3 font-semibold text-slate-600">{{ $isAr ? 'رسوم التوصيل' : 'Delivery Fee' }}</td>
                        <td class="px-4 py-3 text-end font-bold"><span class="ltr-num">₪{{ number_format(round((float) $order->delivery_fee_usd * $nisRate, 2), 2) }}</span></td>
                    </tr>
                </tbody>
                <tfoot class="bg-sanad-goldLight/80 border-t border-sanad-gold/40">
                    <tr>
                        <td colspan="3" class="px-4 py-3.5 font-black text-sanad-primary text-sm">{{ $isAr ? 'الإجمالي النهائي للطلب' : 'Grand Total' }}</td>
                        <td class="px-4 py-3.5 text-end font-black text-sanad-primary text-lg">
                            <span class="ltr-num">₪{{ number_format(round((float) $order->total_usd * $nisRate, 2), 2) }}</span>
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    @if($order->gift_message || $order->verification)
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs sm:text-sm">
            @if($order->gift_message)
                <div class="rounded-2xl bg-sanad-goldLight/60 border border-sanad-gold/40 p-5">
                    <div class="font-extrabold text-sanad-goldDark mb-1">💌 {{ $isAr ? 'رسالة بطاقة الإهداء' : 'Gift Card Message' }}</div>
                    <p class="text-slate-700 leading-relaxed">{{ $order->gift_message }}</p>
                </div>
            @endif

            @if($order->verification)
                <div class="rounded-2xl bg-sanad-emeraldLight/55 border border-sanad-emerald/35 p-5 space-y-1.5">
                    <div class="font-extrabold text-sanad-emerald">🔐 {{ $isAr ? 'حالة التوثيق (Blind OTP)' : 'Verification Status (Blind OTP)' }}</div>
                    <div><span class="text-slate-500">{{ $isAr ? 'طريقة التحقق:' : 'Method:' }}</span> <span class="font-bold">{{ $order->verification->verification_method }}</span></div>
                    <div><span class="text-slate-500">{{ $isAr ? 'عدد المحاولات:' : 'Attempts:' }}</span> <span class="font-bold ltr-num">{{ $order->verification->attempts_count }}</span></div>
                    @if($order->verification->verified_at)
                        <div><span class="text-slate-500">{{ $isAr ? 'وقت التوثيق:' : 'Verified At:' }}</span> <span class="font-bold ltr-num">{{ $order->verification->verified_at->format('Y-m-d H:i') }}</span></div>
                    @endif
                </div>
            @endif
        </div>
    @endif

    @if(!$isDelivered && !$isCancelled)
        <div class="bg-white rounded-2xl border border-red-200 p-5 flex flex-wrap items-center justify-between gap-4 shadow-sm">
            <div>
                <div class="text-sm font-black text-red-700">{{ $isAr ? 'إلغاء الطلب' : 'Cancel Order' }}</div>
                <p class="text-xs text-slate-500 mt-0.5">
                    {{ $isAr ? 'تحويل حالة هذا الطلب إلى «ملغي» وإيقاف إجراءات التجهيز والتسليم.' : 'Change this order status to Cancelled and stop fulfillment.' }}
                </p>
            </div>
            <button type="button"
                    wire:click="cancelOrder"
                    wire:confirm="{{ $isAr ? 'هل أنت متأكد من إلغاء هذا الطلب وتحويل حالته إلى ملغي؟' : 'Are you sure you want to cancel this order?' }}"
                    class="px-6 py-2.5 rounded-xl bg-red-600 text-white text-xs sm:text-sm font-extrabold hover:bg-red-700 transition shadow-sm">
                ✕ {{ $isAr ? 'إلغاء الطلب' : 'Cancel Order' }}
            </button>
        </div>
    @endif

    {{-- ==================== BLIND POOL FAMILY PICKER POPUP MODAL ==================== --}}
    @if($showFamilyModal && $order->isBlindPool())
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm"
             wire:click.self="closeFamilyModal"
             role="dialog" aria-modal="true">
            <div class="bg-white rounded-3xl border border-sanad-border shadow-2xl max-w-4xl w-full max-h-[88vh] flex flex-col overflow-hidden">
                <!-- Modal Header -->
                <div class="px-6 py-4 bg-sanad-primaryDark text-white flex items-center justify-between gap-3 shrink-0">
                    <div>
                        <h3 class="text-base sm:text-lg font-black">
                            👨‍👩‍👧‍👦 {{ $isAr ? 'اختيار عائلة مستحقة — مرتبة من الأقل استفادة إلى الأكثر' : 'Select Verified Family (Sorted Least Benefited First)' }}
                        </h3>
                        <p class="text-[11px] text-white/75 mt-0.5">
                            {{ $isAr ? 'لتحقيق عدالة التوزيع، تظهر الأسر الأقل استفادة في أعلى القائمة تلقائياً.' : 'Families with the fewest prior benefits appear first for fair distribution.' }}
                        </p>
                    </div>
                    <button type="button" wire:click="closeFamilyModal"
                            class="w-9 h-9 rounded-full bg-white/15 hover:bg-red-500 text-white font-black transition shrink-0">
                        ✕
                    </button>
                </div>

                <!-- Search & Governorate Filter Bar -->
                <div class="px-6 py-4 bg-sanad-surface border-b border-sanad-border grid grid-cols-1 sm:grid-cols-12 gap-3 shrink-0">
                    <div class="sm:col-span-8">
                        <input type="text" wire:model.live.debounce.250ms="familySearch"
                               placeholder="{{ $isAr ? '🔍 ابحث باسم الأسرة، الرمز، رقم التواصل أو العنوان...' : '🔍 Search by family name, code, phone or address...' }}"
                               class="w-full rounded-xl border border-sanad-border bg-white px-4 py-2.5 text-xs sm:text-sm font-semibold focus:border-sanad-primary focus:outline-none">
                    </div>
                    <div class="sm:col-span-4">
                        <select wire:model.live="familyFilterGovId"
                                class="w-full rounded-xl border border-sanad-border bg-white px-3.5 py-2.5 text-xs sm:text-sm font-bold text-sanad-primary focus:border-sanad-primary focus:outline-none">
                            <option value="">{{ $isAr ? 'كل المحافظات' : 'All Governorates' }}</option>
                            @foreach($governorates as $gov)
                                <option value="{{ $gov->id }}">{{ $gov->localized('name') }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Families List (Scrollable) -->
                <div class="flex-1 overflow-y-auto p-4 sm:p-6">
                    <div class="overflow-x-auto rounded-2xl border border-sanad-border">
                        <table class="w-full text-xs sm:text-sm">
                            <thead class="bg-sanad-surface text-xs text-slate-500 sticky top-0">
                                <tr>
                                    <th class="px-4 py-3 text-start">{{ $isAr ? 'الأسرة والرمز' : 'Family & Code' }}</th>
                                    <th class="px-4 py-3 text-start">{{ $isAr ? 'المحافظة والعنوان' : 'Governorate & Address' }}</th>
                                    <th class="px-4 py-3 text-start">{{ $isAr ? 'رقم التواصل' : 'Phone' }}</th>
                                    <th class="px-4 py-3 text-center">{{ $isAr ? 'مرات الاستفادة' : 'Benefits' }}</th>
                                    <th class="px-4 py-3 text-end">{{ $isAr ? 'اختيار' : 'Select' }}</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-sanad-border bg-white">
                                @forelse($filteredFamilies as $ben)
                                    @php
                                        $bCount = (int) ($ben->benefits_count ?? 0);
                                        $isCurrent = $order->beneficiary_pool_id === $ben->id;
                                    @endphp
                                    <tr class="hover:bg-sanad-primaryLight/35 transition {{ $isCurrent ? 'bg-sanad-emeraldLight/40' : '' }}">
                                        <td class="px-4 py-3 text-start">
                                            <div class="font-extrabold text-sanad-primary">{{ $ben->full_name_encrypted }}</div>
                                            <div class="text-[11px] text-slate-500">
                                                <span class="ltr-num font-bold">{{ $ben->code }}</span>
                                                • {{ $ben->family_size }} {{ $isAr ? 'أفراد' : 'members' }}
                                            </div>
                                        </td>
                                        <td class="px-4 py-3 text-start">
                                            <div class="font-extrabold text-slate-700">{{ $ben->governorate?->localized('name') ?? '—' }}</div>
                                            <div class="text-[11px] text-slate-500 max-w-[220px] truncate">
                                                {{ $ben->city?->localized('name') ? ($ben->city->localized('name') . ' — ') : '' }}{{ $ben->address_encrypted ?: '—' }}
                                            </div>
                                        </td>
                                        <td class="px-4 py-3 text-start font-bold text-slate-700">
                                            <span class="ltr-num">{{ $ben->phone_encrypted ?: '—' }}</span>
                                        </td>
                                        <td class="px-4 py-3 text-center">
                                            <span class="px-2.5 py-1 rounded-full text-xs font-black ltr-num {{ $bCount === 0 ? 'bg-sanad-emeraldLight text-sanad-emerald' : ($bCount <= 2 ? 'bg-sanad-primaryLight text-sanad-primary' : 'bg-sanad-goldLight text-sanad-goldDark') }}">
                                                {{ $bCount }} {{ $isAr ? 'مرة' : 'x' }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-3 text-end">
                                            <button type="button" wire:click="selectFamilyFromModal({{ $ben->id }})"
                                                    class="px-3.5 py-1.5 rounded-xl text-xs font-extrabold transition shadow-sm {{ $isCurrent ? 'bg-sanad-emerald text-white' : 'bg-sanad-gold text-white hover:bg-sanad-goldDark' }}">
                                                {{ $isCurrent ? ($isAr ? '✓ مختارة' : '✓ Selected') : ($isAr ? 'اختيار' : 'Select') }}
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-4 py-10 text-center text-slate-400 text-xs">
                                            {{ $isAr ? 'لا توجد أسر مطابقة لخيارات البحث.' : 'No matching families found.' }}
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
