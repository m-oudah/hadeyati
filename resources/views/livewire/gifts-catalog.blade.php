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
        <!-- Main Tabs: Ready Baskets | Single Items | All -->
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div class="inline-flex flex-wrap items-center gap-2 bg-white p-1.5 rounded-2xl border border-sanad-border shadow-sm">
                <button type="button" wire:click="setTypeTab('basket')"
                        class="px-5 py-2.5 rounded-xl text-xs sm:text-sm font-extrabold transition flex items-center gap-2 {{ $type === 'basket' ? 'bg-sanad-primary text-white shadow-sm' : 'text-sanad-slate hover:bg-sanad-primaryLight/60 hover:text-sanad-primary' }}">
                    <span>🎁</span>
                    <span>{{ $isAr ? 'سلال جاهزة' : 'Ready Baskets' }}</span>
                    <span class="px-2 py-0.5 rounded-full text-[11px] font-black ltr-num {{ $type === 'basket' ? 'bg-white/20 text-white' : 'bg-sanad-primaryLight text-sanad-primary' }}">
                        {{ $basketsCount }}
                    </span>
                </button>

                <button type="button" wire:click="setTypeTab('single_item')"
                        class="px-5 py-2.5 rounded-xl text-xs sm:text-sm font-extrabold transition flex items-center gap-2 {{ $type === 'single_item' ? 'bg-sanad-gold text-white shadow-sm' : 'text-sanad-slate hover:bg-sanad-goldLight hover:text-sanad-goldDark' }}">
                    <span>📦</span>
                    <span>{{ $isAr ? 'أصناف منفردة' : 'Single Items' }}</span>
                    <span class="px-2 py-0.5 rounded-full text-[11px] font-black ltr-num {{ $type === 'single_item' ? 'bg-white/20 text-white' : 'bg-sanad-goldLight text-sanad-goldDark' }}">
                        {{ $singleItemsCount }}
                    </span>
                </button>

                <button type="button" wire:click="setTypeTab('all')"
                        class="px-4 py-2.5 rounded-xl text-xs sm:text-sm font-extrabold transition flex items-center gap-2 {{ $type === 'all' ? 'bg-sanad-emerald text-white shadow-sm' : 'text-slate-500 hover:bg-sanad-surface hover:text-sanad-primary' }}">
                    <span>{{ $isAr ? 'عرض الكل' : 'All' }}</span>
                    <span class="px-2 py-0.5 rounded-full text-[11px] font-black ltr-num {{ $type === 'all' ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-600' }}">
                        {{ $allItemsCount }}
                    </span>
                </button>
            </div>

            <div class="text-xs font-bold text-slate-500">
                {{ $isAr ? 'عرض' : 'Showing' }}
                <span class="font-black text-sanad-primary ltr-num">{{ $items->firstItem() ?? 0 }}–{{ $items->lastItem() ?? 0 }}</span>
                {{ $isAr ? 'من أصل' : 'of' }}
                <span class="font-black text-sanad-primary ltr-num">{{ $items->total() }}</span>
            </div>
        </div>

        <!-- Filters Card (Package Type, Price Range, Sort, Search) -->
        <div class="bg-white rounded-3xl border border-sanad-border p-6 shadow-md shadow-sanad-primary/5">
            <!-- Package Type + Price Range + Sort + Search -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3.5 items-center">
                <div class="lg:col-span-3">
                    <label class="block text-[11px] font-bold text-slate-500 mb-1">{{ $isAr ? 'نوع الصنف / الباكج' : 'Package Type' }}</label>
                    <select wire:model.live="type" class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3 py-2.5 text-xs font-bold text-sanad-slate focus:outline-none focus:border-sanad-primary">
                        <option value="all">{{ $isAr ? 'كل الأنواع والباكجات' : 'All Types & Packages' }}</option>
                        <option value="basket">{{ $isAr ? 'سلة غذائية جاهزة' : 'Ready Basket' }}</option>
                        <option value="single_item">{{ $isAr ? 'صنف أساسي منفرد' : 'Single Essential Item' }}</option>
                        <option value="custom_basket">{{ $isAr ? 'باكج / سلة مخصصة' : 'Custom Basket' }}</option>
                    </select>
                </div>

                <div class="lg:col-span-3">
                    <label class="block text-[11px] font-bold text-slate-500 mb-1">{{ $isAr ? 'السعر (بالشيكل ₪)' : 'Price Range (ILS)' }}</label>
                    <select wire:model.live="priceRange" class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3 py-2.5 text-xs font-bold text-sanad-slate focus:outline-none focus:border-sanad-primary">
                        <option value="all">{{ $isAr ? 'جميع الأسعار' : 'All Prices' }}</option>
                        <option value="under_120">{{ $isAr ? 'أقل من 120 ₪' : 'Under ₪120' }}</option>
                        <option value="120_200">{{ $isAr ? 'من 120 إلى 200 ₪' : '₪120 – ₪200' }}</option>
                        <option value="over_200">{{ $isAr ? 'أكثر من 200 ₪' : 'Over ₪200' }}</option>
                    </select>
                </div>

                <div class="lg:col-span-2">
                    <label class="block text-[11px] font-bold text-slate-500 mb-1">{{ $isAr ? 'الترتيب' : 'Sort By' }}</label>
                    <select wire:model.live="sortBy" class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3 py-2.5 text-xs font-bold text-sanad-slate focus:outline-none focus:border-sanad-primary">
                        <option value="featured">{{ $isAr ? 'المميزة' : 'Featured' }}</option>
                        <option value="popular">{{ $isAr ? 'الأكثر إهداءً' : 'Most Gifted' }}</option>
                        <option value="price_asc">{{ $isAr ? 'الأقل سعراً' : 'Price: Low to High' }}</option>
                        <option value="price_desc">{{ $isAr ? 'الأعلى سعراً' : 'Price: High to Low' }}</option>
                    </select>
                </div>

                <div class="lg:col-span-3">
                    <label class="block text-[11px] font-bold text-slate-500 mb-1">{{ $isAr ? 'بحث' : 'Search' }}</label>
                    <input type="text" wire:model.live.debounce.300ms="search" placeholder="{{ __('wasanad.search_placeholder') }}"
                           class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3.5 py-2.5 text-xs font-semibold focus:outline-none focus:border-sanad-primary">
                </div>

                <div class="lg:col-span-1 pt-4">
                    <button type="button" wire:click="resetFilters"
                            class="w-full py-2.5 rounded-xl border border-sanad-border text-xs font-bold text-slate-500 hover:border-sanad-gold hover:text-sanad-gold transition">
                        {{ $isAr ? 'مسح' : 'Reset' }}
                    </button>
                </div>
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
                {{ $items->links() }}
            </div>
        @endif
    </div>

    <!-- Basket / Item Details Popup Modal -->
    <x-item-details-modal :item="$modalItem" :currencyService="$currencyService" :globalShowCounter="$globalShowCounter" :mode="$mode" />
</div>
