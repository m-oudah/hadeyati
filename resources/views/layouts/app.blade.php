<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#0F6A5F">
    @php
        $metaIsAr = app()->getLocale() === 'ar';
        $routeName = request()->route()?->getName();

        $seoDefaults = match ($routeName) {
            'gifts.index' => [
                'title' => $metaIsAr ? 'السلال الغذائية والأصناف المنفردة — هديتي' : 'Food Baskets & Individual Gifts — Hadeyati',
                'desc'  => $metaIsAr
                    ? 'تصفح السلال الغذائية الجاهزة والأصناف الأساسية المنفردة للإهداء الكريم لأهلنا في محافظات قطاع غزة الخمس بأسعار واضحة بالشيكل.'
                    : 'Browse ready food baskets and individual essentials for dignified gifting across all 5 Gaza Strip governorates.',
                'canonical' => route('gifts.index'),
            ],
            'gift.checkout' => [
                'title' => $metaIsAr ? 'إتمام طلب الإهداء الكريم — هديتي' : 'Complete Your Dignified Gift — Hadeyati',
                'desc'  => $metaIsAr
                    ? 'أتمم إهداءك الكريم بخطوات بسيطة مع خيار «لا أعرف عائلة معينة»، تغليف هدية مخصص، ودفع آمن عبر Stripe أو جوال بي.'
                    : 'Complete your gift in simple steps with verified family matching, custom gift wrap, and secure Stripe or Jawwal Pay checkout.',
                'canonical' => route('gift.checkout'),
            ],
            'services.organizations' => [
                'title' => $metaIsAr ? 'بوابة المؤسسات وحملات الإغاثة — هديتي' : 'Organizations & Bulk Relief Campaigns — Hadeyati',
                'desc'  => $metaIsAr
                    ? 'منظومة متكاملة للمؤسسات والجمعيات والمبادرين لإدارة كشوف المستفيدين، استيراد Excel، وتنفيذ حملات الطرود الإغاثية في غزة بشفافية.'
                    : 'Complete institutional portal for charities and initiatives to manage beneficiaries, import Excel lists, and run relief campaigns across Gaza.',
                'canonical' => route('services.organizations'),
            ],
            'services.distributors' => [
                'title' => $metaIsAr ? 'بوابة الموزعين والمتاجر المعتمدة — هديتي' : 'Partner Stores & Accredited Distributors — Hadeyati',
                'desc'  => $metaIsAr
                    ? 'انضم كمتجر أو نقطة توزيع معتمدة في قطاع غزة لتجهيز السلال الغذائية وتسليمها بكرامة وتوثيق رمز الاستلام عبر الـ SMS.'
                    : 'Join Hadeyati as an accredited partner store in Gaza to prepare food baskets and verify dignified handover via SMS Code.',
                'canonical' => route('services.distributors'),
            ],
            'orders.track' => [
                'title' => $metaIsAr ? 'تتبع حالة طلبك بدون تسجيل دخول — هديتي' : 'Track Your Gift Order — Hadeyati',
                'desc'  => $metaIsAr
                    ? 'تابع حالة تجهيز وتوزيع إهدائك لحظياً برقم الطلب فقط دون تسجيل دخول مع حماية كاملة لخصوصية المستفيد.'
                    : 'Track your gift preparation and delivery status live by order number without signing in while keeping recipient privacy protected.',
                'canonical' => route('orders.track'),
            ],
            'contact' => [
                'title' => $metaIsAr ? 'تواصل معنا والدعم المباشر — هديتي' : 'Contact Us & Direct Support — Hadeyati',
                'desc'  => $metaIsAr
                    ? 'تواصل مع فريق دعم منصة هديتي عبر نموذج التواصل أو واتساب والبريد الإلكتروني لمتابعة الطلبات وشراكات المؤسسات.'
                    : 'Contact Hadeyati support team via our contact form, WhatsApp, or email for order inquiries and institutional partnerships.',
                'canonical' => route('contact'),
            ],
            default => [
                'title' => $metaIsAr ? 'هديتي — منصة الإهداء الكريم والسلال الغذائية في غزة' : 'Hadeyati — Dignified Gifting & Food Baskets in Gaza',
                'desc'  => $metaIsAr
                    ? 'منصة هديتي — الإهداء الكريم للسلال الغذائية والأصناف الأساسية للأسر في جميع محافظات قطاع غزة عبر المتاجر المعتمدة وتوثيق رمز الاستلام عبر الـ SMS.'
                    : 'Hadeyati — Dignified gifting of food baskets and essential items across all Gaza Strip governorates via accredited local stores and SMS Code handover.',
                'canonical' => route('home'),
            ],
        };

        $metaTitle = isset($title) && trim((string) $title) !== ''
            ? ($title . ' — ' . __('wasanad.brand_en'))
            : $seoDefaults['title'];
        $metaDesc = isset($metaDescription) && trim((string) $metaDescription) !== ''
            ? $metaDescription
            : $seoDefaults['desc'];
        $canonicalUrl = $seoDefaults['canonical'];
        $metaImage = asset('images/hero-gifting.jpg');
    @endphp
    <meta name="description" content="{{ $metaDesc }}">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="{{ $canonicalUrl }}">
    <meta property="og:type" content="website">
    <meta property="og:locale" content="{{ $metaIsAr ? 'ar_PS' : 'en_US' }}">
    <meta property="og:site_name" content="{{ __('wasanad.brand_name') }} — Hadeyati">
    <meta property="og:title" content="{{ $metaTitle }}">
    <meta property="og:description" content="{{ $metaDesc }}">
    <meta property="og:image" content="{{ $metaImage }}">
    <meta property="og:image:alt" content="{{ $metaTitle }}">
    <meta property="og:url" content="{{ $canonicalUrl }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $metaTitle }}">
    <meta name="twitter:description" content="{{ $metaDesc }}">
    <meta name="twitter:image" content="{{ $metaImage }}">
    <link rel="icon" type="image/png" href="{{ asset('images/logo-hadeyati.png') }}?v=4">
    <link rel="apple-touch-icon" href="{{ asset('images/logo-hadeyati.png') }}?v=4">
    <link rel="manifest" href="{{ asset('manifest.json') }}">
    <title>{{ $metaTitle }}</title>

    <!-- Structured Data (Organization & WebSite JSON-LD) -->
    @php
        $orgSchema = [
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => 'Organization',
                    'name' => 'هديتي — Hadeyati',
                    'url' => url('/'),
                    'logo' => asset('images/logo-hadeyati.png'),
                    'email' => 'info@hadeyati.com',
                    'telephone' => '+970599000001',
                    'sameAs' => [
                        'https://www.facebook.com/hadeyatigaza',
                        'https://instagram.com/hadeyati',
                        'https://x.com/hadeyati',
                        'https://youtube.com/@hadeyati',
                    ],
                ],
                [
                    '@type' => 'WebSite',
                    'name' => 'هديتي — Hadeyati',
                    'url' => url('/'),
                    'inLanguage' => $metaIsAr ? 'ar' : 'en',
                    'potentialAction' => [
                        '@type' => 'SearchAction',
                        'target' => route('gifts.index') . '?search={search_term_string}',
                        'query-input' => 'required name=search_term_string',
                    ],
                ],
            ],
        ];
    @endphp
    <script type="application/ld+json">{!! json_encode($orgSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>

    <!-- Primary Font: Cairo (Local Offline Copy with Automatic Fallback) -->
    @if(file_exists(public_path('vendor/fonts/cairo.css')))
        <link rel="stylesheet" href="{{ asset('vendor/fonts/cairo.css') }}">
    @else
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    @endif

    <!-- Tailwind CSS (Local Offline Copy with Automatic Fallback) -->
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
                            bg: '#FFFFFF',
                            surface: '#F8FAFC',
                            border: '#E2E8F0',
                            primary: '#0F6A5F',
                            primaryDark: '#0A4D45',
                            primaryLight: '#E6F4F1',
                            slate: '#1E293B',
                            emerald: '#147D70',
                            emeraldDark: '#0D5C52',
                            emeraldLight: '#E8F7F4',
                            gold: '#EA7226',
                            goldDark: '#C95B16',
                            goldLight: '#FFF4EC',
                        }
                    },
                    fontFamily: {
                        sans: ['Cairo', 'sans-serif'],
                        arabic: ['Cairo', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <style>
        *, *::before, *::after {
            font-family: 'Cairo', sans-serif;
        }
        [x-cloak] { display: none !important; }
        body {
            font-family: 'Cairo', sans-serif;
            background-color: #F8FAFC;
            color: #1E293B;
            overflow-x: hidden;
        }
        .ltr-num {
            direction: ltr;
            unicode-bidi: isolate;
            display: inline-block;
        }

        /* Clean Teal Green & Warm Orange Accents (No Top Ribbon Wave) */
        .bg-sanad-animated {
            background: linear-gradient(90deg, #0A4D45 0%, #0F6A5F 60%, #EA7226 100%);
        }
        .text-sanad-gradient {
            background: linear-gradient(120deg, #0F6A5F 0%, #147D70 50%, #EA7226 100%);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        /* Soft Floating Motion */
        @keyframes floatSlow {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }
        @keyframes floatReverse {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(8px); }
        }
        @keyframes blobDrift {
            0%, 100% { transform: translate(0px, 0px) scale(1); }
            33% { transform: translate(18px, -14px) scale(1.06); }
            66% { transform: translate(-14px, 12px) scale(0.96); }
        }
        .animate-float-slow {
            animation: floatSlow 6s ease-in-out infinite;
        }
        .animate-float-reverse {
            animation: floatReverse 5.5s ease-in-out infinite;
        }
        .animate-blob {
            animation: blobDrift 11s ease-in-out infinite;
        }
        .animate-blob-delayed {
            animation: blobDrift 13s ease-in-out 2.5s infinite;
        }

        /* Shimmer Button Effect */
        .btn-shimmer {
            position: relative;
            overflow: hidden;
        }
        .btn-shimmer::after {
            content: '';
            position: absolute;
            top: 0;
            inset-inline-start: -120%;
            width: 75%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.35), transparent);
            transform: skewX(-22deg);
            transition: inset-inline-start 0.7s ease;
        }
        .btn-shimmer:hover::after {
            inset-inline-start: 140%;
        }

        /* Card Hover & Color Glow */
        .sanad-card {
            transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1),
                        box-shadow 0.35s cubic-bezier(0.22, 1, 0.36, 1),
                        border-color 0.3s ease;
        }
        .sanad-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 20px 40px -15px rgba(15, 106, 95, 0.18), 0 8px 16px -8px rgba(234, 114, 38, 0.14);
            border-color: rgba(234, 114, 38, 0.55);
        }

        /* Scroll Reveal Animations */
        .reveal-up,
        .reveal-right,
        .reveal-left,
        .reveal-scale {
            opacity: 0;
            transition: opacity 0.7s cubic-bezier(0.22, 1, 0.36, 1),
                        transform 0.7s cubic-bezier(0.22, 1, 0.36, 1);
            will-change: opacity, transform;
        }
        .reveal-up { transform: translateY(26px); }
        .reveal-right { transform: translateX(28px); }
        .reveal-left { transform: translateX(-28px); }
        .reveal-scale { transform: scale(0.95); }
        .reveal-up.is-visible,
        .reveal-right.is-visible,
        .reveal-left.is-visible,
        .reveal-scale.is-visible {
            opacity: 1;
            transform: none;
        }
        .reveal-delay-1 { transition-delay: 90ms; }
        .reveal-delay-2 { transition-delay: 180ms; }
        .reveal-delay-3 { transition-delay: 270ms; }
        .reveal-delay-4 { transition-delay: 360ms; }

        /* Nav Link Animated Underline */
        .nav-link-fx {
            position: relative;
        }
        .nav-link-fx::after {
            content: '';
            position: absolute;
            bottom: -4px;
            inset-inline-start: 0;
            width: 0%;
            height: 2.5px;
            border-radius: 999px;
            background: linear-gradient(90deg, #0F6A5F, #EA7226);
            transition: width 0.3s ease;
        }
        .nav-link-fx:hover::after,
        .nav-link-fx.active::after {
            width: 100%;
        }

        @keyframes wasanad-lid {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-3px); }
        }
        @keyframes wasanad-pulse {
            0% { transform: scale(0.92); opacity: 0.7; }
            70% { transform: scale(1.35); opacity: 0; }
            100% { transform: scale(1.35); opacity: 0; }
        }
        @keyframes wasanad-route-dash {
            to { stroke-dashoffset: -28; }
        }
        @keyframes wasanad-node-ripple {
            0% { transform: scale(0.85); opacity: 0.85; }
            100% { transform: scale(2.1); opacity: 0; }
        }
        .group:hover .anim-lid { animation: wasanad-lid 0.9s ease-in-out infinite; }
        .anim-otp-ring {
            transform-origin: center;
            animation: wasanad-pulse 2.8s cubic-bezier(0.22, 1, 0.36, 1) infinite;
        }
        .wasanad-route-line {
            stroke-dasharray: 5 5;
            animation: wasanad-route-dash 2.2s linear infinite;
        }
        .wasanad-node-ripple {
            transform-box: fill-box;
            transform-origin: center;
            animation: wasanad-node-ripple 2.4s cubic-bezier(0.22, 1, 0.36, 1) infinite;
        }

        @keyframes wasanad-arc-flow {
            to { stroke-dashoffset: -48; }
        }
        @keyframes wasanad-family-glow {
            0%, 100% { transform: translateY(0); opacity: 0.85; }
            50% { transform: translateY(-2.5px); opacity: 1; }
        }
        .wasanad-arc-dash {
            stroke-dasharray: 6 6;
            animation: wasanad-arc-flow 3.2s linear infinite;
        }
        .wasanad-family-pop {
            transform-box: fill-box;
            transform-origin: center;
            animation: wasanad-family-glow 2.8s ease-in-out infinite;
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
            }
            .group:hover .anim-lid,
            .anim-otp-ring,
            .wasanad-route-line,
            .wasanad-node-ripple,
            .wasanad-arc-dash,
            .wasanad-family-pop {
                animation: none !important;
            }
            .reveal-up {
                opacity: 1;
                transform: none;
            }
        }
    </style>
    @livewireStyles
</head>
<body class="min-h-screen flex flex-col bg-sanad-surface text-sanad-slate antialiased selection:bg-sanad-gold/25 selection:text-sanad-primary">
    <!-- Top Solid Teal-Green Hadith & Language Bar (No Color Wave) -->
    <div class="bg-sanad-primaryDark text-white text-xs py-2.5 px-4 border-b border-white/10">
        <div class="max-w-7xl mx-auto flex flex-wrap items-center justify-between gap-2">
            <p class="font-semibold tracking-wide flex items-center gap-2">
                <span class="inline-block w-2 h-2 rounded-full bg-sanad-gold"></span>
                {{ __('wasanad.hadith') }}
            </p>
            <div class="flex items-center gap-2.5">
                <!-- Single-Button Language Switcher -->
                @if(app()->getLocale() === 'ar')
                    <a href="{{ route('preferences.locale', 'en') }}"
                       class="px-3.5 py-1 rounded-lg border border-white/30 bg-white/15 hover:bg-white hover:text-sanad-primary text-white text-xs font-extrabold transition backdrop-blur-sm">
                        English
                    </a>
                @else
                    <a href="{{ route('preferences.locale', 'ar') }}"
                       class="px-3.5 py-1 rounded-lg border border-white/30 bg-white/15 hover:bg-white hover:text-sanad-primary text-white text-xs font-extrabold transition backdrop-blur-sm">
                        العربية
                    </a>
                @endif
            </div>
        </div>
    </div>

    <!-- Glassmorphism Sticky Navigation -->
    <header class="bg-white/85 backdrop-blur-md border-b border-sanad-border/80 sticky top-0 z-40 shadow-[0_4px_20px_-10px_rgba(29,91,121,0.12)]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-18 py-3 flex items-center justify-between gap-4">
            <a href="{{ route('home') }}" class="group">
                <x-brand-logo variant="light" />
            </a>

            <nav class="hidden md:flex items-center gap-6 text-sm font-bold text-sanad-slate">
                <a href="{{ route('home') }}" class="nav-link-fx hover:text-sanad-primary transition {{ request()->routeIs('home') ? 'active text-sanad-primary' : '' }}">
                    {{ __('wasanad.nav_home') }}
                </a>
                <a href="{{ route('gifts.index') }}" class="nav-link-fx hover:text-sanad-gold transition {{ request()->routeIs('gifts.*') ? 'active text-sanad-gold' : '' }}">
                    {{ app()->getLocale() === 'ar' ? 'السلال والهدايا' : 'Gifts & Baskets' }}
                </a>
                <a href="{{ route('home') }}#how-it-works" class="nav-link-fx hover:text-sanad-primary transition">
                    {{ app()->getLocale() === 'ar' ? 'كيف نعمل' : 'How It Works' }}
                </a>
                <a href="{{ route('services.organizations') }}" class="nav-link-fx hover:text-sanad-primary transition {{ request()->routeIs('services.organizations') ? 'active text-sanad-primary' : '' }}">
                    {{ app()->getLocale() === 'ar' ? 'المؤسسات' : 'Organizations' }}
                </a>
                <a href="{{ route('services.distributors') }}" class="nav-link-fx hover:text-sanad-primary transition {{ request()->routeIs('services.distributors') ? 'active text-sanad-primary' : '' }}">
                    {{ app()->getLocale() === 'ar' ? 'الموزعين' : 'Distributors' }}
                </a>
                <a href="{{ route('contact') }}" class="nav-link-fx hover:text-sanad-primary transition {{ request()->routeIs('contact') ? 'active text-sanad-primary' : '' }}">
                    {{ app()->getLocale() === 'ar' ? 'تواصل معنا' : 'Contact Us' }}
                </a>
               
                @auth
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="nav-link-fx text-sanad-goldDark hover:text-sanad-gold transition {{ request()->routeIs('admin.*') ? 'active' : '' }}">
                            {{ __('wasanad.nav_admin') }}
                        </a>
                    @elseif(auth()->user()->isCustomer())
                        <a href="{{ route('customer.orders') }}" class="nav-link-fx text-sanad-goldDark hover:text-sanad-gold transition {{ request()->routeIs('customer.*') ? 'active' : '' }}">
                            {{ app()->getLocale() === 'ar' ? 'مشترياتي' : 'My Purchases' }}
                        </a>
                    @endif
                @endauth
            </nav>

            <div class="flex items-center gap-2.5">
                <!-- Gift Bag Icon (Available for Both Guests & Logged-In Users) -->
                <livewire:navbar-gift-bag />

                @auth
                    @php
                        $unpaidCartCount = auth()->user()->unpaidCartCount();
                        $isArNav = app()->getLocale() === 'ar';
                    @endphp
                    <!-- Logged-in User Dropdown Menu (Click on Username) -->
                    <div class="relative" x-data="{ userMenuOpen: false }" @click.outside="userMenuOpen = false">
                        <button type="button"
                                @click="userMenuOpen = !userMenuOpen"
                                class="inline-flex items-center gap-2 text-xs font-extrabold text-sanad-primary bg-sanad-surface hover:bg-sanad-primaryLight/60 px-3.5 py-2 rounded-xl border border-sanad-border hover:border-sanad-primary/40 transition shadow-sm">
                            <span class="w-6 h-6 rounded-lg bg-sanad-primary text-white flex items-center justify-center text-[11px] font-black shrink-0">
                                {{ mb_substr(auth()->user()->name, 0, 1) }}
                            </span>
                            <span class="max-w-[120px] sm:max-w-[160px] truncate">{{ auth()->user()->name }}</span>
                            @if($unpaidCartCount > 0)
                                <span class="px-1.5 py-0.5 rounded-full bg-sanad-gold text-white text-[10px] font-black ltr-num leading-none" title="{{ $isArNav ? 'أصناف في سلة الشراء' : 'Items in Cart' }}">
                                    {{ $unpaidCartCount }}
                                </span>
                            @endif
                            <svg class="w-3.5 h-3.5 text-slate-400 transition-transform duration-200" :class="userMenuOpen ? 'rotate-180' : ''" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>

                        <div x-show="userMenuOpen"
                             x-transition:enter="transition ease-out duration-150"
                             x-transition:enter-start="opacity-0 scale-95 -translate-y-1"
                             x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                             x-transition:leave="transition ease-in duration-100"
                             x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                             x-transition:leave-end="opacity-0 scale-95 -translate-y-1"
                             style="display: none;"
                             class="absolute end-0 mt-2 w-60 rounded-2xl bg-white border border-sanad-border shadow-xl py-2 z-50">
                            <div class="px-4 py-2.5 border-b border-sanad-border/70">
                                <div class="text-xs font-black text-sanad-primary truncate">{{ auth()->user()->name }}</div>
                                <div class="text-[11px] text-slate-500 truncate ltr-num">{{ auth()->user()->email }}</div>
                            </div>

                            <!-- Shopping Cart Option -->
                            <a href="{{ route('cart.index') }}"
                               class="flex items-center justify-between gap-2 px-4 py-2.5 text-xs font-extrabold text-sanad-slate hover:bg-sanad-goldLight/60 hover:text-sanad-goldDark transition">
                                <span class="flex items-center gap-2">
                                    <span>🛒</span>
                                    <span>{{ $isArNav ? 'سلة الشراء' : 'Shopping Cart' }}</span>
                                </span>
                                @if($unpaidCartCount > 0)
                                    <span class="px-2 py-0.5 rounded-full bg-sanad-gold text-white text-[10px] font-black ltr-num">
                                        {{ $unpaidCartCount }} {{ $isArNav ? 'لم يُدفع' : 'unpaid' }}
                                    </span>
                                @endif
                            </a>

                            @if(auth()->user()->isAdmin())
                                <a href="{{ route('admin.dashboard') }}"
                                   class="flex items-center gap-2 px-4 py-2.5 text-xs font-bold text-sanad-slate hover:bg-sanad-primaryLight/50 hover:text-sanad-primary transition">
                                    <span>⚙</span>
                                    <span>{{ __('wasanad.nav_admin') }}</span>
                                </a>
                            @elseif(auth()->user()->isOrganization())
                                <a href="{{ route('organization.batches') }}"
                                   class="flex items-center gap-2 px-4 py-2.5 text-xs font-bold text-sanad-slate hover:bg-sanad-primaryLight/50 hover:text-sanad-primary transition">
                                    <span>🏢</span>
                                    <span>{{ $isArNav ? 'بوابة المؤسسة' : 'Organization Portal' }}</span>
                                </a>
                            @elseif(auth()->user()->isDistributor())
                                <a href="{{ route('distributor.portal') }}"
                                   class="flex items-center gap-2 px-4 py-2.5 text-xs font-bold text-sanad-slate hover:bg-sanad-primaryLight/50 hover:text-sanad-primary transition">
                                    <span>🏪</span>
                                    <span>{{ $isArNav ? 'بوابة الموزع' : 'Distributor Portal' }}</span>
                                </a>
                            @else
                                <a href="{{ route('customer.orders') }}"
                                   class="flex items-center gap-2 px-4 py-2.5 text-xs font-bold text-sanad-slate hover:bg-sanad-primaryLight/50 hover:text-sanad-primary transition">
                                    <span>🎁</span>
                                    <span>{{ $isArNav ? 'مشترياتي' : 'My Purchases' }}</span>
                                </a>
                            @endif

                            <a href="{{ route('profile.edit') }}"
                               class="flex items-center gap-2 px-4 py-2.5 text-xs font-bold text-sanad-slate hover:bg-sanad-surface hover:text-sanad-primary transition">
                                <span>👤</span>
                                <span>{{ $isArNav ? 'الملف الشخصي' : 'My Profile' }}</span>
                            </a>

                            <div class="border-t border-sanad-border/70 mt-1 pt-1">
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit"
                                            class="w-full text-start flex items-center gap-2 px-4 py-2.5 text-xs font-extrabold text-red-600 hover:bg-red-50 transition">
                                        <span>↩</span>
                                        <span>{{ __('wasanad.nav_logout') }}</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="btn-shimmer text-xs font-extrabold px-4 sm:px-5 py-2.5 rounded-xl bg-gradient-to-r from-sanad-primary to-sanad-emerald text-white hover:shadow-lg hover:shadow-sanad-primary/25 transition duration-300">
                        {{ __('wasanad.nav_login') }}
                    </a>
                @endauth

                <!-- Mobile Burger Menu Button -->
                <button type="button" id="mobile-menu-btn" aria-label="Menu" aria-expanded="false"
                        onclick="toggleSanadMobileMenu()"
                        class="md:hidden w-10 h-10 rounded-xl border border-sanad-border bg-sanad-surface text-sanad-primary flex items-center justify-center hover:border-sanad-gold hover:text-sanad-gold transition">
                    <svg id="burger-icon" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                    <svg id="close-icon" class="w-5 h-5 hidden" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Mobile Collapsible Navigation Drawer -->
        <div id="mobile-nav" class="hidden md:hidden border-t border-sanad-border bg-white px-4 py-4 space-y-1.5 shadow-lg">
            <a href="{{ route('home') }}" onclick="toggleSanadMobileMenu(false)"
               class="block px-4 py-2.5 rounded-xl text-sm font-bold {{ request()->routeIs('home') ? 'bg-sanad-primaryLight text-sanad-primary' : 'text-sanad-slate hover:bg-sanad-surface' }}">
                {{ __('wasanad.nav_home') }}
            </a>
            <a href="{{ route('gifts.index') }}" onclick="toggleSanadMobileMenu(false)"
               class="block px-4 py-2.5 rounded-xl text-sm font-bold {{ request()->routeIs('gifts.*') ? 'bg-sanad-goldLight text-sanad-goldDark' : 'text-sanad-slate hover:bg-sanad-surface' }}">
                {{ app()->getLocale() === 'ar' ? 'السلال والهدايا' : 'Gifts & Baskets' }}
            </a>
            <a href="{{ route('home') }}#how-it-works" onclick="toggleSanadMobileMenu(false)"
               class="block px-4 py-2.5 rounded-xl text-sm font-bold text-sanad-slate hover:bg-sanad-surface">
                {{ app()->getLocale() === 'ar' ? 'كيف نعمل' : 'How It Works' }}
            </a>
            <a href="{{ route('services.organizations') }}" onclick="toggleSanadMobileMenu(false)"
               class="block px-4 py-2.5 rounded-xl text-sm font-bold {{ request()->routeIs('services.organizations') ? 'bg-sanad-primaryLight text-sanad-primary' : 'text-sanad-slate hover:bg-sanad-surface' }}">
                {{ app()->getLocale() === 'ar' ? 'المؤسسات' : 'Organizations' }}
            </a>
            <a href="{{ route('services.distributors') }}" onclick="toggleSanadMobileMenu(false)"
               class="block px-4 py-2.5 rounded-xl text-sm font-bold {{ request()->routeIs('services.distributors') ? 'bg-sanad-primaryLight text-sanad-primary' : 'text-sanad-slate hover:bg-sanad-surface' }}">
                {{ app()->getLocale() === 'ar' ? 'الموزعين' : 'Distributors' }}
            </a>
            <a href="{{ route('contact') }}" onclick="toggleSanadMobileMenu(false)"
               class="block px-4 py-2.5 rounded-xl text-sm font-bold {{ request()->routeIs('contact') ? 'bg-sanad-primaryLight text-sanad-primary' : 'text-sanad-slate hover:bg-sanad-surface' }}">
                {{ app()->getLocale() === 'ar' ? 'تواصل معنا' : 'Contact Us' }}
            </a>
            <a href="{{ route('gifts.index') }}" onclick="toggleSanadMobileMenu(false)"
               class="block px-4 py-2.5 rounded-xl text-sm font-extrabold text-center bg-sanad-gold text-white hover:bg-sanad-goldDark transition mt-2">
                🎁 {{ app()->getLocale() === 'ar' ? 'أهدِ الآن' : 'Gift Now' }}
            </a>
            @auth
                @if(auth()->user()->isCustomer())
                    <a href="{{ route('cart.index') }}" onclick="toggleSanadMobileMenu(false)"
                       class="flex items-center justify-between px-4 py-2.5 rounded-xl text-sm font-extrabold text-sanad-goldDark bg-sanad-goldLight/70">
                        <span>🛒 {{ app()->getLocale() === 'ar' ? 'سلة الشراء' : 'Shopping Cart' }}</span>
                        @if(auth()->user()->unpaidCartCount() > 0)
                            <span class="px-2 py-0.5 rounded-full bg-sanad-gold text-white text-xs font-black ltr-num">{{ auth()->user()->unpaidCartCount() }}</span>
                        @endif
                    </a>
                @endif
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" onclick="toggleSanadMobileMenu(false)" class="block px-4 py-2.5 rounded-xl text-sm font-bold text-sanad-primary bg-sanad-primaryLight/60">
                        {{ __('wasanad.nav_admin') }}
                    </a>
                @elseif(auth()->user()->isOrganization())
                    <a href="{{ route('organization.batches') }}" onclick="toggleSanadMobileMenu(false)" class="block px-4 py-2.5 rounded-xl text-sm font-bold text-sanad-primary bg-sanad-primaryLight/60">
                        {{ app()->getLocale() === 'ar' ? 'لوحة المؤسسة' : 'Organization Portal' }}
                    </a>
                @elseif(auth()->user()->isDistributor())
                    <a href="{{ route('distributor.portal') }}" onclick="toggleSanadMobileMenu(false)" class="block px-4 py-2.5 rounded-xl text-sm font-bold text-sanad-primary bg-sanad-primaryLight/60">
                        {{ app()->getLocale() === 'ar' ? 'لوحة الموزع' : 'Distributor Portal' }}
                    </a>
                @elseif(auth()->user()->isCustomer())
                    <a href="{{ route('customer.orders') }}" onclick="toggleSanadMobileMenu(false)" class="block px-4 py-2.5 rounded-xl text-sm font-bold text-sanad-primary bg-sanad-primaryLight/60">
                        {{ app()->getLocale() === 'ar' ? 'طلباتي' : 'My Orders' }}
                    </a>
                @endif
            @endauth
        </div>
    </header>

    <!-- Flash Alerts -->
    @if(session('status'))
        <div class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 mt-4">
            <div class="rounded-2xl bg-gradient-to-r from-sanad-emeraldLight to-white border border-sanad-emerald/35 text-sanad-emeraldDark px-5 py-3.5 text-sm font-bold shadow-sm flex items-center gap-2.5">
                <span class="w-6 h-6 rounded-full bg-sanad-emerald text-white flex items-center justify-center text-xs">✓</span>
                <span>{{ session('status') }}</span>
            </div>
        </div>
    @endif

    <!-- Main Content -->
    <main class="flex-1">
        {{ $slot ?? '' }}
        @yield('content')
    </main>

    <!-- Structured 3-Column Footer with Subtle Gradient Top Border -->
    <footer class="bg-white border-t border-sanad-border relative overflow-hidden">
        <div class="h-1 w-full bg-sanad-animated"></div>
        @php $fIsAr = app()->getLocale() === 'ar'; @endphp
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-8 pb-8 border-b border-sanad-border text-sm text-slate-500">
                <!-- Column 1: Brand & About + Social Icons -->
                <div class="md:col-span-5 space-y-4">
                    <div>
                        <p class="font-black text-lg text-sanad-primary">
                            {{ __('wasanad.brand_name') }} — <span class="ltr-num text-sanad-gold">Hadeyati.com</span>
                        </p>
                        <p class="text-xs mt-2 text-slate-500 leading-relaxed max-w-md">
                            {{ $fIsAr
                                ? 'منصة فلسطينية موثوقة للإهداء الكريم وتوصيل السلال الغذائية والأصناف الأساسية للأسر في محافظات قطاع غزة الخمس عبر المتاجر المعتمدة وتوثيق رمز الاستلام عبر الـ SMS.'
                                : 'A trusted platform for dignified gifting of food baskets and essential items across all 5 Gaza Strip governorates via accredited local stores and SMS Code handover.' }}
                        </p>
                    </div>

                    <!-- Social Media & WhatsApp Icons -->
                    <div class="flex items-center gap-2.5 pt-1" aria-label="{{ $fIsAr ? 'روابط التواصل الاجتماعي وواتساب' : 'Social Media & WhatsApp' }}">
                        <!-- WhatsApp -->
                        <a href="https://wa.me/970599000001" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp" title="WhatsApp"
                           class="w-9 h-9 rounded-xl bg-sanad-surface border border-sanad-border text-sanad-primary hover:bg-sanad-primary hover:text-white hover:border-sanad-primary hover:-translate-y-0.5 flex items-center justify-center transition duration-200 shadow-sm">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M12.03 2C6.5 2 2 6.48 2 12c0 1.94.55 3.75 1.51 5.29L2 22l4.86-1.48A9.96 9.96 0 0 0 12.03 22C17.55 22 22 17.52 22 12S17.55 2 12.03 2zm5.82 14.12c-.25.7-1.45 1.34-2 1.42-.52.08-1.18.11-1.9-.12-.44-.14-1-.33-1.72-.64-3.03-1.31-5-4.38-5.15-4.58-.15-.2-1.23-1.64-1.23-3.12 0-1.49.78-2.22 1.05-2.52.28-.3.61-.38.81-.38h.58c.19 0 .44-.07.69.52.25.6.85 2.08.93 2.23.08.15.13.33.03.53-.1.2-.15.33-.3.5-.15.18-.32.4-.45.54-.15.15-.31.32-.13.62.18.3.79 1.3 1.69 2.11 1.16 1.04 2.15 1.36 2.45 1.51.3.15.48.13.66-.08.18-.2.75-.88.95-1.18.2-.3.4-.25.68-.15.28.1 1.75.83 2.05.98.3.15.5.22.58.35.08.13.08.73-.17 1.43z"/>
                            </svg>
                        </a>
                        <!-- Facebook -->
                        <a href="https://www.facebook.com/hadeyatigaza" target="_blank" rel="noopener noreferrer" aria-label="Facebook" title="Facebook"
                           class="w-9 h-9 rounded-xl bg-sanad-surface border border-sanad-border text-sanad-primary hover:bg-sanad-primary hover:text-white hover:border-sanad-primary hover:-translate-y-0.5 flex items-center justify-center transition duration-200 shadow-sm">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M13.5 22v-8.2h2.8l.4-3.2h-3.2V8.6c0-.9.3-1.6 1.6-1.6h1.7V4.1c-.3 0-1.3-.1-2.5-.1-2.5 0-4.1 1.5-4.1 4.2v2.4H7.5v3.2h2.7V22h3.3z"/>
                            </svg>
                        </a>
                        <!-- Instagram -->
                        <a href="https://instagram.com/hadeyati" target="_blank" rel="noopener noreferrer" aria-label="Instagram" title="Instagram"
                           class="w-9 h-9 rounded-xl bg-sanad-surface border border-sanad-border text-sanad-primary hover:bg-sanad-gold hover:text-white hover:border-sanad-gold hover:-translate-y-0.5 flex items-center justify-center transition duration-200 shadow-sm">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="2" y="2" width="20" height="20" rx="5" ry="5"/>
                                <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/>
                                <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/>
                            </svg>
                        </a>
                        <!-- X -->
                        <a href="https://x.com/hadeyati" target="_blank" rel="noopener noreferrer" aria-label="X" title="X"
                           class="w-9 h-9 rounded-xl bg-sanad-surface border border-sanad-border text-sanad-primary hover:bg-sanad-slate hover:text-white hover:border-sanad-slate hover:-translate-y-0.5 flex items-center justify-center transition duration-200 shadow-sm">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/>
                            </svg>
                        </a>
                        <!-- YouTube -->
                        <a href="https://youtube.com/@hadeyati" target="_blank" rel="noopener noreferrer" aria-label="YouTube" title="YouTube"
                           class="w-9 h-9 rounded-xl bg-sanad-surface border border-sanad-border text-sanad-primary hover:bg-red-600 hover:text-white hover:border-red-600 hover:-translate-y-0.5 flex items-center justify-center transition duration-200 shadow-sm">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M23.5 6.2a3 3 0 0 0-2.1-2.1C19.5 3.6 12 3.6 12 3.6s-7.5 0-9.4.5A3 3 0 0 0 .5 6.2 31.4 31.4 0 0 0 0 12a31.4 31.4 0 0 0 .5 5.8 3 3 0 0 0 2.1 2.1c1.9.5 9.4.5 9.4.5s7.5 0 9.4-.5a3 3 0 0 0 2.1-2.1A31.4 31.4 0 0 0 24 12a31.4 31.4 0 0 0-.5-5.8zM9.6 15.6V8.4l6.3 3.6-6.3 3.6z"/>
                            </svg>
                        </a>
                    </div>
                </div>

                <!-- Column 2: Quick Links -->
                <div class="md:col-span-3 space-y-3">
                    <h3 class="text-xs font-black uppercase tracking-wider text-sanad-primary">
                        {{ $fIsAr ? 'روابط سريعة' : 'Quick Links' }}
                    </h3>
                    <ul class="space-y-2 text-xs font-bold text-slate-600">
                        <li><a href="{{ route('gifts.index') }}" class="hover:text-sanad-gold transition">{{ $fIsAr ? 'السلال والأصناف الغذائية' : 'Baskets & Gifts' }}</a></li>
                        <li><a href="{{ route('orders.track') }}" class="hover:text-sanad-gold transition flex items-center gap-1.5"><span>🔍</span><span>{{ $fIsAr ? 'تتبع حالة طلبك' : 'Track Your Order' }}</span></a></li>
                        <li><a href="{{ route('services.organizations') }}" class="hover:text-sanad-gold transition">{{ $fIsAr ? 'للمؤسسات والمبادرين' : 'For Organizations' }}</a></li>
                        <li><a href="{{ route('services.distributors') }}" class="hover:text-sanad-gold transition">{{ $fIsAr ? 'للموزعين والمتاجر المعتمدة' : 'For Distributors' }}</a></li>
                        <li><a href="{{ route('contact') }}" class="hover:text-sanad-gold transition">{{ $fIsAr ? 'تواصل معنا' : 'Contact Us' }}</a></li>
                    </ul>
                </div>

                <!-- Column 3: Payment Methods & Direct Support -->
                <div class="md:col-span-4 space-y-3.5">
                    <h3 class="text-xs font-black uppercase tracking-wider text-sanad-primary">
                        {{ $fIsAr ? 'طرق الدفع والدعم المباشر' : 'Secure Payments & Support' }}
                    </h3>
                    <div class="flex flex-wrap items-center gap-2 text-[11px] font-extrabold">
                        <span class="px-3 py-1.5 rounded-xl bg-sanad-surface border border-sanad-border text-sanad-primary">💳 Visa / Mastercard</span>
                        <span class="px-3 py-1.5 rounded-xl bg-sanad-surface border border-sanad-border text-sanad-primary">📱 Jawwal Pay</span>
                    </div>
                    <button type="button" onclick="openFooterTermsModal()"
                            class="inline-flex items-center gap-1.5 text-xs font-extrabold text-sanad-primary hover:text-sanad-gold hover:underline transition pt-1">
                        <span>{{ $fIsAr ? 'سياسة الاستخدام' : 'Terms of Use' }}</span>
                    </button>
                </div>
            </div>

            <!-- Bottom Copyright Strip -->
            <div class="pt-5 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-slate-400 font-semibold">
                <p>{{ __('wasanad.footer_note') }}</p>
                <p class="ltr-num">&copy; {{ date('Y') }} Hadeyati.com — All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Footer Terms of Use Popup Modal -->
    <div id="footer-terms-modal"
         onclick="if (event.target === this) closeFooterTermsModal()"
         class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm"
         role="dialog" aria-modal="true" aria-labelledby="footer-terms-title">
        @php $ftIsAr = app()->getLocale() === 'ar'; @endphp
        <div id="footer-terms-card"
             class="bg-white rounded-3xl border border-sanad-border shadow-2xl max-w-2xl w-full max-h-[85vh] flex flex-col overflow-hidden transform transition-all duration-200 scale-95 opacity-0">
            <div class="px-6 py-4 border-b border-sanad-border flex items-center justify-between gap-3 bg-sanad-surface/60">
                <h2 id="footer-terms-title" class="text-base sm:text-lg font-black text-sanad-primary">
                    📜 {{ $ftIsAr ? 'سياسة الاستخدام — منصة هديتي' : 'Terms of Use — Hadeyati Platform' }}
                </h2>
                <button type="button" onclick="closeFooterTermsModal()"
                        class="w-8 h-8 rounded-full bg-white border border-sanad-border text-slate-500 hover:bg-red-50 hover:text-red-600 font-black transition">
                    ✕
                </button>
            </div>
            <div class="p-6 overflow-y-auto space-y-4 text-xs sm:text-sm text-slate-600 leading-relaxed">
                @if($ftIsAr)
                    <p class="font-bold text-sanad-slate">
                        باستخدامك لمنصة <strong class="text-sanad-primary">هديتي</strong> وخدماتها، فإنك تقرّ وتوافق على سياسة وشروط الاستخدام التالية:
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
                            <p>تُحفظ بيانات المستفيدين وأرقام تواصلهم بتشفير آمن دون تصوير وجوههم نهائياً، ولا تُشارك مع أي طرف خارجي باستثناء ما يلزم لإتمام عملية التسليم عبر الموزع المعتمد.</p>
                        </div>
                        <div class="rounded-2xl bg-sanad-surface border border-sanad-border p-4">
                            <h3 class="font-black text-sanad-primary mb-1">4. الإلغاء واسترداد الرصيد</h3>
                            <p>يمكن للمشتري إلغاء الطلب الفردي طالما لم ينتقل إلى مرحلة التجهيز والتوزيع؛ وفي حال الإلغاء يعود كامل المبلغ تلقائياً إلى رصيد حساب المشتري داخل المنصة لاستخدامه في طلبات لاحقة.</p>
                        </div>
                        <div class="rounded-2xl bg-sanad-surface border border-sanad-border p-4">
                            <h3 class="font-black text-sanad-primary mb-1">5. أمن الحساب والاستخدام المشروع</h3>
                            <p>يتحمل المستخدم مسؤولية الحفاظ على سرية بيانات دخوله، ويُحظر إساءة استخدام المنصة أو إدخال بيانات وهمية، ولإدارة المنصة حق إيقاف أي حساب يخالف هذه الشروط.</p>
                        </div>
                    </div>
                @else
                    <p class="font-bold text-sanad-slate">
                        By using <strong class="text-sanad-primary">Hadeyati</strong> and its services, you agree to the following Terms of Use:
                    </p>
                    <div class="space-y-3">
                        <div class="rounded-2xl bg-sanad-surface border border-sanad-border p-4">
                            <h3 class="font-black text-sanad-primary mb-1">1. Nature of Service</h3>
                            <p>Hadeyati enables dignified gifting of food baskets and essential items to families across Gaza Strip governorates through accredited local stores and distribution points.</p>
                        </div>
                        <div class="rounded-2xl bg-sanad-surface border border-sanad-border p-4">
                            <h3 class="font-black text-sanad-primary mb-1">2. Accuracy & SMS Code Handover</h3>
                            <p>Users must provide accurate recipient details. Deliveries are verified via a dedicated SMS Code sent exclusively to the recipient to guarantee secure, dignified handover.</p>
                        </div>
                        <div class="rounded-2xl bg-sanad-surface border border-sanad-border p-4">
                            <h3 class="font-black text-sanad-primary mb-1">3. Privacy & Data Protection</h3>
                            <p>Recipient identities and contact details are encrypted with zero face photography, and never shared beyond what is required to fulfill delivery.</p>
                        </div>
                        <div class="rounded-2xl bg-sanad-surface border border-sanad-border p-4">
                            <h3 class="font-black text-sanad-primary mb-1">4. Cancellation & Account Balance</h3>
                            <p>Individual orders may be cancelled prior to entering the preparation/dispatch stage. Upon cancellation, the paid amount is automatically credited to your Hadeyati account balance.</p>
                        </div>
                    </div>
                @endif
            </div>
            <div class="px-6 py-4 border-t border-sanad-border bg-sanad-surface/60 flex items-center justify-end">
                <button type="button" onclick="closeFooterTermsModal()"
                        class="px-5 py-2 rounded-xl bg-sanad-primary hover:bg-sanad-primaryDark text-white text-xs font-extrabold transition shadow-sm">
                    {{ $ftIsAr ? 'إغلاق' : 'Close' }}
                </button>
            </div>
        </div>
    </div>

    <!-- Floating AI Chatbot Assistant -->
    <livewire:ai-chatbot />

    @livewireScripts
    <script>
        function openFooterTermsModal() {
            const modal = document.getElementById('footer-terms-modal');
            const card = document.getElementById('footer-terms-card');
            if (!modal || !card) return;
            modal.classList.remove('hidden');
            requestAnimationFrame(() => {
                card.classList.remove('scale-95', 'opacity-0');
                card.classList.add('scale-100', 'opacity-100');
            });
        }

        function closeFooterTermsModal() {
            const modal = document.getElementById('footer-terms-modal');
            const card = document.getElementById('footer-terms-card');
            if (!modal || !card) return;
            card.classList.remove('scale-100', 'opacity-100');
            card.classList.add('scale-95', 'opacity-0');
            setTimeout(() => modal.classList.add('hidden'), 180);
        }

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                const modal = document.getElementById('footer-terms-modal');
                if (modal && !modal.classList.contains('hidden')) {
                    closeFooterTermsModal();
                }
            }
        });

        function toggleSanadMobileMenu(forceState) {
            const nav = document.getElementById('mobile-nav');
            const btn = document.getElementById('mobile-menu-btn');
            const burger = document.getElementById('burger-icon');
            const close = document.getElementById('close-icon');
            if (!nav) return;

            const shouldOpen = typeof forceState === 'boolean' ? forceState : nav.classList.contains('hidden');
            nav.classList.toggle('hidden', !shouldOpen);
            if (burger && close) {
                burger.classList.toggle('hidden', shouldOpen);
                close.classList.toggle('hidden', !shouldOpen);
            }
            if (btn) btn.setAttribute('aria-expanded', shouldOpen ? 'true' : 'false');
        }

        function initSanadReveals() {
            const els = document.querySelectorAll('.reveal-up, .reveal-right, .reveal-left, .reveal-scale');
            if (!('IntersectionObserver' in window)) {
                els.forEach(el => el.classList.add('is-visible'));
                return;
            }
            const observer = new IntersectionObserver((entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.08 });
            els.forEach(el => observer.observe(el));
        }

        document.addEventListener('DOMContentLoaded', initSanadReveals);
        document.addEventListener('livewire:navigated', initSanadReveals);
        document.addEventListener('livewire:initialized', () => {
            if (window.Livewire && Livewire.hook) {
                Livewire.hook('commit', ({ succeed }) => {
                    succeed(() => requestAnimationFrame(initSanadReveals));
                });
            }
        });
    </script>
</body>
</html>
