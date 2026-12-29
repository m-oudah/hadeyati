@php $isAr = app()->getLocale() === 'ar'; @endphp
<div>
    <!-- Gradient Header Banner -->
    <section class="bg-gradient-to-br from-[#083D37] via-[#0F6A5F] to-[#19534B] text-white py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-wrap items-center justify-between gap-6">
            <div class="max-w-2xl space-y-2.5">
                <span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-white/15 border border-sanad-gold/50 text-xs font-extrabold">
                    {{ $isAr ? 'دليل السلال والهدايا والأصناف' : 'Complete Gifts & Baskets Catalog' }}
                </span>
                <h1 class="text-2xl sm:text-4xl font-black">
                    {{ $isAr ? 'السلال والهدايا والأصناف الأساسية' : 'Baskets, Gifts & Essential Items' }}
                </h1>
                <p class="text-sm text-white/85 font-medium">
                    {{ $isAr
                        ? 'فلتر السلال والباكجات والأصناف المنفردة حسب التصنيف أو نوع الباكج أو السعر بالشيكل واختر هديتك الكريمة.'
                        : 'Filter baskets, packages, and single items by category, package type, or price in ILS.' }}
                </p>
            </div>
            <a href="{{ route('gifts.index', ['type' => 'basket', 'mode' => 'blind_pool']) }}"
               class="btn-shimmer px-6 py-3 rounded-2xl bg-sanad-gold text-white text-xs sm:text-sm font-extrabold hover:bg-sanad-goldDark transition shadow-lg">
                {{ __('wasanad.hero_cta_blind') }}
            </a>
        </div>
    </section>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-8">
        @if($mode === 'blind_pool')
            <div class="rounded-3xl bg-sanad-goldLight border border-sanad-gold/50 px-6 py-4 flex flex-wrap items-center justify-between gap-4 shadow-sm">
                <div class="flex items-center gap-3">
                    <span class="w-10 h-10 rounded-2xl bg-sanad-gold text-white flex items-center justify-center text-lg shrink-0">🤲</span>
                    <div>
                        <div class="text-sm font-black text-sanad-primary">
                            {{ $isAr ? 'إهداء لأسرة موثقة (الصدقة الخفية)' : 'Gifting a Verified Family (Blind Pool)' }}
                        </div>
                        <p class="text-xs text-slate-600 font-semibold mt-0.5">
                            {{ $isAr ? 'اختر سلة من السلال الجاهزة أدناه، وسيتم توجيهك مباشرة لاستكمال الإهداء لأسرة موثقة بكرامة وخصوصية.' : 'Choose any ready basket below to complete your gift for a verified family in dignity.' }}
                        </p>
                    </div>
                </div>
                <button type="button" wire:click="$set('mode', '')"
                        class="px-3.5 py-1.5 rounded-xl bg-white border border-sanad-border text-xs font-bold text-slate-600 hover:border-sanad-primary hover:text-sanad-primary transition">
                    {{ $isAr ? 'إلغاء الوضع' : 'Exit Mode' }}
                </button>
            </div>
        @endif
        <!-- Unified Top Bar Card: Tabs (Ready Baskets | Single Items | All) + Search Box -->
        <div class="bg-white rounded-3xl border border-sanad-border p-3.5 sm:p-4 shadow-md shadow-sanad-primary/5 flex flex-col lg:flex-row items-stretch lg:items-center justify-between gap-3.5">
            <!-- Tabs -->
            <div class="flex flex-wrap items-center gap-2">
                <button type="button" wire:click="setTypeTab('basket')"
                        class="px-5 py-2.5 rounded-xl text-xs sm:text-sm font-extrabold transition flex items-center gap-2 {{ $type === 'basket' ? 'bg-sanad-primary text-white shadow-sm' : 'bg-sanad-surface text-sanad-slate hover:bg-sanad-primaryLight/60 hover:text-sanad-primary' }}">
                    <span>🎁</span>
                    <span>{{ $isAr ? 'سلال جاهزة' : 'Ready Baskets' }}</span>
                    <span class="px-2 py-0.5 rounded-full text-[11px] font-black ltr-num {{ $type === 'basket' ? 'bg-white/20 text-white' : 'bg-sanad-primaryLight text-sanad-primary' }}">
                        {{ $basketsCount }}
                    </span>
                </button>

                <button type="button" wire:click="setTypeTab('single_item')"
                        class="px-5 py-2.5 rounded-xl text-xs sm:text-sm font-extrabold transition flex items-center gap-2 {{ $type === 'single_item' ? 'bg-sanad-gold text-white shadow-sm' : 'bg-sanad-surface text-sanad-slate hover:bg-sanad-goldLight hover:text-sanad-goldDark' }}">
                    <span>📦</span>
                    <span>{{ $isAr ? 'أصناف منفردة' : 'Single Items' }}</span>
                    <span class="px-2 py-0.5 rounded-full text-[11px] font-black ltr-num {{ $type === 'single_item' ? 'bg-white/20 text-white' : 'bg-sanad-goldLight text-sanad-goldDark' }}">
                        {{ $singleItemsCount }}
                    </span>
                </button>

                <button type="button" wire:click="setTypeTab('all')"
                        class="px-4 py-2.5 rounded-xl text-xs sm:text-sm font-extrabold transition flex items-center gap-2 {{ $type === 'all' ? 'bg-sanad-emerald text-white shadow-sm' : 'bg-sanad-surface text-slate-600 hover:bg-sanad-primaryLight/40 hover:text-sanad-primary' }}">
                    <span>{{ $isAr ? 'عرض الكل' : 'All' }}</span>
                    <span class="px-2 py-0.5 rounded-full text-[11px] font-black ltr-num {{ $type === 'all' ? 'bg-white/20 text-white' : 'bg-slate-200/70 text-slate-600' }}">
                        {{ $allItemsCount }}
                    </span>
                </button>
            </div>

            <!-- Inline Search Input + Clear Button -->
            <div class="flex items-center gap-2.5 flex-1 lg:max-w-md">
                <div class="relative flex-1">
                    <span class="pointer-events-none absolute inset-y-0 start-3.5 flex items-center text-slate-400 text-sm">🔍</span>
                    <input type="text" wire:model.live.debounce.300ms="search"
                           placeholder="{{ __('wasanad.search_placeholder') }}"
                           class="w-full rounded-xl border border-sanad-border bg-sanad-surface ps-10 pe-4 py-2.5 text-xs sm:text-sm font-semibold focus:bg-white focus:outline-none focus:border-sanad-primary focus:ring-2 focus:ring-sanad-primary/15 transition">
                </div>
                @if(trim($search) !== '')
                    <button type="button" wire:click="$set('search', '')"
                            class="px-3.5 py-2.5 rounded-xl border border-sanad-border text-xs font-extrabold text-slate-500 hover:border-sanad-gold hover:text-sanad-gold transition shrink-0">
                        ✕
                    </button>
                @endif
            </div>
        </div>

        <!-- Detailed Items Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-7">
            @forelse($items as $item)
                @php
                    $status = $item->aggregateAvailability(null);
                    $priceUsd = $item->effectivePriceUsd(null);
                    $showCounter = $globalShowCounter && $item->show_orders_count;
                @endphp
                <article class="sanad-card bg-white rounded-3xl border border-sanad-border overflow-hidden flex flex-col group">
                    <div class="relative aspect-[4/3] bg-sanad-surface overflow-hidden">
                        <img src="{{ $item->imageUrl() }}"
                             alt="{{ $item->localized('image_alt') ?? $item->localized('name') }}"
                             onerror="this.src='{{ asset('images/fallback-basket.svg') }}'"
                             class="w-full h-full object-cover group-hover:scale-105 transition duration-700">

                        <div class="absolute top-3.5 start-3.5">
                            @if($status === 'available')
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-extrabold bg-sanad-primary text-white shadow-md">
                                    <span class="w-1.5 h-1.5 rounded-full bg-white animate-pulse"></span>
                                    {{ __('wasanad.status_available') }}
                                </span>
                            @elseif($status === 'limited')
                                <span class="px-3 py-1 rounded-full text-[11px] font-extrabold bg-sanad-gold text-white shadow-md">
                                    ● {{ __('wasanad.status_limited') }}
                                </span>
                            @else
                                <span class="px-3 py-1 rounded-full text-[11px] font-extrabold bg-slate-600 text-white shadow-md">
                                    ● {{ __('wasanad.status_out_of_stock') }}
                                </span>
                            @endif
                        </div>

                        @if($showCounter)
                            <div class="absolute top-3.5 end-3.5 px-3 py-1 rounded-full bg-white/95 backdrop-blur-sm border border-sanad-gold/50 text-[11px] font-extrabold text-sanad-primary shadow-md flex items-center gap-1.5">
                                <span>{{ __('wasanad.orders_count_label') }}:</span>
                                <span class="ltr-num text-sanad-gold font-black">{{ number_format($item->orders_count) }}</span>
                            </div>
                        @endif
                    </div>

                    <div class="p-6 flex-1 flex flex-col">
                        <div class="flex items-center justify-between gap-2 mb-1.5">
                            <span class="text-[11px] font-extrabold text-sanad-primary">{{ $item->category?->localized('name') }}</span>
                            <span class="px-2 py-0.5 rounded-md bg-sanad-goldLight text-sanad-goldDark text-[10px] font-extrabold">
                                {{ match($item->type) {
                                    'basket' => $isAr ? 'سلة جاهزة' : 'Basket',
                                    'single_item' => $isAr ? 'صنف منفرد' : 'Single Item',
                                    default => $isAr ? 'سلة مخصصة' : 'Custom',
                                } }}
                            </span>
                        </div>

                        <h2 class="text-lg font-extrabold text-sanad-primary leading-snug group-hover:text-sanad-goldDark transition">
                            {{ $item->localized('name') }}
                        </h2>
                        <p class="text-xs text-slate-600 mt-2 leading-relaxed font-medium">
                            {{ $item->localized('description') ?? $item->localized('short_desc') }}
                        </p>

                        @if($item->basketItems->isNotEmpty())
                            <ul class="mt-4 space-y-1.5 text-xs text-slate-600 border-t border-sanad-border/80 pt-3.5">
                                @foreach($item->basketItems as $component)
                                    <li class="flex items-center justify-between">
                                        <span class="flex items-center gap-1.5">
                                            <span class="w-1.5 h-1.5 rounded-full bg-sanad-gold"></span>
                                            {{ $component->localized('label') }}
                                        </span>
                                        <span class="font-bold text-sanad-primary">{{ $component->localized('quantity_label') }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        @endif

                        <div class="mt-auto pt-5 space-y-3 border-t border-sanad-border/60 mt-5">
                            <div class="flex items-center justify-between gap-3">
                                <div>
                                    <div class="text-2xl font-black text-sanad-slate ltr-num">
                                        {{ $currencyService->format($priceUsd, 'ILS') }}
                                    </div>
                                    <div class="text-[11px] font-semibold text-slate-400">
                                        {{ $isAr ? 'شيكل (ILS)' : 'ILS (₪)' }}
                                    </div>
                                </div>

                                @if($status !== 'out_of_stock')
                                    <a href="{{ route('gift.checkout', array_filter(['item' => $item->slug, 'mode' => $mode ?: null])) }}"
                                       class="btn-shimmer px-5 py-2.5 rounded-xl bg-sanad-gold text-white text-xs font-extrabold hover:bg-sanad-goldDark hover:shadow-lg transition">
                                        {{ __('wasanad.gift_this') }}
                                    </a>
                                @else
                                    <span class="px-4 py-2.5 rounded-xl bg-slate-100 text-slate-400 text-xs font-bold cursor-not-allowed">
                                        {{ __('wasanad.out_of_stock_btn') }}
                                    </span>
                                @endif
                            </div>

                            <button type="button" wire:click="showDetails({{ $item->id }})"
                                    class="w-full py-2.5 rounded-xl border border-sanad-primary/30 bg-sanad-primaryLight/40 text-sanad-primary text-xs font-extrabold hover:bg-sanad-primary hover:text-white transition">
                                {{ $isAr ? 'عرض التفاصيل ومحتويات الباكج' : 'View Full Package Details' }}
                            </button>
                        </div>
                    </div>
                </article>
            @empty
                <div class="col-span-full bg-white rounded-3xl border border-sanad-border p-12 text-center text-slate-500 font-semibold">
                    {{ $isAr ? 'لا توجد أصناف مطابقة للفلاتر المحددة حالياً.' : 'No items match your selected filters.' }}
                </div>
            @endforelse
        </div>

        <!-- Pagination (9 items per page) -->
        @if($items->hasPages())
            <div class="pt-4">
                {{ $items->links('vendor.livewire.hadeyati-pagination') }}
            </div>
        @endif
    </div>

    <!-- Basket / Item Details Popup Modal -->
    <x-item-details-modal :item="$modalItem" :currencyService="$currencyService" :globalShowCounter="$globalShowCounter" :mode="$mode" />
</div>
