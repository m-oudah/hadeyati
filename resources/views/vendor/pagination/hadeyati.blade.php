@if ($paginator->hasPages())
    @php $isAr = app()->getLocale() === 'ar'; @endphp
    <nav role="navigation" aria-label="{{ $isAr ? 'التنقل بين الصفحات' : 'Pagination Navigation' }}"
         class="flex flex-col sm:flex-row items-center justify-between gap-4">
        <div class="text-xs font-bold text-slate-500">
            @if($isAr)
                عرض
                <span class="font-black text-sanad-primary ltr-num">{{ $paginator->firstItem() }}</span>
                إلى
                <span class="font-black text-sanad-primary ltr-num">{{ $paginator->lastItem() }}</span>
                من أصل
                <span class="font-black text-sanad-primary ltr-num">{{ $paginator->total() }}</span>
                نتيجة
            @else
                Showing
                <span class="font-black text-sanad-primary ltr-num">{{ $paginator->firstItem() }}</span>
                to
                <span class="font-black text-sanad-primary ltr-num">{{ $paginator->lastItem() }}</span>
                of
                <span class="font-black text-sanad-primary ltr-num">{{ $paginator->total() }}</span>
                results
            @endif
        </div>

        <div class="inline-flex items-center gap-1.5 flex-wrap justify-center">
            @if ($paginator->onFirstPage())
                <span class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl border border-sanad-border bg-slate-100 text-slate-400 text-xs font-extrabold cursor-not-allowed">
                    <span>{{ $isAr ? '→' : '←' }}</span>
                    <span>{{ $isAr ? 'السابق' : 'Prev' }}</span>
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev"
                   class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl border border-sanad-border bg-white text-sanad-primary text-xs font-extrabold hover:border-sanad-primary hover:bg-sanad-primary hover:text-white transition shadow-sm">
                    <span>{{ $isAr ? '→' : '←' }}</span>
                    <span>{{ $isAr ? 'السابق' : 'Prev' }}</span>
                </a>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="px-2 py-1.5 text-xs font-black text-slate-400">{{ $element }}</span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span aria-current="page"
                                  class="min-w-[34px] h-[34px] px-2.5 rounded-xl bg-sanad-primary text-white text-xs font-black inline-flex items-center justify-center shadow-sm ltr-num">
                                {{ $page }}
                            </span>
                        @else
                            <a href="{{ $url }}"
                               class="min-w-[34px] h-[34px] px-2.5 rounded-xl border border-sanad-border bg-white text-sanad-slate text-xs font-extrabold hover:border-sanad-gold hover:text-sanad-goldDark hover:bg-sanad-goldLight/60 transition inline-flex items-center justify-center ltr-num">
                                {{ $page }}
                            </a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next"
                   class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl border border-sanad-border bg-white text-sanad-primary text-xs font-extrabold hover:border-sanad-primary hover:bg-sanad-primary hover:text-white transition shadow-sm">
                    <span>{{ $isAr ? 'التالي' : 'Next' }}</span>
                    <span>{{ $isAr ? '←' : '→' }}</span>
                </a>
            @else
                <span class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl border border-sanad-border bg-slate-100 text-slate-400 text-xs font-extrabold cursor-not-allowed">
                    <span>{{ $isAr ? 'التالي' : 'Next' }}</span>
                    <span>{{ $isAr ? '←' : '→' }}</span>
                </span>
            @endif
        </div>
    </nav>
@endif
