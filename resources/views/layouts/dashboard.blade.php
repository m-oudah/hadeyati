<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#0A4D45">
    <link rel="icon" type="image/png" href="{{ asset('images/logo-wasanad-icon.png') }}?v=3">
    <link rel="manifest" href="{{ asset('manifest.json') }}">
    <title>{{ $title ?? (app()->getLocale() === 'ar' ? 'لوحة التحكم — هديتي' : 'Dashboard — Hadeyati') }}</title>

    @if(file_exists(public_path('vendor/fonts/cairo.css')))
        <link rel="stylesheet" href="{{ asset('vendor/fonts/cairo.css') }}">
    @else
        <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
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
                    }
                }
            }
        }
    </script>
    <style>
        *, *::before, *::after { font-family: 'Cairo', sans-serif; }
        .ltr-num { direction: ltr; unicode-bidi: isolate; display: inline-block; }
        td.ltr-num, th.ltr-num { display: table-cell; }
        [x-cloak] { display: none !important; }
    </style>
    @livewireStyles
</head>
<body class="min-h-screen bg-sanad-surface text-sanad-slate antialiased">
    @php
        $user = auth()->user();
        $isAr = app()->getLocale() === 'ar';
        $roleLabel = match($user?->role) {
            'admin' => $isAr ? 'مدير النظام' : 'System Admin',
            'organization' => $isAr ? 'لوحة المؤسسة / المبادر' : 'Organization / Initiative Portal',
            'distributor' => $isAr ? 'الموزع الميداني (PWA)' : 'Field Distributor PWA',
            'customer' => $isAr ? 'لوحة الزبون — مشترياتي' : 'Customer Dashboard',
            default => $isAr ? 'لوحة التحكم' : 'Dashboard',
        };
    @endphp

    <div class="min-h-screen flex flex-col lg:flex-row">
        <!-- Dedicated Role Sidebar -->
        <aside class="w-full lg:w-68 lg:w-72 bg-sanad-primaryDark text-white flex flex-col shrink-0 shadow-xl">
            <!-- Brand Header -->
            <div class="p-5 border-b border-white/10">
                <x-brand-logo variant="dark" size="sm" />
            </div>

            <!-- Role-Specific Navigation -->
            <nav class="p-4 flex-1 space-y-1 text-sm font-bold overflow-y-auto">
                @if($user?->isAdmin())
                    @php
                        $currentAdminSection = match(true) {
                            request()->routeIs('admin.orders.show') => 'orders',
                            request()->routeIs('admin.beneficiaries.create') => 'beneficiaries',
                            request()->routeIs('admin.*') => (request()->route('section') ?? 'overview'),
                            default => null,
                        };
                        $undeliveredOrdersBadge = \App\Models\Order::query()
                            ->where('payment_status', 'paid')
                            ->whereNotIn('delivery_status', ['delivered_otp', 'delivered_exception', 'cancelled'])
                            ->count();
                        $undeliveredBlindBadge = \App\Models\Order::query()
                            ->where('payment_status', 'paid')
                            ->where('fulfillment_mode', 'blind_pool')
                            ->whereNotIn('delivery_status', ['delivered_otp', 'delivered_exception', 'cancelled'])
                            ->count();

                        $adminLinkGroups = [
                            [
                                'title' => null,
                                'links' => [
                                    ['section' => 'overview', 'icon' => '⌂', 'label' => $isAr ? 'الرئيسية' : 'Home', 'badge' => 0],
                                ],
                            ],
                            [
                                'title' => $isAr ? 'الطلبات والمستفيدون' : 'Orders & Beneficiaries',
                                'links' => [
                                    ['section' => 'orders',        'icon' => '✓',  'label' => $isAr ? 'الطلبات' : 'Orders', 'badge' => $undeliveredOrdersBadge],
                                    ['section' => 'blind-orders',  'icon' => '🤲', 'label' => $isAr ? 'طلبات لا أعرف عائلة' : 'Blind Pool Orders', 'badge' => $undeliveredBlindBadge],
                                    ['section' => 'beneficiaries', 'icon' => '👨‍👩‍👧‍👦', 'label' => $isAr ? 'سجل الأسر (Blind Pool)' : 'Beneficiary Pool', 'badge' => 0],
                                ],
                            ],
                            [
                                'title' => $isAr ? 'المتجر والتسعير' : 'Catalog & Pricing',
                                'links' => [
                                    ['section' => 'baskets', 'icon' => '🎁', 'label' => $isAr ? 'إدارة السلال' : 'Manage Baskets', 'badge' => 0],
                                    ['section' => 'catalog', 'icon' => '📦', 'label' => $isAr ? 'إدارة الأصناف' : 'Manage Items', 'badge' => 0],
                                    ['section' => 'pricing', 'icon' => '₪',  'label' => $isAr ? 'تسعيرة المحافظات' : 'Delivery Pricing', 'badge' => 0],
                                ],
                            ],
                            [
                                'title' => $isAr ? 'المستخدمون والتواصل' : 'Users & Support',
                                'links' => [
                                    ['section' => 'users',    'icon' => '👥', 'label' => $isAr ? 'حسابات وصلاحيات المستخدمين' : 'Users & Permissions', 'badge' => 0],
                                    ['section' => 'contacts', 'icon' => '✉',  'label' => $isAr ? 'رسائل التواصل' : 'Contact Messages', 'badge' => 0],
                                ],
                            ],
                            [
                                'title' => $isAr ? 'النظام والرقابة' : 'System & Governance',
                                'links' => [
                                    ['section' => 'sms-settings',  'icon' => '⚙',  'label' => $isAr ? 'قوالب SMS والإعدادات' : 'SMS & Settings', 'badge' => 0],
                                    ['section' => 'activity-logs', 'icon' => '📜', 'label' => $isAr ? 'سجل الحركات' : 'Activity Logs', 'badge' => 0],
                                    ['section' => 'backups',       'icon' => '🗄', 'label' => $isAr ? 'النسخ الاحتياطي' : 'Database Backups', 'badge' => 0],
                                ],
                            ],
                        ];
                    @endphp
                    @foreach($adminLinkGroups as $groupIndex => $group)
                        <div class="{{ $groupIndex > 0 ? 'pt-3 mt-2 border-t border-white/10' : '' }} space-y-1">
                            @if(!empty($group['title']))
                                <div class="px-3.5 pb-1 text-[10px] font-black uppercase tracking-wider text-sanad-goldLight/80">
                                    {{ $group['title'] }}
                                </div>
                            @endif
                            @foreach($group['links'] as $link)
                                @php
                                    $href = $link['section'] === 'overview'
                                        ? route('admin.dashboard')
                                        : route('admin.section', ['section' => $link['section']]);
                                    $isActive = $currentAdminSection === $link['section'];
                                @endphp
                                <a href="{{ $href }}" class="flex items-center justify-between gap-2 px-3.5 py-2 rounded-xl transition {{ $isActive ? 'bg-white text-sanad-primaryDark shadow-sm' : 'text-white/85 hover:bg-white/10' }}">
                                    <span class="flex items-center gap-2.5 min-w-0">
                                        <span class="w-5 text-center shrink-0">{{ $link['icon'] }}</span>
                                        <span class="truncate">{{ $link['label'] }}</span>
                                    </span>
                                    @if(($link['badge'] ?? 0) > 0)
                                        <span class="px-2 py-0.5 rounded-full text-[11px] font-black ltr-num shrink-0 bg-sanad-gold text-white shadow-sm">
                                            {{ $link['badge'] }}
                                        </span>
                                    @endif
                                </a>
                            @endforeach
                        </div>
                    @endforeach
                @elseif($user?->isOrganization())
                    <a href="{{ route('organization.campaigns.create') }}" class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl {{ request()->routeIs('organization.campaigns.create') ? 'bg-sanad-gold text-white shadow-sm' : 'bg-sanad-gold/20 text-sanad-goldLight hover:bg-sanad-gold hover:text-white transition' }}">
                        <span>+</span><span>{{ $isAr ? 'إنشاء حملة جديدة' : 'Create Campaign' }}</span>
                    </a>
                    <a href="{{ route('organization.dashboard', ['tab' => 'batches']) }}" class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl {{ request()->routeIs('organization.dashboard') && request('tab', 'batches') === 'batches' ? 'bg-white text-sanad-primaryDark shadow-sm' : 'text-white/85 hover:bg-white/10' }}">
                        <span>▤</span><span>{{ $isAr ? 'الدفعات والحملات' : 'Batches & Campaigns' }}</span>
                    </a>
                    <a href="{{ route('organization.dashboard', ['tab' => 'beneficiaries']) }}" class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl {{ request()->routeIs('organization.dashboard') && request('tab') === 'beneficiaries' ? 'bg-white text-sanad-primaryDark shadow-sm' : 'text-white/85 hover:bg-white/10' }}">
                        <span>✓</span><span>{{ $isAr ? 'المستفيدين وسجل الاستفادة' : 'Beneficiaries & History' }}</span>
                    </a>
                    <a href="{{ route('organization.dashboard', ['tab' => 'candidates']) }}" class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl {{ request()->routeIs('organization.dashboard') && request('tab') === 'candidates' ? 'bg-white text-sanad-primaryDark shadow-sm' : 'text-white/85 hover:bg-white/10' }}">
                        <span>👤</span><span>{{ $isAr ? 'مرشحين للاستفادة' : 'Candidates' }}</span>
                    </a>
                @elseif($user?->isDistributor())
                    <a href="{{ route('distributor.portal') }}" class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl bg-white text-sanad-primaryDark shadow-sm">
                        <span>✓</span><span>{{ $isAr ? 'مهام التسليم (Blind OTP)' : 'Handover Tasks (Blind OTP)' }}</span>
                    </a>
                @elseif($user?->isCustomer())
                    <a href="{{ route('gifts.index') }}" class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl bg-sanad-gold text-white shadow-sm hover:bg-sanad-goldDark transition">
                        <span>+</span><span>{{ $isAr ? 'إهداء جديد' : 'Send New Gift' }}</span>
                    </a>
                    <a href="{{ route('customer.dashboard', ['tab' => 'orders']) }}" class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl {{ request('tab', 'orders') === 'orders' ? 'bg-white text-sanad-primaryDark shadow-sm' : 'text-white/85 hover:bg-white/10' }}">
                        <span>📦</span><span>{{ $isAr ? 'مشترياتي وتتبع الحالة' : 'My Purchases' }}</span>
                    </a>
                    <a href="{{ route('customer.dashboard', ['tab' => 'beneficiaries']) }}" class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl {{ request('tab') === 'beneficiaries' ? 'bg-white text-sanad-primaryDark shadow-sm' : 'text-white/85 hover:bg-white/10' }}">
                        <span>❤</span><span>{{ $isAr ? 'سجل المستفيدين' : 'My Recipients' }}</span>
                    </a>
                @endif

                <div class="pt-4 mt-4 border-t border-white/10 space-y-1.5">
                    <a href="{{ route('home') }}" class="flex items-center gap-2.5 px-3.5 py-2 rounded-xl text-xs text-white/75 hover:bg-white/10 hover:text-white transition">
                        <span>↗</span><span>{{ $isAr ? 'الانتقال إلى الموقع العام' : 'View Public Website' }}</span>
                    </a>
                </div>
            </nav>

            <!-- Sidebar Footer -->
            <div class="p-4 border-t border-white/10 text-center text-[11px] text-white/60 font-semibold ltr-num">
                &copy; {{ date('Y') }} Hadeyati
            </div>
        </aside>

        <!-- Main Workspace -->
        <div class="flex-1 flex flex-col min-w-0">
            <!-- Top Workspace Bar -->
            <header class="bg-white border-b border-sanad-border px-6 py-4 flex flex-wrap items-center justify-between gap-3 sticky top-0 z-30">
                <div>
                    <h1 class="text-lg sm:text-xl font-black text-sanad-primary">{{ $roleLabel }}</h1>
                    <p class="text-xs text-slate-500 font-medium">
                        {{ $isAr ? 'مساحة عمل مخصصة بصلاحيات دورك — هديتي' : 'Dedicated role-based workspace — Hadeyati' }}
                    </p>
                </div>
                <div class="relative" x-data="{ open: false }" @click.outside="open = false">
                    <button type="button" @click="open = !open"
                            class="flex items-center gap-2.5 px-3.5 py-2 rounded-2xl bg-sanad-surface border border-sanad-border hover:border-sanad-primary transition shadow-sm">
                        <span class="w-8 h-8 rounded-xl bg-sanad-primary text-white flex items-center justify-center text-xs font-black shrink-0">
                            {{ mb_substr($user?->name ?? 'U', 0, 1) }}
                        </span>
                        <span class="text-start hidden sm:block">
                            <span class="block text-xs font-extrabold text-sanad-primary leading-tight max-w-[160px] truncate">
                                {{ $user?->organization_name ?? $user?->name }}
                            </span>
                            <span class="block text-[10px] text-slate-500 font-semibold ltr-num max-w-[160px] truncate">
                                {{ $user?->email }}
                            </span>
                        </span>
                        <svg class="w-4 h-4 text-slate-500 transition-transform duration-200" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>

                    <div x-show="open" x-cloak
                         x-transition:enter="transition ease-out duration-150"
                         x-transition:enter-start="opacity-0 scale-95 -translate-y-1"
                         x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                         x-transition:leave="transition ease-in duration-100"
                         x-transition:leave-start="opacity-100 scale-100"
                         x-transition:leave-end="opacity-0 scale-95"
                         class="absolute {{ $isAr ? 'left-0' : 'right-0' }} mt-2 w-56 rounded-2xl bg-white border border-sanad-border shadow-xl py-2 z-50">
                        <div class="px-4 py-2.5 border-b border-sanad-border sm:hidden">
                            <div class="text-xs font-extrabold text-sanad-primary truncate">{{ $user?->organization_name ?? $user?->name }}</div>
                            <div class="text-[11px] text-slate-500 truncate ltr-num">{{ $user?->email }}</div>
                        </div>
                        <a href="{{ route('profile.edit') }}"
                           class="flex items-center gap-2.5 px-4 py-2.5 text-xs font-extrabold text-sanad-slate hover:bg-sanad-primaryLight hover:text-sanad-primary transition">
                            <span>👤</span>
                            <span>{{ $isAr ? 'الملف الشخصي' : 'My Profile' }}</span>
                        </a>
                        <div class="my-1 border-t border-sanad-border"></div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                    class="w-full flex items-center gap-2.5 px-4 py-2.5 text-xs font-extrabold text-red-600 hover:bg-red-50 transition text-start">
                                <span>↪</span>
                                <span>{{ $isAr ? 'تسجيل الخروج' : 'Sign Out' }}</span>
                            </button>
                        </form>
                    </div>
                </div>
            </header>

            @if(session('status'))
                <div class="px-6 pt-4">
                    <div class="rounded-2xl bg-sanad-emeraldLight border border-sanad-emerald/35 text-sanad-emeraldDark px-4 py-3 text-sm font-bold">
                        ✓ {{ session('status') }}
                    </div>
                </div>
            @endif

            <main class="p-6 flex-1">
                {{ $slot ?? '' }}
                @yield('content')
            </main>
        </div>
    </div>

    @livewireScripts
</body>
</html>
