@php $isAr = app()->getLocale() === 'ar'; @endphp
<div>
    <!-- Hero Section: Auto-Rotating Slider (Individual Gifting <-> Organization Services) -->
    <section
        x-data="{
            slide: 0,
            timer: null,
            startTimer() {
                if (this.timer) clearInterval(this.timer);
                this.timer = setInterval(() => {
                    this.slide = (this.slide + 1) % 2;
                }, 6000);
            },
            goTo(idx) {
                this.slide = idx;
                this.startTimer();
            },
            init() {
                this.startTimer();
            },
            destroy() {
                if (this.timer) clearInterval(this.timer);
            }
        }"
        class="relative bg-gradient-to-br from-[#073832] via-[#0F6A5F] to-[#17554C] text-white border-b border-sanad-primaryDark overflow-hidden lg:min-h-[580px] lg:flex lg:items-center">
        <style>
            [x-cloak] { display: none !important; }
            @keyframes heroTitleFloatUp {
                0% {
                    opacity: 0;
                    transform: translateY(34px);
                }
                100% {
                    opacity: 1;
                    transform: translateY(0);
                }
            }
            @keyframes heroTextShimmer {
                0% { background-position: 200% center; }
                100% { background-position: -200% center; }
            }
            @keyframes heroDiagonalPulse {
                0%, 100% { stroke-opacity: 0.55; }
                50% { stroke-opacity: 1; }
            }
            @keyframes heroProgressFill {
                0% { width: 0%; }
                100% { width: 100%; }
            }
            @keyframes btnGlowPulse {
                0%, 100% { box-shadow: 0 10px 25px -5px rgba(234, 114, 38, 0.35), 0 0 0 0 rgba(234, 114, 38, 0.45); }
                50% { box-shadow: 0 14px 30px -5px rgba(234, 114, 38, 0.5), 0 0 0 8px rgba(234, 114, 38, 0); }
            }
            @keyframes spinUltraSlow {
                from { transform: rotate(0deg); }
                to { transform: rotate(360deg); }
            }
            .hero-text-shimmer {
                background: linear-gradient(110deg, #FFB37B 20%, #FFF3E6 48%, #EA7226 70%, #FFB37B 100%);
                background-size: 240% auto;
                -webkit-background-clip: text;
                background-clip: text;
                color: transparent;
                animation: heroTextShimmer 4.5s linear infinite;
            }
            .hero-diagonal-glow {
                animation: heroDiagonalPulse 3.2s ease-in-out infinite;
            }
            .hero-title-float-up {
                animation: heroTitleFloatUp 0.9s cubic-bezier(0.22, 1, 0.36, 1) both;
                will-change: opacity, transform;
            }
            .hero-title-float-up-delay {
                animation: heroTitleFloatUp 0.95s cubic-bezier(0.22, 1, 0.36, 1) 0.14s both;
                will-change: opacity, transform;
            }
            .hero-sub-float-up {
                animation: heroTitleFloatUp 0.9s cubic-bezier(0.22, 1, 0.36, 1) 0.24s both;
                will-change: opacity, transform;
            }
            .hero-cta-float-up {
                animation: heroTitleFloatUp 0.9s cubic-bezier(0.22, 1, 0.36, 1) 0.36s both;
                will-change: opacity, transform;
            }
            .hero-photo-active {
                opacity: 1;
                transform: scale(1.06);
                transition: opacity 1000ms ease-in-out, transform 6500ms ease-out;
                will-change: opacity, transform;
            }
            .hero-photo-inactive {
                opacity: 0;
                transform: scale(1);
                transition: opacity 1000ms ease-in-out, transform 0ms linear 1000ms;
                will-change: opacity, transform;
            }
            .hero-progress-bar {
                animation: heroProgressFill 6s linear forwards;
            }
            .btn-glow-pulse {
                animation: btnGlowPulse 2.8s ease-in-out infinite;
            }
            .animate-spin-ultra-slow {
                animation: spinUltraSlow 95s linear infinite;
            }
            @media (min-width: 1024px) {
                .hero-slant-rtl {
                    clip-path: polygon(0 0, 88% 0, 100% 100%, 0 100%);
                }
                .hero-slant-ltr {
                    clip-path: polygon(12% 0, 100% 0, 100% 100%, 0 100%);
                }
            }
        </style>

        <!-- Warm Orange & Soft Teal Ambient Glows + Subtle Geometric Pattern Behind Text -->
        <div aria-hidden="true" class="pointer-events-none absolute -top-28 -start-20 w-[420px] h-[420px] rounded-full bg-sanad-gold/25 blur-3xl animate-blob"></div>
        <div aria-hidden="true" class="pointer-events-none absolute bottom-0 start-1/4 w-80 h-80 rounded-full bg-[#147D70]/35 blur-3xl animate-blob-delayed"></div>
        <!-- Large White Hadeyati Logo Watermark Behind Text (Only Left Half Visible) -->
        <div aria-hidden="true" class="pointer-events-none select-none absolute top-1/2 -translate-y-1/2 -start-[310px] w-[620px] h-[620px]">
            <img src="{{ asset('images/logo-hadeyati-white.png') }}?v=1"
                 alt=""
                 class="w-full h-full object-contain mix-blend-screen opacity-[0.045] animate-float-slow">
        </div>

        <!-- Text Content Column (Right Half in RTL / Left Half in LTR) -->
        <div class="relative z-10 w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 lg:py-20">
            <div class="w-full lg:w-[49%] lg:pe-8 space-y-6 reveal-up is-visible">

                <!-- Stacked Auto-Sliding Headline, Subtitle & CTAs (Zero Layout Shift) -->
                <div class="grid">
                    <!-- Slide 0: Individual Gifting -->
                    <div class="col-start-1 row-start-1 space-y-6 transition-[opacity,transform] duration-700 ease-out"
                         style="opacity: 1; transform: translateY(0); pointer-events: auto;"
                         :style="slide === 0 ? 'opacity: 1; transform: translateY(0); pointer-events: auto;' : 'opacity: 0; transform: translateY(-16px); pointer-events: none;'">
                        <div class="inline-flex items-center gap-2.5 px-4 py-1.5 rounded-full bg-white/10 backdrop-blur-sm border border-sanad-gold/70 text-white text-xs font-extrabold shadow-sm">
                            <span class="relative flex h-2.5 w-2.5">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-sanad-gold opacity-80"></span>
                                <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-sanad-gold"></span>
                            </span>
                            <span>🎁 {{ $isAr ? 'منصة العطاء والإهداء الكريم لأهلنا في غزة' : 'Dignified Giving & Gifting for Families in Gaza' }}</span>
                        </div>

                        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-black leading-[1.25] tracking-tight text-white animate-float-slow">
                            @if($isAr)
                                <span class="block" :class="{ 'hero-title-float-up': slide === 0 }">اجعل عطاءك <span class="hero-text-shimmer">هديةً كريمة</span></span>
                                <span class="block mt-1" :class="{ 'hero-title-float-up-delay': slide === 0 }">وسنداً خفيّاً يُسعد القلوب</span>
                            @else
                                <span class="block" :class="{ 'hero-title-float-up': slide === 0 }">Turn Your Generosity into a <span class="hero-text-shimmer">Dignified Gift</span></span>
                            @endif
                        </h1>

                        <p class="text-base sm:text-lg text-white/90 leading-relaxed font-medium"
                           :class="{ 'hero-sub-float-up': slide === 0 }">
                            {{ $isAr
                                ? 'أرسل سلة غذائية مغلفة كهدية، أو طرد رعاية للأطفال، أو أصنافاً أساسية لعائلة تعرفها في غزة — أو تبرّع بها لأسرة موثقة عبر ميزة الصدقة الخفية بخصوصية وكرامة تامة.'
                                : 'Send a gift-wrapped food basket, infant care pack, or essential staples to a family you know in Gaza — or donate discreetly to a verified family in complete privacy and dignity.' }}
                        </p>

                        <!-- Primary Giving CTAs -->
                        <div class="flex flex-wrap items-center gap-3.5 pt-1"
                             :class="{ 'hero-cta-float-up': slide === 0 }">
                            <a href="{{ route('gifts.index', ['type' => 'basket', 'mode' => 'blind_pool']) }}"
                               class="btn-shimmer px-7 py-4 rounded-2xl bg-sanad-gold text-white font-black text-sm hover:bg-sanad-goldDark hover:shadow-xl hover:shadow-sanad-gold/35 hover:-translate-y-0.5 transition duration-300 flex items-center gap-2">
                                <span>🎁</span>
                                <span>{{ $isAr ? 'أهدِ أسرة موثقة الآن' : 'Gift a Verified Family Now' }}</span>
                            </a>
                            <a href="{{ route('gifts.index') }}"
                               class="btn-shimmer px-7 py-4 rounded-2xl bg-white/15 backdrop-blur-sm text-white border-2 border-white/40 font-extrabold text-sm hover:bg-white hover:text-sanad-primaryDark hover:shadow-lg hover:-translate-y-0.5 transition duration-300">
                                {{ __('wasanad.hero_cta_primary') }}
                            </a>
                        </div>
                    </div>

                    <!-- Slide 1: Organizations & Bulk Campaigns Service -->
                    <div class="col-start-1 row-start-1 space-y-6 transition-[opacity,transform] duration-700 ease-out"
                         style="opacity: 0; transform: translateY(16px); pointer-events: none;"
                         :style="slide === 1 ? 'opacity: 1; transform: translateY(0); pointer-events: auto;' : 'opacity: 0; transform: translateY(16px); pointer-events: none;'">
                        <div class="inline-flex items-center gap-2.5 px-4 py-1.5 rounded-full bg-white/10 backdrop-blur-sm border border-sanad-gold/70 text-white text-xs font-extrabold shadow-sm">
                            <span class="relative flex h-2.5 w-2.5">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-sanad-gold opacity-80"></span>
                                <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-sanad-gold"></span>
                            </span>
                            <span>🏢 {{ $isAr ? 'خدمات المؤسسات والجمعيات والمبادرات الخيرية' : 'For Organizations, Charities & Initiatives' }}</span>
                        </div>

                        <h2 class="text-3xl sm:text-4xl lg:text-5xl font-black leading-[1.25] tracking-tight text-white animate-float-slow">
                            @if($isAr)
                                <span class="block" :class="{ 'hero-title-float-up': slide === 1 }">نفّذ حملات <span class="hero-text-shimmer">مؤسستك</span></span>
                                <span class="block mt-1" :class="{ 'hero-title-float-up-delay': slide === 1 }">لإغاثة أسر غزة بكرامة وشفافية</span>
                            @else
                                <span class="block" :class="{ 'hero-title-float-up': slide === 1 }">Run Your <span class="hero-text-shimmer">Organization</span></span>
                                <span class="block mt-1" :class="{ 'hero-title-float-up-delay': slide === 1 }">Campaigns Across Gaza in Dignity</span>
                            @endif
                        </h2>

                        <p class="text-base sm:text-lg text-white/90 leading-relaxed font-medium"
                           :class="{ 'hero-sub-float-up': slide === 1 }">
                            {{ $isAr
                                ? 'أدِر كشوف المستفيدين، استورد قوائم Excel وطابقها تلقائياً لمنع التكرار، وتابع توزيع الطرود عبر متاجرنا المعتمدة في محافظات غزة الخمس مع تقارير إغلاق دقيقة ومتابعة فورية.'
                                : 'Manage beneficiary lists, import and match Excel sheets automatically, track distribution across our Gaza partner stores, and export accurate closure reports.' }}
                        </p>

                        <!-- Organization Service CTAs -->
                        <div class="flex flex-wrap items-center gap-3.5 pt-1"
                             :class="{ 'hero-cta-float-up': slide === 1 }">
                            <a href="{{ route('contact') }}"
                               class="btn-shimmer px-7 py-4 rounded-2xl bg-sanad-gold text-white font-black text-sm hover:bg-sanad-goldDark hover:shadow-xl hover:shadow-sanad-gold/35 hover:-translate-y-0.5 transition duration-300 flex items-center gap-2">
                                <span>✉</span>
                                <span>{{ $isAr ? 'تواصل معنا الآن' : 'Contact Us Now' }}</span>
                            </a>
                            <a href="{{ route('services.organizations') }}"
                               class="btn-shimmer px-7 py-4 rounded-2xl bg-white/15 backdrop-blur-sm text-white border-2 border-white/40 font-extrabold text-sm hover:bg-white hover:text-sanad-primaryDark hover:shadow-lg hover:-translate-y-0.5 transition duration-300">
                                {{ $isAr ? 'تعرّف على خدمات المؤسسات' : 'Explore Organization Services' }}
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Interactive 6-Second Auto-Rotation Progress Indicators -->
                <div class="flex items-center gap-2.5 pt-2" role="tablist" aria-label="{{ $isAr ? 'شرائح الهيرو' : 'Hero slides' }}">
                    <button type="button" @click="goTo(0)"
                            aria-label="{{ $isAr ? 'إهداء الأفراد' : 'Individual Gifting' }}"
                            class="h-2 rounded-full overflow-hidden transition-all duration-500 bg-white/25 hover:bg-white/40 cursor-pointer focus:outline-none focus:ring-2 focus:ring-sanad-gold/70"
                            :class="slide === 0 ? 'w-16' : 'w-6'">
                        <span x-show="slide === 0" class="block h-full bg-sanad-gold rounded-full hero-progress-bar"></span>
                    </button>
                    <button type="button" @click="goTo(1)"
                            aria-label="{{ $isAr ? 'خدمات المؤسسات' : 'Organization Services' }}"
                            class="h-2 rounded-full overflow-hidden transition-all duration-500 bg-white/25 hover:bg-white/40 cursor-pointer focus:outline-none focus:ring-2 focus:ring-sanad-gold/70"
                            :class="slide === 1 ? 'w-16' : 'w-6'">
                        <span x-show="slide === 1" style="display: none;" class="block h-full bg-sanad-gold rounded-full hero-progress-bar"></span>
                    </button>
                </div>
            </div>
        </div>

        <!-- Full-Bleed Left-Half Video (RTL) / Right-Half Video (LTR) with Smooth Reveal & Loop Fade Effect -->
        <div x-data="{
                ready: false,
                loopFading: false,
                init() {
                    const v = this.$refs.heroVideo;
                    if (v && v.readyState >= 2) {
                        this.ready = true;
                    }
                },
                onTimeUpdate(e) {
                    const v = e.target;
                    if (v.duration && v.duration > 1.5) {
                        const remaining = v.duration - v.currentTime;
                        if (remaining <= 0.55 && !this.loopFading) {
                            this.loopFading = true;
                        } else if (remaining > 0.7 && this.loopFading && v.currentTime < 1) {
                            this.loopFading = false;
                        }
                    }
                },
                onEnded(e) {
                    const v = e.target;
                    this.loopFading = true;
                    v.currentTime = 0;
                    const playPromise = v.play();
                    if (playPromise && typeof playPromise.catch === 'function') {
                        playPromise.catch(() => {});
                    }
                    setTimeout(() => { this.loopFading = false; }, 120);
                }
             }"
             class="relative h-80 sm:h-96 lg:h-auto lg:absolute lg:inset-y-0 lg:end-0 lg:w-[51%] overflow-hidden bg-[#073832] {{ $isAr ? 'hero-slant-rtl' : 'hero-slant-ltr' }}">
            <!-- Loading Shimmer Overlay (Fades Out Smoothly When Video Is Ready) -->
            <div x-show="!ready"
                 x-transition:leave="transition ease-out duration-700"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 aria-hidden="true"
                 class="pointer-events-none absolute inset-0 z-20 flex items-center justify-center bg-gradient-to-br from-[#073832] via-[#0B4F47] to-[#073832]">
                <div class="flex flex-col items-center gap-3 animate-pulse">
                    <img src="{{ asset('images/logo-hadeyati-white.png') }}?v=1" alt="" class="w-16 h-16 object-contain mix-blend-screen opacity-40">
                    <span class="w-24 h-1 rounded-full bg-white/15 overflow-hidden">
                        <span class="block h-full w-1/2 bg-sanad-gold/80 rounded-full animate-pulse"></span>
                    </span>
                </div>
            </div>

            <!-- Hero Video with Smooth Initial Bloom & Seamless Loop Cross-Fade -->
            <video x-ref="heroVideo"
                   autoplay
                   muted
                   playsinline
                   preload="auto"
                   @loadeddata="ready = true"
                   @canplay="ready = true"
                   @timeupdate="onTimeUpdate($event)"
                   @ended="onEnded($event)"
                   aria-label="{{ $isAr ? 'فيديو تعريفي لمنصة هديتي للإهداء الكريم في قطاع غزة' : 'Hadeyati dignified gifting hero video for Gaza' }}"
                   class="absolute inset-0 w-full h-full object-cover object-center transition-all duration-700 ease-out will-change-transform"
                   :class="!ready ? 'opacity-0 scale-105 blur-[3px]' : (loopFading ? 'opacity-30 scale-[1.03]' : 'opacity-100 scale-100 blur-0')">
                <source src="{{ asset('images/hero%20section%20video.mp4') }}" type="video/mp4">
            </video>

            <!-- Soft Emerald-Gold Glow Pulse During Loop Transition -->
            <div aria-hidden="true"
                 class="pointer-events-none absolute inset-0 z-10 bg-gradient-to-br from-[#073832]/65 via-sanad-gold/15 to-[#073832]/75 transition-opacity duration-500 ease-in-out"
                 :class="loopFading ? 'opacity-100' : 'opacity-0'"></div>

            <!-- Deep Edge & Slanted Seam Vignette for Seamless Blending -->
            <div aria-hidden="true" class="pointer-events-none absolute inset-0 bg-gradient-to-t from-[#073832]/70 via-transparent to-[#073832]/20 z-10"></div>
            <div aria-hidden="true" class="hidden lg:block pointer-events-none absolute inset-y-0 start-0 w-28 {{ $isAr ? 'bg-gradient-to-l' : 'bg-gradient-to-r' }} from-[#073832]/55 via-[#073832]/20 to-transparent z-10"></div>

            <!-- Glowing Diagonal Orange Accent Line along the Slanted Divider -->
            <svg aria-hidden="true" class="hidden lg:block pointer-events-none absolute inset-0 w-full h-full z-10" viewBox="0 0 100 100" preserveAspectRatio="none">
                @if($isAr)
                    <line x1="88" y1="0" x2="100" y2="100" stroke="#EA7226" stroke-width="2.2" stroke-opacity="0.25" class="hero-diagonal-glow" />
                    <line x1="88" y1="0" x2="100" y2="100" stroke="#FFB37B" stroke-width="0.9" stroke-opacity="0.9" class="hero-diagonal-glow" />
                @else
                    <line x1="12" y1="0" x2="0" y2="100" stroke="#EA7226" stroke-width="2.2" stroke-opacity="0.25" class="hero-diagonal-glow" />
                    <line x1="12" y1="0" x2="0" y2="100" stroke="#FFB37B" stroke-width="0.9" stroke-opacity="0.9" class="hero-diagonal-glow" />
                @endif
            </svg>

            <!-- Floating Glassmorphism Trust Card on Bottom of Photo -->
            <div class="absolute bottom-5 start-6 lg:start-14 z-20 animate-float-slow">
                <div class="rounded-2xl bg-[#073832]/75 backdrop-blur-md border border-white/25 px-4 py-3 text-white shadow-2xl max-w-xs">
                    <div x-show="slide === 0" class="flex items-center gap-3">
                        <span class="w-9 h-9 rounded-xl bg-sanad-gold text-white flex items-center justify-center text-base shadow-md shrink-0">🎁</span>
                        <div class="leading-tight">
                            <div class="text-xs font-black text-[#FFB37B]">{{ $isAr ? 'هدية مغلّفة ببطاقة دعاء ومحبة' : 'Gift-wrapped with a prayer card' }}</div>
                            <div class="text-[11px] text-white/85 font-semibold mt-0.5">{{ $isAr ? '✓ تغطية 5 محافظات • خصوصية 100%' : '✓ 5 Gaza Governorates • 100% Privacy' }}</div>
                        </div>
                    </div>
                    <div x-show="slide === 1" style="display: none;" class="flex items-center gap-3">
                        <span class="w-9 h-9 rounded-xl bg-sanad-gold text-white flex items-center justify-center text-base shadow-md shrink-0">🏢</span>
                        <div class="leading-tight">
                            <div class="text-xs font-black text-[#FFB37B]">{{ $isAr ? 'توزيع مؤسسي منظم بكرامة' : 'Dignified Institutional Campaigns' }}</div>
                            <div class="text-[11px] text-white/85 font-semibold mt-0.5">{{ $isAr ? '✓ مطابقة Excel • تقارير إغلاق دقيقة' : '✓ Excel Matching • Closure Reports' }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Warm Giving Philosophy Quote Strip -->
    <section class="bg-gradient-to-r from-[#FFF6EE] via-white to-[#EEF8F6] border-b border-sanad-border/80">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 flex flex-col lg:flex-row items-center justify-between gap-6">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-sanad-gold text-white flex items-center justify-center text-xl shadow-md shrink-0">❤</div>
                <div>
                    <div class="text-xs font-extrabold text-sanad-goldDark">
                        {{ $isAr ? 'فلسفة العطاء الخفي في هديتي' : 'Our Discreet Generosity Philosophy' }}
                    </div>
                    <p class="text-sm sm:text-base font-extrabold text-sanad-primary mt-0.5">
                        {{ __('wasanad.hadith') }}
                    </p>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2.5 text-xs font-extrabold">
                <span class="px-3.5 py-2 rounded-xl bg-white border border-sanad-gold/40 text-sanad-primary shadow-sm">
                    🎀 {{ $isAr ? 'تغليف هدية وبطاقة إهداء' : 'Gift Wrap & Personal Card' }}
                </span>
                <span class="px-3.5 py-2 rounded-xl bg-white border border-sanad-primary/25 text-sanad-primary shadow-sm">
                    🔒 {{ $isAr ? 'خيار إخفاء اسم المرسل' : 'Hide Sender Option' }}
                </span>
                <span class="px-3.5 py-2 rounded-xl bg-white border border-sanad-primary/25 text-sanad-primary shadow-sm">
                    ✓ {{ $isAr ? 'أسعار مثبّتة بالشيكل' : 'Locked Prices in ILS' }}
                </span>
            </div>
        </div>
    </section>

    <!-- Featured 4 Gifts in a Single Row -->
    <section id="catalog" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="flex flex-wrap items-end justify-between gap-4 mb-8 reveal-up">
            <div>
                <span class="inline-flex items-center gap-1.5 text-xs font-extrabold text-sanad-gold">
                    <span>🎁</span>
                    <span>{{ $isAr ? 'سلال وهدايا مختارة بعناية' : 'Thoughtfully Curated Gifts' }}</span>
                </span>
                <h2 class="text-2xl sm:text-3xl font-black text-sanad-primary mt-1">
                    {{ $isAr ? 'اختر هديتك أو سلة العطاء' : 'Choose Your Gift Basket' }}
                </h2>
                <p class="text-xs sm:text-sm text-slate-500 mt-1 font-medium">
                    {{ $isAr ? 'كل سلة تُجهّز وتُغلّف كهدية كريمة وتصل مع بطاقة إهداء خاصة بك.' : 'Every basket is wrapped as a dignified gift with your personal card.' }}
                </p>
            </div>
            <a href="{{ route('gifts.index') }}"
               class="btn-shimmer px-5 py-2.5 rounded-xl bg-sanad-primary text-white text-xs font-extrabold hover:bg-sanad-primaryDark transition shadow-sm">
                {{ $isAr ? 'عرض جميع السلال والهدايا ←' : 'View All Gifts & Filters →' }}
            </a>
        </div>

        <!-- Strictly 4 Gifts in One Single Row (Staggered Reveal + Animated Count-Up) -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($items as $idx => $item)
                @php
                    $status = $item->aggregateAvailability(null);
                    $priceUsd = $item->effectivePriceUsd(null);
                    $showCounter = $globalShowCounter && $item->show_orders_count;
                    $delayClass = 'reveal-delay-' . (($idx % 4) + 1);
                @endphp
                <article class="reveal-up {{ $delayClass }} sanad-card bg-white rounded-3xl border border-sanad-border overflow-hidden flex flex-col group">
                    <div class="relative aspect-[4/3] bg-sanad-surface overflow-hidden">
                        <img src="{{ $item->imageUrl() }}"
                             alt="{{ $item->localized('image_alt') ?? $item->localized('name') }}"
                             loading="lazy" decoding="async"
                             onerror="this.onerror=null;this.src='{{ asset('images/fallback-basket.jpg') }}'"
                             class="w-full h-full object-cover group-hover:scale-105 transition duration-700 ease-out">

                        <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-black/35 via-transparent to-transparent"></div>

                        <div class="absolute top-3 start-3">
                            @if($status === 'available')
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-extrabold bg-sanad-primary text-white shadow-md">
                                    <span class="w-1.5 h-1.5 rounded-full bg-white animate-pulse"></span>
                                    {{ __('wasanad.status_available') }}
                                </span>
                            @elseif($status === 'limited')
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold bg-sanad-gold text-white shadow-md">
                                    ● {{ __('wasanad.status_limited') }}
                                </span>
                            @else
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold bg-slate-600 text-white shadow-md">
                                    ● {{ __('wasanad.status_out_of_stock') }}
                                </span>
                            @endif
                        </div>

                        @if($showCounter)
                            <div x-data="{
                                    target: {{ (int) $item->orders_count }},
                                    current: 0,
                                    started: false,
                                    init() {
                                        if (this.target <= 0) { this.current = 0; return; }
                                        const obs = new IntersectionObserver((entries) => {
                                            if (entries[0].isIntersecting && !this.started) {
                                                this.started = true;
                                                const duration = 900;
                                                const start = performance.now();
                                                const tick = (now) => {
                                                    const p = Math.min(1, (now - start) / duration);
                                                    this.current = Math.round((1 - Math.pow(1 - p, 3)) * this.target);
                                                    if (p < 1) requestAnimationFrame(tick);
                                                };
                                                requestAnimationFrame(tick);
                                                obs.disconnect();
                                            }
                                        }, { threshold: 0.2 });
                                        obs.observe(this.$el);
                                    }
                                }"
                                class="absolute top-3 end-3 px-2.5 py-1 rounded-full bg-white/95 border border-sanad-gold/50 text-[10px] font-extrabold text-sanad-primary shadow-sm flex items-center gap-1">
                                <span class="ltr-num text-sanad-gold font-black" x-text="current.toLocaleString()">{{ number_format($item->orders_count) }}</span>
                                <span>{{ $isAr ? 'إهداء' : 'gifts' }}</span>
                            </div>
                        @endif

                        <!-- Warm Gift Tag at Image Bottom -->
                        <div class="absolute bottom-2.5 start-3">
                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-lg bg-white/90 backdrop-blur-sm text-[10px] font-extrabold text-sanad-primary">
                                🎀 {{ $isAr ? 'تغليف هدية + بطاقة' : 'Gift Wrap + Card' }}
                            </span>
                        </div>
                    </div>

                    <div class="p-5 flex-1 flex flex-col">
                        <div class="text-[11px] font-extrabold text-sanad-gold mb-1">
                            {{ $item->category?->localized('name') }}
                        </div>
                        <h3 class="text-base font-extrabold text-sanad-primary leading-snug">
                            <button type="button" wire:click="showDetails({{ $item->id }})"
                                    class="text-start hover:text-sanad-goldDark hover:underline transition cursor-pointer">
                                {{ $item->localized('name') }}
                            </button>
                        </h3>
                        <p class="text-xs text-slate-600 mt-1.5 leading-relaxed line-clamp-2">
                            {{ $item->localized('short_desc') }}
                        </p>

                        <div class="mt-auto pt-4 border-t border-sanad-border/60 mt-4">
                            <div class="flex items-center justify-between gap-2">
                                <div>
                                    <div class="text-lg font-black text-sanad-slate ltr-num">
                                        {{ $currencyService->format($priceUsd, 'ILS') }}
                                    </div>
                                    <div class="text-[10px] font-semibold text-slate-400">{{ $isAr ? 'شامل التغليف الكريم' : 'Dignified wrap incl.' }}</div>
                                </div>

                                @php $inBagQty = (int) ($bagQuantities[$item->id] ?? 0); @endphp
                                <button type="button"
                                        wire:click="addToGiftBag({{ $item->id }})"
                                        class="btn-shimmer px-3.5 py-2 rounded-xl text-xs font-extrabold transition shadow-sm inline-flex items-center gap-1 {{ $inBagQty > 0 ? 'bg-sanad-primary text-white hover:bg-sanad-primaryDark' : 'bg-sanad-gold text-white hover:bg-sanad-goldDark' }}">
                                    <span>🎁</span>
                                    <span>{{ $isAr ? 'أضف للهدية' : 'Add to Gift' }}</span>
                                    @if($inBagQty > 0)
                                        <span class="px-1.5 py-0.5 rounded-full bg-white/25 text-white text-[10px] font-black ltr-num">{{ $inBagQty }}</span>
                                    @endif
                                </button>
                            </div>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        <!-- Warm Spotlight Banner: "I Don't Know a Specific Family" (Discreet Charity) -->
        <div class="mt-10 rounded-3xl bg-gradient-to-r from-[#FFF4EC] via-white to-[#E6F4F1] border-2 border-sanad-gold/45 p-7 sm:p-9 flex flex-col lg:flex-row items-center justify-between gap-6 shadow-md reveal-up">
            <div class="flex items-start gap-4 max-w-2xl">
                <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-sanad-gold to-sanad-goldDark text-white flex items-center justify-center text-2xl shadow-lg shrink-0">
                    🎁
                </div>
                <div class="space-y-1.5">
                    <div class="inline-flex items-center gap-1.5 px-3 py-0.5 rounded-full bg-sanad-gold/15 text-sanad-goldDark text-[11px] font-extrabold">
                        {{ $isAr ? 'الصدقة الخفية — الأكثر اختياراً' : 'Discreet Giving — Most Popular' }}
                    </div>
                    <h3 class="text-xl sm:text-2xl font-black text-sanad-primary">
                        {{ $isAr ? 'لا تعرف عائلة معينة في غزة؟ دعنا نوصل هديتك لمن يستحقها' : 'Don’t Know a Specific Family? Let Us Match Your Gift' }}
                    </h3>
                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed font-medium">
                        {{ __('wasanad.blind_pool_desc') }}
                    </p>
                </div>
            </div>
            <a href="{{ route('gifts.index', ['type' => 'basket', 'mode' => 'blind_pool']) }}"
               class="shrink-0 btn-shimmer btn-glow-pulse px-7 py-4 rounded-2xl bg-sanad-gold text-white font-black text-sm hover:bg-sanad-goldDark hover:-translate-y-0.5 transition">
                🎁 {{ $isAr ? 'تبرّع بهدية لأسرة موثقة' : 'Gift a Verified Family' }}
            </a>
        </div>
    </section>

    <!-- 3 Governance & Dignity Pillars -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="reveal-up sanad-card bg-white rounded-3xl p-6 border border-sanad-gold/45 relative overflow-hidden group">
                <div class="absolute top-0 inset-x-0 h-1 bg-gradient-to-r from-sanad-gold to-sanad-primary"></div>
                <div class="w-12 h-12 rounded-2xl bg-sanad-goldLight text-sanad-goldDark flex items-center justify-center font-black text-xl mb-4 group-hover:scale-110 transition duration-300">🎁</div>
                <h3 class="font-extrabold text-sanad-primary text-lg">{{ $isAr ? 'تجربة إهداء حقيقية لا استجداء' : 'True Gifting, Never Begging' }}</h3>
                <p class="text-sm text-slate-600 mt-2 leading-relaxed">{{ $isAr ? 'نقدّم السلال والطرود بتغليف هدايا أنيق وبطاقة دعاء دافئة تعزز الفرح والكرامة داخل كل بيت.' : 'Every parcel is presented in clean gift packaging with a warm prayer card that honors family dignity.' }}</p>
            </div>

            <div class="reveal-up sanad-card bg-white rounded-3xl p-6 border border-sanad-primary/30 relative overflow-hidden group" style="transition-delay: 80ms;">
                <div class="absolute top-0 inset-x-0 h-1 bg-gradient-to-r from-sanad-primary to-sanad-gold"></div>
                <div class="w-12 h-12 rounded-2xl bg-sanad-primaryLight text-sanad-primary flex items-center justify-center font-black text-xl mb-4 group-hover:scale-110 transition duration-300">✓</div>
                <h3 class="font-extrabold text-sanad-primary text-lg">{{ __('wasanad.privacy_first_title') }}</h3>
                <p class="text-sm text-slate-600 mt-2 leading-relaxed">{{ __('wasanad.privacy_first_desc') }}</p>
            </div>

            <div class="reveal-up sanad-card bg-white rounded-3xl p-6 border border-sanad-primary/25 relative overflow-hidden group" style="transition-delay: 160ms;">
                <div class="absolute top-0 inset-x-0 h-1 bg-gradient-to-r from-sanad-primary to-sanad-emerald"></div>
                <div class="w-12 h-12 rounded-2xl bg-sanad-emeraldLight text-sanad-emerald flex items-center justify-center font-black text-xl mb-4 group-hover:scale-110 transition duration-300">◈</div>
                <h3 class="font-extrabold text-sanad-primary text-lg">{{ __('wasanad.snapshot_title') }}</h3>
                <p class="text-sm text-slate-600 mt-2 leading-relaxed">{{ __('wasanad.snapshot_desc') }}</p>
            </div>
        </div>
    </section>

    <!-- How Hadeyati Works + Interactive 5-Governorates Route Map -->
    <section id="how-it-works" class="mt-14 bg-gradient-to-b from-[#07342F] via-[#0B4A42] to-[#07342F] text-white py-20 relative overflow-hidden">
        <!-- Subtle Ambient Glows -->
        <div aria-hidden="true" class="pointer-events-none absolute -top-24 start-1/4 w-96 h-96 rounded-full bg-sanad-gold/10 blur-3xl"></div>
        <div aria-hidden="true" class="pointer-events-none absolute bottom-0 end-1/4 w-96 h-96 rounded-full bg-sanad-emerald/15 blur-3xl"></div>

        <!-- Subtle Large White Hadeyati Logo Watermark -->
        <img src="{{ asset('images/logo-hadeyati-white.png') }}?v=1"
             alt=""
             aria-hidden="true"
             class="pointer-events-none select-none absolute -top-24 -end-24 w-[520px] h-[520px] object-contain mix-blend-screen opacity-[0.045] animate-float-slow">

        <div class="relative max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-20">
            <!-- Part 1: 3 Animated SVG Icon Step Cards -->
            <div>
                <div class="text-center max-w-2xl mx-auto mb-12 reveal-up">
                    <div class="inline-flex items-center gap-2 text-xs font-extrabold text-[#EA7226] tracking-wide">
                        <span class="w-0.5 h-4 bg-[#EA7226] rounded-full"></span>
                        <span>{{ $isAr ? 'بخطوات واضحة' : 'Clear & Dignified' }}</span>
                    </div>
                    <h2 class="text-3xl sm:text-4xl font-black text-white mt-3">
                        {{ $isAr ? 'كيف يصل إهداؤك بكرامة؟' : 'How Your Gift Arrives in Dignity' }}
                    </h2>
                    <p class="text-xs sm:text-sm text-emerald-100/80 mt-2.5 font-medium">
                        {{ $isAr ? 'من لحظة الاختيار حتى تأكيد الاستلام — دون تصوير أو إحراج' : 'From selection to verified handover — with zero exposure' }}
                    </p>
                </div>

                <div class="relative grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                    {{-- Step 01: Animated Gift Package --}}
                    <div class="group reveal-up relative rounded-2xl border border-emerald-200/20 bg-[#0c4f47]/60 p-5 transition duration-300 hover:border-[#EA7226]/70 hover:bg-[#0e5a50]/70 flex flex-col justify-between">
                        <div>
                            <span class="absolute top-4 end-4 font-mono text-xs font-bold text-[#EA7226]" dir="ltr">01</span>
                            <div class="mb-4 inline-flex h-12 w-12 items-center justify-center rounded-xl bg-[#0F6A5F] text-white shadow-md">
                                <svg class="h-7 w-7 overflow-visible" viewBox="0 0 32 32" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <g class="anim-lid">
                                        <path d="M5 12h22v4H5z" stroke="#EA7226" />
                                        <path d="M16 12c-1.5-3-5-4-6-2s1.5 2 6 2zm0 0c1.5-3 5-4 6-2s-1.5 2-6 2z" stroke="#EA7226" />
                                    </g>
                                    <path d="M7 16v11h18V16" />
                                    <path d="M16 12v15" stroke="#EA7226" />
                                </svg>
                            </div>
                            <h3 class="text-base font-extrabold text-white">
                                {{ $isAr ? 'اختر السلة أو الصنف' : 'Choose Basket or Item' }}
                            </h3>
                            <p class="mt-2 text-xs leading-relaxed text-emerald-100/80 font-medium">
                                {{ $isAr
                                    ? 'اختر من السلال الجاهزة أو الأصناف الأساسية المتوفرة للأفراد والمؤسسات.'
                                    : 'Pick from ready baskets or essential items for individuals & orgs.' }}
                            </p>
                        </div>
                    </div>

                    {{-- Step 02: Gift Card & Privacy Seal --}}
                    <div class="group reveal-up relative rounded-2xl border border-emerald-200/20 bg-[#0c4f47]/60 p-5 transition duration-300 hover:border-[#EA7226]/70 hover:bg-[#0e5a50]/70 flex flex-col justify-between" style="transition-delay: 80ms;">
                        <div>
                            <span class="absolute top-4 end-4 font-mono text-xs font-bold text-[#EA7226]" dir="ltr">02</span>
                            <div class="mb-4 inline-flex h-12 w-12 items-center justify-center rounded-xl bg-[#0F6A5F] text-white shadow-md">
                                <svg class="h-7 w-7 transition-transform duration-300 group-hover:-translate-y-0.5" viewBox="0 0 32 32" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <rect x="4" y="8" width="24" height="16" rx="3" />
                                    <path d="M5 10l11 8 11-8" />
                                    <circle cx="24" cy="22" r="5" fill="#0F6A5F" stroke="#EA7226" />
                                    <path d="M22.2 22l1.3 1.3 2.5-2.6" stroke="#EA7226" />
                                </svg>
                            </div>
                            <h3 class="text-base font-extrabold text-white">
                                {{ $isAr ? 'خصّص الإهداء وأتمّ الدفع' : 'Personalize & Pay' }}
                            </h3>
                            <p class="mt-2 text-xs leading-relaxed text-emerald-100/80 font-medium">
                                {{ $isAr
                                    ? 'حدّد المستفيد أو اختر «لا أعرف عائلة»، أضف بطاقة إهداء، وادفع بأمان.'
                                    : 'Set recipient or verified family pool, add a card, and pay securely.' }}
                            </p>
                        </div>
                    </div>

                    {{-- Step 03: Live Order Tracking (No Login Required) --}}
                    <div class="group reveal-up relative rounded-2xl border border-emerald-200/20 bg-[#0c4f47]/60 p-5 transition duration-300 hover:border-[#EA7226]/70 hover:bg-[#0e5a50]/70 flex flex-col justify-between" style="transition-delay: 160ms;">
                        <div>
                            <span class="absolute top-4 end-4 font-mono text-xs font-bold text-[#EA7226]" dir="ltr">03</span>
                            <div class="mb-4 inline-flex h-12 w-12 items-center justify-center rounded-xl bg-[#0F6A5F] text-white shadow-md">
                                <svg class="h-7 w-7 transition-transform duration-300 group-hover:scale-110" viewBox="0 0 32 32" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="14.5" cy="14.5" r="7.5" />
                                    <path d="M20 20l6 6" stroke="#EA7226" stroke-width="2.2" />
                                    <path d="M11.5 14.5l2 2 4-4" stroke="#EA7226" />
                                </svg>
                            </div>
                            <h3 class="text-base font-extrabold text-white">
                                {{ $isAr ? 'تتبع حالة الطلب' : 'Track Your Order' }}
                            </h3>
                            <p class="mt-2 text-xs leading-relaxed text-emerald-100/80 font-medium">
                                {{ $isAr
                                    ? 'تابع مراحل التجهيز والتسليم لحظياً برقم الطلب وبدون تسجيل دخول.'
                                    : 'Follow preparation & handover live by order # with no sign-in.' }}
                            </p>
                        </div>
                        <a href="{{ route('orders.track') }}"
                           class="mt-3 inline-flex items-center gap-1.5 text-xs font-extrabold text-[#FFB37B] hover:text-white transition">
                            <span>{{ $isAr ? 'تتبع طلبك الآن' : 'Track now' }}</span>
                            <span>{{ $isAr ? '←' : '→' }}</span>
                        </a>
                    </div>

                    {{-- Step 04: Dignified Delivery & Bringing Joy to a Family --}}
                    <div class="group reveal-up relative rounded-2xl border border-emerald-200/20 bg-[#0c4f47]/60 p-5 transition duration-300 hover:border-[#EA7226]/70 hover:bg-[#0e5a50]/70 flex flex-col justify-between" style="transition-delay: 240ms;">
                        <div>
                            <span class="absolute top-4 end-4 font-mono text-xs font-bold text-[#EA7226]" dir="ltr">04</span>
                            <div class="relative mb-4 inline-flex h-12 w-12 items-center justify-center rounded-xl bg-[#0F6A5F] text-white shadow-md">
                                <span class="anim-otp-ring pointer-events-none absolute inset-1 rounded-xl border border-[#EA7226]"></span>
                                <svg class="relative h-7 w-7" viewBox="0 0 32 32" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M5 15L16 6l11 9" />
                                    <path d="M8 13.5V26h16V13.5" />
                                    <path d="M16 22.2c-2.6-1.8-4.2-3.2-4.2-4.8a2.3 2.3 0 0 1 4.2-1.2 2.3 2.3 0 0 1 4.2 1.2c0 1.6-1.6 3-4.2 4.8z" stroke="#EA7226" fill="#EA7226" fill-opacity="0.2" />
                                </svg>
                            </div>
                            <h3 class="text-base font-extrabold text-white">
                                {{ $isAr ? 'توصيل كريم وإسعاد أسرة' : 'Dignified Delivery' }}
                            </h3>
                            <p class="mt-2 text-xs leading-relaxed text-emerald-100/80 font-medium">
                                {{ $isAr
                                    ? 'تسليم كريم دون تصوير أو إحراج مع توثيق رمز الاستلام عبر الـ SMS.'
                                    : 'Dignified handover with zero exposure and SMS Code verification.' }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Part 2: Cross-Border Dignity & Joy Bridge (From the World to Gaza's 5 Governorates) -->
            @php
                $regions = [
                    [
                        'id' => 'gulf',
                        'code' => 'MENA',
                        'label' => $isAr ? 'إهداء للأهل والأقارب' : 'Gift Family & Loved Ones',
                        'gift' => $isAr ? 'أرسل سلة غذائية أو أصنافاً أساسية مباشرةً لبيت عائلتك وأحبابك في غزة.' : 'Send a food basket or essential staples directly to your family and loved ones in Gaza.',
                        'families' => $isAr ? 'توصيل مباشر' : 'Direct Delivery',
                        'x' => 45,
                        'y' => 78,
                    ],
                    [
                        'id' => 'europe',
                        'code' => 'EU',
                        'label' => $isAr ? 'إهداء خفي لأسرة موثقة' : 'Discreet Gift to a Verified Family',
                        'gift' => $isAr ? 'لا تعرف عائلة معينة؟ نُوصل هديتك لأسرة مستحقة بسرّية تامة وحفظ للكرامة.' : 'Don’t know a specific family? We deliver your gift to a verified family in complete privacy.',
                        'families' => $isAr ? 'خصوصية تامة' : 'Full Privacy',
                        'x' => 52,
                        'y' => 210,
                    ],
                    [
                        'id' => 'americas',
                        'code' => 'US',
                        'label' => $isAr ? 'حملات المؤسسات والمبادرات' : 'Organization & Initiative Campaigns',
                        'gift' => $isAr ? 'إدارة كشوف المستفيدين والتوزيع عبر متاجرنا المعتمدة وتقارير إغلاق دقيقة.' : 'Manage beneficiary lists, local partner store distribution, and auditable closure reports.',
                        'families' => $isAr ? 'توثيق معتمد' : 'Verified Proof',
                        'x' => 48,
                        'y' => 332,
                    ],
                ];

                $gazaClusters = [
                    ['id' => 'north',  'name' => $isAr ? 'الشمال' : 'North',      'cx' => 355, 'cy' => 92,  'region' => 'gulf'],
                    ['id' => 'gaza',   'name' => $isAr ? 'غزة' : 'Gaza',          'cx' => 338, 'cy' => 156, 'region' => 'europe'],
                    ['id' => 'middle', 'name' => $isAr ? 'الوسطى' : 'Middle',     'cx' => 318, 'cy' => 222, 'region' => 'europe'],
                    ['id' => 'khan',   'name' => $isAr ? 'خانيونس' : 'Khan Yunis','cx' => 296, 'cy' => 288, 'region' => 'americas'],
                    ['id' => 'rafah',  'name' => $isAr ? 'رفح' : 'Rafah',         'cx' => 274, 'cy' => 348, 'region' => 'gulf'],
                ];

                $impactPillars = [
                    [
                        'tag' => $isAr ? 'أثر عائلي' : 'Family Impact',
                        'title' => $isAr ? 'سلال تطعم بيوتاً' : 'Baskets That Nourish Homes',
                        'desc' => $isAr ? 'إهداء واحد قد يغطي احتياج أسرة لأسابيع دون إحراج.' : 'A single gift can support a family for weeks with dignity.',
                    ],
                    [
                        'tag' => $isAr ? 'مشاركة جماعية' : 'Shared Giving',
                        'title' => $isAr ? 'تهدي باسم أحبابك' : 'Gift Together with Loved Ones',
                        'desc' => $isAr ? 'أسر في الخارج تتشارك في «لا أعرف عائلة معينة» لتوسيع الأثر.' : 'Families abroad unite through our Blind Pool to multiply impact.',
                    ],
                    [
                        'tag' => $isAr ? 'ستر وأمان' : 'Discreet & Safe',
                        'title' => $isAr ? 'وصول دون انكشاف' : 'Arrival Without Exposure',
                        'desc' => $isAr ? 'توثيق يحفظ خصوصية الأسرة وصمت العطاء دون تصوير وجوه.' : 'Verified handover preserving complete family privacy and zero photos.',
                    ],
                ];
            @endphp

            <div x-data="{ activeRegion: 'europe', hoveredNode: null }" class="pt-4 reveal-up">
                <div class="grid items-stretch gap-8 lg:grid-cols-12">
                    {{-- Headlines & Interactive Regions --}}
                    <div class="space-y-5 lg:col-span-6">
                        <div>
                            <div class="inline-flex items-center gap-2 text-xs font-extrabold text-[#EA7226]">
                                <span class="w-0.5 h-4 bg-[#EA7226] rounded-full"></span>
                                <span>{{ $isAr ? 'من العالم إلى بيوت الكرامة' : 'From the World to Homes of Dignity' }}</span>
                            </div>
                            <h3 class="mt-2 text-2xl font-black leading-snug text-white sm:text-3xl">
                                @if($isAr)
                                    إهداؤك يعبر الحدود ليصنع <span class="text-[#EA7226]">سعادة وطمأنينة</span> لعدة أسر
                                @else
                                    Your Gift Crosses Borders to <span class="text-[#EA7226]">Uplift Families</span>
                                @endif
                            </h3>
                            <p class="mt-2.5 text-sm leading-relaxed text-emerald-100/80 font-medium">
                                {{ $isAr
                                    ? 'هديتي ليس مجرد توصيل؛ بل جسر إنساني يربط قلوب المانحين في الخارج بأسرٍ في محافظات غزة الخمس بسرّية تامة وحفظ كامل للكرامة.'
                                    : 'Hadeyati is more than delivery — it is a dignified solidarity bridge connecting donors worldwide with families across all 5 Gaza governorates in complete privacy.' }}
                            </p>
                        </div>

                        <div class="space-y-3">
                            @foreach ($regions as $r)
                                <button type="button"
                                        @mouseenter="activeRegion = '{{ $r['id'] }}'"
                                        @click="activeRegion = '{{ $r['id'] }}'"
                                        :class="activeRegion === '{{ $r['id'] }}' ? 'border-[#EA7226] bg-[#0e5c52] shadow-md' : 'border-emerald-200/15 bg-[#0c4f47]/60'"
                                        class="flex w-full items-center justify-between gap-3 rounded-xl border px-4 py-3.5 text-start transition duration-200">
                                    <div>
                                        <div class="text-sm font-extrabold text-white">{{ $r['label'] }}</div>
                                        <div class="text-xs text-emerald-100/75 mt-0.5">{{ $r['gift'] }}</div>
                                    </div>
                                    <span class="rounded-full bg-emerald-950/70 px-3 py-1 text-xs font-extrabold text-[#EA7226]">
                                        {{ $r['families'] }}
                                    </span>
                                </button>
                            @endforeach
                        </div>
                    </div>

                    {{-- Full-Width Accurate World Map with Animated Cross-Border Gifting Arcs to Palestine / Gaza --}}
                    <div class="rounded-2xl border border-emerald-200/20 bg-[#0b4a42]/80 p-4 sm:p-5 lg:col-span-6 shadow-xl flex flex-col justify-between h-full">
                        <div class="mb-3 flex items-center justify-between text-xs text-emerald-100/80 font-bold">
                            <span>{{ $isAr ? 'جسر الإهداء من دول العالم ← فلسطين (غزة)' : 'Global Gifting Bridge → Palestine (Gaza)' }}</span>
                            <span class="text-[#EA7226] font-extrabold">{{ $isAr ? 'خصوصية محمية' : 'Privacy Protected' }}</span>
                        </div>

                        <div class="flex-1 flex items-center rounded-xl bg-[#07342F] border border-emerald-200/15 overflow-hidden">
                        <svg viewBox="0 0 1000 500" preserveAspectRatio="xMidYMid meet" class="w-full h-full select-none" role="img" aria-label="{{ $isAr ? 'خريطة العالم تظهر أسهم الإهداء من دول مختلفة نحو فلسطين وقطاع غزة' : 'World map showing gifting arcs from around the world to Palestine and Gaza' }}">
                            <defs>
                                <marker id="wasanadArrow" viewBox="0 0 10 10" refX="7" refY="5" markerWidth="6" markerHeight="6" orient="auto-start-reverse">
                                    <path d="M 0 1.5 L 8 5 L 0 8.5 z" fill="#EA7226" />
                                </marker>
                                <radialGradient id="gazaGlow" cx="50%" cy="50%" r="50%">
                                    <stop offset="0%" stop-color="#EA7226" stop-opacity="0.55"/>
                                    <stop offset="100%" stop-color="#EA7226" stop-opacity="0"/>
                                </radialGradient>
                            </defs>

                            {{-- Subtle Ocean Graticule Grid --}}
                            <g stroke="#5eead4" stroke-opacity="0.07" stroke-width="1" stroke-dasharray="4 6">
                                <line x1="0" y1="125" x2="1000" y2="125"/>
                                <line x1="0" y1="250" x2="1000" y2="250"/>
                                <line x1="0" y1="375" x2="1000" y2="375"/>
                                <line x1="250" y1="0" x2="250" y2="500"/>
                                <line x1="500" y1="0" x2="500" y2="500"/>
                                <line x1="750" y1="0" x2="750" y2="500"/>
                            </g>

                            {{-- Geographically Accurate World Map Continents --}}
                            <g fill="#147D70" fill-opacity="0.48" stroke="#5eead4" stroke-opacity="0.35" stroke-width="1.2" stroke-linejoin="round">
                                {{-- North America --}}
                                <path d="M72 86 L128 62 L195 54 L268 60 L306 88 L294 116 L262 128 L272 152 L248 182 L222 192 L205 216 L216 232 L198 242 L176 226 L160 198 L138 184 L118 158 L98 138 L76 112 Z"/>
                                {{-- Greenland --}}
                                <path d="M332 34 L394 28 L424 52 L404 92 L366 98 L342 74 Z"/>
                                {{-- South America --}}
                                <path d="M236 254 L274 252 L318 278 L346 312 L334 358 L306 404 L286 446 L268 452 L258 416 L252 362 L234 316 L224 278 Z"/>
                                {{-- Europe --}}
                                <path d="M454 148 L462 122 L488 108 L498 82 L528 64 L568 68 L592 92 L584 124 L562 142 L538 152 L516 144 L498 158 L472 156 Z"/>
                                {{-- UK & Ireland --}}
                                <path d="M452 104 L466 96 L472 114 L456 122 Z"/>
                                {{-- Africa --}}
                                <path d="M454 182 L508 172 L556 184 L582 198 L602 238 L628 264 L612 314 L588 358 L566 404 L538 412 L518 372 L506 324 L484 282 L454 268 L434 236 L438 202 Z"/>
                                {{-- Madagascar --}}
                                <path d="M622 338 L634 334 L636 368 L620 374 Z"/>
                                {{-- Middle East & Arabian Peninsula --}}
                                <path d="M582 192 L614 188 L652 214 L668 242 L642 266 L612 262 L592 224 Z"/>
                                {{-- Asia (Russia, Central, South & East Asia) --}}
                                <path d="M584 124 L616 74 L696 58 L792 64 L886 82 L916 112 L884 146 L856 178 L832 218 L792 238 L762 254 L738 228 L718 262 L696 248 L678 214 L652 214 L614 188 L588 168 Z"/>
                                {{-- Japan --}}
                                <path d="M874 156 L888 144 L896 168 L880 184 Z"/>
                                {{-- Indonesia / Maritime SE Asia --}}
                                <path d="M768 278 L804 284 L832 292 L826 304 L782 296 Z"/>
                                {{-- Australia --}}
                                <path d="M786 334 L848 322 L898 346 L908 392 L878 424 L828 416 L788 392 L776 362 Z"/>
                                {{-- New Zealand --}}
                                <path d="M936 418 L952 406 L958 428 L940 438 Z"/>
                            </g>

                            {{-- Palestine / Gaza Glowing Beacon on Eastern Mediterranean --}}
                            <g class="cursor-pointer"
                               @mouseenter="hoveredNode = 'palestine'"
                               @mouseleave="hoveredNode = null">
                                <circle cx="585" cy="196" r="34" fill="url(#gazaGlow)"/>
                                <circle cx="585" cy="196" r="14" fill="none" stroke="#EA7226" stroke-width="2" class="wasanad-node-ripple"/>
                                <circle cx="585" cy="196"
                                        :r="hoveredNode === 'palestine' ? 12 : 7"
                                        fill="#EA7226" stroke="#FFFFFF" stroke-width="2.2"
                                        style="transition: r 200ms ease;"/>
                                <rect x="448" y="176" width="118" height="24" rx="12" fill="#093832" stroke="#EA7226" stroke-width="1.6"/>
                                <text x="507" y="192" text-anchor="middle" fill="#FFFFFF" font-size="12.5" font-weight="800">
                                    {{ $isAr ? 'فلسطين • غزة' : 'Palestine • Gaza' }}
                                </text>
                            </g>

                            {{-- Animated Gifting Arcs & Full-Name Interactive Nodes (7 Countries) --}}
                            @php
                                $mapNodes = [
                                    [
                                        'id' => 'belgium',
                                        'region' => 'europe',
                                        'name' => $isAr ? 'بلجيكا' : 'Belgium',
                                        'cx' => 486,
                                        'cy' => 118,
                                        'arc' => 'M 492 122 Q 536 146 579 190',
                                        'labelX' => 424,
                                        'labelY' => 116,
                                        'pillW' => 84,
                                        'hoverPillW' => 132,
                                    ],
                                    [
                                        'id' => 'germany',
                                        'region' => 'europe',
                                        'name' => $isAr ? 'ألمانيا' : 'Germany',
                                        'cx' => 528,
                                        'cy' => 112,
                                        'arc' => 'M 533 117 Q 564 142 582 189',
                                        'labelX' => 532,
                                        'labelY' => 82,
                                        'pillW' => 84,
                                        'hoverPillW' => 132,
                                    ],
                                    [
                                        'id' => 'turkey',
                                        'region' => 'gulf',
                                        'name' => $isAr ? 'تركيا' : 'Turkey',
                                        'cx' => 598,
                                        'cy' => 156,
                                        'arc' => 'M 596 163 Q 594 176 588 189',
                                        'labelX' => 654,
                                        'labelY' => 146,
                                        'pillW' => 78,
                                        'hoverPillW' => 126,
                                    ],
                                    [
                                        'id' => 'egypt',
                                        'region' => 'gulf',
                                        'name' => $isAr ? 'مصر' : 'Egypt',
                                        'cx' => 558,
                                        'cy' => 222,
                                        'arc' => 'M 564 216 Q 572 206 580 201',
                                        'labelX' => 502,
                                        'labelY' => 244,
                                        'pillW' => 74,
                                        'hoverPillW' => 120,
                                    ],
                                    [
                                        'id' => 'saudi',
                                        'region' => 'gulf',
                                        'name' => $isAr ? 'السعودية' : 'Saudi Arabia',
                                        'cx' => 634,
                                        'cy' => 236,
                                        'arc' => 'M 628 231 Q 612 212 592 200',
                                        'labelX' => 692,
                                        'labelY' => 256,
                                        'pillW' => 98,
                                        'hoverPillW' => 156,
                                    ],
                                    [
                                        'id' => 'malaysia',
                                        'region' => 'americas',
                                        'name' => $isAr ? 'ماليزيا' : 'Malaysia',
                                        'cx' => 788,
                                        'cy' => 266,
                                        'arc' => 'M 781 262 Q 695 206 593 196',
                                        'labelX' => 848,
                                        'labelY' => 246,
                                        'pillW' => 88,
                                        'hoverPillW' => 140,
                                    ],
                                    [
                                        'id' => 'indonesia',
                                        'region' => 'americas',
                                        'name' => $isAr ? 'أندونيسيا' : 'Indonesia',
                                        'cx' => 816,
                                        'cy' => 298,
                                        'arc' => 'M 809 294 Q 710 242 593 201',
                                        'labelX' => 826,
                                        'labelY' => 332,
                                        'pillW' => 98,
                                        'hoverPillW' => 154,
                                    ],
                                ];
                            @endphp

                            {{-- Arcs Layer --}}
                            @foreach($mapNodes as $node)
                                <path d="{{ $node['arc'] }}"
                                      fill="none"
                                      stroke="#EA7226"
                                      :stroke-width="hoveredNode === '{{ $node['id'] }}' ? 3.8 : 2.3"
                                      marker-end="url(#wasanadArrow)"
                                      class="wasanad-arc-dash"
                                      :opacity="(hoveredNode === '{{ $node['id'] }}' || activeRegion === '{{ $node['region'] }}') ? '1' : '0.48'"
                                      style="transition: opacity 200ms ease, stroke-width 200ms ease;"/>
                            @endforeach

                            {{-- Interactive Country Nodes Layer --}}
                            @foreach($mapNodes as $node)
                                <g class="cursor-pointer"
                                   @mouseenter="hoveredNode = '{{ $node['id'] }}'; activeRegion = '{{ $node['region'] }}'"
                                   @mouseleave="hoveredNode = null"
                                   @click="activeRegion = '{{ $node['region'] }}'">
                                    {{-- Hover Halo --}}
                                    <circle cx="{{ $node['cx'] }}" cy="{{ $node['cy'] }}"
                                            :r="hoveredNode === '{{ $node['id'] }}' ? 22 : 0"
                                            fill="#EA7226" fill-opacity="0.28"
                                            style="transition: r 220ms ease;"/>
                                    {{-- Main Interactive Dot (Enlarges on Hover) --}}
                                    <circle cx="{{ $node['cx'] }}" cy="{{ $node['cy'] }}"
                                            :r="hoveredNode === '{{ $node['id'] }}' ? 14 : 7.5"
                                            fill="#EA7226"
                                            stroke="#FFFFFF"
                                            :stroke-width="hoveredNode === '{{ $node['id'] }}' ? 3 : 2"
                                            style="transition: r 200ms ease, stroke-width 200ms ease;"/>
                                    {{-- Default Country Name Label (Hidden when Enlarged Hover Pill Shows) --}}
                                    <g x-show="hoveredNode !== '{{ $node['id'] }}'">
                                        <rect x="{{ $node['labelX'] - ($node['pillW'] / 2) }}"
                                              y="{{ $node['labelY'] - 13 }}"
                                              width="{{ $node['pillW'] }}"
                                              height="22"
                                              rx="11"
                                              fill="#093832"
                                              fill-opacity="0.92"
                                              stroke="#EA7226"
                                              stroke-opacity="0.6"
                                              stroke-width="1.2"/>
                                        <text x="{{ $node['labelX'] }}" y="{{ $node['labelY'] + 2 }}"
                                              text-anchor="middle"
                                              fill="#FFFFFF"
                                              font-size="13"
                                              font-weight="800">{{ $node['name'] }}</text>
                                    </g>
                                </g>
                            @endforeach

                            {{-- Enlarged Large-Font Hover Country Name Layer (Always on Top) --}}
                            @foreach($mapNodes as $node)
                                <g x-show="hoveredNode === '{{ $node['id'] }}'"
                                   style="display: none;"
                                   class="pointer-events-none">
                                    <rect x="{{ $node['labelX'] - ($node['hoverPillW'] / 2) }}"
                                          y="{{ $node['labelY'] - 21 }}"
                                          width="{{ $node['hoverPillW'] }}"
                                          height="40"
                                          rx="20"
                                          fill="#07342F"
                                          stroke="#EA7226"
                                          stroke-width="2.6"/>
                                    <text x="{{ $node['labelX'] }}" y="{{ $node['labelY'] + 6 }}"
                                          text-anchor="middle"
                                          fill="#FFFFFF"
                                          font-size="22"
                                          font-weight="900">{{ $node['name'] }}</text>
                                </g>
                            @endforeach

                            {{-- Enlarged Hover Label for Palestine • Gaza --}}
                            <g x-show="hoveredNode === 'palestine'"
                               style="display: none;"
                               class="pointer-events-none">
                                <rect x="412" y="166" width="190" height="40" rx="20" fill="#07342F" stroke="#EA7226" stroke-width="2.6"/>
                                <text x="507" y="193" text-anchor="middle" fill="#FFFFFF" font-size="22" font-weight="900">
                                    {{ $isAr ? 'فلسطين • غزة' : 'Palestine • Gaza' }}
                                </text>
                            </g>
                        </svg>
                        </div>

                        <div class="mt-3 flex flex-wrap items-center justify-center gap-2 text-[11px] font-bold text-emerald-100/80">
                            <span class="px-2.5 py-0.5 rounded-full bg-white/10">{{ $isAr ? 'الشمال' : 'North' }}</span>
                            <span class="px-2.5 py-0.5 rounded-full bg-white/10">{{ $isAr ? 'غزة' : 'Gaza' }}</span>
                            <span class="px-2.5 py-0.5 rounded-full bg-white/10">{{ $isAr ? 'الوسطى' : 'Middle' }}</span>
                            <span class="px-2.5 py-0.5 rounded-full bg-white/10">{{ $isAr ? 'خانيونس' : 'Khan Yunis' }}</span>
                            <span class="px-2.5 py-0.5 rounded-full bg-white/10">{{ $isAr ? 'رفح' : 'Rafah' }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Dedicated Section: Services for Organizations & Field Distributors -->
    <section id="partners-services" class="bg-sanad-surface py-16 border-t border-sanad-border">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-10 reveal-up">
                <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-sanad-primaryLight text-sanad-primary text-xs font-extrabold border border-sanad-primary/20">
                    {{ $isAr ? 'شركاء العطاء الميداني' : 'Solidarity Partners' }}
                </span>
                <h2 class="text-2xl sm:text-3xl font-black text-sanad-primary mt-3">
                    {{ $isAr ? 'خدمات المؤسسات والموزعين الميدانيين' : 'For Organizations & Field Distributors' }}
                </h2>
                <p class="text-xs sm:text-sm text-slate-600 mt-2 font-medium">
                    {{ $isAr ? 'أدوات متكاملة للجمعيات والمبادرين وفرق التوزيع الميداني في كافة محافظات قطاع غزة.' : 'Dedicated tools for charities, initiatives, and field distribution teams across Gaza.' }}
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 reveal-up">
                <!-- Organizations Box -->
                <div class="sanad-card rounded-3xl bg-white border border-sanad-gold/45 p-7 flex flex-col justify-between gap-5 shadow-sm relative overflow-hidden">
                    <div class="absolute top-0 inset-x-0 h-1 bg-gradient-to-r from-sanad-gold to-sanad-primary"></div>
                    <div class="space-y-3">
                        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-sanad-goldLight text-sanad-goldDark text-xs font-extrabold border border-sanad-gold/40">
                            {{ $isAr ? 'خدمات المؤسسات والمبادرين' : 'Organizations & Initiatives' }}
                        </div>
                        <h3 class="text-xl font-black text-sanad-primary">
                            {{ $isAr ? 'حملات الكميات وتقارير الإغلاق للمؤسسات' : 'Bulk Campaigns & Closure Reports' }}
                        </h3>
                        <p class="text-xs sm:text-sm text-slate-600 leading-relaxed font-medium">
                            {{ $isAr
                                ? 'اطلب كميات من السلال أو الأصناف المنفردة، استورد قوائم المستفيدين عبر معالج مطابقة Excel، تابع التسليم لحظياً، وصدّر تقارير إغلاق دقيقة.'
                                : 'Order bulk baskets or single items, upload Excel lists via our matching wizard, track handovers live, and export closure reports.' }}
                        </p>
                    </div>
                    <div class="flex flex-wrap items-center gap-4 pt-2">
                        <a href="{{ route('services.organizations') }}"
                           class="btn-shimmer px-5 py-2.5 rounded-xl bg-sanad-gold text-white text-xs font-extrabold hover:bg-sanad-goldDark transition shadow-sm">
                            {{ $isAr ? 'تعرّف على خدمات المؤسسات' : 'Explore Organization Services' }}
                        </a>
                    </div>
                </div>

                <!-- Distributors Box -->
                <div class="sanad-card rounded-3xl bg-white border border-sanad-primary/30 p-7 flex flex-col justify-between gap-5 shadow-sm relative overflow-hidden">
                    <div class="absolute top-0 inset-x-0 h-1 bg-gradient-to-r from-sanad-primary to-sanad-gold"></div>
                    <div class="space-y-3">
                        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-sanad-primaryLight text-sanad-primary text-xs font-extrabold border border-sanad-primary/25">
                            ✓ {{ $isAr ? 'خدمات الموزعين الميدانيين' : 'Field Distributor Services' }}
                        </div>
                        <h3 class="text-xl font-black text-sanad-primary">
                            {{ $isAr ? '  بوابة إدارة عمليات التوزيع وتوثيق الاستلام عبر رسائل الـ SMS ' : ' SMS Code Verification and Customised Portal' }}
                        </h3>
                        <p class="text-xs sm:text-sm text-slate-600 leading-relaxed font-medium">
                            {{ $isAr
                                ? 'لوحة تحكم خفيفة للمتاجر والموزعين مصممة للعمل مع ضعف الشبكة في محافظات قطاع غزة الخمس، تتيح توثيق التسليم عبر توثيق رمز استلام عبر الـ SMS (SMS Code) دون تصوير وجوه.'
                                : 'A lightweight portal built for partner stores across Gaza, enabling dignified handover verification via SMS Code without face photography.' }}
                        </p>
                    </div>
                    <div class="flex flex-wrap items-center gap-4 pt-2">
                        <a href="{{ route('services.distributors') }}"
                           class="btn-shimmer px-5 py-2.5 rounded-xl bg-sanad-primary text-white text-xs font-extrabold hover:bg-sanad-primaryDark transition shadow-sm">
                            {{ $isAr ? 'تعرّف على خدمات الموزعين' : 'Explore Distributor Services' }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Frequently Asked Questions (FAQ) & Closing CTA Section (With Soft Faded Artwork Background) -->
    <section id="faq" class="relative overflow-hidden bg-white border-t border-sanad-border py-16">
        <div aria-hidden="true" class="pointer-events-none select-none absolute inset-x-0 bottom-0 h-[44%] sm:h-[50%] overflow-hidden">
            <img src="{{ asset('images/footer-bg-hadeyati.jpg') }}?v=1"
                 alt=""
                 loading="lazy"
                 class="w-full h-full object-cover object-bottom opacity-[0.42]">
            <div class="absolute inset-0 bg-gradient-to-b from-white via-white/55 to-transparent"></div>
        </div>

        <div class="relative z-10 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12 reveal-up">
                <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-sanad-goldLight text-sanad-primary text-xs font-extrabold border border-sanad-gold/45">
                    ? {{ $isAr ? 'إجابات واضحة وشفافة' : 'Clear & Transparent Answers' }}
                </span>
                <h2 class="text-2xl sm:text-3xl lg:text-4xl font-black text-sanad-primary mt-4">
                    {{ $isAr ? 'الأسئلة الشائعة' : 'Frequently Asked Questions' }}
                </h2>
                <p class="text-sm sm:text-base text-slate-600 mt-2.5 font-medium">
                    {{ $isAr ? 'كل ما تحتاج معرفته حول الإهداء الكريم، الخصوصية، الدفع، والتوصيل في قطاع غزة.' : 'Everything you need to know about dignified gifting, privacy, payments, and delivery across Gaza.' }}
                </p>
            </div>

            @php
                $faqs = [
                    [
                        'q' => $isAr ? 'كيف تضمن منصة هديتي خصوصية وكرامة المستفيد؟' : 'How does Hadeyati protect recipient dignity and privacy?',
                        'a' => $isAr
                            ? 'تعتمد المنصة فلسفة «الإهداء لا الاستجداء» ومبدأ الخصوصية أولاً: لا يتم تصوير وجوه المستفيدين نهائياً، وجميع بياناتهم مشفّرة بالكامل، ويتم التسليم بكرامة وهدوء عبر متاجرنا وموزعينا المعتمدين في قطاع غزة.'
                            : 'We follow a strict Privacy-First dignity model: zero face photography, encrypted recipient PII, and discreet delivery through our accredited local partner stores and couriers.',
                    ],
                    [
                        'q' => $isAr ? 'ماذا لو كنت لا أعرف عائلة معينة في قطاع غزة؟' : 'What if I don’t know a specific family in Gaza?',
                        'a' => $isAr
                            ? 'يمكنك اختيار ميزة «لا أعرف عائلة معينة» واختيار السلة المناسبة. تتولى إدارة المنصة إسناد هديتك إلى أسرة أو أكثر من سجل الأسر المرشحة الموثقة مرتبةً من الأقل استفادة إلى الأكثر لضمان عدالة التوزيع والخصوصية التامة.'
                            : 'Choose “I Don’t Know a Specific Family” and pick your basket. Platform administration assigns your gift to verified nominated families sorted from least to most benefited for complete fairness and privacy.',
                    ],
                    [
                        'q' => $isAr ? 'ما هي طرق الدفع والعملات المتاحة على المنصة؟' : 'What payment methods and currencies are supported?',
                        'a' => $isAr
                            ? 'ندعم الدفع الآمن عبر البطاقة البنكية الدولية (Stripe — Visa / Mastercard) وكذلك عبر محفظة جوال بي (Jawwal Pay)، بعملة الشيكل المعتمدة على المنصة مع تثبيت السعر لحظة الدفع وإصدار وصل فاتورة قابل للتحميل.'
                            : 'We support international bank cards via Stripe and Palestinian Jawwal Pay e-wallets with ILS pricing, locked snapshots, and downloadable invoice receipts.',
                    ],
                    [
                        'q' => $isAr ? 'هل يمكنني إخفاء اسمي عند إرسال الهدية؟' : 'Can I hide my name when sending a gift?',
                        'a' => $isAr
                            ? 'نعم بكل تأكيد. في الخطوة الثالثة (طريقة التغليف وبطاقة الإهداء) يمكنك تفعيل خيار «إخفاء اسم المرسل عن المستفيد (صدقة خفية)»، وستصل الهدية مرفقة ببطاقة تحمل عبارة «هدية كريمة من هديتي» دون إظهار اسمك.'
                            : 'Yes. In Step 3 (Packaging & Gift Card), simply check “Hide my name from the recipient” so the gift arrives discreetly from Hadeyati.',
                    ],
                    [
                        'q' => $isAr ? 'كيف تستفيد المؤسسات والمبادرون من منصة هديتي؟' : 'How can organizations & initiatives run bulk campaigns?',
                        'a' => $isAr
                            ? 'توفر لوحة المؤسسة / المبادر إنشاء الحملات بالاختيار المباشر (Checkbox) والفلاتر، مع معالج استيراد ومطابقة ملفات Excel، متابعة التسليم لحظياً، وتقارير إغلاق دقيقة وشاملة.'
                            : 'Organizations get a dedicated dashboard with checkbox campaign building, an Excel matching wizard, live delivery tracking, and comprehensive closure reports.',
                    ],
                ];
                $faqSchema = [
                    '@context' => 'https://schema.org',
                    '@type' => 'FAQPage',
                    'mainEntity' => array_map(fn ($item) => [
                        '@type' => 'Question',
                        'name' => $item['q'],
                        'acceptedAnswer' => [
                            '@type' => 'Answer',
                            'text' => $item['a'],
                        ],
                    ], $faqs),
                ];
            @endphp
            <script type="application/ld+json">{!! json_encode($faqSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>

            <div x-data="{ openFaq: null }" class="space-y-3.5">
                @foreach($faqs as $idx => $faq)
                    <div class="reveal-up rounded-2xl border transition duration-300"
                         :class="openFaq === {{ $idx }} ? 'bg-white border-sanad-primary/45 shadow-md' : 'bg-sanad-surface border-sanad-border'">
                        <button type="button"
                                @click="openFaq = (openFaq === {{ $idx }} ? null : {{ $idx }})"
                                :aria-expanded="openFaq === {{ $idx }}"
                                class="w-full text-start px-6 py-4 flex items-center justify-between gap-4 font-extrabold text-sm sm:text-base text-sanad-primary select-none">
                            <span>{{ $faq['q'] }}</span>
                            <span class="w-8 h-8 rounded-xl border flex items-center justify-center text-sm font-black transition duration-300 shrink-0"
                                  :class="openFaq === {{ $idx }} ? 'bg-sanad-primary text-white border-sanad-primary rotate-45' : 'bg-white border-sanad-border text-sanad-primary'">
                                +
                            </span>
                        </button>
                        <div x-show="openFaq === {{ $idx }}" x-cloak
                             x-transition:enter="transition ease-out duration-300"
                             x-transition:enter-start="opacity-0 -translate-y-1.5"
                             x-transition:enter-end="opacity-100 translate-y-0"
                             x-transition:leave="transition ease-in duration-200"
                             x-transition:leave-start="opacity-100 translate-y-0"
                             x-transition:leave-end="opacity-0 -translate-y-1"
                             class="px-6 pb-5 pt-2 text-xs sm:text-sm text-slate-600 leading-relaxed font-medium border-t border-sanad-border/60">
                            {{ $faq['a'] }}
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Warm Closing Generosity Call to Action -->
            <div class="mt-12 rounded-3xl bg-gradient-to-r from-[#083D37] via-[#0F6A5F] to-[#17554C] p-8 sm:p-10 text-center text-white shadow-xl shadow-sanad-primary/15 reveal-scale relative overflow-hidden">
                <div aria-hidden="true" class="pointer-events-none absolute -top-16 -end-16 w-60 h-60 rounded-full bg-sanad-gold/25 blur-3xl animate-blob"></div>
                <div aria-hidden="true" class="pointer-events-none absolute -bottom-20 -start-16 w-64 h-64 rounded-full bg-sanad-emerald/30 blur-3xl animate-blob-delayed"></div>
                <div class="relative z-10">
                    <span class="inline-block px-3.5 py-1 rounded-full bg-white/10 border border-sanad-gold/50 text-xs font-extrabold text-[#FFB37B] mb-3">
                        🎁 {{ $isAr ? 'العطاء يبدأ بخطوة' : 'Generosity Begins With One Step' }}
                    </span>
                    <h3 class="text-xl sm:text-2xl font-black">
                        {{ $isAr ? 'جاهز لإرسال هديتك الكريمة وإدخال السرور اليوم؟' : 'Ready to Send Your Dignified Gift Today?' }}
                    </h3>
                    <p class="text-xs sm:text-sm text-white/85 mt-2 max-w-xl mx-auto">
                        {{ $isAr ? 'اختر سلة أو صنفاً أساسياً وأتمّ الإهداء في 4 خطوات بسيطة مع وصل فاتورة فوري ومتابعة حالة الطلب.' : 'Choose a basket or essential item and complete your gift in 4 simple steps with instant receipt and live order tracking.' }}
                    </p>
                    <div class="mt-6 flex flex-wrap items-center justify-center gap-3">
                        <a href="{{ route('gifts.index', ['type' => 'basket', 'mode' => 'blind_pool']) }}" class="btn-shimmer px-7 py-3.5 rounded-2xl bg-sanad-gold text-white font-extrabold text-sm hover:bg-sanad-goldDark hover:shadow-lg transition">
                            🎁 {{ $isAr ? 'تبرّع بهدية لأسرة موثقة' : 'Gift a Verified Family' }}
                        </a>
                        <a href="{{ route('gifts.index') }}" class="btn-shimmer px-7 py-3.5 rounded-2xl bg-white text-sanad-primary font-extrabold text-sm hover:shadow-lg transition">
                            {{ __('wasanad.hero_cta_primary') }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @if($bagToast)
        <div wire:key="home-bag-toast-{{ md5($bagToast . now()->timestamp) }}"
             x-data="{ show: true }"
             x-init="setTimeout(() => show = false, 4000)"
             x-show="show"
             x-transition.opacity.duration.300ms
             class="fixed bottom-5 start-5 z-50 max-w-sm rounded-2xl bg-sanad-primaryDark text-white border border-sanad-gold/50 shadow-2xl px-4 py-3 flex items-center gap-3">
            <span class="w-8 h-8 rounded-xl bg-sanad-gold text-white flex items-center justify-center text-sm shrink-0">🎁</span>
            <div class="text-xs font-bold leading-snug flex-1">
                <div>{{ $bagToast }}</div>
                <a href="{{ route('gift.checkout', ['from_bag' => 1]) }}"
                   class="inline-block mt-1 text-[11px] font-black text-[#FFB37B] hover:underline">
                    {{ $isAr ? 'استكمال الإهداء والدفع ←' : 'Proceed to Checkout →' }}
                </a>
            </div>
            <button type="button" wire:click="dismissBagToast" @click="show = false"
                    class="text-white/70 hover:text-white text-xs font-black">✕</button>
        </div>
    @endif

    <!-- Basket / Item Details Popup Modal -->
    <x-item-details-modal :item="$modalItem" :currencyService="$currencyService" :globalShowCounter="$globalShowCounter" />
</div>
