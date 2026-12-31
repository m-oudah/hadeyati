<div class="fixed bottom-5 end-5 z-50"
     x-data="{
        scrollToBottom(smooth = true) {
            this.$nextTick(() => {
                const el = this.$refs.chatMessages;
                if (!el) return;
                el.scrollTo({ top: el.scrollHeight, behavior: smooth ? 'smooth' : 'auto' });
            });
        }
     }"
     @chatbot-scroll-bottom.window="scrollToBottom(true)">
    @php $isAr = app()->getLocale() === 'ar'; @endphp

    @if($isOpen)
        <!-- AI Chatbot Panel -->
        <div class="mb-3 w-[340px] sm:w-[390px] bg-white rounded-3xl border border-sanad-border shadow-2xl shadow-sanad-primary/20 overflow-hidden flex flex-col max-h-[540px]">
            <!-- Header -->
            <div class="bg-gradient-to-r from-sanad-primaryDark to-sanad-primary text-white px-5 py-4 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-2xl bg-white/20 backdrop-blur-sm flex items-center justify-center shrink-0">
                        <svg class="w-6 h-6 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 3v3"/>
                            <circle cx="12" cy="2.5" r="1" fill="currentColor" stroke="none"/>
                            <rect x="4" y="6" width="16" height="12" rx="4"/>
                            <path d="M9 18v2l3-2"/>
                            <circle cx="9.2" cy="11.5" r="1.2" fill="currentColor" stroke="none"/>
                            <circle cx="14.8" cy="11.5" r="1.2" fill="currentColor" stroke="none"/>
                            <path d="M9.5 14.8c.7.7 1.6 1 2.5 1s1.8-.3 2.5-1"/>
                        </svg>
                    </div>
                    <div>
                        <div class="text-sm font-black leading-tight">
                            {{ $isAr ? 'مساعد هديتي الذكي' : 'Hadeyati AI Assistant' }}
                        </div>
                        <div class="text-[11px] text-white/85 flex items-center gap-1.5 mt-0.5">
                            <span class="w-2 h-2 rounded-full bg-emerald-300 animate-pulse"></span>
                            {{ $isAr ? 'متصل الآن • ذكاء اصطناعي' : 'Online • AI Support' }}
                        </div>
                    </div>
                </div>
                <button type="button" wire:click="toggle" aria-label="Close"
                        class="w-8 h-8 rounded-xl bg-white/15 hover:bg-white/25 flex items-center justify-center text-sm font-black transition">
                    ✕
                </button>
            </div>

            <!-- Messages List -->
            <div x-ref="chatMessages"
                 x-init="
                    scrollToBottom(false);
                    new MutationObserver(() => scrollToBottom(true)).observe($el, { childList: true, subtree: true });
                 "
                 class="p-4 space-y-3 overflow-y-auto flex-1 bg-sanad-surface/70 max-h-[310px]">
                @foreach($messages as $msg)
                    <div class="flex {{ $msg['role'] === 'user' ? 'justify-end' : 'justify-start' }}">
                        <div class="max-w-[85%] rounded-2xl px-3.5 py-2.5 text-xs leading-relaxed shadow-sm whitespace-pre-line
                            {{ $msg['role'] === 'user'
                                ? 'bg-gradient-to-r from-sanad-primary to-sanad-emerald text-white font-semibold rounded-be-sm'
                                : 'bg-white border border-sanad-border text-sanad-slate font-medium rounded-bs-sm' }}">
                            @if($msg['role'] === 'assistant')
                                {!! $this->formatMessageHtml($msg['text']) !!}
                            @else
                                {{ $msg['text'] }}
                            @endif
                            <div class="text-[10px] mt-1 opacity-65 ltr-num {{ $msg['role'] === 'user' ? 'text-white' : 'text-slate-400' }}">
                                {{ $msg['time'] }}
                            </div>
                        </div>
                    </div>
                @endforeach

                <div wire:loading wire:target="sendMessage,askQuick" class="flex justify-start">
                    <div class="bg-white border border-sanad-border rounded-2xl px-4 py-2 text-xs text-sanad-primary font-bold animate-pulse">
                        {{ $isAr ? 'جاري التفكير...' : 'Thinking...' }}
                    </div>
                </div>
            </div>

            <!-- Quick Suggestion Chips -->
            <div class="px-3.5 py-2 bg-white border-t border-sanad-border/70 flex flex-wrap gap-1.5">
                @php
                    $chips = $isAr
                        ? ['ما هي السلال المتوفرة؟', 'كيف أتتبع طلبي؟', 'ميزة لا أعرف عائلة معينة', 'طرق الدفع والرصيد', 'توثيق رمز استلام عبر الـ SMS', 'حملات المؤسسات']
                        : ['Available baskets?', 'Track my order', 'Blind Pool feature', 'Payments & Wallet', 'SMS Code handover', 'Organization campaigns'];
                @endphp
                @foreach($chips as $chip)
                    <button type="button" wire:click="askQuick('{{ $chip }}')"
                            class="text-[11px] font-bold px-2.5 py-1 rounded-full bg-sanad-surface border border-sanad-border text-sanad-primary hover:bg-sanad-goldLight hover:border-sanad-gold transition">
                        {{ $chip }}
                    </button>
                @endforeach
            </div>

            <!-- Input Bar -->
            <form wire:submit="sendMessage" class="p-3 bg-white border-t border-sanad-border flex items-center gap-2">
                <input type="text" wire:model="input"
                       placeholder="{{ $isAr ? 'اكتب سؤالك هنا...' : 'Type your question...' }}"
                       class="flex-1 rounded-xl border border-sanad-border bg-sanad-surface px-3.5 py-2.5 text-xs font-semibold focus:outline-none focus:border-sanad-primary">
                <button type="submit" wire:loading.attr="disabled"
                        class="px-4 py-2.5 rounded-xl bg-gradient-to-r from-sanad-primary to-sanad-emerald text-white text-xs font-extrabold hover:shadow-md transition">
                    {{ $isAr ? 'إرسال' : 'Send' }}
                </button>
            </form>
        </div>
    @endif

    <!-- Floating Rounded-Square AI Chat Assistant Button -->
    <button type="button" wire:click="toggle"
            aria-label="{{ $isAr ? 'مساعد هديتي الذكي (AI)' : 'Hadeyati AI Assistant' }}"
            title="{{ $isAr ? 'مساعد هديتي الذكي (AI)' : 'Hadeyati AI Assistant' }}"
            class="btn-shimmer relative w-14 h-14 rounded-2xl bg-gradient-to-br from-sanad-primary to-sanad-primaryDark text-white shadow-xl shadow-sanad-primary/35 hover:scale-105 hover:from-sanad-gold hover:to-sanad-goldDark transition duration-300 flex items-center justify-center">
        @if(!$isOpen)
            <svg class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 2.5v2.8"/>
                <circle cx="12" cy="2" r="1" fill="currentColor" stroke="none"/>
                <rect x="3.5" y="5.5" width="17" height="12" rx="4.5"/>
                <path d="M2 10.5v2"/>
                <path d="M22 10.5v2"/>
                <path d="M8.5 17.5L6.5 21l4.8-3.5"/>
                <circle cx="9.2" cy="11.2" r="1.25" fill="currentColor" stroke="none"/>
                <circle cx="14.8" cy="11.2" r="1.25" fill="currentColor" stroke="none"/>
                <path d="M9.6 14.4c.7.6 1.5.9 2.4.9s1.7-.3 2.4-.9"/>
            </svg>
        @else
            <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                <line x1="18" y1="6" x2="6" y2="18"/>
                <line x1="6" y1="6" x2="18" y2="18"/>
            </svg>
        @endif
    </button>
</div>
