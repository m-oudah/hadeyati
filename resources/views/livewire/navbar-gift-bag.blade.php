@php $isAr = app()->getLocale() === 'ar'; @endphp
<div class="relative" x-data="{ bagOpen: @entangle('open') }" @click.outside="bagOpen = false" @keydown.escape.window="bagOpen = false">
    <!-- Gift Bag Trigger Icon Button -->
    <button type="button"
            @click="bagOpen = !bagOpen"
            aria-label="{{ $isAr ? 'الهدية (سلة الشراء)' : 'Gift Bag (Shopping Cart)' }}"
            title="{{ $isAr ? 'الهدية (سلة الشراء)' : 'Gift Bag' }}"
            class="relative inline-flex items-center justify-center w-10 h-10 rounded-xl border transition shadow-xs {{ $totalCount > 0 ? 'bg-sanad-goldLight border-sanad-gold/60 text-sanad-goldDark hover:bg-sanad-gold hover:text-white' : 'bg-sanad-surface border-sanad-border text-sanad-primary hover:border-sanad-gold hover:text-sanad-goldDark' }}">
        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <rect x="3" y="8" width="18" height="4" rx="1"/>
            <path d="M12 8v13"/>
            <path d="M19 12v7a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2v-7"/>
            <path d="M7.5 8a2.5 2.5 0 0 1 0-5A4.8 8 0 0 1 12 8a4.8 8 0 0 1 4.5-5 2.5 2.5 0 0 1 0 5"/>
        </svg>
        @if($totalCount > 0)
            <span class="absolute -top-1.5 -end-1.5 min-w-[20px] h-5 px-1 rounded-full bg-sanad-gold text-white text-[10px] font-black ltr-num flex items-center justify-center ring-2 ring-white shadow-sm">
                {{ $totalCount }}
            </span>
        @endif
    </button>

    <!-- Dropdown Gift Bag Panel -->
    <div x-show="bagOpen"
         x-cloak
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 scale-95 -translate-y-1"
         x-transition:enter-end="opacity-100 scale-100 translate-y-0"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 scale-100 translate-y-0"
         x-transition:leave-end="opacity-0 scale-95 -translate-y-1"
         class="fixed sm:absolute inset-x-3 sm:inset-x-auto sm:end-0 top-16 sm:top-auto sm:mt-2.5 sm:w-96 rounded-3xl bg-white border border-sanad-border shadow-2xl overflow-hidden z-50">
        <!-- Header -->
        <div class="px-5 py-3.5 bg-gradient-to-r from-sanad-primary to-sanad-emerald text-white flex items-center justify-between gap-2">
            <div class="flex items-center gap-2">
                <span class="text-base">🎁</span>
                <div>
                    <div class="text-xs sm:text-sm font-black leading-tight">
                        {{ $isAr ? 'هديتك (سلة المشتريات)' : 'Your Gift Bag' }}
                    </div>
                    <div class="text-[10px] text-white/80 font-semibold">
                        @if($totalCount > 0)
                            {{ $isAr ? "{$totalCount} صنف مجمّع جاهز للإهداء" : "{$totalCount} item(s) collected" }}
                        @else
                            {{ $isAr ? 'جمّع السلال والأصناف في هدية واحدة' : 'Collect baskets & items into one gift' }}
                        @endif
                    </div>
                </div>
            </div>
            <button type="button" @click="bagOpen = false"
                    class="w-7 h-7 rounded-lg bg-white/15 hover:bg-white/25 text-white text-xs font-black flex items-center justify-center transition">
                ✕
            </button>
        </div>

        <!-- Body -->
        @if($entries->isNotEmpty())
            <div class="max-h-72 overflow-y-auto divide-y divide-sanad-border/80 px-4">
                @foreach($entries as $entry)
                    @php $it = $entry['item']; @endphp
                    <div wire:key="bag-item-{{ $it->id }}" class="py-3 flex items-center gap-3">
                        <img src="{{ $it->imageUrl() }}"
                             alt="{{ $it->localized('name') }}"
                             loading="lazy" decoding="async"
                             onerror="this.onerror=null;this.src='{{ asset('images/fallback-basket.jpg') }}'"
                             class="w-12 h-12 rounded-xl object-cover border border-sanad-border bg-sanad-surface shrink-0">

                        <div class="flex-1 min-w-0">
                            <div class="text-xs font-extrabold text-sanad-primary truncate">
                                {{ $it->localized('name') }}
                            </div>
                            <div class="text-[11px] font-bold text-sanad-goldDark ltr-num mt-0.5">
                                {{ $currencyService->format($entry['line_total_usd'], 'ILS') }}
                            </div>
                        </div>

                        <!-- Quantity Stepper -->
                        <div class="flex items-center gap-1 shrink-0">
                            <button type="button" wire:click="decrement({{ $it->id }})"
                                    class="w-6 h-6 rounded-lg border border-sanad-border bg-sanad-surface hover:border-sanad-primary text-xs font-black text-sanad-primary flex items-center justify-center transition">
                                −
                            </button>
                            <span class="w-6 text-center text-xs font-black text-sanad-slate ltr-num">{{ $entry['qty'] }}</span>
                            <button type="button" wire:click="increment({{ $it->id }})"
                                    class="w-6 h-6 rounded-lg border border-sanad-border bg-sanad-surface hover:border-sanad-primary text-xs font-black text-sanad-primary flex items-center justify-center transition">
                                +
                            </button>
                            <button type="button" wire:click="remove({{ $it->id }})"
                                    title="{{ $isAr ? 'حذف' : 'Remove' }}"
                                    class="ms-1 w-6 h-6 rounded-lg text-slate-400 hover:bg-red-50 hover:text-red-600 text-xs font-black flex items-center justify-center transition">
                                ✕
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Footer Summary & Checkout CTA -->
            <div class="p-4 bg-sanad-surface border-t border-sanad-border space-y-3">
                <div class="flex items-center justify-between text-xs sm:text-sm">
                    <span class="font-extrabold text-slate-600">{{ $isAr ? 'إجمالي أصناف الهدية:' : 'Gift Bag Total:' }}</span>
                    <span class="text-base font-black text-sanad-primary ltr-num">
                        {{ $currencyService->format($totalUsd, 'ILS') }}
                    </span>
                </div>

                <div class="flex items-center gap-2">
                    <a href="{{ route('gift.checkout', ['from_bag' => 1]) }}"
                       class="btn-shimmer flex-1 py-2.5 px-4 rounded-xl bg-sanad-gold text-white text-xs font-extrabold hover:bg-sanad-goldDark transition shadow-sm text-center">
                        🎁 {{ $isAr ? 'استكمال الإهداء والدفع' : 'Proceed to Checkout' }}
                    </a>
                    <button type="button" wire:click="clearBag"
                            class="px-3 py-2.5 rounded-xl border border-sanad-border bg-white text-[11px] font-extrabold text-slate-500 hover:border-red-300 hover:text-red-600 transition">
                        {{ $isAr ? 'إفراغ' : 'Clear' }}
                    </button>
                </div>
                @auth
                    <a href="{{ route('cart.index') }}"
                       class="block text-center text-[11px] font-extrabold text-sanad-primary hover:text-sanad-gold transition pt-0.5">
                        🛒 {{ $isAr ? 'عرض صفحة سلة المشتريات الكاملة ←' : 'View Full Shopping Cart →' }}
                    </a>
                @endauth
            </div>
        @else
            <div class="p-6 text-center space-y-3">
                <div class="w-12 h-12 mx-auto rounded-2xl bg-sanad-goldLight text-sanad-goldDark flex items-center justify-center text-2xl">
                    🎁
                </div>
                <div class="text-xs font-extrabold text-sanad-primary">
                    {{ $isAr ? 'هديتك فارغة حالياً' : 'Your gift bag is currently empty' }}
                </div>
                <p class="text-[11px] text-slate-500 leading-relaxed">
                    {{ $isAr ? 'أضف السلال الجاهزة أو الأصناف الفردية التي ترغب بتجميعها في هدية واحدة ثم استكمل الإهداء والدفع بكل سهولة.' : 'Add ready baskets or single items to bundle them into one gift, then proceed to checkout.' }}
                </p>
                <a href="{{ route('gifts.index') }}"
                   @click="bagOpen = false"
                   class="inline-block px-4 py-2 rounded-xl bg-sanad-primary text-white text-xs font-extrabold hover:bg-sanad-primaryDark transition">
                    🎁 {{ $isAr ? 'تصفح السلال والأصناف' : 'Browse Baskets & Items' }}
                </a>
            </div>
        @endif
    </div>
</div>
