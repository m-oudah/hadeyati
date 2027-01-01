@php $isAr = app()->getLocale() === 'ar'; @endphp
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ $isAr ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <link rel="icon" type="image/png" href="{{ asset('images/logo-hadeyati.png') }}?v=4">
    <title>{{ $isAr ? 'إنشاء حساب لحفظ مشترياتك — هديتي' : 'Create Buyer Account — Hadeyati' }}</title>

    @if(file_exists(public_path('vendor/fonts/cairo.css')))
        <link rel="stylesheet" href="{{ asset('vendor/fonts/cairo.css') }}">
    @else
        <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800;900&display=swap" rel="stylesheet">
    @endif

    @if(file_exists(public_path('vendor/tailwindcss.min.js')))
        <script src="{{ asset('vendor/tailwindcss.min.js') }}"></script>
    @else
        <script src="https://cdn.tailwindcss.com"></script>
    @endif
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        sanad: {
                            surface: '#F8FAFC',
                            border: '#E2E8F0',
                            primary: '#0F6A5F',
                            primaryDark: '#0A4D45',
                            primaryLight: '#E6F4F1',
                            slate: '#1E293B',
                            gold: '#EA7226',
                            goldDark: '#C95B16',
                            goldLight: '#FFF4EC',
                        }
                    },
                    fontFamily: { sans: ['Cairo', 'sans-serif'] }
                }
            }
        }
    </script>
    <style>
        *, *::before, *::after { font-family: 'Cairo', sans-serif; }
        .ltr-num { direction: ltr; unicode-bidi: isolate; display: inline-block; }
    </style>
</head>
<body class="h-screen w-screen overflow-hidden bg-white text-sanad-slate antialiased">
    <div class="h-full w-full grid grid-cols-1 lg:grid-cols-12">
        <!-- Visual Brand Side -->
        <div class="hidden lg:flex lg:col-span-6 relative bg-[#083D37] text-white flex-col justify-between p-10 overflow-hidden">
            <img src="{{ asset('images/org-packing-parcels.jpg') }}" alt=""
                 class="absolute inset-0 w-full h-full object-cover object-center pointer-events-none">
            <div aria-hidden="true" class="pointer-events-none absolute inset-0 bg-gradient-to-b from-[#083D37]/80 via-[#083D37]/25 to-[#083D37]/90"></div>

            <div class="relative z-10">
                <x-brand-logo variant="dark" />
            </div>

            <div class="relative z-10 space-y-3 max-w-md">
                <span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-white/15 border border-sanad-gold/60 text-xs font-extrabold">
                    🎁 {{ $isAr ? 'حساب اختياري للمتبرعين والمشترين' : 'Optional Buyer Account' }}
                </span>
                <h2 class="text-3xl font-black leading-snug">
                    {{ $isAr ? 'احفظ سجل هداياك وتابع وصولها بكل سهولة' : 'Save Your Gift History & Track Every Delivery' }}
                </h2>
                <p class="text-sm text-white/85 leading-relaxed font-medium">
                    {{ $isAr ? 'إذا كنت تنوي الإهداء أكثر من مرة، يتيح لك حساب الزبون تتبع حالة مشترياتك وسجل المستفيدين وتحميل فواتيرك في أي وقت.' : 'Track all your past and active gifts, view recipients, and download receipts anytime.' }}
                </p>
            </div>

            <div class="relative z-10 flex items-center gap-3 text-xs text-white/80 font-bold">
                <span class="px-3 py-1 rounded-full bg-white/10 border border-white/15">{{ $isAr ? 'تتبع لحظي' : 'Live Tracking' }}</span>
                <span class="px-3 py-1 rounded-full bg-white/10 border border-white/15">{{ $isAr ? 'سجل المستفيدين' : 'Recipients Log' }}</span>
            </div>
        </div>

        <!-- Compact Zero-Scroll Registration Form Side -->
        <div class="lg:col-span-6 h-full flex flex-col justify-between p-6 sm:p-8 bg-sanad-surface overflow-y-auto">
            <div class="flex items-center justify-between text-xs font-bold">
                <a href="{{ route('home') }}" class="text-sanad-primary hover:text-sanad-gold transition flex items-center gap-1.5">
                    <span>{{ $isAr ? '→' : '←' }}</span>
                    <span>{{ $isAr ? 'العودة للموقع' : 'Back to Site' }}</span>
                </a>
                <a href="{{ route('login') }}" class="text-sanad-goldDark hover:underline">
                    {{ $isAr ? 'لديك حساب؟ سجّل دخولك' : 'Already have an account? Sign In' }}
                </a>
            </div>

            <div class="w-full max-w-md mx-auto bg-white rounded-3xl border border-sanad-border p-6 shadow-xl shadow-sanad-primary/5 space-y-4 my-auto">
                <div class="text-center">
                    <h1 class="text-xl sm:text-2xl font-black text-sanad-primary">
                        {{ $isAr ? 'إنشاء حساب مشتري' : 'Create Buyer Account' }}
                    </h1>
                    <p class="text-xs text-slate-500 mt-1 font-semibold">
                        {{ $isAr ? 'اختياري لحفظ مشترياتك وتتبع حالتها وسجل المستفيدين' : 'Optional to save your purchases & track deliveries' }}
                    </p>
                </div>

                <form method="POST" action="{{ route('register.post') }}" class="space-y-3">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1">{{ $isAr ? 'الاسم الكامل' : 'Full Name' }}</label>
                        <input type="text" name="name" value="{{ old('name') }}" required
                               class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3.5 py-2 text-sm font-semibold focus:outline-none focus:border-sanad-primary">
                        @error('name') <span class="text-xs text-red-600 font-bold">{{ $message }}</span> @enderror
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">{{ $isAr ? 'البريد الإلكتروني' : 'Email' }}</label>
                            <input type="email" name="email" value="{{ old('email') }}" required dir="ltr"
                                   class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3.5 py-2 text-sm font-semibold focus:outline-none focus:border-sanad-primary">
                            @error('email') <span class="text-xs text-red-600 font-bold">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">{{ $isAr ? 'رقم الجوال (اختياري — 059 / 056)' : 'Mobile (Optional — 059 / 056)' }}</label>
                            <input type="tel" name="phone" value="{{ old('phone') }}" dir="ltr" inputmode="numeric" maxlength="10"
                                   pattern="(059|056)[0-9]{7}"
                                   placeholder="0599123456"
                                   title="{{ $isAr ? 'يجب أن يبدأ الرقم بـ 059 أو 056 ويتكون من 10 أرقام' : 'Must start with 059 or 056 and be 10 digits' }}"
                                   oninput="this.value = this.value.replace(/\D/g, '').slice(0, 10)"
                                   class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3.5 py-2 text-sm font-semibold focus:outline-none focus:border-sanad-primary">
                            @error('phone') <span class="text-xs text-red-600 font-bold mt-1 block">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">{{ $isAr ? 'كلمة المرور' : 'Password' }}</label>
                            <input id="reg-password" type="password" name="password" required dir="ltr"
                                   oninput="updatePasswordStrength(this.value)"
                                   class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3.5 py-2 text-sm font-semibold focus:outline-none focus:border-sanad-primary">
                            @error('password') <span class="text-xs text-red-600 font-bold">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">{{ $isAr ? 'تأكيد كلمة المرور' : 'Confirm Password' }}</label>
                            <input id="reg-password-confirm" type="password" name="password_confirmation" required dir="ltr"
                                   class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3.5 py-2 text-sm font-semibold focus:outline-none focus:border-sanad-primary">
                        </div>
                    </div>

                    <!-- Live Password Strength Indicator -->
                    <div id="pwd-strength-box" class="hidden space-y-1.5 pt-0.5">
                        <div class="flex items-center justify-between text-[11px] font-extrabold">
                            <span class="text-slate-500">{{ $isAr ? 'قوة كلمة المرور:' : 'Password strength:' }}</span>
                            <span id="pwd-strength-label" class="transition-colors"></span>
                        </div>
                        <div class="grid grid-cols-4 gap-1.5">
                            <div id="pwd-bar-1" class="h-1.5 rounded-full bg-slate-200 transition-colors duration-200"></div>
                            <div id="pwd-bar-2" class="h-1.5 rounded-full bg-slate-200 transition-colors duration-200"></div>
                            <div id="pwd-bar-3" class="h-1.5 rounded-full bg-slate-200 transition-colors duration-200"></div>
                            <div id="pwd-bar-4" class="h-1.5 rounded-full bg-slate-200 transition-colors duration-200"></div>
                        </div>
                        <p id="pwd-strength-hint" class="text-[10px] text-slate-400 font-semibold"></p>
                    </div>

                    <div class="pt-1">
                        <label class="flex items-start gap-2.5 cursor-pointer select-none">
                            <input id="accept-terms-checkbox" type="checkbox" name="accept_terms" value="1"
                                   {{ old('accept_terms') ? 'checked' : '' }} required
                                   class="mt-0.5 w-4 h-4 rounded border-sanad-border text-sanad-primary focus:ring-sanad-primary cursor-pointer shrink-0">
                            <span class="text-xs font-bold text-slate-600 leading-relaxed">
                                {{ $isAr ? 'أوافق على' : 'I agree to the' }}
                                <button type="button" onclick="openTermsModal()"
                                        class="text-sanad-primary hover:text-sanad-gold underline font-extrabold mx-0.5 transition">
                                    {{ $isAr ? 'شروط الاستخدام' : 'Terms of Use' }}
                                </button>
                                {{ $isAr ? 'الخاصة بمنصة هديتي.' : 'of Hadeyati Platform.' }}
                            </span>
                        </label>
                        @error('accept_terms')
                            <span class="text-xs text-red-600 font-bold mt-1 block">{{ $message }}</span>
                        @enderror
                    </div>

                    <button type="submit"
                            class="w-full py-2.5 rounded-xl bg-sanad-gold hover:bg-sanad-goldDark text-white font-extrabold text-sm shadow-md transition">
                        {{ $isAr ? 'إنشاء الحساب والانتقال للوحة مشترياتي' : 'Create Account & Open My Dashboard' }}
                    </button>
                </form>
            </div>

            <div class="text-center text-[11px] text-slate-400 font-semibold ltr-num">
                &copy; {{ date('Y') }} Hadeyati
            </div>
        </div>
    </div>

    <!-- Terms of Use Popup Modal -->
    <div id="terms-modal"
         onclick="if (event.target === this) closeTermsModal()"
         class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm"
         role="dialog" aria-modal="true" aria-labelledby="terms-modal-title">
        <div id="terms-modal-card"
             class="bg-white rounded-3xl border border-sanad-border shadow-2xl max-w-2xl w-full max-h-[85vh] flex flex-col overflow-hidden transform transition-all duration-200 scale-95 opacity-0">
            <!-- Header -->
            <div class="px-6 py-4 border-b border-sanad-border flex items-center justify-between gap-3 bg-sanad-surface/60">
                <h2 id="terms-modal-title" class="text-base sm:text-lg font-black text-sanad-primary">
                    📜 {{ $isAr ? 'شروط الاستخدام — منصة هديتي' : 'Terms of Use — Hadeyati Platform' }}
                </h2>
                <button type="button" onclick="closeTermsModal()"
                        class="w-8 h-8 rounded-full bg-white border border-sanad-border text-slate-500 hover:bg-red-50 hover:text-red-600 font-black transition">
                    ✕
                </button>
            </div>

            <!-- Scrollable Content -->
            <div class="p-6 overflow-y-auto space-y-4 text-xs sm:text-sm text-slate-600 leading-relaxed">
                @if($isAr)
                    <p class="font-bold text-sanad-slate">
                        مرحباً بك في منصة <strong class="text-sanad-primary">هديتي</strong>. بإنشائك لحساب على المنصة واستخدامك لخدماتها، فإنك تقرّ وتوافق على الشروط والأحكام التالية:
                    </p>
                    <div class="space-y-3">
                        <div class="rounded-2xl bg-sanad-surface border border-sanad-border p-4">
                            <h3 class="font-black text-sanad-primary mb-1">1. طبيعة الخدمة والإهداء الكريم</h3>
                            <p>توفّر منصة هديتي وسيلة موثوقة لإهداء السلال الغذائية والأصناف الأساسية للأسر في محافظات قطاع غزة عبر نقاط التوزيع والمتاجر المحلية المعتمدة، مع الالتزام الكامل بحفظ كرامة المستفيدين وخصوصيتهم.</p>
                        </div>
                        <div class="rounded-2xl bg-sanad-surface border border-sanad-border p-4">
                            <h3 class="font-black text-sanad-primary mb-1">2. دقة البيانات وتوثيق التسليم</h3>
                            <p>يلتزم المستخدم بإدخال بيانات صحيحة ومحدّثة عند إنشاء الطلب. يتم توثيق تسليم الطلبات للمستفيدين عبر رمز استلام خاص يُرسل برسالة نصية (SMS Code) لضمان وصول الهدية لمستحقها الفعلي.</p>
                        </div>
                        <div class="rounded-2xl bg-sanad-surface border border-sanad-border p-4">
                            <h3 class="font-black text-sanad-primary mb-1">3. الخصوصية وحماية المعلومات</h3>
                            <p>تُحفظ بيانات المستفيدين وأرقام تواصلهم بتشفير آمن، ولا تُشارك مع أي طرف خارجي باستثناء ما يلزم لإتمام عملية التسليم عبر الموزع المعتمد.</p>
                        </div>
                        <div class="rounded-2xl bg-sanad-surface border border-sanad-border p-4">
                            <h3 class="font-black text-sanad-primary mb-1">4. الإلغاء واسترداد الرصيد</h3>
                            <p>يمكن للمشتري إلغاء الطلب طالما لم ينتقل إلى مرحلة التجهيز والتوزيع؛ وفي حال الإلغاء يعود كامل المبلغ تلقائياً إلى رصيد حساب المشتري داخل المنصة لاستخدامه في طلبات لاحقة.</p>
                        </div>
                        <div class="rounded-2xl bg-sanad-surface border border-sanad-border p-4">
                            <h3 class="font-black text-sanad-primary mb-1">5. أمن الحساب والاستخدام المشروع</h3>
                            <p>يتحمل المستخدم مسؤولية الحفاظ على سرية بيانات دخوله، ويُحظر إساءة استخدام المنصة أو إدخال بيانات وهمية، ولإدارة المنصة حق إيقاف أي حساب يخالف هذه الشروط.</p>
                        </div>
                    </div>
                @else
                    <p class="font-bold text-sanad-slate">
                        Welcome to <strong class="text-sanad-primary">Hadeyati</strong>. By creating an account and using our services, you agree to the following Terms of Use:
                    </p>
                    <div class="space-y-3">
                        <div class="rounded-2xl bg-sanad-surface border border-sanad-border p-4">
                            <h3 class="font-black text-sanad-primary mb-1">1. Nature of Service</h3>
                            <p>Hadeyati enables dignified gifting of food baskets and essential items to families across Gaza Strip governorates through accredited local stores and distribution points.</p>
                        </div>
                        <div class="rounded-2xl bg-sanad-surface border border-sanad-border p-4">
                            <h3 class="font-black text-sanad-primary mb-1">2. Accuracy & SMS Code Handover</h3>
                            <p>Users must provide accurate recipient details. Deliveries are verified via a dedicated SMS Code sent to the recipient to guarantee secure, dignified handover.</p>
                        </div>
                        <div class="rounded-2xl bg-sanad-surface border border-sanad-border p-4">
                            <h3 class="font-black text-sanad-primary mb-1">3. Privacy & Data Protection</h3>
                            <p>Recipient identities and contact details are encrypted and never shared with external third parties beyond what is required to fulfill delivery.</p>
                        </div>
                        <div class="rounded-2xl bg-sanad-surface border border-sanad-border p-4">
                            <h3 class="font-black text-sanad-primary mb-1">4. Cancellation & Account Balance</h3>
                            <p>Orders may be cancelled prior to entering the preparation/dispatch stage. Upon cancellation, the paid amount is automatically credited to your Hadeyati account balance for future gifting.</p>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Footer Actions -->
            <div class="px-6 py-4 border-t border-sanad-border bg-sanad-surface/60 flex flex-wrap items-center justify-end gap-2.5">
                <button type="button" onclick="closeTermsModal()"
                        class="px-4 py-2 rounded-xl border border-sanad-border bg-white text-xs font-extrabold text-slate-600 hover:border-sanad-primary transition">
                    {{ $isAr ? 'إغلاق' : 'Close' }}
                </button>
                <button type="button" onclick="acceptTermsAndClose()"
                        class="px-5 py-2 rounded-xl bg-sanad-primary hover:bg-sanad-primaryDark text-white text-xs font-extrabold transition shadow-sm">
                    ✓ {{ $isAr ? 'أوافق على شروط الاستخدام' : 'I Agree to Terms of Use' }}
                </button>
            </div>
        </div>
    </div>

    <script>
        function openTermsModal() {
            const modal = document.getElementById('terms-modal');
            const card = document.getElementById('terms-modal-card');
            modal.classList.remove('hidden');
            requestAnimationFrame(() => {
                card.classList.remove('scale-95', 'opacity-0');
                card.classList.add('scale-100', 'opacity-100');
            });
        }

        function closeTermsModal() {
            const modal = document.getElementById('terms-modal');
            const card = document.getElementById('terms-modal-card');
            card.classList.remove('scale-100', 'opacity-100');
            card.classList.add('scale-95', 'opacity-0');
            setTimeout(() => modal.classList.add('hidden'), 180);
        }

        function acceptTermsAndClose() {
            const cb = document.getElementById('accept-terms-checkbox');
            if (cb) cb.checked = true;
            closeTermsModal();
        }

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                const modal = document.getElementById('terms-modal');
                if (modal && !modal.classList.contains('hidden')) {
                    closeTermsModal();
                }
            }
        });

        function updatePasswordStrength(val) {
            const box = document.getElementById('pwd-strength-box');
            const label = document.getElementById('pwd-strength-label');
            const hint = document.getElementById('pwd-strength-hint');
            const bars = [
                document.getElementById('pwd-bar-1'),
                document.getElementById('pwd-bar-2'),
                document.getElementById('pwd-bar-3'),
                document.getElementById('pwd-bar-4'),
            ];
            if (!box || !label) return;

            if (!val) {
                box.classList.add('hidden');
                return;
            }
            box.classList.remove('hidden');

            let score = 0;
            if (val.length >= 8) score++;
            if (/[a-z]/.test(val) && /[A-Z]/.test(val)) score++;
            if (/\d/.test(val)) score++;
            if (/[^A-Za-z0-9]/.test(val)) score++;
            if (val.length < 6) score = Math.min(score, 1);

            const isAr = {{ $isAr ? 'true' : 'false' }};
            const levels = [
                {
                    text: isAr ? 'ضعيفة جداً' : 'Very Weak',
                    textClass: 'text-red-600',
                    barClass: 'bg-red-500',
                    hint: isAr ? 'استخدم 8 أحرف على الأقل مع أرقام وحروف كبيرة ورموز.' : 'Use at least 8 characters with numbers, uppercase & symbols.'
                },
                {
                    text: isAr ? 'ضعيفة' : 'Weak',
                    textClass: 'text-red-600',
                    barClass: 'bg-red-500',
                    hint: isAr ? 'أضف أرقاماً أو حروفاً كبيرة ورموزاً لتقوية كلمة المرور.' : 'Add numbers, uppercase letters, or symbols to strengthen it.'
                },
                {
                    text: isAr ? 'متوسطة' : 'Fair',
                    textClass: 'text-amber-600',
                    barClass: 'bg-amber-500',
                    hint: isAr ? 'جيدة، ويمكن تقويتها أكثر بإضافة رمز خاص مثل (@ # !).' : 'Decent — add a special symbol (@ # !) to make it strong.'
                },
                {
                    text: isAr ? 'جيدة' : 'Good',
                    textClass: 'text-sanad-primary',
                    barClass: 'bg-sanad-primary',
                    hint: isAr ? 'كلمة مرور جيدة ومناسبة.' : 'Good password strength.'
                },
                {
                    text: isAr ? 'قوية جداً ✓' : 'Very Strong ✓',
                    textClass: 'text-emerald-600',
                    barClass: 'bg-emerald-500',
                    hint: isAr ? 'ممتاز! كلمة مرور قوية وآمنة.' : 'Excellent! Strong and secure password.'
                }
            ];

            const lvl = levels[score];
            label.textContent = lvl.text;
            label.className = 'transition-colors ' + lvl.textClass;
            if (hint) hint.textContent = lvl.hint;

            const activeBars = Math.max(1, score);
            bars.forEach((bar, i) => {
                bar.className = 'h-1.5 rounded-full transition-colors duration-200 ' + (i < activeBars ? lvl.barClass : 'bg-slate-200');
            });
        }
    </script>
</body>
</html>
