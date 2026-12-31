@php $isAr = app()->getLocale() === 'ar'; @endphp
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16 space-y-8">
    <!-- Header -->
    <div class="text-center space-y-3">
        <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-sanad-primaryLight border border-sanad-primary/20 text-sanad-primary text-xs font-extrabold">
            <span>🔍</span>
            <span>{{ $isAr ? 'تتبع حالة إهدائك لحظياً مع حفظ خصوصية المستفيد' : 'Privacy-Safe Live Order Tracking' }}</span>
        </span>
        <h1 class="text-2xl sm:text-4xl font-black text-sanad-primary">
            {{ $isAr ? 'تتبع حالة طلبك' : 'Track Your Gift Order' }}
        </h1>
        <p class="text-xs sm:text-sm text-slate-500 max-w-xl mx-auto leading-relaxed font-medium">
            {{ $isAr ? 'أدخل رقم الطلب الموجود في وصل الفاتورة لمعرفة المرحلة الحالية لتجهيز وتسليم هديتك دون كشف أي بيانات شخصية للمستفيد.' : 'Enter the order number from your receipt to check the current preparation and delivery stage without exposing any personal recipient data.' }}
        </p>
    </div>

    <!-- Search Card -->
    <form wire:submit.prevent="searchOrder" class="bg-white rounded-3xl border border-sanad-border p-5 sm:p-6 shadow-sm space-y-3">
        <label class="block text-xs font-extrabold text-slate-600">
            {{ $isAr ? 'رقم الطلب' : 'Order Number' }}
        </label>
        <div class="flex flex-col sm:flex-row gap-3">
            <input type="text"
                   wire:model="orderNumber"
                   dir="ltr"
                   placeholder="{{ $isAr ? 'مثال: 2026120001' : 'e.g. 2026120001' }}"
                   class="flex-1 h-12 rounded-2xl border border-sanad-border bg-sanad-surface px-4 text-sm sm:text-base font-black text-sanad-primary tracking-wider focus:outline-none focus:border-sanad-primary focus:bg-white transition">
            <button type="submit" wire:loading.attr="disabled"
                    class="h-12 px-7 rounded-2xl bg-sanad-gold hover:bg-sanad-goldDark text-white text-sm font-extrabold transition shadow-sm shrink-0">
                <span wire:loading.remove wire:target="searchOrder">🔍 {{ $isAr ? 'تتبع الطلب' : 'Track Order' }}</span>
                <span wire:loading wire:target="searchOrder">{{ $isAr ? 'جاري البحث...' : 'Searching...' }}</span>
            </button>
        </div>

        @if($errorMessage)
            <div class="rounded-2xl bg-red-50 border border-red-200 text-red-700 px-4 py-3 text-xs sm:text-sm font-bold">
                ⚠ {{ $errorMessage }}
            </div>
        @endif
    </form>

    <!-- Result Card -->
    @if($trackedOrder)
        @php
            $stage = (int) $trackedOrder['stage_index'];
            $steps = [
                1 => ['icon' => '✓', 'label' => $isAr ? 'استلام الطلب والدفع' : 'Order & Payment Confirmed'],
                2 => ['icon' => '📦', 'label' => $isAr ? 'التجهيز والتغليف' : 'Prepared & Packaged'],
                3 => ['icon' => '🏪', 'label' => $isAr ? 'لدى الموزع المعتمد' : 'With Accredited Distributor'],
                4 => ['icon' => '🎁', 'label' => $isAr ? 'تم التسليم بنجاح' : 'Delivered Successfully'],
            ];
        @endphp

        <div class="bg-white rounded-3xl border border-sanad-border overflow-hidden shadow-md space-y-6 p-6 sm:p-8">
            <!-- Top Summary -->
            <div class="flex flex-wrap items-start justify-between gap-4 border-b border-sanad-border pb-5">
                <div>
                    <div class="text-xs font-bold text-slate-400">{{ $isAr ? 'رقم الطلب' : 'Order Number' }}</div>
                    <div class="text-2xl font-black text-sanad-primary ltr-num mt-0.5">#{{ $trackedOrder['order_number'] }}</div>
                    <div class="text-xs text-slate-500 font-semibold mt-1 ltr-num">
                        🕒 {{ $trackedOrder['created_at'] }}
                    </div>
                </div>
                <span class="px-4 py-1.5 rounded-full text-xs sm:text-sm font-extrabold {{ $trackedOrder['is_cancelled'] ? 'bg-red-100 text-red-700' : ($trackedOrder['is_delivered'] ? 'bg-sanad-emerald text-white' : 'bg-sanad-goldLight text-sanad-goldDark border border-sanad-gold/40') }}">
                    {{ $trackedOrder['status_label'] }}
                </span>
            </div>

            <!-- 4-Step Visual Timeline -->
            @if(!$trackedOrder['is_cancelled'])
                <div class="grid grid-cols-1 sm:grid-cols-4 gap-3">
                    @foreach($steps as $num => $st)
                        @php $reached = $stage >= $num; @endphp
                        <div class="rounded-2xl border p-4 text-center transition {{ $reached ? 'bg-sanad-emeraldLight/60 border-sanad-emerald/40' : 'bg-sanad-surface border-sanad-border opacity-60' }}">
                            <div class="w-9 h-9 mx-auto rounded-full flex items-center justify-center text-sm font-black {{ $reached ? 'bg-sanad-emerald text-white' : 'bg-slate-200 text-slate-500' }}">
                                {{ $reached ? '✓' : $num }}
                            </div>
                            <div class="text-xs font-extrabold mt-2 {{ $reached ? 'text-sanad-primary' : 'text-slate-500' }}">
                                {{ $st['label'] }}
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

            <!-- Delivery Method & Distributor / Pickup Location (Shown When With Accredited Distributor) -->
            @if(!empty($trackedOrder['is_with_distributor']))
                <div class="rounded-2xl bg-sanad-goldLight/65 border-2 border-sanad-gold/45 p-5 space-y-3">
                    <div class="flex items-center gap-2 text-xs sm:text-sm font-black text-sanad-goldDark">
                        <span>{{ !empty($trackedOrder['is_parcel_delivery']) ? '🚚' : '🏪' }}</span>
                        <span>{{ $isAr ? 'تفاصيل التسليم — الطلب لدى الموزع المعتمد' : 'Delivery Details — With Accredited Distributor' }}</span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs sm:text-sm">
                        <div class="rounded-xl bg-white border border-sanad-gold/30 p-3.5 space-y-1">
                            <div class="text-[11px] font-bold text-slate-400">
                                {{ $isAr ? 'طريقة التسليم' : 'Delivery Method' }}
                            </div>
                            <div class="font-extrabold text-sanad-primary">
                                {{ $trackedOrder['delivery_method_label'] }}
                            </div>
                        </div>

                        <div class="rounded-xl bg-white border border-sanad-gold/30 p-3.5 space-y-1">
                            <div class="text-[11px] font-bold text-slate-400">
                                {{ !empty($trackedOrder['is_parcel_delivery'])
                                    ? ($isAr ? 'جهة التوصيل والمنطقة' : 'Delivery Courier & Area')
                                    : ($isAr ? 'الموزع / مكان التسليم' : 'Distributor / Pickup Location') }}
                            </div>
                            <div class="font-extrabold text-sanad-primary">
                                {{ $trackedOrder['delivery_place_title'] }}
                            </div>
                            @if(!empty($trackedOrder['delivery_place_subtitle']))
                                <div class="text-[11px] font-semibold text-slate-500">
                                    📍 {{ $trackedOrder['delivery_place_subtitle'] }}
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @endif

            <!-- Privacy-Safe Order Details -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs sm:text-sm">
                <div class="rounded-2xl bg-sanad-surface border border-sanad-border p-4 space-y-1">
                    <div class="text-[11px] font-bold text-slate-400">{{ $isAr ? 'محافظة التوزيع' : 'Delivery Governorate' }}</div>
                    <div class="font-extrabold text-sanad-primary">📍 {{ $trackedOrder['governorate'] }}</div>
                </div>
                <div class="rounded-2xl bg-sanad-surface border border-sanad-border p-4 space-y-1">
                    <div class="text-[11px] font-bold text-slate-400">{{ $isAr ? 'طريقة التغليف' : 'Packaging' }}</div>
                    <div class="font-extrabold text-sanad-primary">🎀 {{ $trackedOrder['packaging'] }}</div>
                </div>
            </div>

            <!-- Items Summary -->
            @if(!empty($trackedOrder['items']))
                <div class="rounded-2xl border border-sanad-border overflow-hidden">
                    <div class="px-4 py-2.5 bg-sanad-surface border-b border-sanad-border text-xs font-extrabold text-sanad-primary">
                        🎁 {{ $isAr ? 'محتويات الإهداء' : 'Gift Contents' }}
                    </div>
                    <div class="divide-y divide-sanad-border/70 px-4">
                        @foreach($trackedOrder['items'] as $it)
                            <div class="py-3 flex items-center justify-between text-xs sm:text-sm font-bold text-slate-700">
                                <span>• {{ $it['name'] }}</span>
                                <span class="px-2.5 py-0.5 rounded-lg bg-sanad-primaryLight text-sanad-primary font-black ltr-num">×{{ $it['quantity'] }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            @if($trackedOrder['delivered_at'])
                <div class="rounded-2xl bg-sanad-emeraldLight/70 border border-sanad-emerald/35 px-4 py-3 text-xs sm:text-sm font-extrabold text-sanad-emeraldDark flex items-center justify-between gap-2">
                    <span>✓ {{ $isAr ? 'تم توثيق التسليم الكريم للمستفيد عبر رمز الاستلام SMS Code' : 'Dignified delivery verified via SMS Code' }}</span>
                    <span class="ltr-num">{{ $trackedOrder['delivered_at'] }}</span>
                </div>
            @endif
        </div>
    @endif
</div>
