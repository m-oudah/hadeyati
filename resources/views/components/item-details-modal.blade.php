@props(['item', 'currencyService', 'globalShowCounter' => true, 'mode' => ''])

@if($item)
    @php
        $isAr = app()->getLocale() === 'ar';
        $priceUsd = $item->effectivePriceUsd(null);
    @endphp

    <style>
        @keyframes hadeyatiBackdropIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        @keyframes hadeyatiModalPop {
            0% { opacity: 0; transform: translateY(22px) scale(0.95); }
            100% { opacity: 1; transform: translateY(0) scale(1); }
        }
        .hadeyati-modal-backdrop {
            animation: hadeyatiBackdropIn 0.22s ease-out forwards;
        }
        .hadeyati-modal-panel {
            animation: hadeyatiModalPop 0.32s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        }
    </style>

    <div class="hadeyati-modal-backdrop fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm"
         wire:click.self="closeDetails"
         role="dialog" aria-modal="true">
        <div class="hadeyati-modal-panel bg-white rounded-3xl border border-sanad-border shadow-2xl max-w-2xl w-full max-h-[90vh] overflow-y-auto relative">
            <!-- Clean Compact Header (No Main Item Hero Photo) -->
            <div class="px-6 sm:px-7 pt-6 pb-4 border-b border-sanad-border flex items-start justify-between gap-4 bg-sanad-surface/50">
                <div class="space-y-2 min-w-0">
                    <div class="flex flex-wrap items-center gap-2">
                        @if($item->category)
                            <span class="px-3 py-0.5 rounded-full text-[11px] font-extrabold bg-sanad-primaryLight text-sanad-primary">
                                {{ $item->category->localized('name') }}
                            </span>
                        @endif
                        <span class="px-3 py-0.5 rounded-full text-[11px] font-extrabold bg-sanad-goldLight text-sanad-goldDark">
                            {{ match($item->type) {
                                'basket' => $isAr ? 'سلة غذائية جاهزة' : 'Ready Basket',
                                'single_item' => $isAr ? 'صنف أساسي منفرد' : 'Single Essential Item',
                                default => $isAr ? 'باكج / سلة مخصصة' : 'Custom Package',
                            } }}
                        </span>
                        @if($globalShowCounter && $item->show_orders_count)
                            <span class="px-3 py-0.5 rounded-full text-[11px] font-extrabold bg-white border border-sanad-border text-sanad-primary ltr-num">
                                {{ number_format($item->orders_count) }} {{ $isAr ? 'إهداء' : 'gifts' }}
                            </span>
                        @endif
                    </div>

                    <h2 class="text-xl sm:text-2xl font-black text-sanad-primary leading-snug">
                        {{ $item->localized('name') }}
                    </h2>
                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed font-medium">
                        {{ $item->localized('description') ?? $item->localized('short_desc') }}
                    </p>
                </div>

                <!-- Close Button -->
                <button type="button" wire:click="closeDetails" aria-label="Close"
                        class="w-9 h-9 rounded-xl bg-white border border-sanad-border hover:bg-sanad-gold hover:border-sanad-gold hover:text-white text-sanad-primary font-black text-sm shadow-xs flex items-center justify-center transition shrink-0">
                    ✕
                </button>
            </div>

            <!-- Modal Body: Detailed Items & Thumbnails (No Governorate Availability) -->
            <div class="p-6 sm:p-7 space-y-5">
                <div class="rounded-2xl bg-sanad-surface border border-sanad-border p-5 space-y-3">
                    <h3 class="text-sm font-black text-sanad-primary flex items-center gap-2">
                        <span>📦</span>
                        <span>{{ $isAr ? 'تفاصيل الأصناف ومحتويات السلة / الباكج' : 'Items & Thumbnails Included' }}</span>
                    </h3>

                    @if($item->basketItems->isNotEmpty())
                        <ul class="divide-y divide-sanad-border/80">
                            @foreach($item->basketItems as $component)
                                @php
                                    $thumbUrl = $component->componentItem?->imageUrl() ?? asset('images/fallback-basket.jpg');
                                @endphp
                                <li class="py-3 flex items-center justify-between gap-3 text-sm">
                                    <div class="flex items-center gap-3 min-w-0">
                                        <img src="{{ $thumbUrl }}"
                                             alt="{{ $component->localized('label') }}"
                                             loading="lazy" decoding="async"
                                             onerror="this.onerror=null;this.src='{{ asset('images/fallback-basket.jpg') }}'"
                                             class="w-12 h-12 rounded-xl object-cover border border-sanad-border bg-white shrink-0 shadow-2xs">
                                        <div class="min-w-0">
                                            <div class="font-extrabold text-sanad-slate truncate">
                                                {{ $component->localized('label') }}
                                            </div>
                                            @if($component->componentItem?->unit_size_ar || $component->componentItem?->unit_size_en)
                                                <div class="text-[11px] text-slate-500 font-semibold mt-0.5">
                                                    {{ $component->componentItem->localized('unit_size') }}
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                    <span class="px-3 py-1 rounded-xl bg-white border border-sanad-border text-xs font-extrabold text-sanad-primary shrink-0">
                                        {{ $component->localized('quantity_label') }}
                                    </span>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <div class="py-2 flex items-center justify-between gap-3 text-sm">
                            <div class="flex items-center gap-3 min-w-0">
                                <img src="{{ $item->imageUrl() }}"
                                     alt="{{ $item->localized('name') }}"
                                     loading="lazy" decoding="async"
                                     onerror="this.onerror=null;this.src='{{ asset('images/fallback-basket.jpg') }}'"
                                     class="w-12 h-12 rounded-xl object-cover border border-sanad-border bg-white shrink-0 shadow-2xs">
                                <div class="min-w-0">
                                    <div class="font-extrabold text-sanad-slate">{{ $item->localized('name') }}</div>
                                    <div class="text-xs text-slate-500 font-semibold mt-0.5">
                                        {{ $item->localized('unit_size') ?: ($isAr ? 'صنف أساسي منفرد مغلّف بشكل كريم وآمن.' : 'Single essential item packaged cleanly.') }}
                                    </div>
                                </div>
                            </div>
                            <span class="px-3 py-1 rounded-xl bg-white border border-sanad-border text-xs font-extrabold text-sanad-primary shrink-0">
                                1 ×
                            </span>
                        </div>
                    @endif
                </div>

                <!-- Price & Direct Gift CTA -->
                <div class="pt-4 border-t border-sanad-border flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <div class="text-xs font-bold text-slate-500">{{ $isAr ? 'السعر (شامل التغليف الكريم)' : 'Price (Dignified Wrap Included)' }}</div>
                        <div class="text-2xl font-black text-sanad-primary ltr-num">
                            {{ $currencyService->format($priceUsd, 'ILS') }}
                        </div>
                    </div>

                    <div class="flex items-center gap-2.5">
                        <button type="button" wire:click="closeDetails"
                                class="px-4 py-3 rounded-xl border border-sanad-border text-xs font-extrabold text-slate-600 hover:border-sanad-primary transition">
                            {{ $isAr ? 'إغلاق' : 'Close' }}
                        </button>
                        <button type="button"
                                wire:click="addToGiftBag({{ $item->id }})"
                                class="btn-shimmer px-6 py-3 rounded-xl bg-sanad-gold text-white text-xs sm:text-sm font-extrabold hover:bg-sanad-goldDark transition shadow-md">
                            🎁 {{ $isAr ? 'أضف للهدية' : 'Add to Gift' }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endif
