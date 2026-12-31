<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <meta name="theme-color" content="#0A4D45">
    <link rel="icon" type="image/png" href="{{ asset('images/logo-hadeyati.png') }}?v=4">
    <link rel="apple-touch-icon" href="{{ asset('images/logo-hadeyati.png') }}?v=4">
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
                request()->routeIs('admin.campaigns.show') => 'campaigns',
                request()->routeIs('admin.accounts.transactions') => 'accounts-transactions',
                request()->routeIs('admin.accounts*') => 'accounts',
                request()->routeIs('admin.beneficiaries.create') => 'beneficiaries',
                request()->routeIs('admin.users.*') => 'users',
                request()->routeIs('admin.*') => (request()->route('section') ?? 'overview'),
                default => null,
            };

            $sidebarBadges = \Illuminate\Support\Facades\Cache::remember('hadeyati_admin_sidebar_badges', 20, function () {
                return [
                    'orders' => \App\Models\Order::query()
                        ->whereNull('organization_batch_id')
                        ->where('payment_status', 'paid')
                        ->whereNotIn('delivery_status', ['delivered_otp', 'delivered_exception', 'cancelled'])
                        ->count(),
                    'campaigns' => \App\Models\OrganizationBatch::query()
                        ->whereNotIn('status', ['completed', 'draft'])
                        ->count(),
                    'incomplete' => \Illuminate\Support\Facades\Schema::hasTable('cart_items')
                        ? \App\Models\CartItem::query()->where('status', \App\Models\CartItem::STATUS_UNPAID)->count()
                        : 0,
                    'blind' => \App\Models\Order::query()
                        ->where('payment_status', 'paid')
                        ->where('fulfillment_mode', 'blind_pool')
                        ->whereNotIn('delivery_status', ['delivered_otp', 'delivered_exception', 'cancelled'])
                        ->count(),
                    'tickets' => \App\Models\ContactMessage::query()->where('status', 'new')->count(),
                ];
            });
            $undeliveredOrdersBadge = $sidebarBadges['orders'];
            $orgCampaignsBadge = $sidebarBadges['campaigns'];
            $incompleteOrdersBadge = $sidebarBadges['incomplete'];
            $undeliveredBlindBadge = $sidebarBadges['blind'];
            $newTicketsBadge = $sidebarBadges['tickets'];

            $odooModules = [
                'orders' => [
                    'title' => $isAr ? 'إدارة الطلبات' : 'Orders Management',
                    'desc' => $isAr ? 'جميع الطلبات والأسر المرشحة' : 'All Orders & Nominated Families',
                    'icon' => 'orders',
                    'color' => 'from-[#0F6A5F] to-[#0A4D45]',
                    'badge' => $undeliveredOrdersBadge,
                    'href' => route('admin.section', ['section' => 'orders']),
                    'links' => array_values(array_filter([
                        $user->hasPermission('admin.orders')        ? ['href' => route('admin.section', ['section' => 'orders']),            'active' => in_array($currentAdminSection, ['orders', 'blind-orders'], true), 'icon' => 'orders',   'label' => $isAr ? 'الطلبات' : 'Orders', 'badge' => $undeliveredOrdersBadge] : null,
                        $user->hasPermission('admin.orders')        ? ['href' => route('admin.section', ['section' => 'incomplete-orders']), 'active' => $currentAdminSection === 'incomplete-orders', 'icon' => 'cart',     'label' => $isAr ? 'طلبات غير مكتملة' : 'Incomplete Orders', 'badge' => $incompleteOrdersBadge] : null,
                        $user->hasPermission('admin.beneficiaries') ? ['href' => route('admin.section', ['section' => 'beneficiaries']),     'active' => $currentAdminSection === 'beneficiaries', 'icon' => 'families', 'label' => $isAr ? 'الأسر المرشحة' : 'Nominated Families', 'badge' => 0] : null,
                    ])),
                ],
                'campaigns' => [
                    'title' => $isAr ? 'حملات المؤسسات' : 'Organization Campaigns',
                    'desc' => $isAr ? 'مسودات وحملات المؤسسات واعتماد الدفع والتسليم' : 'Org drafts, campaigns, payments & delivery',
                    'icon' => 'campaigns',
                    'color' => 'from-[#0F6A5F] to-[#0A4D45]',
                    'badge' => $orgCampaignsBadge,
                    'href' => route('admin.section', ['section' => 'campaigns']),
                    'links' => array_values(array_filter([
                        $user->hasPermission('admin.orders') ? ['href' => route('admin.section', ['section' => 'campaigns']),              'active' => $currentAdminSection === 'campaigns',              'icon' => 'campaigns', 'label' => $isAr ? 'حملات المؤسسات' : 'Organization Campaigns', 'badge' => $orgCampaignsBadge] : null,
                        $user->hasPermission('admin.orders') ? ['href' => route('admin.section', ['section' => 'campaign-beneficiaries']), 'active' => $currentAdminSection === 'campaign-beneficiaries', 'icon' => 'families',  'label' => $isAr ? 'المستفيدين' : 'Beneficiaries',              'badge' => 0] : null,
                    ])),
                ],
                'accounts' => [
                    'title' => $isAr ? 'إدارة الحسابات' : 'Accounts & Settlements',
                    'desc' => $isAr ? 'دفعات تجار الجملة والموزعين وكشوف الحساب' : 'Wholesaler & Distributor Payments & Statements',
                    'icon' => 'pricing',
                    'color' => 'from-[#0F6A5F] to-[#0A4D45]',
                    'badge' => 0,
                    'href' => route('admin.accounts'),
                    'links' => array_values(array_filter([
                        $user->hasPermission('admin.accounts') ? ['href' => route('admin.accounts'),              'active' => $currentAdminSection === 'accounts',              'icon' => 'pricing', 'label' => $isAr ? 'حسابات التجار والموزعين' : 'Merchants & Distributors', 'badge' => 0] : null,
                        $user->hasPermission('admin.accounts') ? ['href' => route('admin.accounts.transactions'), 'active' => $currentAdminSection === 'accounts-transactions', 'icon' => 'logs',    'label' => $isAr ? 'سجل الدفعات والحركات' : 'Transactions Ledger',          'badge' => 0] : null,
                    ])),
                ],
                'catalog' => [
                    'title' => $isAr ? 'إدارة الأصناف والسلال' : 'Items & Baskets',
                    'desc' => $isAr ? 'السلال، الأصناف الفردية، التصنيفات، التسعير' : 'Baskets, Products, Categories & Pricing',
                    'icon' => 'baskets',
                    'color' => 'from-[#0F6A5F] to-[#0A4D45]',
                    'badge' => 0,
                    'href' => route('admin.section', ['section' => 'baskets']),
                    'links' => array_values(array_filter([
                        $user->hasPermission('admin.baskets')    ? ['href' => route('admin.section', ['section' => 'baskets']),    'active' => $currentAdminSection === 'baskets',    'icon' => 'baskets',    'label' => $isAr ? 'إدارة السلال' : 'Manage Baskets', 'badge' => 0] : null,
                        $user->hasPermission('admin.catalog')    ? ['href' => route('admin.section', ['section' => 'catalog']),    'active' => $currentAdminSection === 'catalog',    'icon' => 'catalog',    'label' => $isAr ? 'إدارة الأصناف' : 'Manage Items', 'badge' => 0] : null,
                        $user->hasPermission('admin.categories') ? ['href' => route('admin.section', ['section' => 'categories']), 'active' => $currentAdminSection === 'categories', 'icon' => 'categories', 'label' => $isAr ? 'إدارة التصنيفات' : 'Manage Categories', 'badge' => 0] : null,
                        $user->hasPermission('admin.pricing')    ? ['href' => route('admin.section', ['section' => 'pricing']),    'active' => $currentAdminSection === 'pricing',    'icon' => 'pricing',    'label' => $isAr ? 'تسعيرة المحافظات' : 'Delivery Pricing', 'badge' => 0] : null,
                    ])),
                ],
                'system' => [
                    'title' => $isAr ? 'النظام والرقابة' : 'System & Governance',
                    'desc' => $isAr ? 'المستخدمون والصلاحيات، رسائل التواصل، قوالب SMS، سجل الحركات، والنسخ الاحتياطي' : 'Users, Permissions, Messages, SMS, Logs & Backups',
                    'icon' => 'settings',
                    'color' => 'from-[#0F6A5F] to-[#0A4D45]',
                    'badge' => $newTicketsBadge,
                    'href' => route('admin.section', ['section' => 'users']),
                    'links' => array_values(array_filter([
                        $user->hasPermission('admin.users')         ? ['href' => route('admin.section', ['section' => 'users']),         'active' => $currentAdminSection === 'users' && !$isProfilePage,    'icon' => 'users',    'label' => $isAr ? 'حسابات المستخدمين' : 'Users & Permissions', 'badge' => 0] : null,
                        $user->hasPermission('admin.contacts')      ? ['href' => route('admin.section', ['section' => 'contacts']),      'active' => $currentAdminSection === 'contacts' && !$isProfilePage, 'icon' => 'messages', 'label' => $isAr ? 'رسائل التواصل' : 'Contact Messages', 'badge' => $newTicketsBadge] : null,
                        $user->hasPermission('admin.sms_settings')  ? ['href' => route('admin.section', ['section' => 'sms-settings']),  'active' => $currentAdminSection === 'sms-settings' && !$isProfilePage,  'icon' => 'settings', 'label' => $isAr ? 'قوالب SMS والإعدادات' : 'SMS & Settings', 'badge' => 0] : null,
                        $user->hasPermission('admin.activity_logs') ? ['href' => route('admin.section', ['section' => 'activity-logs']), 'active' => $currentAdminSection === 'activity-logs' && !$isProfilePage, 'icon' => 'logs',     'label' => $isAr ? 'سجل الحركات' : 'Activity Logs', 'badge' => 0] : null,
                        $user->hasPermission('admin.backups')       ? ['href' => route('admin.section', ['section' => 'backups']),       'active' => $currentAdminSection === 'backups' && !$isProfilePage,       'icon' => 'backups',  'label' => $isAr ? 'النسخ الاحتياطي' : 'Database Backups', 'badge' => 0] : null,
                    ])),
                    'bottom_links' => [
                        ['href' => route('profile.edit'), 'active' => $isProfilePage, 'icon' => 'profile', 'label' => $isAr ? 'الملف الشخصي' : 'My Profile', 'badge' => 0],
                    ],
                ],
            ];

            $activeModuleKey = $isProfilePage ? 'system' : match($currentAdminSection) {
                'orders', 'incomplete-orders', 'blind-orders', 'beneficiaries' => 'orders',
                'campaigns', 'campaign-beneficiaries' => 'campaigns',
                'baskets', 'catalog', 'categories', 'pricing' => 'catalog',
                'accounts', 'accounts-transactions' => 'accounts',
                'users', 'contacts', 'sms-settings', 'activity-logs', 'backups' => 'system',
                default => null,
            };
            $isOdooLauncher = ($currentAdminSection === 'overview' && !$isProfilePage);
        } elseif ($user?->isOrganization()) {
            $appsHomeHref = route('organization.batches');
            $isBatchesActive = request()->routeIs('organization.batches', 'organization.batches.show', 'organization.campaigns.create')
                || (request()->routeIs('organization.dashboard') && !in_array(request('tab'), ['beneficiaries', 'candidates'], true));
            $isBeneficiariesActive = request()->routeIs('organization.beneficiaries', 'organization.candidates.create')
                || (request()->routeIs('organization.dashboard') && in_array(request('tab'), ['beneficiaries', 'candidates'], true));
            $isOdooLauncher = false;

            $odooModules = [
                'organization' => [
                    'title' => $isAr ? 'بوابة المؤسسة' : 'Organization Portal',
                    'desc' => $isAr ? 'إدارة الحملات وإدارة المستفيدين' : 'Manage Campaigns & Beneficiaries',
                    'icon' => 'org',
                    'color' => 'from-[#0F6A5F] to-[#0A4D45]',
                    'badge' => 0,
                    'href' => route('organization.batches'),
                    'links' => [
                        ['href' => route('organization.batches'), 'active' => $isBatchesActive && !$isProfilePage, 'icon' => 'campaigns', 'label' => $isAr ? 'إدارة الحملات' : 'Manage Campaigns', 'badge' => 0],
                        ['href' => route('organization.beneficiaries'), 'active' => $isBeneficiariesActive && !$isProfilePage, 'icon' => 'families', 'label' => $isAr ? 'إدارة المستفيدين' : 'Manage Beneficiaries', 'badge' => 0],
                    ],
                ],
            ];

            if (!$isProfilePage) {
                $activeModuleKey = 'organization';
            }
        } elseif ($user?->isDistributor()) {
            $appsHomeHref = route('distributor.portal');
            $isOdooLauncher = false;

            $pendingDistOrdersBadge = \App\Models\Order::query()
                ->whereNull('organization_batch_id')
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

            $pendingDistCampaignsBadge = \App\Models\OrganizationBatch::query()
                ->where('status', '!=', 'draft')
                ->where('payment_status', 'paid')
                ->whereHas('orders', function ($q) use ($user) {
                    $q->where('distributor_id', $user->id)
                        ->where('payment_status', 'paid')
                        ->whereIn('delivery_status', ['assigned', 'out_for_delivery']);
                })
                ->count();

            $odooModules = [
                'deliveries' => [
                    'title' => $isAr ? 'الطلبات' : 'Orders',
                    'desc' => $isAr ? 'استقبال الطلبات الجديدة وحملات المؤسسات وتأكيد التسليم وإرسال رسائل التذكير' : 'Receive orders, org campaigns, verify OTP handover & send SMS reminders',
                    'icon' => 'orders',
                    'color' => 'from-[#0F6A5F] to-[#0A4D45]',
                    'badge' => $pendingDistOrdersBadge + $pendingDistCampaignsBadge,
                    'href' => route('distributor.portal'),
                    'links' => [
                        ['href' => route('distributor.portal'),    'active' => request()->routeIs('distributor.portal'),     'icon' => 'orders',    'label' => $isAr ? 'الطلبات' : 'Orders', 'badge' => $pendingDistOrdersBadge],
                        ['href' => route('distributor.campaigns'), 'active' => request()->routeIs('distributor.campaigns*'), 'icon' => 'campaigns', 'label' => $isAr ? 'حملات' : 'Campaigns', 'badge' => $pendingDistCampaignsBadge],
                        ['href' => route('distributor.account'),   'active' => request()->routeIs('distributor.account*'),   'icon' => 'pricing',   'label' => $isAr ? 'الملف المالي' : 'Financial Profile', 'badge' => 0],
                        ['href' => route('distributor.sms'),       'active' => request()->routeIs('distributor.sms'),        'icon' => 'messages',  'label' => $isAr ? 'إرسال رسائل SMS' : 'Send SMS Reminders', 'badge' => 0],
                    ],
                ],
            ];

            if (!$isProfilePage) {
                $activeModuleKey = 'deliveries';
            }
        } elseif ($user?->isCustomer()) {
            $appsHomeHref = route('customer.orders');
            $isCustOrdersActive = request()->routeIs('customer.orders', 'customer.orders.show')
                || (request()->routeIs('customer.dashboard') && request('tab') !== 'beneficiaries');
            $isCustBenActive = request()->routeIs('customer.beneficiaries')
                || (request()->routeIs('customer.dashboard') && request('tab') === 'beneficiaries');
            $isCartActive = request()->routeIs('cart.*');
            $custUnpaidCartBadge = $user->unpaidCartCount();
            $odooModules = [
                'purchases' => [
                    'title' => $isAr ? 'مشترياتي وهداياي' : 'My Gifts & Purchases',
                    'desc' => $isAr ? 'تتبع الطلبات، السلة، المستفيدون، والملف الشخصي' : 'Orders, cart, recipients & profile',
                    'icon' => 'baskets',
                    'color' => 'from-[#0F6A5F] to-[#0A4D45]',
                    'badge' => $custUnpaidCartBadge,
                    'href' => route('customer.orders'),
                    'links' => [
                        ['href' => route('customer.orders'),        'active' => $isCustOrdersActive, 'icon' => 'orders', 'label' => $isAr ? 'طلباتي' : 'My Orders',             'badge' => 0],
                        ['href' => route('cart.index'),             'active' => $isCartActive,       'icon' => 'cart',   'label' => $isAr ? 'سلة المشتريات' : 'Shopping Cart',  'badge' => $custUnpaidCartBadge],
                        ['href' => route('customer.beneficiaries'), 'active' => $isCustBenActive,    'icon' => 'heart',  'label' => $isAr ? 'سجل المستفيدين' : 'My Recipients', 'badge' => 0],
                    ],
                    'bottom_links' => [
                        ['href' => route('profile.edit'),           'active' => $isProfilePage,      'icon' => 'profile', 'label' => $isAr ? 'الملف الشخصي' : 'My Profile',   'badge' => 0],
                    ],
                ],
            ];
            $activeModuleKey = 'purchases';
        }

        $activeModule = ($activeModuleKey && isset($odooModules[$activeModuleKey])) ? $odooModules[$activeModuleKey] : null;

        // Monochrome SVG Icon Helper (Unified White/Light-Gray Styling on Sidebar)
        $renderSidebarIcon = function (string $key, string $classes = 'w-4 h-4') {
            return match ($key) {
                'orders' => '<svg class="'.$classes.'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/><path d="m3.3 7 8.7 5 8.7-5"/><path d="M12 22V12"/></svg>',
                'families' => '<svg class="'.$classes.'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>',
                'baskets' => '<svg class="'.$classes.'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="8" width="18" height="4" rx="1"/><path d="M12 8v13"/><path d="M19 12v7a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2v-7"/><path d="M7.5 8a2.5 2.5 0 0 1 0-5A4.8 8 0 0 1 12 8a4.8 8 0 0 1 4.5-5 2.5 2.5 0 0 1 0 5"/></svg>',
                'catalog' => '<svg class="'.$classes.'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/></svg>',
                'categories' => '<svg class="'.$classes.'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2H2v10l9.29 9.29c.94.94 2.48.94 3.42 0l6.58-6.58c.94-.94.94-2.48 0-3.42L12 2Z"/><path d="M7 7h.01"/></svg>',
                'pricing' => '<svg class="'.$classes.'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M9 15V9h3a2 2 0 0 1 2 2v4"/><path d="M15 9v6h-3a2 2 0 0 1-2-2V9"/></svg>',
                'users' => '<svg class="'.$classes.'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>',
                'messages' => '<svg class="'.$classes.'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>',
                'settings' => '<svg class="'.$classes.'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 1 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 1 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 1 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 1 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1Z"/></svg>',
                'logs' => '<svg class="'.$classes.'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/><path d="M16 13H8M16 17H8M10 9H8"/></svg>',
                'backups' => '<svg class="'.$classes.'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><ellipse cx="12" cy="5" rx="9" ry="3"/><path d="M3 5v14a9 3 0 0 0 18 0V5"/><path d="M3 12a9 3 0 0 0 18 0"/></svg>',
                'campaigns' => '<svg class="'.$classes.'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M3 11l18-5v12L3 14v-3z"/><path d="M11.6 16.8a3 3 0 1 1-5.8-1.6"/></svg>',
                'org' => '<svg class="'.$classes.'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M3 21h18"/><path d="M5 21V7l8-4v18"/><path d="M19 21V11l-6-4"/><path d="M9 9h1M9 13h1M9 17h1"/></svg>',
                'cart' => '<svg class="'.$classes.'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><circle cx="8" cy="21" r="1"/><circle cx="19" cy="21" r="1"/><path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"/></svg>',
                'heart' => '<svg class="'.$classes.'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/></svg>',
                'profile' => '<svg class="'.$classes.'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="4"/><path d="M20 21a8 8 0 0 0-16 0"/></svg>',
                default => '<svg class="'.$classes.'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/></svg>',
            };
        };
    @endphp

    <!-- ==================== ODOO-STYLE TOP NAVIGATION BAR ==================== -->
    <header class="bg-sanad-primaryDark text-white border-b border-white/10 px-4 sm:px-6 h-16 flex items-center justify-between gap-3 sticky top-0 z-40 shadow-md">
        <!-- Start: Brand (+ Odoo 9-Dot App Grid Button for Admin Only) -->
        <div class="flex items-center gap-3 min-w-0">
            @if($user?->isAdmin())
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
            @endif

            <!-- Brand Logo -->
            <a href="{{ $appsHomeHref }}" class="shrink-0">
                <x-brand-logo variant="dark" size="sm" />
            </a>
        </div>

        <!-- End: Direct WhatsApp Support (Customer / Distributor / Org) + Back to Site (Customer) + User Profile Dropdown -->
        <div class="flex items-center gap-2.5 shrink-0">
            @if($user && ($user->isCustomer() || $user->isDistributor() || $user->isOrganization()))
                <a href="https://wa.me/970599000001" target="_blank" rel="noopener noreferrer"
                   title="{{ $isAr ? 'دعم واتساب المباشر' : 'Direct WhatsApp Support' }}"
                   aria-label="{{ $isAr ? 'دعم واتساب المباشر' : 'Direct WhatsApp Support' }}"
                   class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl bg-white/10 hover:bg-[#25D366] border border-white/20 hover:border-[#25D366] text-white text-xs font-extrabold transition shadow-sm">
                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12.03 2C6.5 2 2 6.48 2 12c0 1.94.55 3.75 1.51 5.29L2 22l4.86-1.48A9.96 9.96 0 0 0 12.03 22C17.55 22 22 17.52 22 12S17.55 2 12.03 2zm5.82 14.12c-.25.7-1.45 1.34-2 1.42-.52.08-1.18.11-1.9-.12-.44-.14-1-.33-1.72-.64-3.03-1.31-5-4.38-5.15-4.58-.15-.2-1.23-1.64-1.23-3.12 0-1.49.78-2.22 1.05-2.52.28-.3.61-.38.81-.38h.58c.19 0 .44-.07.69.52.25.6.85 2.08.93 2.23.08.15.13.33.03.53-.1.2-.15.33-.3.5-.15.18-.32.4-.45.54-.15.15-.31.32-.13.62.18.3.79 1.3 1.69 2.11 1.16 1.04 2.15 1.36 2.45 1.51.3.15.48.13.66-.08.18-.2.75-.88.95-1.18.2-.3.4-.25.68-.15.28.1 1.75.83 2.05.98.3.15.5.22.58.35.08.13.08.73-.17 1.43z"/>
                    </svg>
                    <span class="hidden md:inline">{{ $isAr ? 'دعم واتساب' : 'WhatsApp Support' }}</span>
                </a>
            @endif
            @if($user?->isCustomer() || request()->routeIs('customer.*'))
                <a href="{{ route('home') }}"
                   class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-white/15 hover:bg-sanad-gold border border-white/25 hover:border-sanad-gold text-white text-xs font-extrabold transition shadow-sm">
                    <span>{{ $isAr ? 'العودة إلى الموقع' : 'Back to Website' }}</span>
                    <span>↗</span>
                </a>
            @endif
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
                        <div class="w-10 h-10 rounded-xl bg-white/15 border border-white/20 text-white flex items-center justify-center shrink-0">
                            {!! $renderSidebarIcon($activeModule['icon'], 'w-5 h-5') !!}
                        </div>
                        <div class="min-w-0">
                            <div class="text-sm font-black text-white truncate">{{ $activeModule['title'] }}</div>
                            <div class="text-[11px] text-white/70 truncate">{{ $roleLabel }}</div>
                        </div>
                    </div>
                </div>

                <!-- Module-Only Navigation Links -->
                <nav class="p-3.5 flex-1 flex flex-col justify-between gap-4 overflow-y-auto text-sm font-bold">
                    <div class="space-y-1">
                        @foreach($activeModule['links'] as $link)
                            <a href="{{ $link['href'] }}"
                               class="flex items-center justify-between gap-2 px-3.5 py-2.5 rounded-xl transition {{ $link['active'] ? 'bg-white text-sanad-primaryDark shadow-sm' : 'text-white/85 hover:bg-white/10' }}">
                                <span class="flex items-center gap-2.5 min-w-0">
                                    <span class="w-5 h-5 flex items-center justify-center shrink-0 {{ $link['active'] ? 'text-sanad-primaryDark' : 'text-slate-200/90' }}">
                                        {!! $renderSidebarIcon($link['icon'], 'w-4 h-4') !!}
                                    </span>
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

                    @if(!empty($activeModule['bottom_links']))
                        <div class="pt-3 border-t border-white/15 space-y-1">
                            @foreach($activeModule['bottom_links'] as $bLink)
                                <a href="{{ $bLink['href'] }}"
                                   class="flex items-center justify-between gap-2 px-3.5 py-2.5 rounded-xl transition {{ $bLink['active'] ? 'bg-white text-sanad-primaryDark shadow-sm' : 'text-white/85 hover:bg-white/10' }}">
                                    <span class="flex items-center gap-2.5 min-w-0">
                                        <span class="w-5 h-5 flex items-center justify-center shrink-0 {{ $bLink['active'] ? 'text-sanad-primaryDark' : 'text-slate-200/90' }}">
                                            {!! $renderSidebarIcon($bLink['icon'], 'w-4 h-4') !!}
                                        </span>
                                        <span class="truncate">{{ $bLink['label'] }}</span>
                                    </span>
                                </a>
                            @endforeach
                        </div>
                    @endif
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
                                        <div class="relative w-10 h-10 rounded-xl bg-sanad-primaryLight border border-sanad-primary/20 text-sanad-primary group-hover:bg-sanad-primary group-hover:text-white group-hover:border-sanad-primary flex items-center justify-center transition-colors duration-200 shrink-0">
                                            {!! $renderSidebarIcon($mod['icon'], 'w-5 h-5') !!}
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
