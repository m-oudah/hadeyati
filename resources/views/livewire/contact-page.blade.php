<div class="relative overflow-hidden bg-white">
    <!-- Soft Faded Bottom Artwork Background (Matching Homepage Final Section) -->
    <div aria-hidden="true" class="pointer-events-none select-none absolute inset-x-0 bottom-0 h-[44%] sm:h-[50%] overflow-hidden">
        <img src="{{ asset('images/footer-bg-hadeyati.jpg') }}?v=1"
             alt=""
             loading="lazy"
             class="w-full h-full object-cover object-bottom opacity-[0.42]">
        <div class="absolute inset-0 bg-gradient-to-b from-white via-white/55 to-transparent"></div>
    </div>

    <div class="relative z-10 max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-12 pb-20">
        @php $isAr = app()->getLocale() === 'ar'; @endphp

    <!-- Animated Gradient Banner -->
    <div class="mb-10 p-8 rounded-3xl bg-gradient-to-r from-sanad-primary via-sanad-primaryDark to-sanad-emerald text-white shadow-xl shadow-sanad-primary/15 relative overflow-hidden reveal-up">
        <div aria-hidden="true" class="pointer-events-none absolute -top-20 -start-14 w-64 h-64 rounded-full bg-sanad-gold/25 blur-3xl animate-blob"></div>
        <div aria-hidden="true" class="pointer-events-none absolute -bottom-24 end-6 w-72 h-72 rounded-full bg-white/10 blur-3xl animate-blob-delayed"></div>
        <div class="relative z-10 max-w-2xl">
            <span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-white/15 border border-white/25 text-xs font-extrabold">
                {{ $isAr ? 'فريق هديتي في خدمتك' : 'Hadeyati Support Team' }}
            </span>
            <h1 class="text-2xl sm:text-4xl font-black mt-3">
                {{ $isAr ? 'تواصل معنا' : 'Contact Us' }}
            </h1>
            <p class="text-sm sm:text-base text-white/85 mt-2 font-medium leading-relaxed">
                {{ $isAr
                    ? 'يسعدنا الإجابة عن استفسارات الأفراد والمؤسسات، ومتابعة الطلبات، وبناء شراكات التكافل الكريم لكافة محافظات قطاع غزة.'
                    : 'We are here to help individual donors, organizations, order inquiries, and solidarity partnerships across all 5 Gaza governorates.' }}
            </p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <!-- Contact Info Sidebar -->
        <div class="lg:col-span-4 space-y-4">
            <div class="sanad-card reveal-up reveal-delay-1 bg-white rounded-3xl border border-sanad-border p-6 space-y-4">
                <h2 class="text-base font-black text-sanad-primary">
                    {{ $isAr ? 'قنوات التواصل المباشر' : 'Direct Channels' }}
                </h2>

                <a href="mailto:info@hadeyati.com"
                   class="group flex items-center justify-between gap-3 p-3.5 rounded-2xl bg-sanad-surface border border-sanad-border hover:border-sanad-primary hover:bg-sanad-primaryLight/40 hover:-translate-y-0.5 transition duration-300">
                    <div class="flex items-start gap-3.5 min-w-0">
                        <span class="w-10 h-10 rounded-xl bg-sanad-primaryLight text-sanad-primary group-hover:bg-sanad-primary group-hover:text-white flex items-center justify-center font-black shrink-0 transition">@</span>
                        <div class="min-w-0">
                            <div class="text-xs font-bold text-slate-500">{{ $isAr ? 'البريد الإلكتروني' : 'Email' }}</div>
                            <div class="text-sm font-extrabold text-sanad-primary ltr-num truncate">info@hadeyati.com</div>
                        </div>
                    </div>
                    <span class="text-xs font-extrabold text-sanad-primary opacity-70 group-hover:opacity-100 shrink-0">↗</span>
                </a>

                <a href="https://wa.me/970599000001" target="_blank" rel="noopener noreferrer"
                   class="group flex items-center justify-between gap-3 p-3.5 rounded-2xl bg-sanad-surface border border-sanad-border hover:border-[#25D366] hover:bg-[#EAF9F0]/70 hover:-translate-y-0.5 transition duration-300">
                    <div class="flex items-start gap-3.5 min-w-0">
                        <span class="w-10 h-10 rounded-xl bg-sanad-emeraldLight text-sanad-emerald group-hover:bg-[#25D366] group-hover:text-white flex items-center justify-center shrink-0 transition">
                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M12.03 2C6.5 2 2 6.48 2 12c0 1.94.55 3.75 1.51 5.29L2 22l4.86-1.48A9.96 9.96 0 0 0 12.03 22C17.55 22 22 17.52 22 12S17.55 2 12.03 2zm5.82 14.12c-.25.7-1.45 1.34-2 1.42-.52.08-1.18.11-1.9-.12-.44-.14-1-.33-1.72-.64-3.03-1.31-5-4.38-5.15-4.58-.15-.2-1.23-1.64-1.23-3.12 0-1.49.78-2.22 1.05-2.52.28-.3.61-.38.81-.38h.58c.19 0 .44-.07.69.52.25.6.85 2.08.93 2.23.08.15.13.33.03.53-.1.2-.15.33-.3.5-.15.18-.32.4-.45.54-.15.15-.31.32-.13.62.18.3.79 1.3 1.69 2.11 1.16 1.04 2.15 1.36 2.45 1.51.3.15.48.13.66-.08.18-.2.75-.88.95-1.18.2-.3.4-.25.68-.15.28.1 1.75.83 2.05.98.3.15.5.22.58.35.08.13.08.73-.17 1.43z"/>
                            </svg>
                        </span>
                        <div class="min-w-0">
                            <div class="text-xs font-bold text-slate-500">{{ $isAr ? 'دعم الطلبات وواتساب' : 'Orders Support & WhatsApp' }}</div>
                            <div class="text-sm font-extrabold text-sanad-emerald ltr-num">+970 599 000 001</div>
                        </div>
                    </div>
                    <span class="text-xs font-extrabold text-sanad-emerald opacity-70 group-hover:opacity-100 shrink-0">↗</span>
                </a>

                <!-- Working Hours & Response SLA -->
                <div class="flex items-start gap-3.5 p-3.5 rounded-2xl bg-sanad-primaryLight/45 border border-sanad-primary/25">
                    <span class="w-10 h-10 rounded-xl bg-sanad-primary text-white flex items-center justify-center font-black shrink-0">🕒</span>
                    <div>
                        <div class="text-xs font-bold text-sanad-primary">{{ $isAr ? 'أوقات العمل وسرعة الاستجابة' : 'Support Hours & Response Time' }}</div>
                        <div class="text-xs font-semibold text-slate-600 mt-0.5 leading-relaxed">
                            {{ $isAr
                                ? 'يومياً من 8:00 صباحاً حتى 10:00 مساءً (بتوقيت فلسطين) — متوسط الرد خلال ساعتين.'
                                : 'Daily 8:00 AM – 10:00 PM (Palestine Time) — Average response within 2 hours.' }}
                        </div>
                    </div>
                </div>
            </div>

            <div class="reveal-up reveal-delay-2 bg-gradient-to-br from-sanad-primary to-sanad-emerald text-white rounded-3xl p-6 space-y-3 shadow-md hover:-translate-y-1 hover:shadow-xl transition duration-300">
                <div class="text-sm font-black">🤖 {{ $isAr ? 'تحتاج إجابة فورية؟' : 'Need an Instant Answer?' }}</div>
                <p class="text-xs text-white/85 leading-relaxed">
                    {{ $isAr
                        ? 'اضغط أدناه لفتح مساعد هديتي الذكي والحصول على إجابات فورية حول السلال، الأسعار، توثيق رمز الاستلام عبر الـ SMS، وطرق الدفع.'
                        : 'Click below to open the Hadeyati AI Assistant for instant answers on baskets, pricing, SMS Code handover, and payments.' }}
                </p>
                <button type="button"
                        @click="$dispatch('open-ai-chatbot')"
                        class="w-full py-2.5 px-4 rounded-xl bg-white text-sanad-primary hover:bg-sanad-gold hover:text-white text-xs font-extrabold transition shadow-sm flex items-center justify-center gap-2">
                    <span>💬</span>
                    <span>{{ $isAr ? 'اسأل المساعد الذكي الآن' : 'Ask AI Assistant Now' }}</span>
                </button>
            </div>
        </div>

        <!-- Contact Form -->
        <div class="lg:col-span-8 reveal-up reveal-delay-2">
            <div class="bg-white rounded-3xl border border-sanad-border p-6 sm:p-8 shadow-md shadow-sanad-primary/5">
                @if($submittedTicket)
                    <div class="mb-6 rounded-2xl bg-sanad-emeraldLight border border-sanad-emerald/40 p-5 text-sanad-emeraldDark space-y-1">
                        <div class="font-black text-base">✓ {{ $isAr ? 'تم استلام رسالتك بنجاح!' : 'Your Message Has Been Received!' }}</div>
                        <p class="text-xs sm:text-sm font-semibold">
                            {{ $isAr ? 'رقم التذكرة المرجعي الخاص بك:' : 'Your reference ticket number:' }}
                            <span class="ltr-num font-black text-sanad-primary bg-white px-2.5 py-0.5 rounded-lg border border-sanad-emerald/30">{{ $submittedTicket }}</span>
                        </p>
                        @if($confirmationEmailed)
                            <p class="text-xs font-bold text-sanad-primary pt-1">
                                ✉ {{ $isAr ? 'تم إرسال نسخة من بيانات رسالتك وتفاصيل الطلب إلى بريدك الإلكتروني بنجاح.' : 'A copy of your message & order details has been emailed to you.' }}
                            </p>
                        @endif
                    </div>
                @endif

                <form wire:submit="submit" class="space-y-5">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1.5">{{ $isAr ? 'الاسم الكامل' : 'Full Name' }}</label>
                            <input type="text" wire:model="name" class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-4 py-3 text-sm font-semibold focus:outline-none focus:border-sanad-primary focus:ring-2 focus:ring-sanad-primary/15">
                            @error('name') <span class="text-xs text-red-600 font-semibold mt-1 block">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1.5">{{ $isAr ? 'البريد الإلكتروني' : 'Email Address' }}</label>
                            <input type="email" wire:model="email" dir="ltr" class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-4 py-3 text-sm font-semibold focus:outline-none focus:border-sanad-primary focus:ring-2 focus:ring-sanad-primary/15">
                            @error('email') <span class="text-xs text-red-600 font-semibold mt-1 block">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1.5">{{ $isAr ? 'نوع الاستفسار' : 'Inquiry Type' }}</label>
                            <select wire:model.live="inquiryType" class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3.5 py-3 text-sm font-bold focus:outline-none focus:border-sanad-primary">
                                <option value="individual">{{ $isAr ? 'إهداء أفراد' : 'Individual Gifting' }}</option>
                                <option value="organization">{{ $isAr ? 'مؤسسات وكميات' : 'Organizations & Bulk' }}</option>
                                <option value="order_support">{{ $isAr ? 'متابعة طلب' : 'Order Support' }}</option>
                                <option value="partnership">{{ $isAr ? 'شراكة وتعاون' : 'Partnership' }}</option>
                                <option value="other">{{ $isAr ? 'أخرى' : 'Other' }}</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold mb-1.5 {{ $inquiryType === 'order_support' ? 'text-sanad-goldDark font-extrabold' : 'text-slate-600' }}">
                                {{ $inquiryType === 'order_support' ? ($isAr ? 'رقم الطلب *' : 'Order # *') : ($isAr ? 'رقم الطلب (إن وجد)' : 'Order # (Optional)') }}
                            </label>
                            <input type="text" wire:model="orderNumber" dir="ltr" placeholder="2026120001"
                                   class="w-full rounded-xl border px-4 py-3 text-sm font-bold focus:outline-none focus:border-sanad-primary {{ $inquiryType === 'order_support' ? 'border-sanad-gold bg-sanad-goldLight/30 ring-2 ring-sanad-gold/20' : 'border-sanad-border bg-sanad-surface' }}">
                        </div>
                    </div>

                    @if($inquiryType === 'order_support')
                        <div class="rounded-2xl bg-sanad-primaryLight/70 border border-sanad-primary/25 px-4 py-3 flex flex-wrap items-center justify-between gap-3">
                            <div class="text-xs font-bold text-sanad-primary">
                                🔍 {{ $isAr ? 'تريد معرفة حالة طلبك فوراً دون انتظار الرد؟' : 'Want to check your order status right away?' }}
                            </div>
                            <a href="{{ route('orders.track') }}"
                               class="px-3.5 py-1.5 rounded-xl bg-sanad-primary hover:bg-sanad-primaryDark text-white text-xs font-extrabold transition shadow-2xs">
                                {{ $isAr ? 'تتبع طلبك الآن ←' : 'Track Your Order →' }}
                            </a>
                        </div>
                    @endif

                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1.5">{{ $isAr ? 'عنوان الرسالة' : 'Subject' }}</label>
                        <input type="text" wire:model="subject" class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-4 py-3 text-sm font-semibold focus:outline-none focus:border-sanad-primary focus:ring-2 focus:ring-sanad-primary/15">
                        @error('subject') <span class="text-xs text-red-600 font-semibold mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div x-data="{ len: @js(mb_strlen((string) $message)) }">
                        <div class="flex items-center justify-between mb-1.5">
                            <label class="block text-xs font-bold text-slate-600">{{ $isAr ? 'نص الرسالة' : 'Message' }}</label>
                            <span class="text-[11px] font-bold ltr-num" :class="len > 0 && len < 10 ? 'text-amber-600' : 'text-slate-400'">
                                <span x-text="len"></span> / 2000
                            </span>
                        </div>
                        <textarea wire:model="message" rows="4" maxlength="2000"
                                  @input="len = $event.target.value.length"
                                  placeholder="{{ $isAr ? 'اكتب تفاصيل رسالتك أو استفسارك (10 أحرف على الأقل)...' : 'Write your message details (at least 10 characters)...' }}"
                                  class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-4 py-3 text-sm font-medium focus:outline-none focus:border-sanad-primary focus:ring-2 focus:ring-sanad-primary/15"></textarea>
                        <div class="flex items-center justify-between mt-1">
                            <div>
                                @error('message') <span class="text-xs text-red-600 font-semibold">{{ $message }}</span> @enderror
                            </div>
                            <span x-show="len > 0 && len < 10" x-cloak class="text-[11px] font-bold text-amber-600">
                                {{ $isAr ? 'يرجى كتابة 10 أحرف على الأقل' : 'At least 10 characters required' }}
                            </span>
                        </div>
                    </div>

                    <!-- Google reCAPTCHA v2 Verification -->
                    <div class="space-y-2">
                        <div wire:ignore>
                            <div id="sanad-recaptcha-container" class="inline-block"></div>
                        </div>
                        @error('recaptchaToken')
                            <span class="text-xs text-red-600 font-bold block">{{ $message }}</span>
                        @enderror
                    </div>

                    <button type="submit" wire:loading.attr="disabled"
                            class="btn-shimmer px-8 py-3.5 rounded-2xl bg-gradient-to-r from-sanad-primary to-sanad-emerald text-white font-extrabold text-sm hover:shadow-lg hover:shadow-sanad-primary/25 hover:-translate-y-0.5 transition duration-300">
                        <span wire:loading.remove>{{ $isAr ? 'إرسال الرسالة' : 'Send Message' }}</span>
                        <span wire:loading>{{ $isAr ? 'جاري الإرسال...' : 'Sending...' }}</span>
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        window.sanadRecaptchaWidgetId = null;

        window.initSanadRecaptcha = function () {
            const container = document.getElementById('sanad-recaptcha-container');
            if (!container || typeof grecaptcha === 'undefined' || container.childElementCount > 0) {
                return;
            }
            window.sanadRecaptchaWidgetId = grecaptcha.render(container, {
                sitekey: @js($recaptchaSiteKey),
                callback: function (token) {
                    const comp = Livewire.find(@js($this->getId()));
                    if (comp) comp.set('recaptchaToken', token);
                },
                'expired-callback': function () {
                    const comp = Livewire.find(@js($this->getId()));
                    if (comp) comp.set('recaptchaToken', '');
                }
            });
        };

        document.addEventListener('livewire:init', function () {
            Livewire.on('reset-recaptcha', function () {
                if (typeof grecaptcha !== 'undefined' && window.sanadRecaptchaWidgetId !== null) {
                    grecaptcha.reset(window.sanadRecaptchaWidgetId);
                }
            });
        });
    </script>
    <script src="https://www.google.com/recaptcha/api.js?onload=initSanadRecaptcha&render=explicit&hl={{ $isAr ? 'ar' : 'en' }}" async defer></script>
    </div>
</div>
