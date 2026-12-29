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
<body class="min-h-screen bg-[#F3F6F6] text-sanad-slate antialiased flex flex-col">
    @php
        $user = auth()->user();
        $isAr = app()->getLocale() === 'ar';
        $roleLabel = match($user?->role) {
            'admin' => $isAr ? 'مدير النظام' : 'System Admin',
            'organization' => $isAr ? 'بوابة المؤسسة / المبادر' : 'Organization Portal',
            'distributor' => $isAr ? 'نقطة التوزيع (السوبرماركت)' : 'Distribution Point (Supermarket)',
            'customer' => $isAr ? 'لوحة المشتريات' : 'Customer Dashboard',
            default => $isAr ? 'لوحة التحكم' : 'Dashboard',
        };

        $isProfilePage = request()->routeIs('profile.edit');

        // Build Odoo Modules per Role (Unified Icon Color)
        $odooModules = [];
        $activeModuleKey = null;
        $isOdooLauncher = false;
        $appsHomeHref = route('home');

        if ($user?->isAdmin()) {
            $appsHomeHref = route('admin.dashboard');
            $currentAdminSection = match(true) {
                request()->routeIs('admin.orders.show') => 'orders',
                request()->routeIs('admin.beneficiaries.create') => 'beneficiaries',
                request()->routeIs('admin.users.*') => 'users',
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
            $newTicketsBadge = \App\Models\ContactMessage::query()->where('status', 'new')->count();

            $odooModules = [
                'orders' => [
                    'title' => $isAr ? 'إدارة الطلبات' : 'Orders Management',
                    'desc' => $isAr ? 'جميع الطلبات والأسر المرشحة' : 'All Orders & Nominated Families',
                    'icon' => '📦',
                    'color' => 'from-[#0F6A5F] to-[#0A4D45]',
                    'badge' => $undeliveredOrdersBadge,
                    'href' => route('admin.section', ['section' => 'orders']),
                    'links' => array_values(array_filter([
                        $user->hasPermission('admin.orders')        ? ['href' => route('admin.section', ['section' => 'orders']),        'active' => in_array($currentAdminSection, ['orders', 'blind-orders'], true), 'icon' => '✓',  'label' => $isAr ? 'الطلبات' : 'Orders', 'badge' => $undeliveredOrdersBadge] : null,
                        $user->hasPermission('admin.beneficiaries') ? ['href' => route('admin.section', ['section' => 'beneficiaries']), 'active' => $currentAdminSection === 'beneficiaries', 'icon' => '👨‍👩‍👧‍👦', 'label' => $isAr ? 'الأسر المرشحة' : 'Nominated Families', 'badge' => 0] : null,
                    ])),
                ],
                'catalog' => [
                    'title' => $isAr ? 'إدارة الأصناف والسلال' : 'Items & Baskets',
                    'desc' => $isAr ? 'السلال، الأصناف الفردية، التصنيفات، التسعير' : 'Baskets, Products, Categories & Pricing',
                    'icon' => '🎁',
                    'color' => 'from-[#0F6A5F] to-[#0A4D45]',
                    'badge' => 0,
                    'href' => route('admin.section', ['section' => 'baskets']),
                    'links' => array_values(array_filter([
                        $user->hasPermission('admin.baskets')    ? ['href' => route('admin.section', ['section' => 'baskets']),    'active' => $currentAdminSection === 'baskets',    'icon' => '🎁', 'label' => $isAr ? 'إدارة السلال' : 'Manage Baskets', 'badge' => 0] : null,
                        $user->hasPermission('admin.catalog')    ? ['href' => route('admin.section', ['section' => 'catalog']),    'active' => $currentAdminSection === 'catalog',    'icon' => '📦', 'label' => $isAr ? 'إدارة الأصناف' : 'Manage Items', 'badge' => 0] : null,
                        $user->hasPermission('admin.categories') ? ['href' => route('admin.section', ['section' => 'categories']), 'active' => $currentAdminSection === 'categories', 'icon' => '🏷', 'label' => $isAr ? 'إدارة التصنيفات' : 'Manage Categories', 'badge' => 0] : null,
                        $user->hasPermission('admin.pricing')    ? ['href' => route('admin.section', ['section' => 'pricing']),    'active' => $currentAdminSection === 'pricing',    'icon' => '₪',  'label' => $isAr ? 'تسعيرة المحافظات' : 'Delivery Pricing', 'badge' => 0] : null,
                    ])),
                ],
                'users' => [
                    'title' => $isAr ? 'إدارة المستخدمين' : 'Users & Support',
                    'desc' => $isAr ? 'الحسابات والصلاحيات ورسائل التواصل' : 'Accounts, Permissions & Contact Tickets',
                    'icon' => '👥',
                    'color' => 'from-[#0F6A5F] to-[#0A4D45]',
                    'badge' => $newTicketsBadge,
                    'href' => route('admin.section', ['section' => 'users']),
                    'links' => array_values(array_filter([
                        $user->hasPermission('admin.users')    ? ['href' => route('admin.section', ['section' => 'users']),    'active' => $currentAdminSection === 'users',    'icon' => '👥', 'label' => $isAr ? 'حسابات وصلاحيات المستخدمين' : 'Users & Permissions', 'badge' => 0] : null,
                        $user->hasPermission('admin.contacts') ? ['href' => route('admin.section', ['section' => 'contacts']), 'active' => $currentAdminSection === 'contacts', 'icon' => '✉',  'label' => $isAr ? 'رسائل التواصل' : 'Contact Messages', 'badge' => $newTicketsBadge] : null,
                    ])),
                ],
                'system' => [
                    'title' => $isAr ? 'النظام والرقابة' : 'System & Governance',
                    'desc' => $isAr ? 'قوالب SMS، سجل الحركات، النسخ الاحتياطي' : 'SMS Settings, Activity Logs & Backups',
                    'icon' => '⚙',
                    'color' => 'from-[#0F6A5F] to-[#0A4D45]',
                    'badge' => 0,
                    'href' => route('admin.section', ['section' => 'sms-settings']),
                    'links' => array_values(array_filter([
                        $user->hasPermission('admin.sms_settings')  ? ['href' => route('admin.section', ['section' => 'sms-settings']),  'active' => $currentAdminSection === 'sms-settings',  'icon' => '⚙',  'label' => $isAr ? 'قوالب SMS والإعدادات' : 'SMS & Settings', 'badge' => 0] : null,
                        $user->hasPermission('admin.activity_logs') ? ['href' => route('admin.section', ['section' => 'activity-logs']), 'active' => $currentAdminSection === 'activity-logs', 'icon' => '📜', 'label' => $isAr ? 'سجل الحركات' : 'Activity Logs', 'badge' => 0] : null,
                        $user->hasPermission('admin.backups')       ? ['href' => route('admin.section', ['section' => 'backups']),       'active' => $currentAdminSection === 'backups',       'icon' => '🗄', 'label' => $isAr ? 'النسخ الاحتياطي' : 'Database Backups', 'badge' => 0] : null,
                    ])),
                ],
            ];

            $activeModuleKey = match($currentAdminSection) {
                'orders', 'blind-orders', 'beneficiaries' => 'orders',
                'baskets', 'catalog', 'categories', 'pricing' => 'catalog',
                'users', 'contacts' => 'users',
                'sms-settings', 'activity-logs', 'backups' => 'system',
                default => null,
            };
            $isOdooLauncher = ($currentAdminSection === 'overview' && !$isProfilePage);
        } elseif ($user?->isOrganization()) {
            $appsHomeHref = route('organization.dashboard');
            $orgTab = request('tab');
            $isCreateCampaign = request()->routeIs('organization.campaigns.create');
            $isShowBatch = request()->routeIs('organization.batches.show');
            $isCreateCandidate = request()->routeIs('organization.candidates.create');
            $isOdooLauncher = request()->routeIs('organization.dashboard') && !in_array($orgTab, ['batches', 'beneficiaries', 'candidates'], true);

            $odooModules = [
                'campaigns' => [
                    'title' => $isAr ? 'إدارة الحملات' : 'Campaigns Management',
                    'desc' => $isAr ? 'عرض كافة الحملات وإنشاء حملة توزيع جديدة' : 'View all campaigns and create new ones',
                    'icon' => '▤',
                    'color' => 'from-[#0F6A5F] to-[#0A4D45]',
                    'badge' => 0,
                    'href' => route('organization.dashboard', ['tab' => 'batches']),
                    'links' => [
                        ['href' => route('organization.dashboard', ['tab' => 'batches']), 'active' => $isShowBatch || (!$isCreateCampaign && !$isCreateCandidate && !$isOdooLauncher && $orgTab === 'batches'), 'icon' => '▤', 'label' => $isAr ? 'إدارة الحملات' : 'Manage Campaigns', 'badge' => 0],
                        ['href' => route('organization.campaigns.create'), 'active' => $isCreateCampaign, 'icon' => '+', 'label' => $isAr ? 'إنشاء حملة جديدة' : 'Create Campaign', 'badge' => 0],
                    ],
                ],
                'beneficiaries' => [
                    'title' => $isAr ? 'المستفيدون والمرشحون' : 'Beneficiaries & Candidates',
                    'desc' => $isAr ? 'سجل الاستفادة السابق والأسر المرشحة' : 'Benefit history & nominated candidates',
                    'icon' => '👨‍👩‍👧‍👦',
                    'color' => 'from-[#0F6A5F] to-[#0A4D45]',
                    'badge' => 0,
                    'href' => route('organization.dashboard', ['tab' => 'beneficiaries']),
                    'links' => [
                        ['href' => route('organization.dashboard', ['tab' => 'beneficiaries']), 'active' => !$isOdooLauncher && !$isShowBatch && !$isCreateCandidate && $orgTab === 'beneficiaries', 'icon' => '✓', 'label' => $isAr ? 'المستفيدون وسجل الاستفادة' : 'Beneficiaries & History', 'badge' => 0],
                        ['href' => route('organization.dashboard', ['tab' => 'candidates']), 'active' => !$isOdooLauncher && !$isShowBatch && !$isCreateCandidate && $orgTab === 'candidates', 'icon' => '👤', 'label' => $isAr ? 'المرشحون للاستفادة' : 'Candidates', 'badge' => 0],
                        ['href' => route('organization.candidates.create'), 'active' => $isCreateCandidate, 'icon' => '+', 'label' => $isAr ? 'إضافة مرشح / Excel' : 'Add Candidate / Excel', 'badge' => 0],
                    ],
                ],
            ];

            if (!$isOdooLauncher && !$isProfilePage) {
                $activeModuleKey = ($isCreateCampaign || $isShowBatch || $orgTab === 'batches') ? 'campaigns' : 'beneficiaries';
            }
        } elseif ($user?->isDistributor()) {
            $appsHomeHref = route('distributor.portal');
            $isOdooLauncher = false;

            $pendingDistOrdersBadge = \App\Models\Order::query()
                ->where('payment_status', 'paid')
                ->where('distributor_id', $user->id)
                ->where('delivery_status', 'out_for_delivery')
                ->where(function ($q) {
                    if (\Illuminate\Support\Facades\Schema::hasColumn('orders', 'delivery_method')) {
                        $q->whereNull('delivery_method')
                            ->orWhere('delivery_method', '!=', 'parcel_delivery');
                    }
                })
                ->count();

            $odooModules = [
                'deliveries' => [
                    'title' => $isAr ? 'الطلبات' : 'Orders',
                    'desc' => $isAr ? 'استقبال الطلبات الجديدة وتأكيد التسليم وإرسال رسائل التذكير' : 'Receive orders, verify OTP handover & send SMS reminders',
                    'icon' => '📦',
                    'color' => 'from-[#0F6A5F] to-[#0A4D45]',
                    'badge' => $pendingDistOrdersBadge,
                    'href' => route('distributor.portal'),
                    'links' => [
                        ['href' => route('distributor.portal'), 'active' => request()->routeIs('distributor.portal'), 'icon' => '📦', 'label' => $isAr ? 'الطلبات' : 'Orders', 'badge' => $pendingDistOrdersBadge],
                        ['href' => route('distributor.sms'), 'active' => request()->routeIs('distributor.sms'), 'icon' => '✉', 'label' => $isAr ? 'إرسال رسائل SMS' : 'Send SMS Reminders', 'badge' => 0],
                    ],
                ],
            ];

            if (!$isProfilePage) {
                $activeModuleKey = 'deliveries';
            }
        } elseif ($user?->isCustomer()) {
            $appsHomeHref = route('customer.dashboard', ['tab' => 'orders']);
            $custTab = request('tab', 'orders');
            $odooModules = [
                'purchases' => [
                    'title' => $isAr ? 'مشترياتي وهداياي' : 'My Gifts & Purchases',
                    'desc' => $isAr ? 'تتبع حالة الطلبات وسجل المستفيدين' : 'Track orders and saved recipients',
                    'icon' => '🎁',
                    'color' => 'from-[#0F6A5F] to-[#0A4D45]',
                    'badge' => 0,
                    'href' => route('customer.dashboard', ['tab' => 'orders']),
                    'links' => [
                        ['href' => route('customer.dashboard', ['tab' => 'orders']), 'active' => $custTab === 'orders' && !$isProfilePage, 'icon' => '📦', 'label' => $isAr ? 'مشترياتي وتتبع الحالة' : 'My Purchases', 'badge' => 0],
                        ['href' => route('customer.dashboard', ['tab' => 'beneficiaries']), 'active' => $custTab === 'beneficiaries' && !$isProfilePage, 'icon' => '❤', 'label' => $isAr ? 'سجل المستفيدين' : 'My Recipients', 'badge' => 0],
                    ],
                ],
            ];
            if (!$isProfilePage) {
                $activeModuleKey = 'purchases';
            }
        }

        $activeModule = ($activeModuleKey && isset($odooModules[$activeModuleKey])) ? $odooModules[$activeModuleKey] : null;
    @endphp

    <!-- ==================== ODOO-STYLE TOP NAVIGATION BAR ==================== -->
    <header class="bg-sanad-primaryDark text-white border-b border-white/10 px-4 sm:px-6 h-16 flex items-center justify-between gap-3 sticky top-0 z-40 shadow-md">
        <!-- Start: Odoo 9-Dot App Grid Button + Brand -->
        <div class="flex items-center gap-3 min-w-0">
            <a href="{{ $appsHomeHref }}"
               title="{{ $isAr ? 'الرئيسية — جميع الأقسام' : 'Apps Home' }}"
               class="w-10 h-10 rounded-xl flex items-center justify-center transition {{ $isOdooLauncher ? 'bg-sanad-gold text-white shadow-sm' : 'bg-white/10 hover:bg-white/20 text-white' }}">
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor">
                    <rect x="3" y="3" width="4.5" height="4.5" rx="1"/>
                    <rect x="9.75" y="3" width="4.5" height="4.5" rx="1"/>
                    <rect x="16.5" y="3" width="4.5" height="4.5" rx="1"/>
                    <rect x="3" y="9.75" width="4.5" height="4.5" rx="1"/>
                    <rect x="9.75" y="9.75" width="4.5" height="4.5" rx="1"/>
                    <rect x="16.5" y="9.75" width="4.5" height="4.5" rx="1"/>
                    <rect x="3" y="16.5" width="4.5" height="4.5" rx="1"/>
                    <rect x="9.75" y="16.5" width="4.5" height="4.5" rx="1"/>
                    <rect x="16.5" y="16.5" width="4.5" height="4.5" rx="1"/>
                </svg>
            </a>

            <div class="h-7 w-px bg-white/15 hidden sm:block"></div>

            <!-- Brand Logo -->
            <a href="{{ $appsHomeHref }}" class="shrink-0">
                <x-brand-logo variant="dark" size="sm" />
            </a>
        </div>

        <!-- End: User Profile Dropdown -->
        <div class="flex items-center gap-2.5 shrink-0">
            <div class="relative" x-data="{ open: false }" @click.outside="open = false">
                <button type="button" @click="open = !open"
                        class="flex items-center gap-2.5 px-3 py-1.5 rounded-2xl bg-white/10 border border-white/15 hover:bg-white/20 transition">
                    <span class="w-8 h-8 rounded-xl bg-sanad-gold text-white flex items-center justify-center text-xs font-black shrink-0 shadow-sm">
                        {{ mb_substr($user?->name ?? 'U', 0, 1) }}
                    </span>
                    <span class="text-start hidden sm:block">
                        <span class="block text-xs font-extrabold text-white leading-tight max-w-[150px] truncate">
                            {{ $user?->organization_name ?? $user?->name }}
                        </span>
                        <span class="block text-[10px] text-white/70 font-semibold max-w-[150px] truncate">
                            {{ $roleLabel }}
                        </span>
                    </span>
                    <svg class="w-4 h-4 text-white/75 transition-transform duration-200" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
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
                     class="absolute {{ $isAr ? 'left-0' : 'right-0' }} mt-2 w-56 rounded-2xl bg-white text-sanad-slate border border-sanad-border shadow-xl py-2 z-50">
                    <div class="px-4 py-2.5 border-b border-sanad-border">
                        <div class="text-xs font-extrabold text-sanad-primary truncate">{{ $user?->organization_name ?? $user?->name }}</div>
                        <div class="text-[11px] text-slate-500 truncate ltr-num">{{ $user?->email }}</div>
                    </div>
                    <a href="{{ route('profile.edit') }}"
                       class="flex items-center gap-2.5 px-4 py-2.5 text-xs font-extrabold text-sanad-slate hover:bg-sanad-primaryLight hover:text-sanad-primary transition">
                        <span>👤</span>
                        <span>{{ $isAr ? 'الملف الشخصي' : 'My Profile' }}</span>
                    </a>
                    <a href="{{ route('home') }}"
                       class="md:hidden flex items-center gap-2.5 px-4 py-2.5 text-xs font-extrabold text-sanad-slate hover:bg-sanad-primaryLight hover:text-sanad-primary transition">
                        <span>↗</span>
                        <span>{{ $isAr ? 'الموقع العام' : 'Public Site' }}</span>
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
        </div>
    </header>

    <!-- ==================== BODY: MODULE SIDEBAR + WORKSPACE ==================== -->
    <div class="flex-1 flex flex-col lg:flex-row min-h-0">
        @if($activeModule && !$isOdooLauncher)
            <!-- Dedicated Per-Module Right Sidebar (Original Dark Teal Theme) -->
            <aside class="w-full lg:w-64 bg-sanad-primaryDark text-white flex flex-col shrink-0 shadow-xl">
                <!-- Active Module Header -->
                <div class="p-4 border-b border-white/10 bg-black/15">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-white/15 border border-white/20 flex items-center justify-center text-lg shrink-0">
                            {{ $activeModule['icon'] }}
                        </div>
                        <div class="min-w-0">
                            <div class="text-sm font-black text-white truncate">{{ $activeModule['title'] }}</div>
                            <div class="text-[11px] text-white/70 truncate">{{ $roleLabel }}</div>
                        </div>
                    </div>
                </div>

                <!-- Module-Only Navigation Links -->
                <nav class="p-3.5 flex-1 space-y-1 text-sm font-bold overflow-y-auto">
                    @foreach($activeModule['links'] as $link)
                        <a href="{{ $link['href'] }}"
                           class="flex items-center justify-between gap-2 px-3.5 py-2.5 rounded-xl transition {{ $link['active'] ? 'bg-white text-sanad-primaryDark shadow-sm' : 'text-white/85 hover:bg-white/10' }}">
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
                </nav>

                <!-- Sidebar Footer -->
                <div class="p-4 border-t border-white/10 text-center text-[11px] text-white/60 font-semibold ltr-num">
                    &copy; {{ date('Y') }} Hadeyati
                </div>
            </aside>
        @endif

        <!-- Main Workspace -->
        <div class="flex-1 flex flex-col min-w-0">
            @if(session('status'))
                <div class="px-6 pt-5">
                    <div class="rounded-2xl bg-sanad-emeraldLight border border-sanad-emerald/35 text-sanad-emeraldDark px-4 py-3 text-sm font-bold">
                        ✓ {{ session('status') }}
                    </div>
                </div>
            @endif

            <main class="p-5 sm:p-6 flex-1">
                @if($isOdooLauncher && !$user?->isAdmin())
                    <!-- Unified ERP Module Portal Grid (4 Compact Cards per Row) -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                        @foreach($odooModules as $mod)
                            <a href="{{ $mod['href'] }}"
                               class="group bg-white rounded-2xl border border-slate-200/90 p-4 shadow-sm hover:border-sanad-primary hover:shadow-lg hover:shadow-sanad-primary/10 transition-all duration-200 flex flex-col justify-between gap-3">
                                <div class="space-y-3">
                                    <div class="flex items-start justify-between gap-2">
                                        <div class="relative w-10 h-10 rounded-xl bg-sanad-primaryLight border border-sanad-primary/20 text-sanad-primary group-hover:bg-sanad-primary group-hover:text-white group-hover:border-sanad-primary flex items-center justify-center text-lg transition-colors duration-200 shrink-0">
                                            {{ $mod['icon'] }}
                                        </div>
                                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-extrabold bg-sanad-primaryLight border border-sanad-primary/20 text-sanad-primary">
                                            <span class="w-1.5 h-1.5 rounded-full bg-sanad-primary"></span>
                                            <span>{{ $isAr ? 'نشط' : 'Active' }}</span>
                                        </span>
                                    </div>
                                    <div>
                                        <div class="text-sm sm:text-base font-black text-slate-900 group-hover:text-sanad-primary transition-colors">{{ $mod['title'] }}</div>
                                        <p class="text-[11px] text-slate-500 mt-1 font-medium leading-relaxed line-clamp-2">{{ $mod['desc'] }}</p>
                                    </div>
                                </div>
                                <div class="pt-3 border-t border-slate-100 flex items-center justify-between gap-2">
                                    <span class="text-[11px] font-extrabold text-sanad-primary">{{ $isAr ? 'دخول المنظومة' : 'Enter Module' }}</span>
                                    <span class="w-7 h-7 rounded-full bg-sanad-primaryLight text-sanad-primary group-hover:bg-sanad-primary group-hover:text-white flex items-center justify-center transition-colors duration-200">
                                        <svg class="w-3.5 h-3.5 {{ $isAr ? '' : 'rotate-180' }}" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 12H5m0 0l6 6m-6-6l6-6"/>
                                        </svg>
                                    </span>
                                </div>
                            </a>
                        @endforeach

                        <a href="{{ route('profile.edit') }}"
                           class="group bg-white rounded-2xl border border-slate-200/90 p-4 shadow-sm hover:border-sanad-primary hover:shadow-lg hover:shadow-sanad-primary/10 transition-all duration-200 flex flex-col justify-between gap-3">
                            <div class="space-y-3">
                                <div class="flex items-start justify-between gap-2">
                                    <div class="w-10 h-10 rounded-xl bg-sanad-primaryLight border border-sanad-primary/20 text-sanad-primary group-hover:bg-sanad-primary group-hover:text-white group-hover:border-sanad-primary flex items-center justify-center transition-colors duration-200 shrink-0">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                        </svg>
                                    </div>
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-extrabold bg-sanad-primaryLight border border-sanad-primary/20 text-sanad-primary">
                                        <span class="w-1.5 h-1.5 rounded-full bg-sanad-primary"></span>
                                        <span>{{ $isAr ? 'نشط' : 'Active' }}</span>
                                    </span>
                                </div>
                                <div>
                                    <div class="text-sm sm:text-base font-black text-slate-900 group-hover:text-sanad-primary transition-colors">{{ $isAr ? 'الملف الشخصي' : 'My Profile' }}</div>
                                    <p class="text-[11px] text-slate-500 mt-1 font-medium leading-relaxed line-clamp-2">{{ $isAr ? 'تحديث بيانات الحساب، الجوال، وكلمة المرور.' : 'Update account details, phone, and password.' }}</p>
                                </div>
                            </div>
                            <div class="pt-3 border-t border-slate-100 flex items-center justify-between gap-2">
                                <span class="text-[11px] font-extrabold text-sanad-primary">{{ $isAr ? 'دخول المنظومة' : 'Open Profile' }}</span>
                                <span class="w-7 h-7 rounded-full bg-sanad-primaryLight text-sanad-primary group-hover:bg-sanad-primary group-hover:text-white flex items-center justify-center transition-colors duration-200">
                                    <svg class="w-3.5 h-3.5 {{ $isAr ? '' : 'rotate-180' }}" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 12H5m0 0l6 6m-6-6l6-6"/>
                                    </svg>
                                </span>
                            </div>
                        </a>
                    </div>
                @else
                    {{ $slot ?? '' }}
                    @yield('content')
                @endif
            </main>
        </div>
    </div>

    @livewireScripts
</body>
</html>
