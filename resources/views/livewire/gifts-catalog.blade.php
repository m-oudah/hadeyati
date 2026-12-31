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
        @php
            $activeFiltersCount = ($categoryId !== '' && $categoryId !== null ? 1 : 0)
                + ($priceRange !== 'all' ? 1 : 0);
            $activeCategory = ($categoryId !== '' && $categoryId !== null)
                ? $categories->firstWhere('id', (int) $categoryId)
                : null;
            $hasAnyFilter = $activeFiltersCount > 0 || $sortBy !== 'featured' || trim($search) !== '';
        @endphp

        <div x-data="{ mobileFiltersOpen: false }" class="space-y-6">
            <!-- Unified Top Bar Card: Type Tabs + Search + Sort Dropdown + Mobile Filter Toggle -->
            <div class="bg-white rounded-3xl border border-sanad-border p-3.5 sm:p-4 shadow-md shadow-sanad-primary/5">
                <div class="flex flex-col xl:flex-row items-stretch xl:items-center justify-between gap-3.5">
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

                    <!-- Search + Sort + Mobile Filter Button -->
                    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5 flex-1 xl:max-w-xl">
                        <div class="relative flex-1">
                            <span class="pointer-events-none absolute inset-y-0 start-3.5 flex items-center text-slate-400 text-sm">🔍</span>
                            <input type="text" wire:model.live.debounce.300ms="search"
                                   placeholder="{{ __('wasanad.search_placeholder') }}"
                                   class="w-full h-11 rounded-xl border border-sanad-border bg-sanad-surface ps-10 pe-9 text-xs sm:text-sm font-semibold focus:bg-white focus:outline-none focus:border-sanad-primary focus:ring-2 focus:ring-sanad-primary/15 transition">
                            @if(trim($search) !== '')
                                <button type="button" wire:click="$set('search', '')"
                                        class="absolute inset-y-0 end-2.5 flex items-center text-slate-400 hover:text-sanad-gold text-xs font-black">
                                    ✕
                                </button>
                            @endif
                        </div>

                        <div class="flex items-center gap-2">
                            <select wire:model.live="sortBy"
                                    aria-label="{{ $isAr ? 'ترتيب الأصناف' : 'Sort items' }}"
                                    class="h-11 flex-1 sm:w-44 rounded-xl border border-sanad-border bg-sanad-surface px-3 text-xs font-extrabold text-sanad-slate focus:bg-white focus:outline-none focus:border-sanad-primary focus:ring-2 focus:ring-sanad-primary/15 transition">
                                <option value="featured">{{ $isAr ? 'الترتيب: الأكثر تميزاً' : 'Sort: Featured' }}</option>
                                <option value="price_asc">{{ $isAr ? 'السعر: من الأقل للأعلى' : 'Price: Low to High' }}</option>
                                <option value="price_desc">{{ $isAr ? 'السعر: من الأعلى للأقل' : 'Price: High to Low' }}</option>
                                <option value="popular">{{ $isAr ? 'الأكثر إهداءً' : 'Most Gifted' }}</option>
                            </select>

                            <!-- Mobile Filter Toggle -->
                            <button type="button" @click="mobileFiltersOpen = !mobileFiltersOpen"
                                    class="lg:hidden h-11 px-3.5 rounded-xl border border-sanad-border bg-sanad-surface text-xs font-extrabold text-sanad-primary hover:border-sanad-primary transition inline-flex items-center gap-1.5 shrink-0">
                                <span>☰</span>
                                <span>{{ $isAr ? 'التصنيفات' : 'Filters' }}</span>
                                @if($activeFiltersCount > 0)
                                    <span class="px-1.5 py-0.5 rounded-full bg-sanad-gold text-white text-[10px] font-black ltr-num">{{ $activeFiltersCount }}</span>
                                @endif
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main Catalog Area: Sticky Category & Price Sidebar + 3-Column Products Grid -->
            <div class="flex flex-col lg:flex-row items-start gap-7">
                <!-- Sidebar Navigation (Categories + Price Range) -->
                <aside :class="mobileFiltersOpen ? 'block' : 'hidden lg:block'"
                       class="w-full lg:w-72 shrink-0 lg:sticky lg:top-24 space-y-5">
                    <!-- Categories Directory Card -->
                    @if($categories->isNotEmpty())
                        <div class="bg-white rounded-3xl border border-sanad-border shadow-sm overflow-hidden">
                            <div class="px-5 py-4 border-b border-sanad-border/80 flex items-center justify-between bg-sanad-surface/50">
                                <h2 class="text-sm font-black text-sanad-primary flex items-center gap-2">
                                    <span>📂</span>
                                    <span>{{ $isAr ? 'التصنيفات والأقسام' : 'Categories' }}</span>
                                </h2>
                                @if($categoryId !== '' && $categoryId !== null)
                                    <button type="button" wire:click="setCategory('')"
                                            class="text-[11px] font-extrabold text-sanad-goldDark hover:underline">
                                        {{ $isAr ? 'الكل' : 'All' }}
                                    </button>
                                @endif
                            </div>

                            <nav class="p-2.5 space-y-1 max-h-[420px] overflow-y-auto" aria-label="{{ $isAr ? 'قائمة التصنيفات' : 'Categories List' }}">
                                <button type="button" wire:click="setCategory('')" @click="mobileFiltersOpen = false"
                                        class="w-full flex items-center justify-between gap-2 px-3.5 py-2.5 rounded-xl text-xs font-extrabold transition {{ ($categoryId === '' || $categoryId === null) ? 'bg-sanad-primary text-white shadow-xs' : 'text-slate-700 hover:bg-sanad-surface hover:text-sanad-primary' }}">
                                    <span class="flex items-center gap-2.5 truncate">
                                        <span class="w-1.5 h-1.5 rounded-full {{ ($categoryId === '' || $categoryId === null) ? 'bg-sanad-gold' : 'bg-slate-300' }}"></span>
                                        <span class="truncate">{{ $isAr ? 'جميع التصنيفات' : 'All Categories' }}</span>
                                    </span>
                                    <span class="text-[11px] font-black ltr-num {{ ($categoryId === '' || $categoryId === null) ? 'text-white/90' : 'text-slate-400' }}">
                                        {{ $categories->sum('items_count') }}
                                    </span>
                                </button>

                                @foreach($categories as $cat)
                                    @php $isCatActive = (string) $categoryId === (string) $cat->id; @endphp
                                    <button type="button" wire:click="setCategory({{ $cat->id }})" @click="mobileFiltersOpen = false"
                                            class="w-full flex items-center justify-between gap-2 px-3.5 py-2.5 rounded-xl text-xs font-bold transition border-s-2 {{ $isCatActive ? 'bg-sanad-primaryLight/60 text-sanad-primary border-sanad-gold font-extrabold' : 'border-transparent text-slate-700 hover:bg-sanad-surface hover:text-sanad-primary' }}">
                                        <span class="flex items-center gap-2.5 truncate">
                                            @if(!empty($cat->icon) && mb_strlen($cat->icon) <= 4)
                                                <span class="text-sm shrink-0">{{ $cat->icon }}</span>
                                            @else
                                                <span class="w-1.5 h-1.5 rounded-full shrink-0 {{ $isCatActive ? 'bg-sanad-gold' : 'bg-slate-300' }}"></span>
                                            @endif
                                            <span class="truncate">{{ $cat->localized('name') }}</span>
                                        </span>
                                        <span class="text-[11px] font-black ltr-num shrink-0 {{ $isCatActive ? 'text-sanad-goldDark' : 'text-slate-400' }}">
                                            {{ $cat->items_count }}
                                        </span>
                                    </button>
                                @endforeach
                            </nav>
                        </div>
                    @endif

                    <!-- Price Range Card -->
                    <div class="bg-white rounded-3xl border border-sanad-border shadow-sm overflow-hidden">
                        <div class="px-5 py-3.5 border-b border-sanad-border/80 bg-sanad-surface/50">
                            <h2 class="text-sm font-black text-sanad-primary flex items-center gap-2">
                                <span>₪</span>
                                <span>{{ $isAr ? 'نطاق السعر (شيكل)' : 'Price Range (ILS)' }}</span>
                            </h2>
                        </div>
                        <div class="p-3 space-y-1">
                            @php
                                $priceOptions = [
                                    'all' => $isAr ? 'جميع الأسعار' : 'All Prices',
                                    'under_50' => $isAr ? 'أقل من 50 ₪' : 'Under 50 ₪',
                                    '50_120' => $isAr ? '50 – 120 ₪' : '50 – 120 ₪',
                                    '120_200' => $isAr ? '120 – 200 ₪' : '120 – 200 ₪',
                                    'over_200' => $isAr ? 'أكثر من 200 ₪' : 'Over 200 ₪',
                                ];
                            @endphp
                            @foreach($priceOptions as $val => $label)
                                <label class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-bold cursor-pointer transition {{ $priceRange === $val ? 'bg-sanad-goldLight/60 text-sanad-primary font-extrabold' : 'text-slate-600 hover:bg-sanad-surface' }}">
                                    <input type="radio" wire:model.live="priceRange" value="{{ $val }}" @change="mobileFiltersOpen = false"
                                           class="w-4 h-4 accent-sanad-primary cursor-pointer">
                                    <span>{{ $label }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    @if($hasAnyFilter)
                        <button type="button" wire:click="resetFilters" @click="mobileFiltersOpen = false"
                                class="w-full py-2.5 px-4 rounded-2xl border border-sanad-border bg-white text-xs font-extrabold text-slate-600 hover:border-sanad-gold hover:text-sanad-goldDark transition shadow-2xs">
                            ↺ {{ $isAr ? 'إعادة ضبط جميع الفلاتر' : 'Reset All Filters' }}
                        </button>
                    @endif
                </aside>

                <!-- Products Area -->
                <div class="flex-1 min-w-0 space-y-5 w-full">
                    <!-- Subtle Results Bar -->
                    <div class="flex flex-wrap items-center justify-between gap-2 px-1">
                        <div class="text-xs font-bold text-slate-500">
                            @if($isAr)
                                عرض <span class="font-black text-sanad-primary ltr-num">{{ $items->count() }}</span>
                                من أصل <span class="font-black text-sanad-primary ltr-num">{{ $items->total() }}</span> صنف
                                @if($activeCategory)
                                    في <span class="font-black text-sanad-goldDark">«{{ $activeCategory->localized('name') }}»</span>
                                @endif
                            @else
                                Showing <span class="font-black text-sanad-primary ltr-num">{{ $items->count() }}</span>
                                of <span class="font-black text-sanad-primary ltr-num">{{ $items->total() }}</span> items
                                @if($activeCategory)
                                    in <span class="font-black text-sanad-goldDark">"{{ $activeCategory->localized('name') }}"</span>
                                @endif
                            @endif
                        </div>
                        @if($activeCategory)
                            <button type="button" wire:click="setCategory('')"
                                    class="text-xs font-extrabold text-sanad-goldDark hover:underline">
                                ✕ {{ $isAr ? 'عرض جميع التصنيفات' : 'Show all categories' }}
                            </button>
                        @endif
                    </div>

                    <!-- Detailed Items Grid -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-6">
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
                             loading="lazy" decoding="async"
                             onerror="this.onerror=null;this.src='{{ asset('images/fallback-basket.jpg') }}'"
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

                        <h2 class="text-lg font-extrabold text-sanad-primary leading-snug">
                            <button type="button" wire:click="showDetails({{ $item->id }})"
                                    class="text-start hover:text-sanad-goldDark hover:underline transition cursor-pointer">
                                {{ $item->localized('name') }}
                            </button>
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

                        <div class="mt-auto pt-5 border-t border-sanad-border/60 mt-5">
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
                                    @php $inBagQty = (int) ($bagQuantities[$item->id] ?? 0); @endphp
                                    <button type="button"
                                            wire:click="addToGiftBag({{ $item->id }})"
                                            wire:loading.attr="disabled"
                                            wire:target="addToGiftBag({{ $item->id }})"
                                            class="btn-shimmer px-4 py-2.5 rounded-xl text-xs font-extrabold transition inline-flex items-center gap-1.5 shadow-sm {{ $inBagQty > 0 ? 'bg-sanad-primary text-white hover:bg-sanad-primaryDark' : 'bg-sanad-gold text-white hover:bg-sanad-goldDark hover:shadow-lg' }}">
                                        <span>🎁</span>
                                        <span>{{ $isAr ? 'أضف للهدية' : 'Add to Gift' }}</span>
                                        @if($inBagQty > 0)
                                            <span class="px-1.5 py-0.5 rounded-full bg-white/25 text-white text-[10px] font-black ltr-num">{{ $inBagQty }}</span>
                                        @endif
                                    </button>
                                @else
                                    <span class="px-4 py-2.5 rounded-xl bg-slate-100 text-slate-400 text-xs font-bold cursor-not-allowed">
                                        {{ __('wasanad.out_of_stock_btn') }}
                                    </span>
                                @endif
                            </div>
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
            </div>
        </div>
    </div>

    <!-- Floating Toast Notification on Add to Gift Bag -->
    @if($bagToast)
        <div wire:key="bag-toast-{{ md5($bagToast . now()->timestamp) }}"
             x-data="{ show: true }"
             x-init="setTimeout(() => show = false, 4000)"
             x-show="show"
             x-transition.opacity.duration.300ms
             class="fixed bottom-5 start-5 z-50 max-w-sm rounded-2xl bg-sanad-primaryDark text-white border border-sanad-gold/50 shadow-2xl px-4 py-3 flex items-center gap-3">
            <span class="w-8 h-8 rounded-xl bg-sanad-gold text-white flex items-center justify-center text-sm shrink-0">🎁</span>
            <div class="text-xs font-bold leading-snug flex-1">
                <div>{{ $bagToast }}</div>
                <a href="{{ route('gift.checkout', array_filter(['from_bag' => 1, 'mode' => $mode ?: null])) }}"
                   class="inline-block mt-1 text-[11px] font-black text-[#FFB37B] hover:underline">
                    {{ $isAr ? 'استكمال الإهداء والدفع ←' : 'Proceed to Checkout →' }}
                </a>
            </div>
            <button type="button" wire:click="dismissBagToast" @click="show = false"
                    class="text-white/70 hover:text-white text-xs font-black">✕</button>
        </div>
    @endif

    <!-- Basket / Item Details Popup Modal -->
    <x-item-details-modal :item="$modalItem" :currencyService="$currencyService" :globalShowCounter="$globalShowCounter" :mode="$mode" />
</div>
