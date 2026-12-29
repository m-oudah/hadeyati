@php $isAr = app()->getLocale() === 'ar'; @endphp
@if ($paginator->hasPages())
    <nav role="navigation"
         aria-label="{{ $isAr ? 'التنقل بين الصفحات' : 'Pagination Navigation' }}"
         class="bg-white rounded-3xl border border-sanad-border px-5 py-4 shadow-sm flex flex-col sm:flex-row items-center justify-between gap-4">

        <!-- Bilingual Results Counter -->
        <p class="text-xs sm:text-sm font-bold text-slate-600">
            @if($isAr)
                عرض
                <span class="font-black text-sanad-primary ltr-num">{{ $paginator->firstItem() }}</span>
                إلى
                <span class="font-black text-sanad-primary ltr-num">{{ $paginator->lastItem() }}</span>
                من أصل
                <span class="font-black text-sanad-goldDark ltr-num">{{ $paginator->total() }}</span>
                نتيجة
            @else
                Showing
                <span class="font-black text-sanad-primary ltr-num">{{ $paginator->firstItem() }}</span>
                to
                <span class="font-black text-sanad-primary ltr-num">{{ $paginator->lastItem() }}</span>
                of
                <span class="font-black text-sanad-goldDark ltr-num">{{ $paginator->total() }}</span>
                results
            @endif
        </p>

        <!-- Page Buttons -->
        <div class="flex flex-wrap items-center justify-center gap-1.5">
            {{-- Previous Page Button --}}
            @if ($paginator->onFirstPage())
                <span aria-disabled="true"
                      class="px-3.5 py-2 rounded-xl border border-sanad-border bg-sanad-surface text-slate-400 text-xs font-extrabold cursor-not-allowed select-none">
                    {{ $isAr ? '→ السابق' : '← Previous' }}
                </span>
            @else
                <button type="button"
                        wire:click="previousPage('{{ $paginator->getPageName() }}')"
                        x-on:click="window.scrollTo({ top: 220, behavior: 'smooth' })"
                        wire:loading.attr="disabled"
                        rel="prev"
                        class="px-3.5 py-2 rounded-xl border border-sanad-border bg-white text-sanad-primary text-xs font-extrabold hover:border-sanad-primary hover:bg-sanad-primaryLight/60 transition shadow-2xs">
                    {{ $isAr ? '→ السابق' : '← Previous' }}
                </button>
            @endif

            {{-- Pagination Elements --}}
            @foreach ($elements as $element)
                {{-- Three Dots Separator --}}
                @if (is_string($element))
                    <span aria-disabled="true" class="px-2.5 py-2 text-xs font-black text-slate-400 select-none">{{ $element }}</span>
                @endif

                {{-- Array Of Links --}}
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span aria-current="page"
                                  class="min-w-[38px] h-9 px-3 rounded-xl bg-gradient-to-br from-sanad-primary to-sanad-emerald text-white text-xs font-black flex items-center justify-center shadow-md shadow-sanad-primary/25 ltr-num select-none">
                                {{ $page }}
                            </span>
                        @else
                            <button type="button"
                                    wire:click="gotoPage({{ $page }}, '{{ $paginator->getPageName() }}')"
                                    x-on:click="window.scrollTo({ top: 220, behavior: 'smooth' })"
                                    wire:loading.attr="disabled"
                                    class="min-w-[38px] h-9 px-3 rounded-xl border border-sanad-border bg-sanad-surface text-sanad-slate text-xs font-extrabold hover:border-sanad-gold hover:bg-sanad-goldLight hover:text-sanad-goldDark transition flex items-center justify-center ltr-num">
                                {{ $page }}
                            </button>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Next Page Button --}}
            @if ($paginator->hasMorePages())
                <button type="button"
                        wire:click="nextPage('{{ $paginator->getPageName() }}')"
                        x-on:click="window.scrollTo({ top: 220, behavior: 'smooth' })"
                        wire:loading.attr="disabled"
                        rel="next"
                        class="px-3.5 py-2 rounded-xl border border-sanad-border bg-white text-sanad-primary text-xs font-extrabold hover:border-sanad-primary hover:bg-sanad-primaryLight/60 transition shadow-2xs">
                    {{ $isAr ? 'التالي ←' : 'Next →' }}
                </button>
            @else
                <span aria-disabled="true"
                      class="px-3.5 py-2 rounded-xl border border-sanad-border bg-sanad-surface text-slate-400 text-xs font-extrabold cursor-not-allowed select-none">
                    {{ $isAr ? 'التالي ←' : 'Next →' }}
                </span>
            @endif
        </div>
    </nav>
@endif
