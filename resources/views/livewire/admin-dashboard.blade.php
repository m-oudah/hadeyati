@php
    $isAr = app()->getLocale() === 'ar';
    $sectionTitles = [
        'overview' => $isAr ? 'الرئيسية' : 'Home',
        'baskets' => $isAr ? 'إدارة السلال' : 'Manage Baskets',
        'catalog' => $isAr ? 'إدارة الأصناف' : 'Manage Items',
        'categories' => $isAr ? 'إدارة التصنيفات' : 'Manage Categories',
        'pricing' => $isAr ? 'تسعيرة المحافظات' : 'Delivery Pricing',
        'beneficiaries' => $isAr ? 'الأسر المرشحة' : 'Nominated Families',
        'orders' => $isAr ? 'الطلبات' : 'Orders',
        'incomplete-orders' => $isAr ? 'طلبات غير مكتملة' : 'Incomplete Orders',
        'campaigns' => $isAr ? 'حملات المؤسسات' : 'Organization Campaigns',
        'campaign-beneficiaries' => $isAr ? 'المستفيدين من الحملات' : 'Campaign Beneficiaries',
        'blind-orders' => $isAr ? 'طلبات لا أعرف عائلة' : 'Blind Pool Orders',
        'users' => $isAr ? 'حسابات المستخدمين' : 'Users & Permissions',
        'sms-settings' => $isAr ? 'قوالب SMS والإعدادات' : 'SMS & Settings',
        'contacts' => $isAr ? 'رسائل التواصل' : 'Contact Messages',
        'activity-logs' => $isAr ? 'سجل الحركات' : 'Activity Logs',
        'backups' => $isAr ? 'النسخ الاحتياطي لقاعدة البيانات' : 'Database Backups',
    ];
    $currentTitle = $sectionTitles[$activeTab] ?? $sectionTitles['overview'];
    $todayFormatted = $isAr
        ? now()->locale('ar')->translatedFormat('l، j F Y')
        : now()->format('l, F j, Y');
@endphp
<div class="space-y-6">
    @if($activeTab !== 'overview')
    <!-- Top Breadcrumb Navigation -->
    <nav aria-label="Breadcrumb" class="bg-white rounded-2xl border border-sanad-border px-5 py-3.5 flex flex-wrap items-center justify-between gap-3 shadow-sm">
        <ol class="flex items-center gap-2 text-xs sm:text-sm font-bold">
            <li>
                <a href="{{ route('admin.dashboard') }}" class="text-slate-500 hover:text-sanad-primary transition">
                    {{ $isAr ? 'لوحة مدير النظام' : 'Admin Dashboard' }}
                </a>
            </li>
            <li class="text-slate-300">/</li>
            <li class="text-sanad-primary font-black">{{ $currentTitle }}</li>
        </ol>

        @if($activeTab === 'baskets')
            <button type="button" wire:click="openCreateBasketModal"
                    class="px-4 py-2 rounded-xl bg-sanad-gold text-white text-xs font-extrabold hover:bg-sanad-goldDark transition shadow-sm">
                + {{ $isAr ? 'أضف سلة جديدة' : 'Add New Basket' }}
            </button>
        @elseif($activeTab === 'catalog')
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('admin.section', ['section' => 'categories']) }}"
                   class="px-3.5 py-2 rounded-xl bg-sanad-primaryLight text-sanad-primary text-xs font-extrabold hover:bg-sanad-primary hover:text-white transition">
                    🏷 {{ $isAr ? 'إدارة التصنيفات' : 'Manage Categories' }}
                </a>
                <button type="button" wire:click="openCreateItemModal"
                        class="px-4 py-2 rounded-xl bg-sanad-gold text-white text-xs font-extrabold hover:bg-sanad-goldDark transition shadow-sm">
                    + {{ $isAr ? 'أضف صنف جديد' : 'Add New Item' }}
                </button>
            </div>
        @elseif($activeTab === 'categories')
            <button type="button" wire:click="openCreateCategoryModal('single_item')"
                    class="px-4 py-2 rounded-xl bg-sanad-gold text-white text-xs font-extrabold hover:bg-sanad-goldDark transition shadow-sm">
                + {{ $isAr ? 'أضف تصنيف جديد' : 'Add New Category' }}
            </button>
        @elseif($activeTab === 'beneficiaries')
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('admin.beneficiaries.export') }}"
                   class="px-3.5 py-2 rounded-xl bg-sanad-emeraldLight text-sanad-emerald border border-sanad-emerald/30 text-xs font-extrabold hover:bg-sanad-emerald hover:text-white transition">
                    ⬇ {{ $isAr ? 'تصدير Excel' : 'Export Excel' }}
                </a>
                <button type="button" wire:click="openImportBeneficiaryModal"
                        class="px-3.5 py-2 rounded-xl bg-sanad-primaryLight text-sanad-primary border border-sanad-primary/25 text-xs font-extrabold hover:bg-sanad-primary hover:text-white transition">
                    ⬆ {{ $isAr ? 'استيراد Excel' : 'Import Excel' }}
                </button>
                <a href="{{ route('admin.beneficiaries.create') }}"
                   class="px-4 py-2 rounded-xl bg-sanad-gold text-white text-xs font-extrabold hover:bg-sanad-goldDark transition shadow-sm">
                    + {{ $isAr ? 'إضافة أسرة جديدة' : 'Add New Family' }}
                </a>
            </div>
        @elseif($activeTab === 'users')
            <a href="{{ route('admin.users.create') }}"
               class="px-4 py-2 rounded-xl bg-sanad-gold text-white text-xs font-extrabold hover:bg-sanad-goldDark transition shadow-sm">
                + {{ $isAr ? 'إضافة مستخدم جديد' : 'Add New User' }}
            </a>
        @else
            <span class="text-xs font-bold text-slate-500">
                {{ $todayFormatted }}
            </span>
        @endif
    </nav>
    @endif

    @if($notice)
        <div class="rounded-2xl bg-sanad-emeraldLight border border-sanad-emerald/35 text-sanad-emeraldDark px-4 py-3 text-sm font-bold">
            ✓ {{ $notice }}
        </div>
    @endif

    {{-- ==================== OVERVIEW TAB (UNIFIED ERP MODULE PORTAL) ==================== --}}
    @if($activeTab === 'overview')
        @php
            $adminOdooCards = [
                [
                    'key' => 'orders',
                    'title' => $isAr ? 'إدارة الطلبات' : 'Orders Management',
                    'desc' => $isAr ? 'متابعة جميع طلبات الإهداء بنوعيها، تعيين الأسر المرشحة وتوثيق التسليم الميداني.' : 'Track all gifting orders, assign nominated families, and confirm field delivery.',
                    'href' => route('admin.section', ['section' => 'orders']),
                    'badge' => $undeliveredOrdersCount,
                    'status_text' => $undeliveredOrdersCount > 0
                        ? ($isAr ? "{$undeliveredOrdersCount} طلب بانتظار التسليم" : "{$undeliveredOrdersCount} pending delivery")
                        : ($isAr ? 'نشط بالكامل' : 'Fully Active'),
                    'status_alert' => $undeliveredOrdersCount > 0,
                    'quick' => [
                        ['label' => $isAr ? 'الطلبات' : 'Orders', 'href' => route('admin.section', ['section' => 'orders'])],
                        ['label' => $isAr ? 'طلبات غير مكتملة' : 'Incomplete', 'href' => route('admin.section', ['section' => 'incomplete-orders'])],
                        ['label' => $isAr ? 'الأسر المرشحة' : 'Nominated Families', 'href' => route('admin.section', ['section' => 'beneficiaries'])],
                    ],
                ],
                [
                    'key' => 'campaigns',
                    'title' => $isAr ? 'حملات المؤسسات' : 'Organization Campaigns',
                    'desc' => $isAr ? 'متابعة كافة حملات المؤسسات من المسودة حتى اعتماد الدفع وإدارة تسليم الطرود.' : 'Track all organization campaigns from draft through payment approval and delivery.',
                    'href' => route('admin.section', ['section' => 'campaigns']),
                    'badge' => (int) ($pendingOrgCampaignsCount ?? 0),
                    'status_text' => ((int) ($pendingOrgCampaignsCount ?? 0)) > 0
                        ? ($isAr ? "{$pendingOrgCampaignsCount} حملة بانتظار المتابعة" : "{$pendingOrgCampaignsCount} active campaigns")
                        : ($isAr ? 'نشط بالكامل' : 'Fully Active'),
                    'status_alert' => ((int) ($pendingOrgCampaignsCount ?? 0)) > 0,
                    'quick' => [
                        ['label' => $isAr ? 'حملات المؤسسات' : 'Campaigns', 'href' => route('admin.section', ['section' => 'campaigns'])],
                        ['label' => $isAr ? 'المستفيدين' : 'Beneficiaries', 'href' => route('admin.section', ['section' => 'campaign-beneficiaries'])],
                    ],
                ],
                [
                    'key' => 'accounts',
                    'title' => $isAr ? 'إدارة الحسابات' : 'Accounts & Settlements',
                    'desc' => $isAr ? 'إدارة الدفعات المالية والمستحقات لتجار الجملة والموزعين المعتمدين (السوبرماركت) وطباعة كشوف الحساب.' : 'Manage balances, financial payments, and printable statements for wholesalers and accredited distributors.',
                    'href' => route('admin.accounts'),
                    'badge' => 0,
                    'status_text' => $isAr ? 'بالشيكل ₪' : 'NIS ₪',
                    'status_alert' => false,
                    'quick' => [
                        ['label' => $isAr ? 'تجار الجملة والموزعون' : 'Merchants & Stores', 'href' => route('admin.accounts')],
                        ['label' => $isAr ? 'سجل الدفعات والحركات' : 'Transactions', 'href' => route('admin.accounts.transactions')],
                    ],
                ],
                [
                    'key' => 'catalog',
                    'title' => $isAr ? 'إدارة الأصناف والسلال' : 'Items & Baskets',
                    'desc' => $isAr ? 'إنشاء وتعديل السلال الغذائية، الأصناف الفردية، تصنيفات المتجر، وتسعيرة التوصيل للمحافظات.' : 'Manage food baskets, individual products, store categories, and governorate delivery pricing.',
                    'href' => route('admin.section', ['section' => 'baskets']),
                    'badge' => 0,
                    'status_text' => $isAr ? 'نشط بالكامل' : 'Fully Active',
                    'status_alert' => false,
                    'quick' => [
                        ['label' => $isAr ? 'إدارة السلال' : 'Baskets', 'href' => route('admin.section', ['section' => 'baskets'])],
                        ['label' => $isAr ? 'إدارة الأصناف' : 'Items', 'href' => route('admin.section', ['section' => 'catalog'])],
                        ['label' => $isAr ? 'التصنيفات' : 'Categories', 'href' => route('admin.section', ['section' => 'categories'])],
                        ['label' => $isAr ? 'تسعيرة المحافظات' : 'Pricing', 'href' => route('admin.section', ['section' => 'pricing'])],
                    ],
                ],
                [
                    'key' => 'system',
                    'title' => $isAr ? 'النظام والرقابة' : 'System & Governance',
                    'desc' => $isAr ? 'إدارة حسابات وصلاحيات المستخدمين، رسائل التواصل، قوالب SMS، سجل حركات النظام، والنسخ الاحتياطي.' : 'Manage users & permissions, contact messages, SMS templates, system activity logs, and backups.',
                    'href' => route('admin.section', ['section' => 'users']),
                    'badge' => (int) ($kpis['new_tickets'] ?? 0),
                    'status_text' => ((int) ($kpis['new_tickets'] ?? 0)) > 0
                        ? ($isAr ? ($kpis['new_tickets'] . ' رسالة تواصل جديدة') : ($kpis['new_tickets'] . ' new messages'))
                        : ($isAr ? 'نشط' : 'Active'),
                    'status_alert' => ((int) ($kpis['new_tickets'] ?? 0)) > 0,
                    'quick' => [
                        ['label' => $isAr ? 'الحسابات والصلاحيات' : 'Users & Roles', 'href' => route('admin.section', ['section' => 'users'])],
                        ['label' => $isAr ? 'رسائل التواصل' : 'Messages', 'href' => route('admin.section', ['section' => 'contacts'])],
                        ['label' => $isAr ? 'قوالب SMS' : 'SMS', 'href' => route('admin.section', ['section' => 'sms-settings'])],
                        ['label' => $isAr ? 'سجل الحركات' : 'Logs', 'href' => route('admin.section', ['section' => 'activity-logs'])],
                        ['label' => $isAr ? 'النسخ الاحتياطي' : 'Backups', 'href' => route('admin.section', ['section' => 'backups'])],
                    ],
                ],
            ];
        @endphp

        <!-- Compact KPI Summary Strip (Above Module Boxes) -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3">
            <div class="bg-white rounded-2xl border border-slate-200/90 px-4 py-3 shadow-sm">
                <div class="text-[11px] font-bold text-slate-500">{{ $isAr ? 'الطلبات المدفوعة' : 'Paid Orders' }}</div>
                <div class="text-xl font-black text-sanad-primary mt-0.5 ltr-num">{{ $kpis['paid_orders'] }}</div>
            </div>
            <div class="bg-white rounded-2xl border border-slate-200/90 px-4 py-3 shadow-sm">
                <div class="text-[11px] font-bold text-slate-500">{{ $isAr ? 'إجمالي الإهداءات (شيكل NIS)' : 'Total Gifting (NIS ₪)' }}</div>
                <div class="text-xl font-black text-sanad-emerald mt-0.5 ltr-num">₪{{ number_format($kpis['revenue_nis'], 2) }}</div>
            </div>
            <div class="bg-white rounded-2xl border border-slate-200/90 px-4 py-3 shadow-sm">
                <div class="text-[11px] font-bold text-slate-500">{{ $isAr ? 'الطلبات المُسلّمة' : 'Delivered Orders' }}</div>
                <div class="text-xl font-black text-sanad-emerald mt-0.5 ltr-num">
                    {{ (int) ($kpis['delivered_otp'] ?? 0) + (int) ($kpis['delivered_exception'] ?? 0) }}
                </div>
            </div>
            <div class="bg-white rounded-2xl border border-slate-200/90 px-4 py-3 shadow-sm">
                <div class="text-[11px] font-bold text-slate-500">{{ $isAr ? 'الأسر المرشحة الموثقة' : 'Verified Nominated Families' }}</div>
                <div class="text-xl font-black text-sanad-primary mt-0.5 ltr-num">{{ $kpis['beneficiaries'] }}</div>
            </div>
        </div>

        <!-- Unified ERP Module Cards Grid (4 Compact Cards per Row with Hover Invert Effect) -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            @foreach($adminOdooCards as $card)
                <div class="group bg-white rounded-2xl border border-slate-200/90 p-4 shadow-sm hover:border-sanad-primary hover:shadow-lg hover:shadow-sanad-primary/10 transition-all duration-200 flex flex-col justify-between gap-3">
                    <div class="space-y-3">
                        <!-- Top Row: Line-Art SVG Icon Box (Start) + Status Pill (End) -->
                        <div class="flex items-start justify-between gap-2">
                            <a href="{{ $card['href'] }}" class="relative w-10 h-10 rounded-xl bg-sanad-primaryLight border border-sanad-primary/20 text-sanad-primary group-hover:bg-sanad-primary group-hover:text-white group-hover:border-sanad-primary flex items-center justify-center transition-colors duration-200 shrink-0">
                                @if(($card['badge'] ?? 0) > 0)
                                    <span class="absolute -top-1.5 -end-1.5 min-w-[18px] h-[18px] px-1 rounded-full bg-red-600 text-white text-[10px] font-black flex items-center justify-center shadow-sm ring-2 ring-white ltr-num">
                                        {{ $card['badge'] }}
                                    </span>
                                @endif

                                @if($card['key'] === 'orders')
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                    </svg>
                                @elseif($card['key'] === 'campaigns')
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 21h18M5 21V7l8-4v18M19 21V11l-6-4M9 9h1m-1 4h1m-1 4h1"/>
                                    </svg>
                                @elseif($card['key'] === 'catalog')
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                    </svg>
                                @elseif($card['key'] === 'accounts')
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                @elseif($card['key'] === 'users')
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                @else
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                @endif
                            </a>

                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-extrabold {{ $card['status_alert'] ? 'bg-red-50 border border-red-200 text-red-600' : 'bg-sanad-primaryLight border border-sanad-primary/20 text-sanad-primary' }}">
                                <span class="w-1.5 h-1.5 rounded-full {{ $card['status_alert'] ? 'bg-red-500 animate-pulse' : 'bg-sanad-primary' }}"></span>
                                <span>{{ $card['status_text'] }}</span>
                            </span>
                        </div>

                        <!-- Title & Description -->
                        <a href="{{ $card['href'] }}" class="block">
                            <h2 class="text-sm sm:text-base font-black text-slate-900 group-hover:text-sanad-primary transition-colors duration-200">
                                {{ $card['title'] }}
                            </h2>
                            <p class="text-[11px] text-slate-500 mt-1 font-medium leading-relaxed line-clamp-2">
                                {{ $card['desc'] }}
                            </p>
                        </a>

                        <!-- Sub-Module Quick Tags -->
                        <div class="flex flex-wrap items-center gap-1">
                            @foreach($card['quick'] as $q)
                                <a href="{{ $q['href'] }}"
                                   class="px-2 py-0.5 rounded-md bg-slate-100 hover:bg-sanad-primary hover:text-white text-[10px] font-bold text-slate-600 transition">
                                    {{ $q['label'] }}
                                </a>
                            @endforeach
                        </div>
                    </div>

                    <!-- Footer: "دخول المنظومة" + Circular Arrow Button -->
                    <a href="{{ $card['href'] }}" class="pt-3 border-t border-slate-100 flex items-center justify-between gap-2">
                        <span class="text-[11px] font-extrabold text-sanad-primary">
                            {{ $isAr ? 'دخول المنظومة' : 'Enter Module' }}
                        </span>
                        <span class="w-7 h-7 rounded-full bg-sanad-primaryLight text-sanad-primary group-hover:bg-sanad-primary group-hover:text-white flex items-center justify-center transition-colors duration-200">
                            <svg class="w-3.5 h-3.5 {{ $isAr ? '' : 'rotate-180' }}" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 12H5m0 0l6 6m-6-6l6-6"/>
                            </svg>
                        </span>
                    </a>
                </div>
            @endforeach
        </div>

        <div class="bg-white rounded-2xl border border-sanad-border p-6 flex flex-wrap items-center justify-between gap-4">
            <div>
                <h2 class="font-extrabold text-sanad-primary text-base">{{ $isAr ? 'التحكم السريع بعدّاد مرات الطلب' : 'Global Orders Counter Control' }}</h2>
                <p class="text-xs text-slate-500 mt-0.5">{{ $isAr ? 'إظهار أو إخفاء شارة مرات الطلب على الصفحة الرئيسية للمتجر.' : 'Show or hide the orders_count badge across the public storefront.' }}</p>
            </div>
            <button wire:click="toggleGlobalCounter"
                    class="px-5 py-2.5 rounded-xl text-xs font-extrabold transition {{ $showCounterGlobally ? 'bg-sanad-emerald text-white' : 'bg-slate-200 text-slate-700' }}">
                {{ $showCounterGlobally ? ($isAr ? 'العداد مفعّل (ON)' : 'Counter ON') : ($isAr ? 'العداد مخفي (OFF)' : 'Counter OFF') }}
            </button>
        </div>

    {{-- ==================== MANAGE BASKETS (FILTERS + TABLE + POPUP MODAL) ==================== --}}
    @elseif($activeTab === 'baskets')
        <!-- Search & Filter Bar (By Name, Category, Price in NIS) -->
        <div class="bg-white rounded-2xl border border-sanad-border p-5 shadow-sm">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 items-end">
                <div class="lg:col-span-4">
                    <label class="block text-[11px] font-bold text-slate-500 mb-1">{{ $isAr ? 'البحث حسب الاسم' : 'Search by Name' }}</label>
                    <input type="text" wire:model.live.debounce.250ms="basketSearch"
                           placeholder="{{ $isAr ? 'ابحث باسم السلة...' : 'Search basket name...' }}"
                           class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3.5 py-2 text-xs font-semibold focus:outline-none focus:border-sanad-primary">
                </div>
                <div class="lg:col-span-3">
                    <label class="block text-[11px] font-bold text-slate-500 mb-1">{{ $isAr ? 'التصنيف' : 'Category' }}</label>
                    <select wire:model.live="basketFilterCategoryId" class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3 py-2 text-xs font-bold">
                        <option value="">{{ $isAr ? 'جميع التصنيفات' : 'All Categories' }}</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->localized('name') }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="lg:col-span-3">
                    <label class="block text-[11px] font-bold text-slate-500 mb-1">{{ $isAr ? 'السعر (شيكل NIS ₪)' : 'Price Range (NIS ₪)' }}</label>
                    <select wire:model.live="basketFilterPrice" class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3 py-2 text-xs font-bold">
                        <option value="all">{{ $isAr ? 'جميع الأسعار' : 'All Prices' }}</option>
                        <option value="under_150">{{ $isAr ? 'أقل من 150 ₪' : 'Under ₪150' }}</option>
                        <option value="150_250">{{ $isAr ? 'من 150 إلى 250 ₪' : '₪150 – ₪250' }}</option>
                        <option value="over_250">{{ $isAr ? 'أكثر من 250 ₪' : 'Over ₪250' }}</option>
                    </select>
                </div>
                <div class="lg:col-span-2">
                    <button type="button" wire:click="resetBasketFilters"
                            class="w-full py-2 rounded-xl border border-sanad-border text-xs font-bold text-slate-600 hover:border-sanad-primary hover:text-sanad-primary transition">
                        {{ $isAr ? 'مسح الفلاتر' : 'Reset' }}
                    </button>
                </div>
            </div>
        </div>

        <!-- Baskets Table -->
        <div class="bg-white rounded-2xl border border-sanad-border overflow-hidden shadow-sm">
            <div class="px-5 py-4 border-b border-sanad-border flex items-center justify-between gap-3">
                <h2 class="font-extrabold text-sanad-primary text-sm">
                    🎁 {{ $isAr ? 'قائمة السلال' : 'All Baskets' }} ({{ $basketsList->count() }})
                </h2>
                <button type="button" wire:click="openCreateBasketModal"
                        class="px-4 py-2 rounded-xl bg-sanad-gold text-white text-xs font-extrabold hover:bg-sanad-goldDark transition shadow-sm">
                    + {{ $isAr ? 'أضف سلة جديدة' : 'Add New Basket' }}
                </button>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-xs sm:text-sm">
                    <thead class="bg-sanad-surface text-xs text-slate-500">
                        <tr>
                            <th class="px-4 py-3 text-start">{{ $isAr ? 'السلة' : 'Basket' }}</th>
                            <th class="px-4 py-3 text-start">{{ $isAr ? 'التصنيف' : 'Category' }}</th>
                            <th class="px-4 py-3 text-center">{{ $isAr ? 'السعر (NIS ₪)' : 'Price (NIS ₪)' }}</th>
                            <th class="px-4 py-3 text-center">{{ $isAr ? 'عدد الأصناف' : 'Items' }}</th>
                            <th class="px-4 py-3 text-center">{{ $isAr ? 'مرات الإهداء' : 'Orders' }}</th>
                            <th class="px-4 py-3 text-end">{{ $isAr ? 'إجراءات' : 'Actions' }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-sanad-border">
                        @forelse($basketsList as $b)
                            <tr class="hover:bg-sanad-surface/50 transition">
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-3">
                                        <img src="{{ $b->imageUrl() }}" alt="{{ $b->localized('name') }}" class="w-11 h-11 rounded-xl object-cover border border-sanad-border shrink-0">
                                        <div>
                                            <div class="font-extrabold text-sanad-primary">{{ $b->localized('name') }}</div>
                                            <div class="text-[11px] text-slate-500 line-clamp-1">{{ $b->localized('short_desc') }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3 font-semibold text-slate-700">{{ $b->category?->localized('name') }}</td>
                                <td class="px-4 py-3 text-center font-black text-sanad-primary ltr-num">
                                    ₪{{ number_format(round((float) $b->price_usd * $nisRate, 2), 2) }}
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <span class="px-2.5 py-0.5 rounded-full bg-sanad-primaryLight text-sanad-primary font-extrabold text-xs ltr-num">
                                        {{ $b->basketItems->count() }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-center font-bold text-sanad-gold ltr-num">{{ $b->orders_count }}</td>
                                <td class="px-4 py-3 text-end">
                                    <button type="button" wire:click="editBasket({{ $b->id }})"
                                            class="px-3.5 py-1.5 rounded-xl bg-sanad-primaryLight text-sanad-primary text-xs font-extrabold hover:bg-sanad-primary hover:text-white transition">
                                        ✎ {{ $isAr ? 'تعديل' : 'Edit' }}
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-10 text-center text-slate-400 text-xs">
                                    {{ $isAr ? 'لا توجد سلال مطابقة لخيارات البحث والفلترة.' : 'No baskets match your filters.' }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Create / Edit Basket Popup Modal --}}
        @if($showBasketModal)
            <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm"
                 wire:click.self="closeBasketModal"
                 role="dialog" aria-modal="true">
                <div class="bg-white rounded-3xl border border-sanad-border shadow-2xl max-w-3xl w-full max-h-[90vh] overflow-y-auto p-6 space-y-5 relative">
                    <div class="flex items-center justify-between border-b border-sanad-border pb-3">
                        <div>
                            <h3 class="text-lg font-black text-sanad-primary">
                                🎁 {{ $editingBasketId ? ($isAr ? 'تعديل بيانات السلة ومكوناتها' : 'Edit Basket & Contents') : ($isAr ? 'إضافة سلة جديدة' : 'Add New Basket') }}
                            </h3>
                            <p class="text-xs text-slate-500 mt-0.5">
                                {{ $isAr ? 'أدخل بيانات السلة بعملة الشيكل (NIS ₪) واختر مكوناتها من الأصناف المدخلة مسبقاً.' : 'Enter basket details in NIS (₪) and compose items.' }}
                            </p>
                        </div>
                        <button type="button" wire:click="closeBasketModal"
                                class="w-9 h-9 rounded-xl bg-sanad-surface border border-sanad-border text-sanad-slate font-black text-sm hover:bg-red-50 hover:text-red-600 transition">
                            ✕
                        </button>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">{{ $isAr ? 'اسم السلة (عربي)' : 'Basket Name (AR)' }}</label>
                            <input type="text" wire:model="basketNameAr" class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3.5 py-2.5 text-xs font-semibold">
                            @error('basketNameAr') <span class="text-xs text-red-600 font-bold">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">{{ $isAr ? 'اسم السلة (إنجليزي)' : 'Basket Name (EN)' }}</label>
                            <input type="text" wire:model="basketNameEn" dir="ltr" class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3.5 py-2.5 text-xs font-semibold">
                            @error('basketNameEn') <span class="text-xs text-red-600 font-bold">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">{{ $isAr ? 'التصنيف الرئيسي' : 'Main Category' }}</label>
                            <select wire:model="basketCategoryId" class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3 py-2.5 text-xs font-bold">
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}">{{ $cat->localized('name') }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">{{ $isAr ? 'السعر الأساسي (شيكل NIS ₪)' : 'Base Price (NIS ₪)' }}</label>
                            <input type="number" step="1" wire:model="basketPriceNis" dir="ltr" class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3.5 py-2.5 text-xs font-bold">
                            @error('basketPriceNis') <span class="text-xs text-red-600 font-bold">{{ $message }}</span> @enderror
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-xs font-bold text-slate-600 mb-1">{{ $isAr ? 'وصف مختصر للسلة' : 'Short Description' }}</label>
                            <input type="text" wire:model="basketShortDescAr" placeholder="{{ $isAr ? 'مثال: سلة متكاملة تكفي أسرة لمدة أسبوعين...' : 'Short description...' }}"
                                   class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3.5 py-2.5 text-xs font-medium">
                        </div>
                    </div>

                    <!-- Add & Customize Components (Same UX as Checkout Step 1) -->
                    <div class="rounded-2xl bg-sanad-surface/60 border border-sanad-border p-4 space-y-4">
                        <div class="flex items-center justify-between gap-2">
                            <div>
                                <div class="text-xs font-extrabold text-sanad-primary">
                                    📦 {{ $isAr ? 'أصناف السلة وتخصيص الكميات' : 'Basket Items & Quantities' }}
                                </div>
                                <div class="text-[11px] text-slate-500 mt-0.5">
                                    {{ $isAr ? 'أضف الأصناف وعدّل العدد بأزرار (+/-) أو احذف أي صنف وسيتحدّث السعر تلقائياً.' : 'Add items, adjust quantities with (+/-), or remove items — price updates automatically.' }}
                                </div>
                            </div>
                        </div>

                        <!-- Components List -->
                        <div class="space-y-2.5">
                            @forelse($basketComponentRows as $idx => $row)
                                @php
                                    $rowQty = max(1, (int) ($row['qty'] ?? 1));
                                    $rowUnitNis = (float) ($row['unit_price_nis'] ?? 0);
                                    $rowTotalNis = $rowUnitNis * $rowQty;
                                @endphp
                                <div class="rounded-2xl border border-sanad-border bg-white p-3.5 flex flex-wrap items-center justify-between gap-3 hover:border-sanad-primary/40 transition">
                                    <div class="min-w-0 flex-1">
                                        <div class="font-extrabold text-xs sm:text-sm text-sanad-primary">
                                            {{ $isAr ? $row['label_ar'] : $row['label_en'] }}
                                        </div>
                                        <div class="text-[11px] text-slate-500 mt-0.5 ltr-num font-bold">
                                            ₪{{ number_format($rowUnitNis, 2) }}
                                        </div>
                                    </div>

                                    <!-- Quantity Stepper -->
                                    <div class="flex items-center gap-2">
                                        <button type="button" wire:click="decrementBasketComponent({{ $idx }})"
                                                class="w-8 h-8 rounded-xl bg-sanad-surface border border-sanad-border font-black text-sm hover:border-sanad-primary transition">-</button>
                                        <span class="w-8 text-center font-black text-sm text-sanad-primary ltr-num">{{ $rowQty }}</span>
                                        <button type="button" wire:click="incrementBasketComponent({{ $idx }})"
                                                class="w-8 h-8 rounded-xl bg-sanad-surface border border-sanad-border font-black text-sm hover:border-sanad-primary transition">+</button>
                                    </div>

                                    <!-- Row Subtotal + Delete -->
                                    <div class="flex items-center gap-3">
                                        <span class="font-black text-xs sm:text-sm text-sanad-primary ltr-num min-w-[70px] text-end">
                                            ₪{{ number_format($rowTotalNis, 2) }}
                                        </span>
                                        <button type="button" wire:click="removeBasketComponentRow({{ $idx }})" title="{{ $isAr ? 'حذف العنصر' : 'Remove item' }}"
                                                class="w-8 h-8 rounded-xl bg-red-50 border border-red-200 text-red-600 text-xs font-black hover:bg-red-600 hover:text-white transition">
                                            ✕
                                        </button>
                                    </div>
                                </div>
                            @empty
                                <div class="rounded-2xl border border-dashed border-sanad-gold/60 bg-white/70 p-5 text-center text-xs text-slate-500">
                                    {{ $isAr ? 'لم يتم إضافة أصناف للسلة بعد. اختر صنفاً من القائمة أدناه لإضافته.' : 'No items added yet. Select an item below to add it.' }}
                                </div>
                            @endforelse
                        </div>

                        <!-- Add Item to Basket Bar (Searchable Dropdown) -->
                        @php
                            $presetDropdownItems = $presetItems->map(fn ($pi) => [
                                'id' => $pi->id,
                                'name' => $pi->localized('name'),
                                'search' => mb_strtolower($pi->name_ar . ' ' . $pi->name_en),
                                'price' => '₪' . number_format(round((float) $pi->price_usd * $nisRate, 2), 2),
                            ])->values();
                        @endphp
                        <div class="rounded-2xl bg-sanad-goldLight/60 border border-sanad-gold/40 p-3.5 flex flex-wrap items-center gap-2.5"
                             x-data="{
                                open: false,
                                search: '',
                                items: @js($presetDropdownItems),
                                selectedId: @entangle('selectedPresetItemId'),
                                get filtered() {
                                    const q = this.search.trim().toLowerCase();
                                    if (!q) return this.items;
                                    return this.items.filter(i => i.search.includes(q));
                                },
                                get selectedLabel() {
                                    const found = this.items.find(i => String(i.id) === String(this.selectedId));
                                    return found ? `${found.name} (+${found.price})` : '';
                                },
                                pick(item) {
                                    this.selectedId = item.id;
                                    this.open = false;
                                    this.search = '';
                                }
                             }"
                             @click.outside="open = false">
                            <div class="relative flex-1 min-w-[220px]">
                                <button type="button"
                                        @click="open = !open; if (open) { $nextTick(() => $refs.presetSearchInput.focus()) }"
                                        class="w-full rounded-xl border border-sanad-border bg-white px-3.5 py-2.5 text-xs font-bold flex items-center justify-between gap-2 text-start hover:border-sanad-primary transition">
                                    <span class="truncate" :class="selectedLabel ? 'text-sanad-primary' : 'text-slate-500'"
                                          x-text="selectedLabel || '+ {{ $isAr ? 'اختر صنفاً لإضافته للسلة...' : 'Select an item to add to basket...' }}'"></span>
                                    <span class="text-slate-400 text-[10px] shrink-0 transition-transform" :class="open ? 'rotate-180' : ''">▾</span>
                                </button>

                                <!-- Dropdown Panel with Search Box -->
                                <div x-show="open" x-transition.opacity
                                     style="display: none;"
                                     class="absolute bottom-full mb-1.5 inset-x-0 z-50 rounded-2xl border border-sanad-border bg-white shadow-2xl overflow-hidden">
                                    <div class="p-2 border-b border-sanad-border bg-sanad-surface">
                                        <input type="text"
                                               x-ref="presetSearchInput"
                                               x-model="search"
                                               placeholder="🔍 {{ $isAr ? 'ابحث عن صنف بالاسم...' : 'Search item by name...' }}"
                                               class="w-full rounded-xl border border-sanad-border bg-white px-3 py-2 text-xs font-semibold focus:outline-none focus:border-sanad-primary">
                                    </div>
                                    <ul class="max-h-52 overflow-y-auto divide-y divide-sanad-border/60">
                                        <template x-for="item in filtered" :key="item.id">
                                            <li>
                                                <button type="button"
                                                        @click="pick(item)"
                                                        class="w-full px-3.5 py-2.5 text-xs flex items-center justify-between gap-2 hover:bg-sanad-primaryLight/70 transition text-start"
                                                        :class="String(selectedId) === String(item.id) ? 'bg-sanad-primaryLight font-extrabold text-sanad-primary' : 'font-semibold text-sanad-slate'">
                                                    <span class="truncate" x-text="item.name"></span>
                                                    <span class="ltr-num font-extrabold text-sanad-goldDark shrink-0" x-text="'+' + item.price"></span>
                                                </button>
                                            </li>
                                        </template>
                                        <li x-show="filtered.length === 0" class="px-3.5 py-4 text-center text-xs text-slate-400">
                                            {{ $isAr ? 'لا توجد أصناف مطابقة للبحث' : 'No matching items found' }}
                                        </li>
                                    </ul>
                                </div>
                            </div>

                            <button type="button" wire:click="addPresetComponentToBasket"
                                    class="px-4 py-2.5 rounded-xl bg-sanad-gold text-white text-xs font-extrabold hover:bg-sanad-goldDark transition">
                                + {{ $isAr ? 'إضافة للسلة' : 'Add to Basket' }}
                            </button>
                        </div>

                        @error('basketComponentRows') <div class="text-xs text-red-600 font-bold">{{ $message }}</div> @enderror
                    </div>

                    <div class="flex items-center justify-end gap-2.5 pt-2 border-t border-sanad-border">
                        <button type="button" wire:click="closeBasketModal" class="px-5 py-2.5 rounded-xl border border-sanad-border text-xs font-bold text-slate-600">
                            {{ $isAr ? 'إلغاء' : 'Cancel' }}
                        </button>
                        <button type="button" wire:click="saveBasket" class="px-6 py-2.5 rounded-xl bg-sanad-gold text-white text-xs font-extrabold hover:bg-sanad-goldDark transition shadow-sm">
                            ✓ {{ $editingBasketId ? ($isAr ? 'حفظ تعديلات السلة' : 'Save Changes') : ($isAr ? 'إنشاء السلة وحفظها' : 'Create Basket') }}
                        </button>
                    </div>
                </div>
            </div>
        @endif

    {{-- ==================== MANAGE INDIVIDUAL ITEMS TAB (NO STOCK) ==================== --}}
    @elseif($activeTab === 'catalog')
        <!-- Header + Search & Filters -->
        <div class="bg-white rounded-2xl border border-sanad-border p-5 space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 class="text-base font-black text-sanad-primary">📦 {{ $isAr ? 'إدارة الأصناف الفردية' : 'Manage Individual Products' }}</h2>
                    <p class="text-xs text-slate-500 mt-0.5">
                        {{ $isAr ? 'أضف وعدّل واحذف المنتجات الفردية (مثل كيس طحين، علبة فول، كيس رز 1 كجم) وتحكم في إظهارها أو إخفائها على المنصة دون الحاجة لإدارة مخزون.' : 'Add, edit, or delete individual products with size, NIS price, photo, and visibility toggle.' }}
                    </p>
                </div>
                <button type="button" wire:click="openCreateItemModal"
                        class="px-5 py-2.5 rounded-xl bg-sanad-gold text-white text-xs font-extrabold hover:bg-sanad-goldDark transition shadow-sm">
                    + {{ $isAr ? 'أضف صنف جديد' : 'Add New Item' }}
                </button>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-12 gap-3 pt-2 border-t border-sanad-border">
                <div class="sm:col-span-5">
                    <input type="text" wire:model.live.debounce.250ms="itemSearch"
                           placeholder="🔍 {{ $isAr ? 'ابحث باسم الصنف، التصنيف أو الحجم (مثال: بقوليات، جبنة، طحين)...' : 'Search by item, category or size...' }}"
                           class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3.5 py-2.5 text-xs font-semibold focus:border-sanad-primary focus:outline-none">
                </div>

                <!-- Multi-Select Categories Dropdown -->
                <div class="sm:col-span-3 relative" x-data="{ openCatFilter: false }" @click.outside="openCatFilter = false">
                    @php $selectedCatsCount = count(array_filter($itemFilterCategoryIds)); @endphp
                    <button type="button"
                            @click="openCatFilter = !openCatFilter"
                            class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3.5 py-2.5 text-xs font-bold flex items-center justify-between gap-2 text-start hover:border-sanad-primary transition">
                        <span class="truncate {{ $selectedCatsCount > 0 ? 'text-sanad-primary font-extrabold' : 'text-slate-700' }}">
                            @if($selectedCatsCount > 0)
                                {{ $isAr ? "التصنيفات المحددة ({$selectedCatsCount})" : "Selected Categories ({$selectedCatsCount})" }}
                            @else
                                {{ $isAr ? 'كل تصنيفات الأصناف (اختيار متعدد)' : 'All Categories (Multi-select)' }}
                            @endif
                        </span>
                        <span class="text-slate-400 text-[10px] shrink-0 transition-transform" :class="openCatFilter ? 'rotate-180' : ''">▾</span>
                    </button>

                    <div x-show="openCatFilter"
                         x-cloak
                         x-transition:enter="transition ease-out duration-150"
                         x-transition:enter-start="opacity-0 scale-95 -translate-y-1"
                         x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                         class="absolute top-full mt-1.5 inset-x-0 z-40 rounded-2xl border border-sanad-border bg-white shadow-xl overflow-hidden">
                        <div class="px-3.5 py-2.5 border-b border-sanad-border bg-sanad-surface flex items-center justify-between gap-2">
                            <span class="text-[11px] font-extrabold text-sanad-primary">
                                {{ $isAr ? 'اختر تصنيفاً أو أكثر' : 'Select one or more' }}
                            </span>
                            @if($selectedCatsCount > 0)
                                <button type="button" wire:click="clearItemFilterCategories"
                                        class="text-[11px] font-extrabold text-red-600 hover:underline">
                                    {{ $isAr ? 'مسح الكل' : 'Clear' }}
                                </button>
                            @endif
                        </div>
                        <div class="max-h-60 overflow-y-auto divide-y divide-sanad-border/60 p-1.5">
                            @foreach($singleItemCategories as $cat)
                                <label class="flex items-center justify-between gap-2 px-2.5 py-2 rounded-xl hover:bg-sanad-surface cursor-pointer transition text-xs">
                                    <span class="flex items-center gap-2 min-w-0">
                                        <input type="checkbox"
                                               wire:model.live="itemFilterCategoryIds"
                                               value="{{ $cat->id }}"
                                               class="w-4 h-4 rounded border-slate-300 text-sanad-primary focus:ring-sanad-primary shrink-0">
                                        <span class="font-bold text-sanad-slate truncate">
                                            {{ $cat->icon ? ($cat->icon . ' ') : '' }}{{ $cat->localized('name') }}
                                        </span>
                                    </span>
                                    <span class="px-1.5 py-0.5 rounded-full bg-sanad-surface border border-sanad-border text-[10px] font-extrabold text-slate-500 ltr-num shrink-0">
                                        {{ $cat->items_count }}
                                    </span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="sm:col-span-2">
                    <select wire:model.live="itemFilterStatus" class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3 py-2.5 text-xs font-bold">
                        <option value="all">{{ $isAr ? 'كل الحالات' : 'All Statuses' }}</option>
                        <option value="available">{{ $isAr ? 'متاح على المنصة' : 'Available (Shown)' }}</option>
                        <option value="hidden">{{ $isAr ? 'غير متاح (مخفي)' : 'Unavailable (Hidden)' }}</option>
                    </select>
                </div>
                <div class="sm:col-span-2">
                    <button type="button" wire:click="resetItemFilters"
                            class="w-full py-2.5 rounded-xl border border-sanad-border text-xs font-bold text-slate-600 hover:bg-sanad-surface transition">
                        ↺ {{ $isAr ? 'إعادة ضبط' : 'Reset' }}
                    </button>
                </div>
            </div>
        </div>

        <!-- Individual Products Table -->
        <div class="bg-white rounded-2xl border border-sanad-border overflow-hidden">
            <div class="px-5 py-3.5 border-b border-sanad-border flex items-center justify-between">
                <span class="font-extrabold text-sanad-primary text-sm">
                    {{ $isAr ? 'قائمة الأصناف الفردية' : 'Individual Products List' }}
                    <span class="text-xs text-slate-400 font-bold ltr-num">({{ method_exists($singleItemsList, 'total') ? $singleItemsList->total() : $singleItemsList->count() }})</span>
                </span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-xs sm:text-sm">
                    <thead class="bg-sanad-surface text-xs text-slate-500">
                        <tr>
                            <th class="px-4 py-3 text-start">{{ $isAr ? 'الصنف' : 'Product' }}</th>
                            <th class="px-4 py-3 text-start">{{ $isAr ? 'التصنيف' : 'Category' }}</th>
                            <th class="px-4 py-3 text-center">{{ $isAr ? 'الحجم / الوزن / السعة' : 'Size / Weight' }}</th>
                            <th class="px-4 py-3 text-center">{{ $isAr ? 'السعر (NIS ₪)' : 'Price (NIS ₪)' }}</th>
                            <th class="px-4 py-3 text-center">{{ $isAr ? 'حالة العرض على المنصة' : 'Platform Visibility' }}</th>
                            <th class="px-4 py-3 text-end">{{ $isAr ? 'إجراءات' : 'Actions' }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-sanad-border">
                        @forelse($singleItemsList as $item)
                            <tr class="hover:bg-sanad-surface/50 transition {{ !$item->is_active ? 'opacity-65' : '' }}">
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-3">
                                        <img src="{{ $item->imageUrl() }}" alt="{{ $item->localized('name') }}"
                                             class="w-11 h-11 rounded-xl object-cover border border-sanad-border shrink-0">
                                        <div>
                                            <div class="font-extrabold text-sanad-primary">{{ $item->name_ar }}</div>
                                            <div class="text-[11px] text-slate-500" dir="ltr">{{ $item->name_en }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3 font-semibold text-slate-700">{{ $item->category?->localized('name') }}</td>
                                <td class="px-4 py-3 text-center">
                                    @if($item->unit_size_ar || $item->unit_size_en)
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-slate-200/80 border border-slate-300/70 text-[11px] font-bold text-slate-600">
                                            {{ $isAr ? ($item->unit_size_ar ?: $item->unit_size_en) : ($item->unit_size_en ?: $item->unit_size_ar) }}
                                        </span>
                                    @else
                                        <span class="text-slate-400 text-xs">—</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-center font-black text-sanad-primary ltr-num">
                                    ₪{{ number_format(round((float) $item->price_usd * $nisRate, 2), 2) }}
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <button type="button" wire:click="toggleItemAvailability({{ $item->id }})"
                                            class="px-3 py-1 rounded-full text-xs font-extrabold transition {{ $item->is_active ? 'bg-sanad-emeraldLight text-sanad-emerald hover:bg-sanad-emerald hover:text-white' : 'bg-red-50 text-red-600 border border-red-200 hover:bg-red-600 hover:text-white' }}">
                                        {{ $item->is_active ? ($isAr ? '✓ متاح (معروض)' : '✓ Available') : ($isAr ? '✕ غير متاح (مخفي)' : '✕ Hidden') }}
                                    </button>
                                </td>
                                <td class="px-4 py-3 text-end">
                                    <div class="inline-flex items-center gap-1.5">
                                        <button type="button" wire:click="editSingleItem({{ $item->id }})"
                                                class="px-3 py-1.5 rounded-xl bg-sanad-primaryLight text-sanad-primary text-xs font-extrabold hover:bg-sanad-primary hover:text-white transition">
                                            ✎ {{ $isAr ? 'تعديل' : 'Edit' }}
                                        </button>
                                        <button type="button"
                                                wire:click="deleteSingleItem({{ $item->id }})"
                                                wire:confirm="{{ $isAr ? 'هل أنت متأكد من حذف هذا الصنف نهائياً؟' : 'Are you sure you want to delete this item?' }}"
                                                class="px-3 py-1.5 rounded-xl bg-red-50 text-red-600 border border-red-200 text-xs font-extrabold hover:bg-red-600 hover:text-white transition">
                                            🗑 {{ $isAr ? 'حذف' : 'Delete' }}
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-10 text-center text-slate-400 text-xs">
                                    {{ $isAr ? 'لا توجد أصناف فردية مطابقة لخيارات البحث.' : 'No individual items match your search.' }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if(method_exists($singleItemsList, 'hasPages') && $singleItemsList->hasPages())
                <div class="px-5 py-4 border-t border-sanad-border bg-sanad-surface/50">
                    {{ $singleItemsList->links('vendor.livewire.hadeyati-pagination') }}
                </div>
            @endif
        </div>

        {{-- Add / Edit Individual Product Popup Modal --}}
        @if($showItemModal)
            <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm"
                 wire:click.self="closeItemModal"
                 role="dialog" aria-modal="true">
                <div class="bg-white rounded-3xl border border-sanad-border shadow-2xl max-w-2xl w-full max-h-[90vh] overflow-y-auto p-6 space-y-5 relative">
                    <div class="flex items-center justify-between border-b border-sanad-border pb-3">
                        <div>
                            <h3 class="text-lg font-black text-sanad-primary">
                                📦 {{ $editingItemId ? ($isAr ? 'تعديل بيانات الصنف' : 'Edit Product') : ($isAr ? 'إضافة صنف فردي جديد' : 'Add New Product') }}
                            </h3>
                            <p class="text-xs text-slate-500 mt-0.5">
                                {{ $isAr ? 'أدخل اسم الصنف، حجمه أو وزنه أو سعته، سعره بالشيكل، وصورته.' : 'Enter product name, size/weight, NIS price, photo, and availability.' }}
                            </p>
                        </div>
                        <button type="button" wire:click="closeItemModal"
                                class="w-9 h-9 rounded-xl bg-sanad-surface border border-sanad-border text-sanad-slate font-black text-sm hover:bg-red-50 hover:text-red-600 transition">
                            ✕
                        </button>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">{{ $isAr ? 'اسم الصنف (عربي)' : 'Product Name (AR)' }}</label>
                            <input type="text" wire:model="itemNameAr" placeholder="{{ $isAr ? 'مثال: كيس طحين / علبة فول / كيس رز' : 'Arabic name' }}"
                                   class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3.5 py-2.5 text-xs font-semibold">
                            @error('itemNameAr') <span class="text-xs text-red-600 font-bold">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">{{ $isAr ? 'اسم الصنف (إنجليزي)' : 'Product Name (EN)' }}</label>
                            <input type="text" wire:model="itemNameEn" dir="ltr" placeholder="e.g. Basmati Rice Bag"
                                   class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3.5 py-2.5 text-xs font-semibold">
                            @error('itemNameEn') <span class="text-xs text-red-600 font-bold">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">{{ $isAr ? 'الحجم / الوزن / السعة (عربي)' : 'Size / Weight / Capacity (AR)' }}</label>
                            <input type="text" wire:model="itemUnitSizeAr" placeholder="{{ $isAr ? 'مثال: 1 كجم، 25 كجم، 400 جم، 3 لتر' : 'e.g. 1 kg' }}"
                                   class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3.5 py-2.5 text-xs font-semibold">
                            @error('itemUnitSizeAr') <span class="text-xs text-red-600 font-bold">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">{{ $isAr ? 'الحجم / الوزن / السعة (إنجليزي - اختياري)' : 'Size / Weight / Capacity (EN)' }}</label>
                            <input type="text" wire:model="itemUnitSizeEn" dir="ltr" placeholder="e.g. 1 kg, 400g, 3L"
                                   class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3.5 py-2.5 text-xs font-semibold">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">{{ $isAr ? 'التصنيف' : 'Category' }}</label>
                            <select wire:model="itemCategoryId" class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3 py-2.5 text-xs font-bold">
                                @foreach($singleItemCategories as $cat)
                                    <option value="{{ $cat->id }}">{{ $cat->icon ? ($cat->icon . ' ') : '' }}{{ $cat->localized('name') }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">{{ $isAr ? 'السعر (شيكل NIS ₪)' : 'Price (NIS ₪)' }}</label>
                            <input type="number" step="0.5" wire:model="itemPriceNis" dir="ltr"
                                   class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3.5 py-2.5 text-xs font-bold">
                            @error('itemPriceNis') <span class="text-xs text-red-600 font-bold">{{ $message }}</span> @enderror
                        </div>

                        <!-- Product Image Upload + Preview -->
                        <div class="sm:col-span-2 rounded-2xl bg-sanad-surface border border-sanad-border p-4 flex flex-wrap items-center gap-4">
                            <div class="w-16 h-16 rounded-2xl overflow-hidden bg-white border border-sanad-border shrink-0 flex items-center justify-center">
                                @if($itemImageUpload)
                                    <img src="{{ $itemImageUpload->temporaryUrl() }}" alt="Preview" class="w-full h-full object-cover">
                                @elseif($itemExistingImage)
                                    <img src="{{ asset($itemExistingImage) }}" alt="Current" class="w-full h-full object-cover">
                                @else
                                    <span class="text-2xl">📦</span>
                                @endif
                            </div>
                            <div class="flex-1 min-w-[200px]">
                                <label class="block text-xs font-extrabold text-sanad-primary mb-1">
                                    🖼 {{ $isAr ? 'صورة الصنف (JPG / PNG / WebP)' : 'Product Image (JPG / PNG / WebP)' }}
                                </label>
                                <input type="file" wire:model="itemImageUpload" accept="image/*"
                                       class="block w-full text-xs text-slate-600 file:me-3 file:py-1.5 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-extrabold file:bg-sanad-primaryLight file:text-sanad-primary hover:file:bg-sanad-primary hover:file:text-white transition">
                                @error('itemImageUpload') <span class="text-xs text-red-600 font-bold mt-1 block">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <!-- Platform Availability Toggle -->
                        <div class="sm:col-span-2">
                            <label class="flex items-center gap-3 p-3.5 rounded-2xl border cursor-pointer transition {{ $itemIsActive ? 'bg-sanad-emeraldLight/70 border-sanad-emerald/40' : 'bg-red-50/70 border-red-200' }}">
                                <input type="checkbox" wire:model.live="itemIsActive" class="w-4 h-4 rounded text-sanad-emerald focus:ring-sanad-emerald">
                                <div>
                                    <div class="text-xs font-extrabold {{ $itemIsActive ? 'text-sanad-emerald' : 'text-red-700' }}">
                                        {{ $itemIsActive ? ($isAr ? 'متاح — يُعرض الصنف على المنصة' : 'Available — Visible on Platform') : ($isAr ? 'غير متاح — مخفي عن المنصة' : 'Unavailable — Hidden from Platform') }}
                                    </div>
                                    <div class="text-[11px] text-slate-500">
                                        {{ $isAr ? 'عند إلغاء التفعيل يتم إخفاء الصنف تلقائياً من صفحات المنصة دون حذفه.' : 'Uncheck to hide this product from the storefront without deleting it.' }}
                                    </div>
                                </div>
                            </label>
                        </div>
                    </div>

                    <div class="flex items-center justify-end gap-2.5 pt-2 border-t border-sanad-border">
                        <button type="button" wire:click="closeItemModal" class="px-5 py-2.5 rounded-xl border border-sanad-border text-xs font-bold text-slate-600">
                            {{ $isAr ? 'إلغاء' : 'Cancel' }}
                        </button>
                        <button type="button" wire:click="saveSingleItem" class="px-6 py-2.5 rounded-xl bg-sanad-gold text-white text-xs font-extrabold hover:bg-sanad-goldDark transition shadow-sm">
                            ✓ {{ $editingItemId ? ($isAr ? 'حفظ التعديلات' : 'Save Changes') : ($isAr ? 'حفظ الصنف الجديد' : 'Create Product') }}
                        </button>
                    </div>
                </div>
            </div>
        @endif

    {{-- ==================== CATEGORIES MANAGEMENT TAB (SINGLE ITEMS & BASKETS) ==================== --}}
    @elseif($activeTab === 'categories')
        @php
            $scopeMeta = [
                'single_item' => ['bg-sanad-primaryLight text-sanad-primary', $isAr ? '📦 تصنيف أصناف فردية' : '📦 Individual Items'],
                'basket'      => ['bg-sanad-goldLight text-sanad-goldDark',   $isAr ? '🎁 تصنيف سلال' : '🎁 Baskets'],
                'both'        => ['bg-sanad-emeraldLight text-sanad-emerald', $isAr ? 'مشترك (سلال وأصناف)' : 'Both (Items & Baskets)'],
            ];
        @endphp

        <!-- Search & Scope Filter Bar -->
        <div class="bg-white rounded-2xl border border-sanad-border p-5 shadow-sm space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 class="text-base sm:text-lg font-black text-sanad-primary">
                        🏷 {{ $isAr ? 'إدارة تصنيفات الأصناف الفردية والسلال' : 'Manage Individual Items & Baskets Categories' }}
                    </h2>
                    <p class="text-xs text-slate-500 mt-0.5">
                        {{ $isAr ? 'أضف أو عدّل أو رتب تصنيفات الأصناف الفردية (مثل: بقوليات، معلبات، أجبان وألبان، دقيق وقمح، مسليات ومكسرات) وتصنيفات السلال.' : 'Create, edit, sort, and manage categories for individual products and baskets.' }}
                    </p>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <button type="button" wire:click="openCreateCategoryModal('single_item')"
                            class="px-4 py-2 rounded-xl bg-sanad-primary text-white text-xs font-extrabold hover:bg-sanad-primaryDark transition shadow-sm">
                        + {{ $isAr ? 'تصنيف أصناف فردية' : 'Add Item Category' }}
                    </button>
                    <button type="button" wire:click="openCreateCategoryModal('basket')"
                            class="px-4 py-2 rounded-xl bg-sanad-gold text-white text-xs font-extrabold hover:bg-sanad-goldDark transition shadow-sm">
                        + {{ $isAr ? 'تصنيف سلال' : 'Add Basket Category' }}
                    </button>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-12 gap-3 pt-2 border-t border-sanad-border">
                <div class="sm:col-span-6">
                    <input type="text" wire:model.live.debounce.250ms="catSearch"
                           placeholder="🔍 {{ $isAr ? 'ابحث باسم التصنيف (عربي أو إنجليزي)...' : 'Search category name...' }}"
                           class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3.5 py-2.5 text-xs font-semibold">
                </div>
                <div class="sm:col-span-4">
                    <select wire:model.live="catFilterScope" class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3 py-2.5 text-xs font-bold">
                        <option value="all">{{ $isAr ? 'جميع أنواع التصنيفات' : 'All Category Types' }}</option>
                        <option value="single_item">{{ $isAr ? '📦 تصنيفات الأصناف الفردية' : '📦 Individual Item Categories' }}</option>
                        <option value="basket">{{ $isAr ? '🎁 تصنيفات السلال' : '🎁 Basket Categories' }}</option>
                        <option value="both">{{ $isAr ? 'مشترك (سلال وأصناف)' : 'Both (Items & Baskets)' }}</option>
                    </select>
                </div>
                <div class="sm:col-span-2">
                    <button type="button" wire:click="resetCategoryFilters"
                            class="w-full py-2.5 rounded-xl border border-sanad-border text-xs font-bold text-slate-600 hover:bg-sanad-surface transition">
                        ↺ {{ $isAr ? 'إعادة ضبط' : 'Reset' }}
                    </button>
                </div>
            </div>
        </div>

        <!-- Categories Table -->
        <div class="bg-white rounded-2xl border border-sanad-border overflow-hidden shadow-sm">
            <div class="px-5 py-3.5 border-b border-sanad-border flex items-center justify-between">
                <span class="font-extrabold text-sanad-primary text-sm">
                    🏷 {{ $isAr ? 'قائمة التصنيفات' : 'Categories List' }}
                    <span class="text-xs text-slate-400 font-bold ltr-num">({{ $managedCategories->count() }})</span>
                </span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-xs sm:text-sm">
                    <thead class="bg-sanad-surface text-xs text-slate-500">
                        <tr>
                            <th class="px-4 py-3 text-start">{{ $isAr ? 'التصنيف' : 'Category' }}</th>
                            <th class="px-4 py-3 text-center">{{ $isAr ? 'النوع / النطاق' : 'Type / Scope' }}</th>
                            <th class="px-4 py-3 text-center">{{ $isAr ? 'عدد العناصر' : 'Items Count' }}</th>
                            <th class="px-4 py-3 text-center">{{ $isAr ? 'الترتيب' : 'Order' }}</th>
                            <th class="px-4 py-3 text-center">{{ $isAr ? 'الحالة' : 'Status' }}</th>
                            <th class="px-4 py-3 text-end">{{ $isAr ? 'إجراءات' : 'Actions' }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-sanad-border">
                        @forelse($managedCategories as $cat)
                            @php
                                $sc = $scopeMeta[$cat->scope ?? 'both'] ?? $scopeMeta['both'];
                            @endphp
                            <tr class="hover:bg-sanad-surface/50 transition {{ !$cat->is_active ? 'opacity-65' : '' }}">
                                <td class="px-4 py-3 text-start">
                                    <div class="flex items-center gap-3">
                                        <span class="w-10 h-10 rounded-xl bg-sanad-surface border border-sanad-border flex items-center justify-center text-lg shrink-0">
                                            {{ $cat->icon ?: '🏷' }}
                                        </span>
                                        <div>
                                            <div class="font-extrabold text-sanad-primary">{{ $cat->name_ar }}</div>
                                            <div class="text-[11px] text-slate-500" dir="ltr">{{ $cat->name_en }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <span class="px-2.5 py-1 rounded-full text-[11px] font-extrabold {{ $sc[0] }}">
                                        {{ $sc[1] }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-center font-black text-sanad-primary">
                                    <span class="ltr-num">{{ $cat->items_count ?? 0 }}</span>
                                </td>
                                <td class="px-4 py-3 text-center font-bold text-slate-600">
                                    <span class="ltr-num">{{ $cat->sort_order }}</span>
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <button type="button" wire:click="toggleCategoryActive({{ $cat->id }})"
                                            class="px-3 py-1 rounded-full text-xs font-extrabold transition {{ $cat->is_active ? 'bg-sanad-emeraldLight text-sanad-emerald hover:bg-sanad-emerald hover:text-white' : 'bg-slate-100 text-slate-500 hover:bg-slate-600 hover:text-white' }}">
                                        {{ $cat->is_active ? ($isAr ? '✓ مفعّل' : '✓ Active') : ($isAr ? 'مخفي' : 'Hidden') }}
                                    </button>
                                </td>
                                <td class="px-4 py-3 text-end">
                                    <div class="inline-flex items-center gap-1.5">
                                        <button type="button" wire:click="openEditCategoryModal({{ $cat->id }})"
                                                class="px-3 py-1.5 rounded-xl bg-sanad-primaryLight text-sanad-primary text-xs font-extrabold hover:bg-sanad-primary hover:text-white transition">
                                            ✏ {{ $isAr ? 'تعديل' : 'Edit' }}
                                        </button>
                                        <button type="button" wire:click="deleteCategory({{ $cat->id }})"
                                                wire:confirm="{{ $isAr ? 'هل أنت متأكد من حذف هذا التصنيف؟' : 'Are you sure you want to delete this category?' }}"
                                                class="px-3 py-1.5 rounded-xl bg-red-50 text-red-600 border border-red-200 text-xs font-extrabold hover:bg-red-600 hover:text-white transition">
                                            🗑 {{ $isAr ? 'حذف' : 'Delete' }}
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-10 text-center text-slate-400 text-xs">
                                    {{ $isAr ? 'لا توجد تصنيفات مطابقة لخيارات البحث.' : 'No categories match your search.' }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Add / Edit Category Popup Modal --}}
        @if($showCategoryModal)
            <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm"
                 wire:click.self="closeCategoryModal"
                 role="dialog" aria-modal="true">
                <div class="bg-white rounded-3xl border border-sanad-border shadow-2xl max-w-xl w-full p-6 space-y-5">
                    <div class="flex items-center justify-between border-b border-sanad-border pb-3">
                        <h3 class="text-base sm:text-lg font-black text-sanad-primary">
                            🏷 {{ $editingCategoryId ? ($isAr ? 'تعديل التصنيف' : 'Edit Category') : ($isAr ? 'إضافة تصنيف جديد' : 'Add New Category') }}
                        </h3>
                        <button type="button" wire:click="closeCategoryModal"
                                class="w-8 h-8 rounded-full bg-sanad-surface text-slate-500 hover:bg-red-50 hover:text-red-600 font-black">
                            ✕
                        </button>
                    </div>

                    <form wire:submit.prevent="saveCategory" class="space-y-4 text-xs sm:text-sm">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-extrabold text-slate-600 mb-1">{{ $isAr ? 'اسم التصنيف (عربي) *' : 'Category Name (AR) *' }}</label>
                                <input type="text" wire:model="catNameAr" required placeholder="{{ $isAr ? 'مثال: بقوليات، معلبات، أجبان وألبان...' : 'Arabic name' }}"
                                       class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3.5 py-2.5 text-sm font-semibold focus:border-sanad-primary focus:outline-none">
                                @error('catNameAr') <p class="text-red-600 text-[11px] font-bold mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="block text-xs font-extrabold text-slate-600 mb-1">{{ $isAr ? 'اسم التصنيف (إنجليزي) *' : 'Category Name (EN) *' }}</label>
                                <input type="text" wire:model="catNameEn" required dir="ltr" placeholder="e.g. Legumes, Dairy & Cheese"
                                       class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3.5 py-2.5 text-sm font-semibold focus:border-sanad-primary focus:outline-none">
                                @error('catNameEn') <p class="text-red-600 text-[11px] font-bold mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <div class="sm:col-span-2">
                                <label class="block text-xs font-extrabold text-slate-600 mb-1">{{ $isAr ? 'نوع التصنيف (النطاق) *' : 'Category Scope *' }}</label>
                                <select wire:model="catScope" class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3.5 py-2.5 text-sm font-bold text-sanad-primary focus:border-sanad-primary focus:outline-none">
                                    <option value="single_item">{{ $isAr ? '📦 تصنيف للأصناف الفردية' : '📦 Individual Items Category' }}</option>
                                    <option value="basket">{{ $isAr ? '🎁 تصنيف للسلال' : '🎁 Baskets Category' }}</option>
                                    <option value="both">{{ $isAr ? 'مشترك (السلال والأصناف)' : 'Both (Items & Baskets)' }}</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-extrabold text-slate-600 mb-1">{{ $isAr ? 'الأيقونة (إيموجي)' : 'Icon (Emoji)' }}</label>
                                <input type="text" wire:model="catIcon" placeholder="🥫"
                                       class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3.5 py-2.5 text-sm text-center font-bold focus:border-sanad-primary focus:outline-none">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 items-center">
                            <div>
                                <label class="block text-xs font-extrabold text-slate-600 mb-1">{{ $isAr ? 'ترتيب الظهور' : 'Sort Order' }}</label>
                                <input type="number" min="0" max="999" wire:model="catSortOrder" dir="ltr"
                                       class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3.5 py-2.5 text-sm font-bold focus:border-sanad-primary focus:outline-none">
                            </div>
                            <label class="inline-flex items-center gap-2 cursor-pointer font-extrabold text-xs text-sanad-primary pt-4">
                                <input type="checkbox" wire:model="catIsActive"
                                       class="w-4 h-4 rounded border-slate-300 text-sanad-emerald focus:ring-sanad-emerald">
                                <span>{{ $isAr ? 'تصنيف مفعّل وظاهر' : 'Active & Visible' }}</span>
                            </label>
                        </div>

                        <div class="flex items-center justify-end gap-2 pt-3 border-t border-sanad-border">
                            <button type="button" wire:click="closeCategoryModal"
                                    class="px-5 py-2.5 rounded-xl bg-sanad-surface border border-sanad-border text-xs font-extrabold text-slate-600">
                                {{ $isAr ? 'إلغاء' : 'Cancel' }}
                            </button>
                            <button type="submit"
                                    class="px-6 py-2.5 rounded-xl bg-sanad-gold text-white text-xs font-extrabold hover:bg-sanad-goldDark transition shadow-sm">
                                ✓ {{ $editingCategoryId ? ($isAr ? 'حفظ التعديلات' : 'Save Changes') : ($isAr ? 'إضافة التصنيف' : 'Create Category') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        @endif

    {{-- ==================== DELIVERY PRICING TAB ==================== --}}
    @elseif($activeTab === 'pricing')
        <div class="bg-white rounded-2xl border border-sanad-border overflow-hidden">
            <div class="px-5 py-4 border-b border-sanad-border font-extrabold text-sanad-primary text-sm">
                {{ $isAr ? 'تسعيرة التوصيل ة للمحافظات الخمس (شيكل NIS ₪)' : 'Governorate Delivery Fees (NIS ₪)' }}
            </div>
            <div class="divide-y divide-sanad-border">
                @foreach($governorates as $gov)
                    <div class="p-4 flex flex-wrap items-center justify-between gap-4">
                        <div>
                            <div class="font-extrabold text-sanad-primary">{{ $gov->localized('name') }}</div>
                            <div class="text-xs text-slate-500">{{ $gov->cities->pluck($isAr ? 'name_ar' : 'name_en')->implode(' • ') }}</div>
                        </div>
                        <div class="flex items-center gap-2">
                            <input type="number" step="0.5" wire:model="govFeeEdits.{{ $gov->id }}" dir="ltr" class="w-24 rounded-xl border border-sanad-border bg-sanad-surface px-3 py-1.5 text-sm font-bold text-center">
                            <button wire:click="updateGovernorateFee({{ $gov->id }})" class="px-4 py-1.5 rounded-xl bg-sanad-emerald text-white text-xs font-extrabold">{{ $isAr ? 'تحديث' : 'Update' }}</button>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

    {{-- ==================== BENEFICIARY POOL TAB (FAIRNESS BY BENEFITS COUNT, NO COOLDOWN) ==================== --}}
    @elseif($activeTab === 'beneficiaries')
        <!-- Search, Filter & Sort Bar -->
        <div class="bg-white rounded-2xl border border-sanad-border p-5 shadow-sm">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 items-end">
                <div class="lg:col-span-4">
                    <label class="block text-[11px] font-bold text-slate-500 mb-1">{{ $isAr ? 'بحث بالاسم، الهوية، الجوال، الرمز أو العنوان' : 'Search Name, ID, Phone, Code or Address' }}</label>
                    <input type="text" wire:model.live.debounce.250ms="benSearch"
                           placeholder="🔍 {{ $isAr ? 'ابحث باسم الأسرة، رقم الهوية، الجوال...' : 'Search name, ID, phone...' }}"
                           class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3.5 py-2 text-xs font-semibold">
                </div>
                <div class="lg:col-span-2">
                    <label class="block text-[11px] font-bold text-slate-500 mb-1">{{ $isAr ? 'المحافظة' : 'Governorate' }}</label>
                    <select wire:model.live="benFilterGovernorateId" class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3 py-2 text-xs font-bold">
                        <option value="">{{ $isAr ? 'كل المحافظات' : 'All Governorates' }}</option>
                        @foreach($governorates as $gov)
                            <option value="{{ $gov->id }}">{{ $gov->localized('name') }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="lg:col-span-2">
                    <label class="block text-[11px] font-bold text-slate-500 mb-1">{{ $isAr ? 'الحالة' : 'Status' }}</label>
                    <select wire:model.live="benFilterStatus" class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3 py-2 text-xs font-bold">
                        <option value="all">{{ $isAr ? 'جميع الحالات' : 'All' }}</option>
                        <option value="active">{{ $isAr ? 'نشطة' : 'Active' }}</option>
                        <option value="paused">{{ $isAr ? 'موقوفة' : 'Paused' }}</option>
                    </select>
                </div>
                <div class="lg:col-span-2">
                    <label class="block text-[11px] font-bold text-slate-500 mb-1">{{ $isAr ? 'فرز حسب' : 'Sort By' }}</label>
                    <select wire:model.live="benSortBy" class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3 py-2 text-xs font-bold">
                        <option value="least_benefited">{{ $isAr ? 'الأقل استفادة أولاً (العدالة)' : 'Least Benefited First' }}</option>
                        <option value="most_benefited">{{ $isAr ? 'الأكثر استفادة أولاً' : 'Most Benefited First' }}</option>
                        <option value="largest_family">{{ $isAr ? 'الأكبر عدداً للأفراد' : 'Largest Family' }}</option>
                        <option value="newest">{{ $isAr ? 'الأحدث إضافة' : 'Newest Added' }}</option>
                    </select>
                </div>
                <div class="lg:col-span-2">
                    <button type="button" wire:click="resetBeneficiaryFilters"
                            class="w-full py-2 rounded-xl border border-sanad-border text-xs font-bold text-slate-600 hover:border-sanad-primary hover:text-sanad-primary transition">
                        ↺ {{ $isAr ? 'إعادة ضبط' : 'Reset' }}
                    </button>
                </div>
            </div>
        </div>

        <!-- Bulk Status Action Bar -->
        @if(!empty($selectedBeneficiaryIds))
            <div class="rounded-2xl bg-sanad-goldLight/80 border border-sanad-gold/50 p-4 flex flex-wrap items-center justify-between gap-3 shadow-sm">
                <div class="flex items-center gap-2.5">
                    <span class="px-3 py-1 rounded-full bg-sanad-gold text-white text-xs font-black ltr-num">{{ count($selectedBeneficiaryIds) }}</span>
                    <span class="text-xs font-extrabold text-sanad-primary">{{ $isAr ? 'أسرة محددة — تغيير الحالة:' : 'selected families:' }}</span>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <select wire:model="bulkBenStatus" class="rounded-xl border border-sanad-border bg-white px-3 py-2 text-xs font-bold">
                        <option value="">{{ $isAr ? '— اختر الحالة —' : '— Select Status —' }}</option>
                        <option value="active">{{ $isAr ? 'تفعيل (نشطة)' : 'Set Active' }}</option>
                        <option value="paused">{{ $isAr ? 'إيقاف مؤقت (موقوفة)' : 'Set Paused' }}</option>
                    </select>
                    <button type="button" wire:click="applyBulkBeneficiaryStatus"
                            class="px-4 py-2 rounded-xl bg-sanad-primary text-white text-xs font-extrabold hover:bg-sanad-primaryDark transition">
                        ✓ {{ $isAr ? 'تطبيق' : 'Apply' }}
                    </button>
                    <button type="button" wire:click="clearSelectedBeneficiaries"
                            class="px-3 py-2 rounded-xl bg-white border border-sanad-border text-xs font-bold text-slate-600">
                        ✕ {{ $isAr ? 'إلغاء' : 'Clear' }}
                    </button>
                </div>
            </div>
        @endif

        @php
            $pageBenIds = $paginatedBeneficiaries ? $paginatedBeneficiaries->pluck('id')->all() : [];
            $allBenPageSelected = !empty($pageBenIds) && count(array_diff($pageBenIds, array_map('intval', $selectedBeneficiaryIds))) === 0;
        @endphp

        <div class="bg-white rounded-2xl border border-sanad-border overflow-hidden shadow-sm">
            <div class="px-5 py-3.5 border-b border-sanad-border flex flex-wrap items-center justify-between gap-3">
                <span class="font-extrabold text-sanad-primary text-sm">
                    👨‍👩‍👧‍👦 {{ $isAr ? 'الأسر المرشحة (مرتّبة حسب عدالة مرات الاستفادة)' : 'Nominated Families Registry' }}
                    <span class="text-xs text-slate-400 font-bold ltr-num">({{ $paginatedBeneficiaries?->total() ?? 0 }})</span>
                </span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-xs sm:text-sm">
                    <thead class="bg-sanad-surface text-xs text-slate-500">
                        <tr>
                            <th class="px-4 py-3 text-center w-10">
                                <input type="checkbox"
                                       wire:click="toggleSelectPageBeneficiaries({{ json_encode($pageBenIds) }})"
                                       @checked($allBenPageSelected)
                                       class="w-4 h-4 rounded border-sanad-border text-sanad-primary focus:ring-sanad-primary cursor-pointer">
                            </th>
                            <th class="px-4 py-3 text-start">{{ $isAr ? 'الأسرة والرمز' : 'Family & Code' }}</th>
                            <th class="px-4 py-3 text-start">{{ $isAr ? 'رقم التواصل' : 'Contact' }}</th>
                            <th class="px-4 py-3 text-start">{{ $isAr ? 'المحافظة والعنوان التفصيلي' : 'Governorate & Address' }}</th>
                            <th class="px-4 py-3 text-center">{{ $isAr ? 'الأفراد' : 'Size' }}</th>
                            <th class="px-4 py-3 text-center">{{ $isAr ? 'مرات الاستفادة' : 'Benefits Count' }}</th>
                            <th class="px-4 py-3 text-center">{{ $isAr ? 'الحالة' : 'Status' }}</th>
                            <th class="px-4 py-3 text-end">{{ $isAr ? 'إجراءات' : 'Actions' }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-sanad-border">
                        @forelse($paginatedBeneficiaries ?? [] as $ben)
                            @php
                                $isBenSelected = in_array($ben->id, array_map('intval', $selectedBeneficiaryIds), true);
                                $bCount = (int) ($ben->benefits_count ?? 0);
                            @endphp
                            <tr class="hover:bg-sanad-surface/50 transition {{ $isBenSelected ? 'bg-sanad-goldLight/40' : '' }}">
                                <td class="px-4 py-3 text-center">
                                    <input type="checkbox" wire:model.live="selectedBeneficiaryIds" value="{{ $ben->id }}"
                                           class="w-4 h-4 rounded border-sanad-border text-sanad-primary focus:ring-sanad-primary cursor-pointer">
                                </td>
                                <td class="px-4 py-3 text-start">
                                    <div class="font-extrabold text-sanad-primary">{{ $ben->full_name_encrypted }}</div>
                                    <div class="text-[11px] text-slate-400 font-bold flex flex-wrap items-center gap-2 mt-0.5">
                                        <span class="ltr-num">{{ $ben->code }}</span>
                                        @if($ben->national_id_encrypted)
                                            <span class="px-1.5 py-0.5 rounded bg-sanad-surface border border-sanad-border text-slate-600 ltr-num">
                                                🪪 {{ $ben->national_id_encrypted }}
                                            </span>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-start font-bold text-slate-700">
                                    <span class="ltr-num">{{ $ben->phone_encrypted ?? '—' }}</span>
                                </td>
                                <td class="px-4 py-3 text-start">
                                    <div class="font-bold text-sanad-slate">
                                        {{ $ben->governorate?->localized('name') ?? '—' }}
                                        @if($ben->city)
                                            <span class="text-slate-400 font-normal">• {{ $ben->city->localized('name') }}</span>
                                        @endif
                                        @if(!empty($ben->neighborhood))
                                            <span class="text-slate-500 font-semibold">• {{ $ben->neighborhood }}</span>
                                        @endif
                                    </div>
                                    <div class="text-[11px] text-slate-500 mt-0.5 line-clamp-1">
                                        @if(!empty($ben->nearest_landmark))
                                            <span class="font-bold text-sanad-primary">{{ $isAr ? 'قرب:' : 'Near:' }} {{ $ben->nearest_landmark }}</span>
                                            @if($ben->address_encrypted) — @endif
                                        @endif
                                        {{ $ben->address_encrypted ?: (empty($ben->nearest_landmark) ? '—' : '') }}
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-center font-bold">
                                    <span class="ltr-num">{{ $ben->family_size }}</span>
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <button type="button" wire:click="openBeneficiaryHistory({{ $ben->id }})"
                                            title="{{ $isAr ? 'عرض سجل الحملات والسلال التي استفاد منها' : 'View campaigns & baskets history' }}"
                                            class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-black ltr-num transition hover:ring-2 hover:ring-sanad-primary/30 {{ $bCount === 0 ? 'bg-sanad-emeraldLight text-sanad-emerald' : 'bg-sanad-goldLight text-sanad-goldDark' }}">
                                        <span>{{ $bCount }}</span>
                                        <span class="text-[10px]">📋</span>
                                    </button>
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <button wire:click="toggleBeneficiaryActive({{ $ben->id }})" class="px-3 py-1 rounded-lg text-xs font-bold {{ $ben->is_active ? 'bg-sanad-emeraldLight text-sanad-emerald' : 'bg-slate-100 text-slate-500' }}">
                                        {{ $ben->is_active ? ($isAr ? 'نشطة' : 'Active') : ($isAr ? 'موقوفة' : 'Paused') }}
                                    </button>
                                </td>
                                <td class="px-4 py-3 text-end">
                                    <div class="inline-flex items-center gap-1.5">
                                        <button type="button" wire:click="openBeneficiaryHistory({{ $ben->id }})"
                                                class="px-2.5 py-1.5 rounded-xl bg-sanad-surface border border-sanad-border text-sanad-primary text-xs font-extrabold hover:border-sanad-primary transition">
                                            📋 {{ $isAr ? 'السجل' : 'History' }}
                                        </button>
                                        <button type="button" wire:click="openEditBeneficiaryModal({{ $ben->id }})"
                                                class="px-3 py-1.5 rounded-xl bg-sanad-primaryLight text-sanad-primary text-xs font-extrabold hover:bg-sanad-primary hover:text-white transition">
                                            ✏ {{ $isAr ? 'تعديل' : 'Edit' }}
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-4 py-10 text-center text-slate-400 text-xs">
                                    {{ $isAr ? 'لا توجد أسر مطابقة لخيارات البحث والفلترة.' : 'No families match your filters.' }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($paginatedBeneficiaries && $paginatedBeneficiaries->hasPages())
                <div class="px-5 py-4 border-t border-sanad-border bg-sanad-surface/50" dir="ltr">
                    {{ $paginatedBeneficiaries->links() }}
                </div>
            @endif
        </div>

        {{-- Edit Nominated Family Popup Modal --}}
        @if($showEditBeneficiaryModal)
            <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm"
                 wire:click.self="closeEditBeneficiaryModal"
                 role="dialog" aria-modal="true">
                <div class="bg-white rounded-3xl border border-sanad-border shadow-2xl max-w-2xl w-full max-h-[90vh] overflow-y-auto p-6 space-y-5">
                    <div class="flex items-center justify-between border-b border-sanad-border pb-3">
                        <h3 class="text-base sm:text-lg font-black text-sanad-primary">
                            ✏ {{ $isAr ? 'تعديل بيانات الأسرة المرشحة' : 'Edit Nominated Family' }}
                        </h3>
                        <button type="button" wire:click="closeEditBeneficiaryModal"
                                class="w-8 h-8 rounded-full bg-sanad-surface text-slate-500 hover:bg-red-50 hover:text-red-600 font-black">
                            ✕
                        </button>
                    </div>

                    <form wire:submit.prevent="saveEditedBeneficiary" class="space-y-4 text-xs sm:text-sm">
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-xs font-extrabold text-slate-600 mb-1">{{ $isAr ? 'اسم رب الأسرة / العائلة *' : 'Family Name *' }}</label>
                                <input type="text" wire:model="editBenName" required
                                       class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3.5 py-2.5 text-sm font-semibold focus:border-sanad-primary focus:outline-none">
                                @error('editBenName') <p class="text-red-600 text-[11px] font-bold mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="block text-xs font-extrabold text-slate-600 mb-1">{{ $isAr ? 'رقم هوية رب الأسرة (9 أرقام) *' : 'Head National ID (9 digits) *' }}</label>
                                <input type="tel" wire:model="editBenNationalId" required dir="ltr" inputmode="numeric" maxlength="9"
                                       placeholder="401234567"
                                       oninput="this.value = this.value.replace(/\D/g, '').slice(0, 9)"
                                       class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3.5 py-2.5 text-sm font-bold focus:border-sanad-primary focus:outline-none">
                                @error('editBenNationalId') <p class="text-red-600 text-[11px] font-bold mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="block text-xs font-extrabold text-slate-600 mb-1">{{ $isAr ? 'رقم التواصل (059 أو 056 — 10 أرقام) *' : 'Contact Mobile (059/056 — 10 digits) *' }}</label>
                                <input type="tel" wire:model="editBenPhone" required dir="ltr" inputmode="numeric" maxlength="10"
                                       pattern="(059|056)[0-9]{7}" placeholder="0599123456"
                                       oninput="this.value = this.value.replace(/\D/g, '').slice(0, 10)"
                                       class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3.5 py-2.5 text-sm font-bold focus:border-sanad-primary focus:outline-none">
                                @error('editBenPhone') <p class="text-red-600 text-[11px] font-bold mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-extrabold text-slate-600 mb-1">{{ $isAr ? '1. المحافظة *' : '1. Governorate *' }}</label>
                                <select wire:model.live="editBenGovernorateId"
                                        class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3.5 py-2.5 text-sm font-bold focus:border-sanad-primary focus:outline-none">
                                    @foreach($governorates as $gov)
                                        <option value="{{ $gov->id }}">{{ $gov->localized('name') }}</option>
                                    @endforeach
                                </select>
                                @error('editBenGovernorateId') <p class="text-red-600 text-[11px] font-bold mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="block text-xs font-extrabold text-slate-600 mb-1">{{ $isAr ? '2. المدينة' : '2. City' }}</label>
                                <select wire:model="editBenCityId"
                                        class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3.5 py-2.5 text-sm font-semibold focus:border-sanad-primary focus:outline-none">
                                    <option value="">{{ $isAr ? '— اختر المدينة —' : '— Select City —' }}</option>
                                    @foreach($editBenCities as $city)
                                        <option value="{{ $city->id }}">{{ $city->localized('name') }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-extrabold text-slate-600 mb-1">{{ $isAr ? '3. الحي' : '3. Neighborhood' }}</label>
                                <input type="text" wire:model="editBenNeighborhood"
                                       placeholder="{{ $isAr ? 'مثال: حي الرمال / تل الهوى...' : 'e.g. Al-Rimal...' }}"
                                       class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3.5 py-2.5 text-sm font-semibold focus:border-sanad-primary focus:outline-none">
                                @error('editBenNeighborhood') <p class="text-red-600 text-[11px] font-bold mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="block text-xs font-extrabold text-slate-600 mb-1">{{ $isAr ? '4. أقرب معلم' : '4. Nearest Landmark' }}</label>
                                <input type="text" wire:model="editBenNearestLandmark"
                                       placeholder="{{ $isAr ? 'مثال: قرب مسجد / مدرسة / دوار...' : 'e.g. Near mosque, school...' }}"
                                       class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3.5 py-2.5 text-sm font-semibold focus:border-sanad-primary focus:outline-none">
                                @error('editBenNearestLandmark') <p class="text-red-600 text-[11px] font-bold mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-extrabold text-slate-600 mb-1">{{ $isAr ? '5. وصف العنوان التفصيلي للأسرة' : '5. Detailed Address Description' }}</label>
                            <textarea wire:model="editBenAddress" rows="2"
                                      placeholder="{{ $isAr ? 'الشارع، رقم العمارة، الطابق، أو أي تفاصيل إضافية...' : 'Street, building, floor...' }}"
                                      class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3.5 py-2.5 text-sm font-medium focus:border-sanad-primary focus:outline-none"></textarea>
                            @error('editBenAddress') <p class="text-red-600 text-[11px] font-bold mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-xs font-extrabold text-slate-600 mb-1">{{ $isAr ? 'عدد الأفراد *' : 'Family Size *' }}</label>
                                <input type="number" min="1" max="25" wire:model="editBenFamilySize" dir="ltr"
                                       class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3.5 py-2.5 text-sm font-bold focus:border-sanad-primary focus:outline-none">
                            </div>
                            <div>
                                <label class="block text-xs font-extrabold text-slate-600 mb-1">{{ $isAr ? 'عدد مرات الاستفادة' : 'Benefits Count' }}</label>
                                <input type="number" min="0" max="500" wire:model="editBenBenefitsCount" dir="ltr"
                                       class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3.5 py-2.5 text-sm font-bold focus:border-sanad-primary focus:outline-none">
                            </div>
                            <div class="flex items-end pb-2">
                                <label class="inline-flex items-center gap-2 cursor-pointer font-extrabold text-xs text-sanad-primary">
                                    <input type="checkbox" wire:model="editBenIsActive"
                                           class="w-4 h-4 rounded border-slate-300 text-sanad-emerald focus:ring-sanad-emerald">
                                    <span>{{ $isAr ? 'الأسرة نشطة ومؤهلة' : 'Active & Eligible' }}</span>
                                </label>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-extrabold text-slate-600 mb-1">{{ $isAr ? 'ملاحظات' : 'Notes' }}</label>
                            <input type="text" wire:model="editBenNotes"
                                   class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3.5 py-2.5 text-sm font-medium focus:border-sanad-primary focus:outline-none">
                        </div>

                        <div class="flex items-center justify-end gap-2 pt-3 border-t border-sanad-border">
                            <button type="button" wire:click="closeEditBeneficiaryModal"
                                    class="px-5 py-2.5 rounded-xl bg-sanad-surface border border-sanad-border text-xs font-extrabold text-slate-600 hover:border-sanad-primary transition">
                                {{ $isAr ? 'إلغاء' : 'Cancel' }}
                            </button>
                            <button type="submit"
                                    class="px-6 py-2.5 rounded-xl bg-sanad-gold text-white text-xs font-extrabold hover:bg-sanad-goldDark transition shadow-sm">
                                ✓ {{ $isAr ? 'حفظ التعديلات' : 'Save Changes' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        @endif

        {{-- Import Nominated Families from Excel Popup Modal --}}
        @if($showImportBeneficiaryModal)
            <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm"
                 wire:click.self="closeImportBeneficiaryModal"
                 role="dialog" aria-modal="true">
                <div class="bg-white rounded-3xl border border-sanad-border shadow-2xl max-w-xl w-full p-6 space-y-5">
                    <div class="flex items-center justify-between border-b border-sanad-border pb-3">
                        <h3 class="text-base sm:text-lg font-black text-sanad-primary">
                            ⬆ {{ $isAr ? 'استيراد الأسر المرشحة من ملف Excel' : 'Import Nominated Families from Excel' }}
                        </h3>
                        <button type="button" wire:click="closeImportBeneficiaryModal"
                                class="w-8 h-8 rounded-full bg-sanad-surface text-slate-500 hover:bg-red-50 hover:text-red-600 font-black">
                            ✕
                        </button>
                    </div>

                    <div class="rounded-2xl bg-sanad-primaryLight/45 border border-sanad-primary/20 p-4 space-y-2.5 text-xs">
                        <div class="font-extrabold text-sanad-primary">
                            📋 {{ $isAr ? 'ترتيب الأعمدة المدعوم في ملف Excel (.xlsx أو .csv):' : 'Supported Excel Columns (.xlsx or .csv):' }}
                        </div>
                        <div class="text-slate-600 font-semibold leading-relaxed">
                            {{ $isAr ? 'اسم الأسرة | رقم هوية رب الأسرة (9 أرقام — لمنع التكرار) | رقم التواصل | المحافظة | المدينة / الحي | العنوان التفصيلي | عدد الأفراد | مرات الاستفادة | ملاحظات' : 'Family Name | Head National ID (9 digits — deduplication key) | Phone | Governorate | City | Detailed Address | Family Size | Benefits Count | Notes' }}
                        </div>
                        <div class="pt-1">
                            <a href="{{ route('admin.beneficiaries.template') }}"
                               class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl bg-white border border-sanad-primary/30 text-sanad-primary font-extrabold hover:bg-sanad-primary hover:text-white transition">
                                ⬇ {{ $isAr ? 'تحميل نموذج Excel جاهز للتعبئة' : 'Download Ready Excel Template' }}
                            </a>
                        </div>
                    </div>

                    <form wire:submit.prevent="importBeneficiariesExcel" class="space-y-4">
                        <div>
                            <label class="block text-xs font-extrabold text-slate-600 mb-1.5">
                                {{ $isAr ? 'اختر ملف Excel (.xlsx أو .csv) *' : 'Choose Excel File (.xlsx or .csv) *' }}
                            </label>
                            <input type="file" wire:model="benImportFile" accept=".xlsx,.csv,.txt"
                                   class="block w-full text-xs text-slate-600 border border-dashed border-sanad-border rounded-2xl p-4 bg-sanad-surface file:me-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-extrabold file:bg-sanad-primary file:text-white hover:file:bg-sanad-primaryDark transition">
                            @error('benImportFile') <p class="text-red-600 text-xs font-bold mt-1.5">{{ $message }}</p> @enderror
                        </div>

                        <div class="flex items-center justify-end gap-2 pt-3 border-t border-sanad-border">
                            <button type="button" wire:click="closeImportBeneficiaryModal"
                                    class="px-5 py-2.5 rounded-xl bg-sanad-surface border border-sanad-border text-xs font-extrabold text-slate-600">
                                {{ $isAr ? 'إلغاء' : 'Cancel' }}
                            </button>
                            <button type="submit" wire:loading.attr="disabled"
                                    class="px-6 py-2.5 rounded-xl bg-sanad-emerald text-white text-xs font-extrabold hover:bg-sanad-emeraldDark transition shadow-sm">
                                <span wire:loading.remove wire:target="importBeneficiariesExcel">⬆ {{ $isAr ? 'بدء الاستيراد' : 'Start Import' }}</span>
                                <span wire:loading wire:target="importBeneficiariesExcel">{{ $isAr ? 'جاري الاستيراد...' : 'Importing...' }}</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        @endif

    {{-- ==================== ORDERS TAB ==================== --}}
    @elseif($activeTab === 'orders')
        <!-- Search, Filter & Sort Bar -->
        <div class="bg-white rounded-2xl border border-sanad-border p-5 shadow-sm">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 items-end">
                <div class="lg:col-span-4">
                    <label class="block text-[11px] font-bold text-slate-500 mb-1">{{ $isAr ? 'بحث برقم الطلب أو المانح' : 'Search Order # or Donor' }}</label>
                    <input type="text" wire:model.live.debounce.250ms="orderSearch"
                           placeholder="🔍 {{ $isAr ? 'رقم الطلب (WS-...) أو اسم المانح...' : 'Order # or donor name...' }}"
                           class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3.5 py-2 text-xs font-semibold">
                </div>
                <div class="lg:col-span-2">
                    <label class="block text-[11px] font-bold text-slate-500 mb-1">{{ $isAr ? 'حالة الطلب' : 'Status' }}</label>
                    <select wire:model.live="orderFilterStatus" class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3 py-2 text-xs font-bold">
                        <option value="all">{{ $isAr ? 'جميع الحالات' : 'All Statuses' }}</option>
                        <option value="pending">{{ $isAr ? 'طلب جديد / قيد التجهيز' : 'Pending' }}</option>
                        <option value="with_distributor">{{ $isAr ? 'تم التسليم للموزع' : 'With Distributor' }}</option>
                        <option value="delivered">{{ $isAr ? 'تم التسليم' : 'Delivered' }}</option>
                    </select>
                </div>
                <div class="lg:col-span-2">
                    <label class="block text-[11px] font-bold text-slate-500 mb-1">{{ $isAr ? 'المحافظة' : 'Governorate' }}</label>
                    <select wire:model.live="orderFilterGovernorateId" class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3 py-2 text-xs font-bold">
                        <option value="">{{ $isAr ? 'كل المحافظات' : 'All Governorates' }}</option>
                        @foreach($governorates as $gov)
                            <option value="{{ $gov->id }}">{{ $gov->localized('name') }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="lg:col-span-2">
                    <label class="block text-[11px] font-bold text-slate-500 mb-1">{{ $isAr ? 'فرز حسب' : 'Sort By' }}</label>
                    <select wire:model.live="orderSortBy" class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3 py-2 text-xs font-bold">
                        <option value="newest">{{ $isAr ? 'الأحدث أولاً' : 'Newest First' }}</option>
                        <option value="oldest">{{ $isAr ? 'الأقدم أولاً' : 'Oldest First' }}</option>
                        <option value="total_desc">{{ $isAr ? 'الأعلى سعراً' : 'Highest Total' }}</option>
                        <option value="total_asc">{{ $isAr ? 'الأقل سعراً' : 'Lowest Total' }}</option>
                    </select>
                </div>
                <div class="lg:col-span-2">
                    <button type="button" wire:click="resetOrderFilters"
                            class="w-full py-2 rounded-xl border border-sanad-border text-xs font-bold text-slate-600 hover:border-sanad-primary hover:text-sanad-primary transition">
                        ↺ {{ $isAr ? 'إعادة ضبط' : 'Reset' }}
                    </button>
                </div>
            </div>
        </div>

        <!-- Bulk Status Action Bar (Shown when 1+ orders are selected) -->
        @if(!empty($selectedOrderIds))
            <div class="rounded-2xl bg-sanad-goldLight/80 border border-sanad-gold/50 p-4 flex flex-wrap items-center justify-between gap-3 shadow-sm">
                <div class="flex flex-wrap items-center gap-2.5">
                    <span class="px-3 py-1 rounded-full bg-sanad-gold text-white text-xs font-black ltr-num">
                        {{ count($selectedOrderIds) }}
                    </span>
                    <span class="text-xs font-extrabold text-sanad-primary">
                        {{ $isAr ? 'طلب محدد — اختر الحالة الجديدة:' : 'selected — choose new status:' }}
                    </span>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <select wire:model.live="bulkOrderStatus" class="rounded-xl border border-sanad-border bg-white px-3 py-2 text-xs font-bold">
                        <option value="">{{ $isAr ? '— اختر الحالة الجديدة —' : '— Select Status —' }}</option>
                        <option value="out_for_delivery">{{ $isAr ? '📦 المرحلة 1: تم التسليم للموزع' : '📦 Stage 1: Handed to Distributor' }}</option>
                        <option value="delivered_otp">{{ $isAr ? '✓ المرحلة 2: تم التسليم' : '✓ Stage 2: Delivered' }}</option>
                    </select>

                    @if($bulkOrderStatus === 'out_for_delivery')
                        <select wire:model="bulkDistributorId" class="rounded-xl border border-sanad-gold bg-white px-3 py-2 text-xs font-bold">
                            <option value="">{{ $isAr ? '— اختر اسم الموزع / المتجر —' : '— Select Distributor —' }}</option>
                            @foreach($distributors as $dist)
                                <option value="{{ $dist->id }}">{{ $dist->name }}</option>
                            @endforeach
                        </select>
                    @endif

                    <button type="button" wire:click="applyBulkOrderStatus"
                            class="px-4 py-2 rounded-xl bg-sanad-primary text-white text-xs font-extrabold hover:bg-sanad-primaryDark transition shadow-sm">
                        ✓ {{ $isAr ? 'تطبيق التغيير' : 'Apply Status' }}
                    </button>
                    <button type="button" wire:click="clearSelectedOrders"
                            class="px-3 py-2 rounded-xl bg-white border border-sanad-border text-xs font-bold text-slate-600 hover:text-red-600 transition">
                        ✕ {{ $isAr ? 'إلغاء' : 'Clear' }}
                    </button>
                </div>

                @if($errors->hasAny(['selectedOrderIds', 'bulkOrderStatus', 'bulkDistributorId']))
                    <div class="w-full text-xs text-red-600 font-bold">
                        {{ $errors->first('selectedOrderIds') ?: ($errors->first('bulkOrderStatus') ?: $errors->first('bulkDistributorId')) }}
                    </div>
                @endif
            </div>
        @endif

        @php
            $pageOrderIds = $paginatedOrders ? $paginatedOrders->pluck('id')->all() : [];
            $allPageSelected = !empty($pageOrderIds) && count(array_diff($pageOrderIds, array_map('intval', $selectedOrderIds))) === 0;
        @endphp

        <div class="bg-white rounded-2xl border border-sanad-border overflow-hidden shadow-sm">
            <div class="px-5 py-3.5 border-b border-sanad-border flex flex-wrap items-center justify-between gap-3">
                <span class="font-extrabold text-sanad-primary text-sm">
                    📋 {{ $isAr ? 'قائمة الطلبات' : 'Orders List' }}
                    <span class="text-xs text-slate-400 font-bold ltr-num">({{ $paginatedOrders?->total() ?? 0 }})</span>
                </span>
                @if($undeliveredOrdersCount > 0)
                    <span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-sanad-gold text-white text-xs font-extrabold shadow-sm">
                        <span class="w-2 h-2 rounded-full bg-white animate-pulse"></span>
                        <span>{{ $isAr ? 'طلبات جديدة بانتظار التسليم:' : 'Pending Delivery:' }}</span>
                        <span class="ltr-num font-black">{{ $undeliveredOrdersCount }}</span>
                    </span>
                @else
                    <span class="px-3 py-1 rounded-full bg-sanad-emeraldLight text-sanad-emerald text-xs font-extrabold">
                        ✓ {{ $isAr ? 'تم تسليم جميع الطلبات' : 'All orders delivered' }}
                    </span>
                @endif
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-xs sm:text-sm">
                    <thead class="bg-sanad-surface text-xs text-slate-500">
                        <tr>
                            <th class="px-4 py-3 text-center w-10">
                                <input type="checkbox"
                                       wire:click="toggleSelectPageOrders({{ json_encode($pageOrderIds) }})"
                                       @checked($allPageSelected)
                                       aria-label="Select all"
                                       class="w-4 h-4 rounded border-sanad-border text-sanad-primary focus:ring-sanad-primary cursor-pointer">
                            </th>
                            <th class="px-4 py-3 text-start">{{ $isAr ? 'رقم الطلب' : 'Order #' }}</th>
                            <th class="px-4 py-3 text-start">{{ $isAr ? 'نوع الصنف / السلة' : 'Item / Basket' }}</th>
                            <th class="px-4 py-3 text-start">{{ $isAr ? 'المحافظة' : 'Governorate' }}</th>
                            <th class="px-4 py-3 text-center">{{ $isAr ? 'الإجمالي (NIS ₪)' : 'Total (NIS ₪)' }}</th>
                            <th class="px-4 py-3 text-center">{{ $isAr ? 'التاريخ' : 'Date' }}</th>
                            <th class="px-4 py-3 text-center">{{ $isAr ? 'حالة الطلب' : 'Status' }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-sanad-border">
                        @forelse($paginatedOrders ?? [] as $order)
                            @php
                                $isSelected = in_array($order->id, array_map('intval', $selectedOrderIds), true);
                                $isDeliveredRow = in_array($order->delivery_status, ['delivered_otp', 'delivered_exception'], true);
                                $isCancelledRow = $order->delivery_status === 'cancelled';
                                $rowTone = $isSelected
                                    ? 'bg-sanad-goldLight/60 border-s-4 border-s-sanad-primary'
                                    : ($isDeliveredRow
                                        ? 'bg-emerald-50/75 hover:bg-emerald-50 border-s-4 border-s-sanad-emerald'
                                        : ($isCancelledRow
                                            ? 'bg-red-50/60 hover:bg-red-50 border-s-4 border-s-red-500'
                                            : 'bg-orange-50/75 hover:bg-orange-50 border-s-4 border-s-sanad-gold'));
                                $ordStatus = match($order->delivery_status) {
                                    'delivered_otp', 'delivered_exception' => ['bg-sanad-emerald text-white', $isAr ? '✓ تم التسليم' : '✓ Delivered'],
                                    'out_for_delivery', 'assigned' => ['bg-sanad-gold text-white', $isAr ? '📦 تم التسليم للموزع' : '📦 With Distributor'],
                                    'cancelled' => ['bg-red-600 text-white', $isAr ? '✕ ملغى' : '✕ Cancelled'],
                                    default => ['bg-sanad-primary text-white', $isAr ? 'طلب جديد / قيد التجهيز' : 'Pending'],
                                };
                            @endphp
                            <tr class="transition {{ $rowTone }}">
                                <td class="px-4 py-3 text-center">
                                    <input type="checkbox"
                                           wire:model.live="selectedOrderIds"
                                           value="{{ $order->id }}"
                                           class="w-4 h-4 rounded border-sanad-border text-sanad-primary focus:ring-sanad-primary cursor-pointer">
                                </td>
                                <td class="px-4 py-3 text-start">
                                    <a href="{{ route('admin.orders.show', $order) }}"
                                       class="font-extrabold text-sanad-primary hover:text-sanad-gold hover:underline">
                                        <span class="ltr-num">{{ $order->order_number }}</span>
                                    </a>
                                </td>
                                <td class="px-4 py-3 text-start">
                                    <div class="space-y-1">
                                        @forelse($order->items as $ordItem)
                                            @php
                                                $isBasket = in_array($ordItem->item?->type, ['basket', 'custom_basket'], true) || !empty($ordItem->custom_components_json);
                                            @endphp
                                            <div class="flex items-center gap-1.5 flex-wrap">
                                                <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold shrink-0 {{ $isBasket ? 'bg-sanad-goldLight text-sanad-goldDark' : 'bg-sanad-primaryLight text-sanad-primary' }}">
                                                    {{ $isBasket ? ($isAr ? '🎁 سلة' : '🎁 Basket') : ($isAr ? '📦 صنف' : '📦 Item') }}
                                                </span>
                                                <span class="font-bold text-slate-700 text-xs">{{ $ordItem->localizedSnapshotName() }}</span>
                                                @if($ordItem->quantity > 1)
                                                    <span class="text-[11px] font-extrabold text-slate-400 ltr-num">×{{ $ordItem->quantity }}</span>
                                                @endif
                                            </div>
                                        @empty
                                            <span class="text-xs text-slate-400">—</span>
                                        @endforelse
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-start">{{ $order->governorate?->localized('name') ?? '—' }}</td>
                                <td class="px-4 py-3 text-center font-black text-sanad-primary">
                                    <span class="ltr-num">₪{{ number_format(round((float) $order->total_usd * $nisRate, 2), 2) }}</span>
                                </td>
                                <td class="px-4 py-3 text-center text-xs text-slate-500">
                                    <span class="ltr-num">{{ $order->created_at?->format('Y-m-d H:i') }}</span>
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <a href="{{ route('admin.orders.show', $order) }}"
                                       class="inline-block px-2.5 py-1 rounded-full text-xs font-extrabold hover:opacity-85 transition shadow-2xs {{ $ordStatus[0] }}">
                                        {{ $ordStatus[1] }}
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="px-4 py-10 text-center text-slate-400 text-xs">{{ $isAr ? 'لا توجد طلبات مطابقة لخيارات البحث والفلترة.' : 'No orders match your filters.' }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($paginatedOrders && $paginatedOrders->hasPages())
                <div class="px-5 py-4 border-t border-sanad-border bg-sanad-surface/50">
                    {{ $paginatedOrders->links('vendor.livewire.hadeyati-pagination') }}
                </div>
            @endif
        </div>

    {{-- ==================== INCOMPLETE ORDERS TAB ("طلبات غير مكتملة") ==================== --}}
    @elseif($activeTab === 'incomplete-orders')
        <!-- Search & Export Bar -->
        <div class="bg-white rounded-2xl border border-sanad-border p-4 shadow-sm flex flex-wrap items-center justify-between gap-3">
            <div class="flex-1 min-w-[240px] max-w-md">
                <input type="text" wire:model.live.debounce.300ms="incSearch"
                       placeholder="🔍 {{ $isAr ? 'ابحث باسم الزبون، البريد الإلكتروني، الجوال أو اسم الصنف...' : 'Search customer, email, phone or item...' }}"
                       class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3.5 py-2.5 text-xs font-semibold focus:border-sanad-primary focus:outline-none">
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('admin.incomplete_orders.export') }}"
                   class="px-4 py-2.5 rounded-xl bg-sanad-emerald text-white text-xs font-extrabold hover:bg-sanad-emeraldDark transition shadow-sm">
                    ⬇ {{ $isAr ? 'تصدير إلى Excel' : 'Export Excel' }}
                </a>
            </div>
        </div>

        <!-- Incomplete Orders Table -->
        <div class="bg-white rounded-2xl border border-sanad-border overflow-hidden shadow-sm">
            <div class="px-5 py-3.5 border-b border-sanad-border flex flex-wrap items-center justify-between gap-3">
                <span class="font-extrabold text-sanad-primary text-sm">
                    🛒 {{ $isAr ? 'طلبات غير مكتملة (أُضيفت لسلة المشتريات ولم يُستكمل دفعها)' : 'Incomplete Orders (Unpaid Shopping Carts)' }}
                    <span class="text-xs text-slate-400 font-bold ltr-num">({{ $paginatedIncompleteOrders?->total() ?? 0 }})</span>
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-xs sm:text-sm">
                    <thead class="bg-sanad-surface text-xs text-slate-500">
                        <tr>
                            <th class="px-4 py-3 text-start">{{ $isAr ? 'الزبون والبريد الإلكتروني' : 'Customer & Email' }}</th>
                            <th class="px-4 py-3 text-start">{{ $isAr ? 'الصنف / السلة' : 'Item / Basket' }}</th>
                            <th class="px-4 py-3 text-center">{{ $isAr ? 'القيمة (NIS ₪)' : 'Amount (NIS ₪)' }}</th>
                            <th class="px-4 py-3 text-center">{{ $isAr ? 'الخطوة المتوقف عندها' : 'Stopped At' }}</th>
                            <th class="px-4 py-3 text-center">{{ $isAr ? 'تاريخ الإضافة' : 'Date' }}</th>
                            <th class="px-4 py-3 text-center">{{ $isAr ? 'تذكير البريد' : 'Reminder' }}</th>
                            <th class="px-4 py-3 text-end">{{ $isAr ? 'إجراءات' : 'Actions' }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-sanad-border">
                        @forelse($paginatedIncompleteOrders ?? [] as $inc)
                            @php
                                $incEmail = $inc->customer_email ?: ($inc->user?->email ?? '—');
                                $incImg = $inc->item?->imageUrl() ?? asset('images/fallback-basket.jpg');
                                $incStep = max(1, min(5, (int) ($inc->current_step ?? 1)));
                                $incStepLabel = match($incStep) {
                                    1 => $isAr ? '1: تخصيص السلة' : '1: Customize',
                                    2 => $isAr ? '2: بيانات المستفيد' : '2: Recipient',
                                    3 => $isAr ? '3: عنوان التسليم' : '3: Address',
                                    4 => $isAr ? '4: طريقة التغليف' : '4: Packaging',
                                    5 => $isAr ? '5: الدفع والتأكيد' : '5: Payment',
                                    default => "#{$incStep}",
                                };
                            @endphp
                            <tr wire:key="inc-order-{{ $inc->id }}" class="hover:bg-sanad-surface/50 transition">
                                <td class="px-4 py-3 text-start">
                                    <div class="font-extrabold text-sanad-primary">{{ $inc->user?->name ?? '—' }}</div>
                                    <div class="text-[11px] text-slate-500 ltr-num">{{ $incEmail }}</div>
                                    @if($inc->user?->phone)
                                        <div class="text-[11px] text-slate-400 ltr-num">{{ $inc->user->phone }}</div>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-start">
                                    <div class="flex items-center gap-2.5">
                                        <img src="{{ $incImg }}" alt="" onerror="this.onerror=null;this.src='{{ asset('images/fallback-basket.jpg') }}'"
                                             class="w-10 h-10 rounded-xl object-cover border border-sanad-border shrink-0 bg-white">
                                        <div>
                                            <div class="font-bold text-slate-800">{{ $inc->item?->localized('name') ?? '—' }}</div>
                                            <div class="text-[11px] text-slate-400 font-bold ltr-num">{{ $isAr ? 'الكمية:' : 'Qty:' }} × {{ $inc->quantity }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-center font-black text-sanad-primary ltr-num">
                                    ₪{{ number_format(round((float) $inc->subtotal_usd * $nisRate, 2), 2) }}
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <span class="px-2.5 py-1 rounded-full bg-sanad-goldLight text-sanad-goldDark text-[11px] font-extrabold">
                                        {{ $incStepLabel }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-center text-xs text-slate-500 ltr-num whitespace-nowrap">
                                    {{ $inc->updated_at?->format('Y-m-d H:i') }}
                                </td>
                                <td class="px-4 py-3 text-center">
                                    @if(((int) $inc->reminder_count) > 0)
                                        <span class="inline-block px-2.5 py-0.5 rounded-full bg-sanad-emeraldLight text-sanad-emerald text-[11px] font-extrabold">
                                            ✓ {{ $isAr ? "أُرسل ({$inc->reminder_count})" : "Sent ({$inc->reminder_count})" }}
                                        </span>
                                        <div class="text-[10px] text-slate-400 mt-0.5 ltr-num">{{ $inc->reminder_sent_at?->format('Y-m-d H:i') }}</div>
                                    @else
                                        <span class="px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-500 text-[11px] font-bold">
                                            {{ $isAr ? 'لم يُرسل بعد' : 'Not sent' }}
                                        </span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-end">
                                    <div class="inline-flex items-center gap-1.5">
                                        <button type="button" wire:click="viewIncompleteOrder({{ $inc->id }})"
                                                class="px-3 py-1.5 rounded-xl bg-sanad-primaryLight text-sanad-primary text-xs font-extrabold hover:bg-sanad-primary hover:text-white transition">
                                            👁 {{ $isAr ? 'تفاصيل' : 'Details' }}
                                        </button>
                                        <button type="button" wire:click="sendIncompleteReminder({{ $inc->id }})"
                                                wire:loading.attr="disabled"
                                                wire:target="sendIncompleteReminder({{ $inc->id }})"
                                                class="px-3 py-1.5 rounded-xl bg-sanad-gold text-white text-xs font-extrabold hover:bg-sanad-goldDark transition shadow-xs">
                                            <span wire:loading.remove wire:target="sendIncompleteReminder({{ $inc->id }})">✉ {{ $isAr ? 'إرسال تذكير' : 'Send Email' }}</span>
                                            <span wire:loading wire:target="sendIncompleteReminder({{ $inc->id }})">{{ $isAr ? 'جاري الإرسال...' : 'Sending...' }}</span>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-10 text-center text-slate-400 text-xs">
                                    {{ $isAr ? 'لا توجد طلبات غير مكتملة في سلال المشتريات حالياً.' : 'No incomplete orders found.' }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($paginatedIncompleteOrders && $paginatedIncompleteOrders->hasPages())
                <div class="px-5 py-4 border-t border-sanad-border bg-sanad-surface/50">
                    {{ $paginatedIncompleteOrders->links('vendor.livewire.hadeyati-pagination') }}
                </div>
            @endif
        </div>

        {{-- Incomplete Order Details Modal --}}
        @if($viewingIncompleteOrder)
            @php
                $vState = is_array($viewingIncompleteOrder->checkout_state_json) ? $viewingIncompleteOrder->checkout_state_json : [];
                $vEmail = $viewingIncompleteOrder->customer_email ?: ($viewingIncompleteOrder->user?->email ?? '—');
            @endphp
            <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm"
                 wire:click.self="closeIncompleteModal"
                 role="dialog" aria-modal="true">
                <div class="bg-white rounded-3xl border border-sanad-border shadow-2xl max-w-2xl w-full max-h-[90vh] overflow-y-auto p-6 space-y-5">
                    <div class="flex items-center justify-between border-b border-sanad-border pb-3">
                        <h3 class="text-base sm:text-lg font-black text-sanad-primary">
                            🛒 {{ $isAr ? 'تفاصيل الطلب غير المكتمل' : 'Incomplete Order Details' }}
                            <span class="text-sanad-gold ltr-num">#{{ $viewingIncompleteOrder->id }}</span>
                        </h3>
                        <button type="button" wire:click="closeIncompleteModal"
                                class="w-8 h-8 rounded-full bg-sanad-surface text-slate-500 hover:bg-red-50 hover:text-red-600 font-black">
                            ✕
                        </button>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                        <div class="rounded-2xl bg-sanad-surface border border-sanad-border p-3.5">
                            <div class="text-slate-400 font-bold">{{ $isAr ? 'اسم الزبون' : 'Customer' }}</div>
                            <div class="font-black text-sanad-primary mt-0.5">{{ $viewingIncompleteOrder->user?->name ?? '—' }}</div>
                        </div>
                        <div class="rounded-2xl bg-sanad-surface border border-sanad-border p-3.5">
                            <div class="text-slate-400 font-bold">{{ $isAr ? 'البريد الإلكتروني' : 'Email' }}</div>
                            <div class="font-bold text-slate-700 ltr-num mt-0.5">{{ $vEmail }}</div>
                        </div>
                        <div class="rounded-2xl bg-sanad-surface border border-sanad-border p-3.5">
                            <div class="text-slate-400 font-bold">{{ $isAr ? 'الصنف / السلة' : 'Item / Basket' }}</div>
                            <div class="font-extrabold text-sanad-primary mt-0.5">
                                {{ $viewingIncompleteOrder->item?->localized('name') ?? '—' }}
                                <span class="ltr-num text-sanad-gold">(× {{ $viewingIncompleteOrder->quantity }})</span>
                            </div>
                        </div>
                        <div class="rounded-2xl bg-sanad-surface border border-sanad-border p-3.5">
                            <div class="text-slate-400 font-bold">{{ $isAr ? 'القيمة التقديرية (شيكل)' : 'Estimated Total' }}</div>
                            <div class="font-black text-sanad-emerald ltr-num mt-0.5">
                                ₪{{ number_format(round((float) $viewingIncompleteOrder->subtotal_usd * $nisRate, 2), 2) }}
                            </div>
                        </div>
                    </div>

                    @if(!empty($viewingIncompleteOrder->custom_components_json) && is_array($viewingIncompleteOrder->custom_components_json))
                        <div class="rounded-2xl bg-sanad-surface border border-sanad-border p-4 space-y-2">
                            <div class="text-xs font-black text-sanad-primary">{{ $isAr ? 'مكونات السلة المخصّصة:' : 'Customized Basket Items:' }}</div>
                            <div class="divide-y divide-sanad-border/60">
                                @foreach($viewingIncompleteOrder->custom_components_json as $cc)
                                    <div class="py-2 flex items-center justify-between text-xs">
                                        <span class="font-bold text-slate-700">{{ $isAr ? ($cc['label_ar'] ?? '') : ($cc['label_en'] ?? '') }}</span>
                                        <span class="font-black text-sanad-primary ltr-num">× {{ $cc['qty'] ?? 1 }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    @if(!empty($vState['recipientName']) || !empty($vState['recipientPhone']) || !empty($vState['recipientAddress']))
                        <div class="rounded-2xl bg-sanad-primaryLight/30 border border-sanad-primary/20 p-4 space-y-1.5 text-xs">
                            <div class="font-black text-sanad-primary">{{ $isAr ? 'بيانات المستفيد المحفوظة قبل التوقف:' : 'Saved Recipient Info:' }}</div>
                            @if(!empty($vState['recipientName']))<div><strong>{{ $isAr ? 'الاسم:' : 'Name:' }}</strong> {{ $vState['recipientName'] }}</div>@endif
                            @if(!empty($vState['recipientPhone']))<div><strong>{{ $isAr ? 'الجوال:' : 'Phone:' }}</strong> <span class="ltr-num">{{ $vState['recipientPhone'] }}</span></div>@endif
                            @if(!empty($vState['recipientNeighborhood']))<div><strong>{{ $isAr ? 'الحي:' : 'Neighborhood:' }}</strong> {{ $vState['recipientNeighborhood'] }}</div>@endif
                            @if(!empty($vState['recipientNearestLandmark']))<div><strong>{{ $isAr ? 'أقرب معلم:' : 'Landmark:' }}</strong> {{ $vState['recipientNearestLandmark'] }}</div>@endif
                            @if(!empty($vState['recipientAddress']))<div><strong>{{ $isAr ? 'العنوان التفصيلي:' : 'Address:' }}</strong> {{ $vState['recipientAddress'] }}</div>@endif
                        </div>
                    @endif

                    <div class="flex flex-wrap items-center justify-end gap-2.5 pt-3 border-t border-sanad-border">
                        <button type="button" wire:click="closeIncompleteModal"
                                class="px-4 py-2 rounded-xl border border-sanad-border text-xs font-extrabold text-slate-600">
                            {{ $isAr ? 'إغلاق' : 'Close' }}
                        </button>
                        <button type="button" wire:click="sendIncompleteReminder({{ $viewingIncompleteOrder->id }})"
                                class="px-5 py-2.5 rounded-xl bg-sanad-gold text-white text-xs font-extrabold hover:bg-sanad-goldDark transition shadow-sm">
                            ✉ {{ $isAr ? 'إرسال بريد التذكير الترغيبي الآن' : 'Send Reminder Email Now' }}
                        </button>
                    </div>
                </div>
            </div>
        @endif

    {{-- ==================== ORGANIZATION CAMPAIGNS TAB ("حملات المؤسسات") ==================== --}}
    @elseif($activeTab === 'campaigns')
        @if(!$selectedCampaignOrg)
            <!-- Step 1: Organizations Directory Cards (Choose an Organization to View Its Campaigns) -->
            <div class="bg-white rounded-2xl border border-sanad-border p-4 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <h2 class="text-sm sm:text-base font-black text-sanad-primary">
                        🏢 {{ $isAr ? 'اختر المؤسسة لعرض وإدارة حملاتها' : 'Select an Organization to View Its Campaigns' }}
                    </h2>
                    <p class="text-xs text-slate-500 font-semibold mt-0.5">
                        {{ $isAr ? 'اضغط على بطاقة أي مؤسسة لعرض جميع حملاتها (من المسودة حتى اعتماد الدفع والتسليم).' : 'Click any organization card to view and manage its campaigns.' }}
                    </p>
                </div>
                <div class="w-full sm:w-72">
                    <input type="text" wire:model.live.debounce.250ms="campOrgSearch"
                           placeholder="🔍 {{ $isAr ? 'ابحث باسم المؤسسة أو الجوال...' : 'Search organization name or phone...' }}"
                           class="w-full h-10 rounded-xl border border-sanad-border bg-sanad-surface px-3.5 text-xs font-semibold focus:border-sanad-primary focus:outline-none">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                @forelse($campaignOrganizations ?? [] as $org)
                    @php
                        $orgDisplayName = $org->organization_name ?: $org->name;
                        $orgTotalCamp = (int) ($org->total_campaigns_count ?? 0);
                        $orgActiveCamp = (int) ($org->active_campaigns_count ?? 0);
                        $orgCompletedCamp = (int) ($org->completed_campaigns_count ?? 0);
                        $orgDraftCamp = (int) ($org->draft_campaigns_count ?? 0);
                        $orgRecipients = (int) ($org->total_recipients_sum ?? 0);
                        $orgTotalNis = round((float) ($org->total_amount_usd_sum ?? 0) * $nisRate, 2);
                    @endphp
                    <button type="button"
                            wire:key="camp-org-card-{{ $org->id }}"
                            wire:click="selectCampaignOrg({{ $org->id }})"
                            class="group text-start bg-white rounded-3xl border border-sanad-border p-5 shadow-sm hover:border-sanad-primary hover:shadow-lg hover:shadow-sanad-primary/10 transition-all duration-200 flex flex-col justify-between gap-4 cursor-pointer">
                        <div class="space-y-3">
                            <div class="flex items-start justify-between gap-3">
                                <div class="flex items-center gap-3 min-w-0">
                                    <div class="w-11 h-11 rounded-2xl bg-sanad-primaryLight border border-sanad-primary/20 text-sanad-primary group-hover:bg-sanad-primary group-hover:text-white flex items-center justify-center text-lg font-black shrink-0 transition-colors">
                                        🏢
                                    </div>
                                    <div class="min-w-0">
                                        <h3 class="text-sm sm:text-base font-black text-sanad-primary group-hover:text-sanad-primaryDark truncate">
                                            {{ $orgDisplayName }}
                                        </h3>
                                        @if($org->organization_name && $org->name !== $org->organization_name)
                                            <div class="text-[11px] text-slate-500 font-bold truncate">{{ $org->name }}</div>
                                        @endif
                                    </div>
                                </div>

                                @if($orgActiveCamp > 0)
                                    <span class="px-2.5 py-1 rounded-full bg-sanad-gold text-white text-[10px] font-black shrink-0 ltr-num shadow-2xs">
                                        {{ $orgActiveCamp }} {{ $isAr ? 'نشطة' : 'active' }}
                                    </span>
                                @else
                                    <span class="px-2.5 py-1 rounded-full bg-sanad-primaryLight text-sanad-primary text-[10px] font-extrabold shrink-0 ltr-num">
                                        {{ $orgTotalCamp }} {{ $isAr ? 'حملة' : 'campaigns' }}
                                    </span>
                                @endif
                            </div>

                            <div class="text-[11px] text-slate-500 font-semibold flex flex-wrap items-center gap-x-3 gap-y-1">
                                @if($org->phone)
                                    <span class="ltr-num">📞 {{ $org->phone }}</span>
                                @endif
                                @if($org->governorate)
                                    <span>📍 {{ $org->governorate->localized('name') }}</span>
                                @endif
                            </div>

                            <div class="grid grid-cols-3 gap-2 pt-1">
                                <div class="rounded-xl bg-sanad-surface border border-sanad-border/80 px-2.5 py-2 text-center">
                                    <div class="text-[10px] font-bold text-slate-400">{{ $isAr ? 'الحملات' : 'Campaigns' }}</div>
                                    <div class="text-sm font-black text-sanad-primary ltr-num mt-0.5">{{ $orgTotalCamp }}</div>
                                </div>
                                <div class="rounded-xl bg-sanad-surface border border-sanad-border/80 px-2.5 py-2 text-center">
                                    <div class="text-[10px] font-bold text-slate-400">{{ $isAr ? 'المستفيدون' : 'Recipients' }}</div>
                                    <div class="text-sm font-black text-sanad-emerald ltr-num mt-0.5">{{ $orgRecipients }}</div>
                                </div>
                                <div class="rounded-xl bg-sanad-surface border border-sanad-border/80 px-2.5 py-2 text-center">
                                    <div class="text-[10px] font-bold text-slate-400">{{ $isAr ? 'الإجمالي' : 'Total' }}</div>
                                    <div class="text-xs font-black text-sanad-goldDark ltr-num mt-1">₪{{ number_format($orgTotalNis, 0) }}</div>
                                </div>
                            </div>
                        </div>

                        <div class="pt-3 border-t border-slate-100 flex items-center justify-between gap-2 text-xs">
                            <div class="flex items-center gap-2 text-[10px] font-bold text-slate-500">
                                @if($orgCompletedCamp > 0)
                                    <span class="text-sanad-emerald">✓ {{ $orgCompletedCamp }} {{ $isAr ? 'مكتملة' : 'done' }}</span>
                                @endif
                                @if($orgDraftCamp > 0)
                                    <span>📝 {{ $orgDraftCamp }} {{ $isAr ? 'مسودة' : 'draft' }}</span>
                                @endif
                                @if($orgCompletedCamp === 0 && $orgDraftCamp === 0)
                                    <span>{{ $isAr ? 'عرض كافة الحملات' : 'View all campaigns' }}</span>
                                @endif
                            </div>
                            <span class="font-extrabold text-sanad-primary group-hover:text-sanad-gold transition">
                                {{ $isAr ? 'فتح الحملات ←' : 'Open Campaigns →' }}
                            </span>
                        </div>
                    </button>
                @empty
                    <div class="col-span-full bg-white rounded-3xl border border-sanad-border p-12 text-center text-slate-400 text-xs font-semibold">
                        {{ $isAr ? 'لا توجد مؤسسات مسجّلة مطابقة للبحث.' : 'No organizations found.' }}
                    </div>
                @endforelse
            </div>
        @else
            <!-- Step 2: Selected Organization Header + Its Campaigns Only -->
            <div class="bg-white rounded-2xl border border-sanad-primary/30 p-4 shadow-sm flex flex-wrap items-center justify-between gap-3">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="w-11 h-11 rounded-2xl bg-sanad-primary text-white flex items-center justify-center text-lg shrink-0">
                        🏢
                    </div>
                    <div class="min-w-0">
                        <div class="text-[11px] font-bold text-sanad-goldDark">{{ $isAr ? 'حملات المؤسسة المختارة' : 'Selected Organization Campaigns' }}</div>
                        <h2 class="text-base sm:text-lg font-black text-sanad-primary truncate">
                            {{ $selectedCampaignOrg->organization_name ?: $selectedCampaignOrg->name }}
                        </h2>
                    </div>
                </div>
                <button type="button" wire:click="backToCampaignOrgs"
                        class="px-4 py-2 rounded-xl border border-sanad-border bg-sanad-surface text-xs font-extrabold text-sanad-primary hover:border-sanad-primary hover:bg-sanad-primary hover:text-white transition">
                    {{ $isAr ? '→ العودة لقائمة المؤسسات' : '← Back to Organizations' }}
                </button>
            </div>

            <!-- Search & Status Filter Bar -->
            <div class="bg-white rounded-2xl border border-sanad-border p-4 shadow-sm">
                <div class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-end">
                    <div class="sm:col-span-6">
                        <label class="block text-[11px] font-bold text-slate-500 mb-1">{{ $isAr ? 'بحث بعنوان الحملة أو رمزها' : 'Search Campaign Title or Code' }}</label>
                        <input type="text" wire:model.live.debounce.300ms="campSearch"
                               placeholder="🔍 {{ $isAr ? 'ابحث بعنوان الحملة أو رمزها...' : 'Search campaign title or code...' }}"
                               class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3.5 py-2 text-xs font-semibold focus:border-sanad-primary focus:outline-none">
                    </div>
                    <div class="sm:col-span-4">
                        <label class="block text-[11px] font-bold text-slate-500 mb-1">{{ $isAr ? 'حالة الحملة' : 'Campaign Status' }}</label>
                        <select wire:model.live="campFilterStatus" class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3 py-2 text-xs font-bold focus:border-sanad-primary focus:outline-none">
                            <option value="all">{{ $isAr ? 'جميع الحالات' : 'All Statuses' }}</option>
                            <option value="draft">{{ $isAr ? '📝 مسودات قيد الإعداد' : '📝 Drafts' }}</option>
                            <option value="pending_payment">{{ $isAr ? '⏳ بانتظار اعتماد الدفع' : '⏳ Pending Payment' }}</option>
                            <option value="in_progress">{{ $isAr ? '🚚 قيد التوزيع والتسليم' : '🚚 In Progress' }}</option>
                            <option value="completed">{{ $isAr ? '✓ حملات مكتملة' : '✓ Completed' }}</option>
                        </select>
                    </div>
                    <div class="sm:col-span-2">
                        <button type="button" wire:click="resetCampaignFilters"
                                class="w-full py-2 rounded-xl border border-sanad-border text-xs font-bold text-slate-600 hover:border-sanad-primary hover:text-sanad-primary transition">
                            ↺ {{ $isAr ? 'إعادة ضبط' : 'Reset' }}
                        </button>
                    </div>
                </div>
            </div>

            <!-- Organization Campaigns Table -->
            <div class="bg-white rounded-2xl border border-sanad-border overflow-hidden shadow-sm">
                <div class="px-5 py-3.5 border-b border-sanad-border flex flex-wrap items-center justify-between gap-3">
                    <span class="font-extrabold text-sanad-primary text-sm">
                        📋 {{ $isAr ? 'حملات:' : 'Campaigns:' }} {{ $selectedCampaignOrg->organization_name ?: $selectedCampaignOrg->name }}
                        <span class="text-xs text-slate-400 font-bold ltr-num">({{ $paginatedCampaigns?->total() ?? 0 }})</span>
                    </span>
                </div>

            <div class="overflow-x-auto">
                <table class="w-full text-xs sm:text-sm">
                    <thead class="bg-sanad-surface text-xs text-slate-500">
                        <tr>
                            <th class="px-4 py-3 text-start">{{ $isAr ? 'الحملة والمؤسسة' : 'Campaign & Org' }}</th>
                            <th class="px-4 py-3 text-center">{{ $isAr ? 'المستفيدون' : 'Recipients' }}</th>
                            <th class="px-4 py-3 text-center">{{ $isAr ? 'القيمة (NIS ₪)' : 'Total (NIS ₪)' }}</th>
                            <th class="px-4 py-3 text-center">{{ $isAr ? 'حالة الدفع' : 'Payment' }}</th>
                            <th class="px-4 py-3 text-center">{{ $isAr ? 'حالة الحملة / الإنجاز' : 'Status / Progress' }}</th>
                            <th class="px-4 py-3 text-end">{{ $isAr ? 'إجراءات' : 'Actions' }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-sanad-border">
                        @forelse($paginatedCampaigns ?? [] as $camp)
                            @php
                                $cIsDraft = $camp->status === 'draft';
                                $cIsPaid = $camp->payment_status === 'paid';
                                $cIsCompleted = $camp->status === 'completed';
                                $cStep = max(1, min(5, (int) ($camp->current_step ?? 1)));
                                $cRowTone = $cIsCompleted
                                    ? 'bg-emerald-50/75 hover:bg-emerald-50 border-s-4 border-s-sanad-emerald'
                                    : ($cIsDraft
                                        ? 'bg-slate-50/80 hover:bg-slate-100/70 border-s-4 border-s-slate-400'
                                        : 'bg-orange-50/75 hover:bg-orange-50 border-s-4 border-s-sanad-gold');
                            @endphp
                            <tr wire:key="admin-camp-{{ $camp->id }}" class="transition {{ $cRowTone }}">
                                <td class="px-4 py-3 text-start">
                                    <a href="{{ route('admin.campaigns.show', $camp) }}"
                                       class="font-extrabold text-sanad-primary hover:text-sanad-gold hover:underline block">
                                        {{ $camp->title }}
                                    </a>
                                    <div class="text-[11px] text-slate-600 font-bold mt-0.5">
                                        🏢 {{ $camp->organization?->organization_name ?: ($camp->organization?->name ?? '—') }}
                                    </div>
                                    <div class="text-[10px] text-slate-400 ltr-num mt-0.5">
                                        {{ $camp->batch_code }} • {{ $camp->created_at?->format('Y-m-d H:i') }}
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <span class="px-2.5 py-1 rounded-full bg-white border border-sanad-border text-sanad-primary font-black text-xs ltr-num">
                                        {{ $camp->total_recipients }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-center font-black text-sanad-primary ltr-num">
                                    ₪{{ number_format(round((float) $camp->total_amount_usd * $nisRate, 2), 2) }}
                                </td>
                                <td class="px-4 py-3 text-center">
                                    @if($cIsDraft)
                                        <span class="px-2.5 py-0.5 rounded-full bg-slate-200 text-slate-600 text-[11px] font-bold">—</span>
                                    @elseif($cIsPaid)
                                        <span class="px-2.5 py-1 rounded-full bg-sanad-emerald text-white text-[11px] font-extrabold">✓ {{ $isAr ? 'مدفوعة' : 'Paid' }}</span>
                                    @else
                                        <span class="px-2.5 py-1 rounded-full bg-sanad-gold text-white text-[11px] font-extrabold">⏳ {{ $isAr ? 'بانتظار الدفع' : 'Unpaid' }}</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-center">
                                    @if($cIsDraft)
                                        <span class="px-2.5 py-1 rounded-full bg-slate-200 text-slate-700 text-[11px] font-extrabold">
                                            📝 {{ $isAr ? "مسودة (خطوة {$cStep}/5)" : "Draft ({$cStep}/5)" }}
                                        </span>
                                    @elseif($cIsCompleted)
                                        <span class="px-2.5 py-1 rounded-full bg-sanad-emerald text-white text-[11px] font-extrabold">
                                            ✓ {{ $isAr ? 'مكتملة 100%' : 'Completed 100%' }}
                                        </span>
                                    @else
                                        <div class="w-28 mx-auto">
                                            <div class="h-2 rounded-full bg-white border border-sanad-border overflow-hidden">
                                                <div class="h-full bg-sanad-emerald" style="width: {{ $camp->completionPercentage() }}%"></div>
                                            </div>
                                            <div class="text-[10px] font-bold text-slate-600 mt-0.5 ltr-num">
                                                {{ $camp->completionPercentage() }}% ({{ $camp->delivered_count }}/{{ $camp->total_recipients }})
                                            </div>
                                        </div>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-end">
                                    <div class="inline-flex items-center gap-1.5">
                                        @if(!$cIsDraft && !$cIsPaid && $camp->total_recipients > 0)
                                            <button type="button" wire:click="confirmCampaignPayment({{ $camp->id }})"
                                                    wire:confirm="{{ $isAr ? 'هل تريد اعتماد دفع هذه الحملة وتفعيل تسليم طلباتها؟' : 'Confirm campaign payment?' }}"
                                                    class="px-3 py-1.5 rounded-xl bg-sanad-emerald text-white text-xs font-extrabold hover:bg-sanad-emeraldDark transition">
                                                ✓ {{ $isAr ? 'اعتماد الدفع' : 'Confirm Pay' }}
                                            </button>
                                        @endif
                                        <a href="{{ route('admin.campaigns.show', $camp) }}"
                                           class="px-3 py-1.5 rounded-xl bg-sanad-primary text-white text-xs font-extrabold hover:bg-sanad-primaryDark transition shadow-2xs">
                                            👁 {{ $isAr ? 'إدارة الحملة' : 'Manage' }}
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-10 text-center text-slate-400 text-xs">
                                    {{ $isAr ? 'لا توجد حملات مؤسسات مطابقة للبحث.' : 'No organization campaigns found.' }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($paginatedCampaigns && $paginatedCampaigns->hasPages())
                <div class="px-5 py-4 border-t border-sanad-border bg-sanad-surface/50">
                    {{ $paginatedCampaigns->links('vendor.livewire.hadeyati-pagination') }}
                </div>
            @endif
        </div>
        @endif

    {{-- ==================== CAMPAIGN BENEFICIARIES TAB ("المستفيدين من الحملات") ==================== --}}
    @elseif($activeTab === 'campaign-beneficiaries')
        @if(!$selectedCampaignOrg)
            <!-- Step 1: Choose an Organization to View Its Beneficiaries -->
            <div class="bg-white rounded-2xl border border-sanad-border p-4 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <h2 class="text-sm sm:text-base font-black text-sanad-primary">
                        👨‍👩‍👧‍👦 {{ $isAr ? 'اختر المؤسسة لعرض المستفيدين التابعين لها' : 'Select an Organization to View Its Beneficiaries' }}
                    </h2>
                    <p class="text-xs text-slate-500 font-semibold mt-0.5">
                        {{ $isAr ? 'اضغط على بطاقة أي مؤسسة لعرض قائمة المستفيدين من حملاتها فقط.' : 'Click any organization card to view only its campaign beneficiaries.' }}
                    </p>
                </div>
                <div class="w-full sm:w-72">
                    <input type="text" wire:model.live.debounce.250ms="campOrgSearch"
                           placeholder="🔍 {{ $isAr ? 'ابحث باسم المؤسسة أو الجوال...' : 'Search organization name or phone...' }}"
                           class="w-full h-10 rounded-xl border border-sanad-border bg-sanad-surface px-3.5 text-xs font-semibold focus:border-sanad-primary focus:outline-none">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                @forelse($campaignOrganizations ?? [] as $org)
                    @php
                        $orgDisplayName = $org->organization_name ?: $org->name;
                        $orgTotalCamp = (int) ($org->total_campaigns_count ?? 0);
                        $orgRecipients = (int) ($org->total_recipients_sum ?? 0);
                        $orgTotalNis = round((float) ($org->total_amount_usd_sum ?? 0) * $nisRate, 2);
                    @endphp
                    <button type="button"
                            wire:key="camp-ben-org-card-{{ $org->id }}"
                            wire:click="selectCampaignOrg({{ $org->id }})"
                            class="group text-start bg-white rounded-3xl border border-sanad-border p-5 shadow-sm hover:border-sanad-primary hover:shadow-lg hover:shadow-sanad-primary/10 transition-all duration-200 flex flex-col justify-between gap-4 cursor-pointer">
                        <div class="space-y-3">
                            <div class="flex items-start justify-between gap-3">
                                <div class="flex items-center gap-3 min-w-0">
                                    <div class="w-11 h-11 rounded-2xl bg-sanad-primaryLight border border-sanad-primary/20 text-sanad-primary group-hover:bg-sanad-primary group-hover:text-white flex items-center justify-center text-lg font-black shrink-0 transition-colors">
                                        🏢
                                    </div>
                                    <div class="min-w-0">
                                        <h3 class="text-sm sm:text-base font-black text-sanad-primary group-hover:text-sanad-primaryDark truncate">
                                            {{ $orgDisplayName }}
                                        </h3>
                                        @if($org->organization_name && $org->name !== $org->organization_name)
                                            <div class="text-[11px] text-slate-500 font-bold truncate">{{ $org->name }}</div>
                                        @endif
                                    </div>
                                </div>
                                <span class="px-2.5 py-1 rounded-full bg-sanad-emeraldLight text-sanad-emerald text-[10px] font-black shrink-0 ltr-num">
                                    {{ $orgRecipients }} {{ $isAr ? 'مستفيد' : 'recipients' }}
                                </span>
                            </div>

                            <div class="text-[11px] text-slate-500 font-semibold flex flex-wrap items-center gap-x-3 gap-y-1">
                                @if($org->phone)
                                    <span class="ltr-num">📞 {{ $org->phone }}</span>
                                @endif
                                @if($org->governorate)
                                    <span>📍 {{ $org->governorate->localized('name') }}</span>
                                @endif
                            </div>

                            <div class="grid grid-cols-3 gap-2 pt-1">
                                <div class="rounded-xl bg-sanad-surface border border-sanad-border/80 px-2.5 py-2 text-center">
                                    <div class="text-[10px] font-bold text-slate-400">{{ $isAr ? 'المستفيدون' : 'Recipients' }}</div>
                                    <div class="text-sm font-black text-sanad-emerald ltr-num mt-0.5">{{ $orgRecipients }}</div>
                                </div>
                                <div class="rounded-xl bg-sanad-surface border border-sanad-border/80 px-2.5 py-2 text-center">
                                    <div class="text-[10px] font-bold text-slate-400">{{ $isAr ? 'الحملات' : 'Campaigns' }}</div>
                                    <div class="text-sm font-black text-sanad-primary ltr-num mt-0.5">{{ $orgTotalCamp }}</div>
                                </div>
                                <div class="rounded-xl bg-sanad-surface border border-sanad-border/80 px-2.5 py-2 text-center">
                                    <div class="text-[10px] font-bold text-slate-400">{{ $isAr ? 'الإجمالي' : 'Total' }}</div>
                                    <div class="text-xs font-black text-sanad-goldDark ltr-num mt-1">₪{{ number_format($orgTotalNis, 0) }}</div>
                                </div>
                            </div>
                        </div>

                        <div class="pt-3 border-t border-slate-100 flex items-center justify-between gap-2 text-xs">
                            <span class="text-[11px] font-bold text-slate-500">{{ $isAr ? 'عرض مستفيدي المؤسسة' : 'View org beneficiaries' }}</span>
                            <span class="font-extrabold text-sanad-primary group-hover:text-sanad-gold transition">
                                {{ $isAr ? 'عرض المستفيدين ←' : 'Open Beneficiaries →' }}
                            </span>
                        </div>
                    </button>
                @empty
                    <div class="col-span-full bg-white rounded-3xl border border-sanad-border p-12 text-center text-slate-400 text-xs font-semibold">
                        {{ $isAr ? 'لا توجد مؤسسات مسجّلة مطابقة للبحث.' : 'No organizations found.' }}
                    </div>
                @endforelse
            </div>
        @else
            <!-- Step 2: Selected Organization Header + Its Beneficiaries Only -->
            <div class="bg-white rounded-2xl border border-sanad-primary/30 p-4 shadow-sm flex flex-wrap items-center justify-between gap-3">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="w-11 h-11 rounded-2xl bg-sanad-primary text-white flex items-center justify-center text-lg shrink-0">
                        🏢
                    </div>
                    <div class="min-w-0">
                        <div class="text-[11px] font-bold text-sanad-goldDark">{{ $isAr ? 'مستفيدو المؤسسة المختارة' : 'Selected Organization Beneficiaries' }}</div>
                        <h2 class="text-base sm:text-lg font-black text-sanad-primary truncate">
                            {{ $selectedCampaignOrg->organization_name ?: $selectedCampaignOrg->name }}
                        </h2>
                    </div>
                </div>
                <button type="button" wire:click="backToCampaignOrgs"
                        class="px-4 py-2 rounded-xl border border-sanad-border bg-sanad-surface text-xs font-extrabold text-sanad-primary hover:border-sanad-primary hover:bg-sanad-primary hover:text-white transition">
                    {{ $isAr ? '→ العودة لقائمة المؤسسات' : '← Back to Organizations' }}
                </button>
            </div>

            <!-- Search & Filter Bar -->
            <div class="bg-white rounded-2xl border border-sanad-border p-4 shadow-sm">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 items-end">
                    <div class="lg:col-span-4">
                        <label class="block text-[11px] font-bold text-slate-500 mb-1">{{ $isAr ? 'بحث باسم المستفيد، الجوال، الحملة أو رقم الطلب' : 'Search Recipient, Phone, Campaign or Order #' }}</label>
                        <input type="text" wire:model.live.debounce.300ms="campBenSearch"
                               placeholder="🔍 {{ $isAr ? 'ابحث باسم المستفيد، الجوال أو اسم الحملة...' : 'Search recipient, phone or campaign...' }}"
                               class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3.5 py-2 text-xs font-semibold focus:border-sanad-primary focus:outline-none">
                    </div>
                    <div class="lg:col-span-3">
                        <label class="block text-[11px] font-bold text-slate-500 mb-1">{{ $isAr ? 'الحملة' : 'Campaign' }}</label>
                        <select wire:model.live="campBenFilterBatchId" class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3 py-2 text-xs font-bold">
                            <option value="">{{ $isAr ? 'جميع حملات هذه المؤسسة' : 'All Campaigns of This Org' }}</option>
                            @foreach($allCampaignsForFilter as $cf)
                                <option value="{{ $cf->id }}">{{ $cf->title }} ({{ $cf->batch_code }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="lg:col-span-3">
                        <label class="block text-[11px] font-bold text-slate-500 mb-1">{{ $isAr ? 'حالة التسليم' : 'Delivery Status' }}</label>
                        <select wire:model.live="campBenFilterStatus" class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3 py-2 text-xs font-bold">
                            <option value="all">{{ $isAr ? 'جميع الحالات' : 'All Statuses' }}</option>
                            <option value="delivered">{{ $isAr ? '✓ تم التسليم' : '✓ Delivered' }}</option>
                            <option value="pending">{{ $isAr ? '⏳ بانتظار التسليم' : '⏳ Pending Delivery' }}</option>
                        </select>
                    </div>
                    <div class="lg:col-span-2">
                        <button type="button" wire:click="resetCampaignBeneficiaryFilters"
                                class="w-full py-2 rounded-xl border border-sanad-border text-xs font-bold text-slate-600 hover:border-sanad-primary hover:text-sanad-primary transition">
                            ↺ {{ $isAr ? 'إعادة ضبط' : 'Reset' }}
                        </button>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-sanad-border overflow-hidden shadow-sm">
                <div class="px-5 py-3.5 border-b border-sanad-border flex flex-wrap items-center justify-between gap-3">
                    <span class="font-extrabold text-sanad-primary text-sm">
                        👨‍👩‍👧‍👦 {{ $isAr ? 'مستفيدو حملات:' : 'Beneficiaries of:' }} {{ $selectedCampaignOrg->organization_name ?: $selectedCampaignOrg->name }}
                        <span class="text-xs text-slate-400 font-bold ltr-num">({{ $paginatedCampaignBeneficiaries?->total() ?? 0 }})</span>
                    </span>
                </div>

            <div class="overflow-x-auto">
                <table class="w-full text-xs sm:text-sm">
                    <thead class="bg-sanad-surface text-xs text-slate-500">
                        <tr>
                            <th class="px-4 py-3 text-start">{{ $isAr ? 'المستفيد والجوال' : 'Beneficiary & Phone' }}</th>
                            <th class="px-4 py-3 text-start">{{ $isAr ? 'الحملة والمؤسسة' : 'Campaign & Organization' }}</th>
                            <th class="px-4 py-3 text-start">{{ $isAr ? 'السلة / الأصناف' : 'Basket / Items' }}</th>
                            <th class="px-4 py-3 text-start">{{ $isAr ? 'المحافظة والموزع' : 'Gov & Distributor' }}</th>
                            <th class="px-4 py-3 text-center">{{ $isAr ? 'حالة التسليم' : 'Status' }}</th>
                            <th class="px-4 py-3 text-end">{{ $isAr ? 'إجراءات' : 'Actions' }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-sanad-border">
                        @forelse($paginatedCampaignBeneficiaries ?? [] as $cbOrder)
                            @php
                                $cbDelivered = in_array($cbOrder->delivery_status, ['delivered_otp', 'delivered_exception'], true);
                                $cbRowClass = $cbDelivered
                                    ? 'bg-emerald-50/75 border-s-4 border-s-sanad-emerald'
                                    : 'bg-orange-50/70 border-s-4 border-s-sanad-gold';
                            @endphp
                            <tr class="transition {{ $cbRowClass }}">
                                <td class="px-4 py-3">
                                    <div class="flex flex-wrap items-center gap-1.5">
                                        <span class="font-extrabold text-sanad-primary">{{ $cbOrder->recipient_name_encrypted ?: '—' }}</span>
                                        @if($cbOrder->beneficiary)
                                            <button type="button" wire:click="openBeneficiaryHistory({{ $cbOrder->beneficiary->id }})"
                                                    title="{{ $isAr ? 'عرض كافة الحملات والسلال التي استفاد منها' : 'View all campaigns & baskets history' }}"
                                                    class="px-2 py-0.5 rounded-full bg-sanad-primaryLight text-sanad-primary hover:bg-sanad-primary hover:text-white text-[10px] font-black transition ltr-num">
                                                📋 {{ $cbOrder->beneficiary->code }} ({{ (int) ($cbOrder->beneficiary->benefits_count ?? 0) }})
                                            </button>
                                        @endif
                                    </div>
                                    <div class="text-[11px] text-slate-500 ltr-num">{{ $cbOrder->recipient_phone_encrypted ?: '—' }}</div>
                                </td>
                                <td class="px-4 py-3">
                                    @if($cbOrder->batch)
                                        <a href="{{ route('admin.campaigns.show', $cbOrder->batch) }}"
                                           class="font-extrabold text-sanad-primary hover:text-sanad-gold hover:underline">
                                            {{ $cbOrder->batch->title }}
                                        </a>
                                        <div class="text-[11px] text-slate-500 font-bold">
                                            🏢 {{ $cbOrder->batch->organization?->organization_name ?: ($cbOrder->batch->organization?->name ?? '—') }}
                                        </div>
                                    @else
                                        <span class="text-slate-400">—</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-xs font-bold text-slate-700">
                                    @foreach($cbOrder->items as $cbi)
                                        <div>• {{ $cbi->localizedSnapshotName() }} @if($cbi->quantity > 1)(×{{ $cbi->quantity }})@endif</div>
                                    @endforeach
                                </td>
                                <td class="px-4 py-3 text-xs">
                                    <div class="font-bold text-slate-700">{{ $cbOrder->governorate?->localized('name') ?? '—' }}</div>
                                    <div class="text-[11px] text-slate-500">{{ $cbOrder->distributor?->name ?? '—' }}</div>
                                </td>
                                <td class="px-4 py-3 text-center">
                                    @if($cbDelivered)
                                        <span class="px-2.5 py-1 rounded-full bg-sanad-emerald text-white text-xs font-extrabold">✓ {{ $isAr ? 'تم التسليم' : 'Delivered' }}</span>
                                    @else
                                        <span class="px-2.5 py-1 rounded-full bg-sanad-gold text-white text-xs font-extrabold">📦 {{ $isAr ? 'بانتظار التسليم' : 'Pending' }}</span>
                                    @endif
                                    <div class="text-[10px] text-slate-500 mt-1 ltr-num">
                                        {{ ($cbOrder->delivered_at ?? $cbOrder->created_at)?->format('Y-m-d') }}
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-end">
                                    <div class="inline-flex items-center gap-1.5">
                                        @if($cbOrder->beneficiary)
                                            <button type="button" wire:click="openBeneficiaryHistory({{ $cbOrder->beneficiary->id }})"
                                                    class="px-2.5 py-1.5 rounded-xl bg-white border border-sanad-border text-sanad-primary text-xs font-extrabold hover:border-sanad-primary transition">
                                                📋 {{ $isAr ? 'السجل' : 'History' }}
                                            </button>
                                        @endif
                                        <a href="{{ route('admin.orders.show', $cbOrder) }}"
                                           class="px-3 py-1.5 rounded-xl bg-sanad-primary text-white text-xs font-extrabold hover:bg-sanad-primaryDark transition">
                                            👁 {{ $isAr ? 'الطلب' : 'Order' }}
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-10 text-center text-slate-400 text-xs">
                                    {{ $isAr ? 'لا يوجد مستفيدون من الحملات مطابقون للبحث.' : 'No campaign beneficiaries found.' }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($paginatedCampaignBeneficiaries && $paginatedCampaignBeneficiaries->hasPages())
                <div class="px-5 py-4 border-t border-sanad-border bg-sanad-surface/50">
                    {{ $paginatedCampaignBeneficiaries->links('vendor.livewire.hadeyati-pagination') }}
                </div>
            @endif
        </div>
        @endif

    {{-- ==================== BLIND POOL ORDERS TAB ("طلبات لا أعرف عائلة") ==================== --}}
    @elseif($activeTab === 'blind-orders')
        <!-- Search, Filters & Sort Bar -->
        <div class="bg-white rounded-2xl border border-sanad-border p-4 shadow-sm">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 items-end">
                <div class="lg:col-span-4">
                    <label class="block text-[11px] font-bold text-slate-500 mb-1">{{ $isAr ? 'بحث برقم الطلب' : 'Search Order #' }}</label>
                    <input type="text" wire:model.live.debounce.300ms="orderSearch"
                           placeholder="{{ $isAr ? 'ابحث برقم الطلب...' : 'Search by order #...' }}"
                           class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3.5 py-2 text-xs font-semibold focus:border-sanad-primary focus:outline-none">
                </div>
                <div class="lg:col-span-2">
                    <label class="block text-[11px] font-bold text-slate-500 mb-1">{{ $isAr ? 'حالة الطلب' : 'Status' }}</label>
                    <select wire:model.live="orderFilterStatus" class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3 py-2 text-xs font-bold">
                        <option value="all">{{ $isAr ? 'جميع الحالات' : 'All Statuses' }}</option>
                        <option value="unassigned">{{ $isAr ? 'بانتظار تعيين عائلة' : 'Awaiting Family' }}</option>
                        <option value="pending">{{ $isAr ? 'طلب جديد / قيد التجهيز' : 'Pending' }}</option>
                        <option value="with_distributor">{{ $isAr ? 'تم التسليم للموزع' : 'With Distributor' }}</option>
                        <option value="delivered">{{ $isAr ? 'تم التسليم' : 'Delivered' }}</option>
                    </select>
                </div>
                <div class="lg:col-span-2">
                    <label class="block text-[11px] font-bold text-slate-500 mb-1">{{ $isAr ? 'المحافظة' : 'Governorate' }}</label>
                    <select wire:model.live="orderFilterGovernorateId" class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3 py-2 text-xs font-bold">
                        <option value="">{{ $isAr ? 'كل المحافظات' : 'All Governorates' }}</option>
                        @foreach($governorates as $gov)
                            <option value="{{ $gov->id }}">{{ $gov->localized('name') }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="lg:col-span-2">
                    <label class="block text-[11px] font-bold text-slate-500 mb-1">{{ $isAr ? 'فرز حسب' : 'Sort By' }}</label>
                    <select wire:model.live="orderSortBy" class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3 py-2 text-xs font-bold">
                        <option value="newest">{{ $isAr ? 'بانتظار التعيين / الأحدث' : 'Unassigned / Newest' }}</option>
                        <option value="oldest">{{ $isAr ? 'الأقدم أولاً' : 'Oldest First' }}</option>
                        <option value="total_desc">{{ $isAr ? 'الأعلى سعراً' : 'Highest Total' }}</option>
                        <option value="total_asc">{{ $isAr ? 'الأقل سعراً' : 'Lowest Total' }}</option>
                    </select>
                </div>
                <div class="lg:col-span-2">
                    <button type="button" wire:click="resetOrderFilters"
                            class="w-full py-2 rounded-xl border border-sanad-border text-xs font-bold text-slate-600 hover:border-sanad-primary hover:text-sanad-primary transition">
                        ↺ {{ $isAr ? 'إعادة ضبط' : 'Reset' }}
                    </button>
                </div>
            </div>
        </div>

        <!-- Bulk Status Action Bar -->
        @if(!empty($selectedOrderIds))
            <div class="rounded-2xl bg-sanad-goldLight/80 border border-sanad-gold/50 p-4 flex flex-wrap items-center justify-between gap-3 shadow-sm">
                <div class="flex flex-wrap items-center gap-2.5">
                    <span class="px-3 py-1 rounded-full bg-sanad-gold text-white text-xs font-black ltr-num">
                        {{ count($selectedOrderIds) }}
                    </span>
                    <span class="text-xs font-extrabold text-sanad-primary">
                        {{ $isAr ? 'طلب محدد — اختر الحالة الجديدة:' : 'selected — choose new status:' }}
                    </span>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <select wire:model.live="bulkOrderStatus" class="rounded-xl border border-sanad-border bg-white px-3 py-2 text-xs font-bold">
                        <option value="">{{ $isAr ? '— اختر الحالة الجديدة —' : '— Select Status —' }}</option>
                        <option value="out_for_delivery">{{ $isAr ? '📦 المرحلة 1: تم التسليم للموزع' : '📦 Stage 1: Handed to Distributor' }}</option>
                        <option value="delivered_otp">{{ $isAr ? '✓ المرحلة 2: تم التسليم' : '✓ Stage 2: Delivered' }}</option>
                    </select>

                    @if($bulkOrderStatus === 'out_for_delivery')
                        <select wire:model="bulkDistributorId" class="rounded-xl border border-sanad-gold bg-white px-3 py-2 text-xs font-bold">
                            <option value="">{{ $isAr ? '— اختر اسم الموزع / المتجر —' : '— Select Distributor —' }}</option>
                            @foreach($distributors as $dist)
                                <option value="{{ $dist->id }}">{{ $dist->name }}</option>
                            @endforeach
                        </select>
                    @endif

                    <button type="button" wire:click="applyBulkOrderStatus"
                            class="px-4 py-2 rounded-xl bg-sanad-primary text-white text-xs font-extrabold hover:bg-sanad-primaryDark transition shadow-sm">
                        ✓ {{ $isAr ? 'تطبيق التغيير' : 'Apply Status' }}
                    </button>
                    <button type="button" wire:click="clearSelectedOrders"
                            class="px-3 py-2 rounded-xl bg-white border border-sanad-border text-xs font-bold text-slate-600 hover:text-red-600 transition">
                        ✕ {{ $isAr ? 'إلغاء' : 'Clear' }}
                    </button>
                </div>

                @if($errors->hasAny(['selectedOrderIds', 'bulkOrderStatus', 'bulkDistributorId']))
                    <div class="w-full text-xs text-red-600 font-bold">
                        {{ $errors->first('selectedOrderIds') ?: ($errors->first('bulkOrderStatus') ?: $errors->first('bulkDistributorId')) }}
                    </div>
                @endif
            </div>
        @endif

        @php
            $pageBlindIds = $paginatedBlindOrders ? $paginatedBlindOrders->pluck('id')->all() : [];
            $allBlindSelected = !empty($pageBlindIds) && count(array_diff($pageBlindIds, array_map('intval', $selectedOrderIds))) === 0;
        @endphp

        <div class="bg-white rounded-2xl border border-sanad-border overflow-hidden shadow-sm">
            <div class="px-5 py-3.5 border-b border-sanad-border flex flex-wrap items-center justify-between gap-3">
                <span class="font-extrabold text-sanad-primary text-sm">
                    🤲 {{ $isAr ? 'طلبات لا أعرف عائلة' : 'Blind Pool Orders' }}
                    <span class="text-xs text-slate-400 font-bold ltr-num">({{ $paginatedBlindOrders?->total() ?? 0 }})</span>
                </span>
                @if($undeliveredBlindOrdersCount > 0)
                    <span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-sanad-gold text-white text-xs font-extrabold shadow-sm">
                        <span class="w-2 h-2 rounded-full bg-white animate-pulse"></span>
                        <span>{{ $isAr ? 'طلبات جديدة بانتظار التسليم:' : 'Pending Delivery:' }}</span>
                        <span class="ltr-num font-black">{{ $undeliveredBlindOrdersCount }}</span>
                    </span>
                @else
                    <span class="px-3 py-1 rounded-full bg-sanad-emeraldLight text-sanad-emerald text-xs font-extrabold">
                        ✓ {{ $isAr ? 'تم تسليم جميع طلبات لا أعرف عائلة' : 'All Blind Pool orders delivered' }}
                    </span>
                @endif
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-xs sm:text-sm">
                    <thead class="bg-sanad-surface text-xs text-slate-500">
                        <tr>
                            <th class="px-4 py-3 text-center w-10">
                                <input type="checkbox"
                                       wire:click="toggleSelectPageOrders({{ json_encode($pageBlindIds) }})"
                                       @checked($allBlindSelected)
                                       aria-label="Select all"
                                       class="w-4 h-4 rounded border-sanad-border text-sanad-primary focus:ring-sanad-primary cursor-pointer">
                            </th>
                            <th class="px-4 py-3 text-start">{{ $isAr ? 'رقم الطلب' : 'Order #' }}</th>
                            <th class="px-4 py-3 text-start">{{ $isAr ? 'نوع الصنف / السلة' : 'Item / Basket' }}</th>
                            <th class="px-4 py-3 text-start">{{ $isAr ? 'العائلة المُعيّنة' : 'Assigned Family' }}</th>
                            <th class="px-4 py-3 text-start">{{ $isAr ? 'المحافظة' : 'Governorate' }}</th>
                            <th class="px-4 py-3 text-center">{{ $isAr ? 'الإجمالي (NIS ₪)' : 'Total (NIS ₪)' }}</th>
                            <th class="px-4 py-3 text-center">{{ $isAr ? 'التاريخ' : 'Date' }}</th>
                            <th class="px-4 py-3 text-center">{{ $isAr ? 'حالة الطلب' : 'Status' }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-sanad-border">
                        @forelse($paginatedBlindOrders ?? [] as $order)
                            @php
                                $isSelected = in_array($order->id, array_map('intval', $selectedOrderIds), true);
                                $isDelivered = in_array($order->delivery_status, ['delivered_otp', 'delivered_exception'], true);
                                $ordStatus = match($order->delivery_status) {
                                    'delivered_otp', 'delivered_exception' => ['bg-sanad-emeraldLight text-sanad-emerald', $isAr ? '✓ تم التسليم' : '✓ Delivered'],
                                    'out_for_delivery', 'assigned' => ['bg-sanad-goldLight text-sanad-goldDark', $isAr ? '📦 تم التسليم للموزع' : '📦 With Distributor'],
                                    'cancelled' => ['bg-red-50 text-red-600', $isAr ? 'ملغى' : 'Cancelled'],
                                    default => ['bg-sanad-primaryLight text-sanad-primary', $isAr ? 'طلب جديد / قيد التجهيز' : 'Pending'],
                                };
                            @endphp
                            <tr class="hover:bg-sanad-surface/50 transition {{ $isSelected ? 'bg-sanad-goldLight/40' : (!$order->beneficiary_pool_id ? 'bg-sanad-goldLight/25' : '') }}">
                                <td class="px-4 py-3 text-center">
                                    <input type="checkbox"
                                           wire:model.live="selectedOrderIds"
                                           value="{{ $order->id }}"
                                           class="w-4 h-4 rounded border-sanad-border text-sanad-primary focus:ring-sanad-primary cursor-pointer">
                                </td>
                                <td class="px-4 py-3 text-start">
                                    <a href="{{ route('admin.orders.show', $order) }}"
                                       class="font-extrabold text-sanad-primary hover:text-sanad-gold hover:underline">
                                        <span class="ltr-num">{{ $order->order_number }}</span>
                                    </a>
                                </td>
                                <td class="px-4 py-3 text-start">
                                    <div class="space-y-1">
                                        @forelse($order->items as $ordItem)
                                            @php
                                                $isBasket = in_array($ordItem->item?->type, ['basket', 'custom_basket'], true) || !empty($ordItem->custom_components_json);
                                            @endphp
                                            <div class="flex items-center gap-1.5 flex-wrap">
                                                <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold shrink-0 {{ $isBasket ? 'bg-sanad-goldLight text-sanad-goldDark' : 'bg-sanad-primaryLight text-sanad-primary' }}">
                                                    {{ $isBasket ? ($isAr ? '🎁 سلة' : '🎁 Basket') : ($isAr ? '📦 صنف' : '📦 Item') }}
                                                </span>
                                                <span class="font-bold text-slate-700 text-xs">{{ $ordItem->localizedSnapshotName() }}</span>
                                                @if($ordItem->quantity > 1)
                                                    <span class="text-[11px] font-extrabold text-slate-400 ltr-num">×{{ $ordItem->quantity }}</span>
                                                @endif
                                            </div>
                                        @empty
                                            <span class="text-xs text-slate-400">—</span>
                                        @endforelse
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-start">
                                    @if($order->beneficiary)
                                        <div class="font-extrabold text-sanad-emerald text-xs">{{ $order->beneficiary->full_name_encrypted }}</div>
                                        <div class="text-[11px] text-slate-500 ltr-num">{{ $order->beneficiary->code }}</div>
                                    @else
                                        <a href="{{ route('admin.orders.show', $order) }}"
                                           class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-sanad-goldLight border border-sanad-gold/50 text-sanad-goldDark text-[11px] font-extrabold hover:bg-sanad-gold hover:text-white transition">
                                            ● {{ $isAr ? 'بانتظار تعيين عائلة' : 'Awaiting Family' }}
                                        </a>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-start">{{ $order->beneficiary?->governorate?->localized('name') ?? $order->governorate?->localized('name') ?? '—' }}</td>
                                <td class="px-4 py-3 text-center font-black text-sanad-primary">
                                    <span class="ltr-num">₪{{ number_format(round((float) $order->total_usd * $nisRate, 2), 2) }}</span>
                                </td>
                                <td class="px-4 py-3 text-center text-xs text-slate-500">
                                    <span class="ltr-num">{{ $order->created_at?->format('Y-m-d H:i') }}</span>
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <a href="{{ route('admin.orders.show', $order) }}"
                                       class="inline-block px-2.5 py-1 rounded-full text-xs font-extrabold hover:opacity-85 hover:ring-2 hover:ring-sanad-primary/25 transition {{ $ordStatus[0] }}">
                                        {{ $ordStatus[1] }}
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-4 py-10 text-center text-slate-400 text-xs">
                                    {{ $isAr ? 'لا توجد طلبات «لا أعرف عائلة» مطابقة لخيارات البحث والفلترة.' : 'No Blind Pool orders match your filters.' }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($paginatedBlindOrders && $paginatedBlindOrders->hasPages())
                <div class="px-5 py-4 border-t border-sanad-border bg-sanad-surface/50" dir="ltr">
                    {{ $paginatedBlindOrders->links() }}
                </div>
            @endif
        </div>

    {{-- ==================== SMS & SETTINGS TAB ==================== --}}
    @elseif($activeTab === 'sms-settings')
        <form wire:submit="saveSmsAndSettings" class="bg-white rounded-2xl border border-sanad-border p-6 space-y-5">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1">{{ $isAr ? 'الحد الأقصى لمحاولات Blind OTP' : 'Max Blind OTP Attempts' }}</label>
                    <input type="number" wire:model="otpMaxAttempts" dir="ltr" class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3.5 py-2.5 text-sm font-bold">
                </div>
            </div>
            @foreach($smsTemplates as $tpl)
                <div>
                    <label class="block text-xs font-extrabold text-sanad-primary mb-1">{{ $tpl->localized('name') }}</label>
                    <textarea wire:model="smsBodiesAr.{{ $tpl->id }}" rows="2" class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3.5 py-2 text-sm"></textarea>
                </div>
            @endforeach
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-sanad-primary text-white text-xs font-extrabold">{{ $isAr ? 'حفظ الإعدادات والقوالب' : 'Save Settings & Templates' }}</button>
        </form>

    {{-- ==================== CONTACT TICKETS TAB ==================== --}}
    @elseif($activeTab === 'contacts')
        @php
            $contactTypeMeta = [
                'individual' => ['ar' => 'إهداء أفراد', 'en' => 'Individual Gifting', 'cls' => 'bg-sanad-primaryLight text-sanad-primary'],
                'organization' => ['ar' => 'مؤسسات وكميات', 'en' => 'Organizations & Bulk', 'cls' => 'bg-indigo-50 text-indigo-700'],
                'order_support' => ['ar' => 'متابعة طلب', 'en' => 'Order Support', 'cls' => 'bg-amber-50 text-amber-700'],
                'partnership' => ['ar' => 'شراكة وتعاون', 'en' => 'Partnership', 'cls' => 'bg-emerald-50 text-emerald-700'],
                'other' => ['ar' => 'استفسار عام', 'en' => 'General Inquiry', 'cls' => 'bg-slate-100 text-slate-600'],
            ];
        @endphp

        <!-- Filter Bar -->
        <div class="bg-white rounded-2xl border border-sanad-border p-5 shadow-sm space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <div>
                    <h2 class="text-base font-black text-sanad-primary">
                        📬 {{ $isAr ? 'رسائل وتذاكر التواصل الواردة' : 'Incoming Contact Messages' }}
                    </h2>
                    <p class="text-xs text-slate-500 mt-0.5">
                        {{ $isAr ? 'اضغط على أي رسالة لعرض تفاصيلها الكاملة والرد مباشرة على البريد الإلكتروني للمرسل.' : 'Click any message row to view full details and reply directly to the sender via email.' }}
                    </p>
                </div>
                @if($contactMessages)
                    <span class="px-3 py-1 rounded-full bg-sanad-surface border border-sanad-border text-xs font-extrabold text-sanad-primary">
                        {{ $isAr ? 'الإجمالي:' : 'Total:' }} <span class="ltr-num">{{ $contactMessages->total() }}</span>
                    </span>
                @endif
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 pt-3 border-t border-sanad-border items-end">
                <div class="lg:col-span-6">
                    <label class="block text-[11px] font-bold text-slate-500 mb-1">
                        {{ $isAr ? 'بحث بالمرسل أو البريد الإلكتروني' : 'Search by Sender or Email' }}
                    </label>
                    <input type="text" wire:model.live.debounce.250ms="contactSearch"
                           placeholder="🔍 {{ $isAr ? 'ابحث باسم المرسل، البريد الإلكتروني، أو رقم التذكرة...' : 'Search sender name, email, or ticket #...' }}"
                           class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3.5 py-2 text-xs font-semibold">
                </div>
                <div class="lg:col-span-4">
                    <label class="block text-[11px] font-bold text-slate-500 mb-1">
                        {{ $isAr ? 'نوع الطلب' : 'Request Type' }}
                    </label>
                    <select wire:model.live="contactFilterType"
                            class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3.5 py-2 text-xs font-bold">
                        <option value="all">{{ $isAr ? 'جميع أنواع الطلبات' : 'All Request Types' }}</option>
                        <option value="individual">{{ $isAr ? 'إهداء أفراد' : 'Individual Gifting' }}</option>
                        <option value="organization">{{ $isAr ? 'مؤسسات وكميات' : 'Organizations & Bulk' }}</option>
                        <option value="order_support">{{ $isAr ? 'متابعة طلب' : 'Order Support' }}</option>
                        <option value="partnership">{{ $isAr ? 'شراكة وتعاون' : 'Partnership' }}</option>
                        <option value="other">{{ $isAr ? 'استفسار عام' : 'General Inquiry' }}</option>
                    </select>
                </div>
                <div class="lg:col-span-2">
                    @if($contactSearch !== '' || $contactFilterType !== 'all')
                        <button type="button" wire:click="resetContactFilters"
                                class="w-full px-3 py-2 rounded-xl border border-sanad-border bg-white hover:bg-sanad-surface text-xs font-extrabold text-slate-600 transition">
                            ↺ {{ $isAr ? 'إعادة ضبط' : 'Reset' }}
                        </button>
                    @endif
                </div>
            </div>
        </div>

        <!-- Incoming Messages Table (4 Columns Only — Clickable Rows) -->
        <div class="bg-white rounded-2xl border border-sanad-border overflow-hidden shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full text-xs sm:text-sm">
                    <thead class="bg-sanad-surface text-xs text-slate-500">
                        <tr>
                            <th class="px-4 py-3 text-start">{{ $isAr ? 'رقم التذكرة' : 'Ticket #' }}</th>
                            <th class="px-4 py-3 text-start">{{ $isAr ? 'تاريخ الاستلام' : 'Received At' }}</th>
                            <th class="px-4 py-3 text-start">{{ $isAr ? 'نوع الطلب' : 'Request Type' }}</th>
                            <th class="px-4 py-3 text-start">{{ $isAr ? 'المرسل' : 'Sender' }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-sanad-border">
                        @forelse($contactMessages ?? [] as $msg)
                            @php
                                $typeInfo = $contactTypeMeta[$msg->inquiry_type] ?? ['ar' => $msg->inquiry_type, 'en' => $msg->inquiry_type, 'cls' => 'bg-slate-100 text-slate-600'];
                            @endphp
                            <tr wire:key="contact-row-{{ $msg->id }}"
                                wire:click="openContactModal({{ $msg->id }})"
                                class="cursor-pointer hover:bg-sanad-primaryLight/35 transition">
                                <td class="px-4 py-3.5 font-extrabold text-sanad-primary whitespace-nowrap">
                                    <span class="ltr-num inline-block">{{ $msg->ticket_number }}</span>
                                    @if($msg->status === 'new')
                                        <span class="inline-block w-2 h-2 rounded-full bg-sanad-gold ms-1.5" title="{{ $isAr ? 'رسالة جديدة' : 'New message' }}"></span>
                                    @endif
                                </td>
                                <td class="px-4 py-3.5 text-xs text-slate-600 whitespace-nowrap">
                                    <span class="ltr-num inline-block">{{ $msg->created_at?->format('Y-m-d H:i') }}</span>
                                </td>
                                <td class="px-4 py-3.5 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-extrabold {{ $typeInfo['cls'] }}">
                                        {{ $isAr ? $typeInfo['ar'] : $typeInfo['en'] }}
                                    </span>
                                </td>
                                <td class="px-4 py-3.5">
                                    <div class="font-bold text-slate-800">{{ $msg->name }}</div>
                                    <div class="text-xs text-slate-500 ltr-num inline-block">{{ $msg->email }}</div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-10 text-center text-slate-400">
                                    {{ $isAr ? 'لا توجد رسائل مطابقة لخيارات البحث الحالية.' : 'No contact messages match your current filters.' }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($contactMessages && $contactMessages->hasPages())
                <div class="px-4 py-3 border-t border-sanad-border bg-sanad-surface/40">
                    {{ $contactMessages->links() }}
                </div>
            @endif
        </div>

        <!-- Contact Details & Email Reply Modal -->
        @if($viewingContact)
            @php
                $vcType = $contactTypeMeta[$viewingContact->inquiry_type] ?? ['ar' => $viewingContact->inquiry_type, 'en' => $viewingContact->inquiry_type, 'cls' => 'bg-slate-100 text-slate-600'];
            @endphp
            <div class="fixed inset-0 !mt-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-xs p-4"
                 wire:click.self="closeContactModal">
                <div class="bg-white rounded-3xl border border-sanad-border shadow-2xl w-full max-w-2xl overflow-hidden animate-fade-in">
                    <!-- Modal Header -->
                    <div class="bg-gradient-to-l from-sanad-primary to-sanad-primaryDark text-white px-6 py-4 flex items-center justify-between gap-3">
                        <div class="flex flex-wrap items-center gap-2.5">
                            <span class="text-base font-black ltr-num">{{ $viewingContact->ticket_number }}</span>
                            <span class="px-2.5 py-0.5 rounded-full bg-white/15 text-white text-[11px] font-bold">
                                {{ $isAr ? $vcType['ar'] : $vcType['en'] }}
                            </span>
                            <span class="text-[11px] text-white/75 ltr-num">
                                {{ $viewingContact->created_at?->format('Y-m-d H:i') }}
                            </span>
                        </div>
                        <button type="button" wire:click="closeContactModal"
                                class="w-8 h-8 rounded-full bg-white/15 hover:bg-white/25 flex items-center justify-center text-white text-sm font-black transition">
                            ✕
                        </button>
                    </div>

                    <!-- Modal Body -->
                    <div class="p-6 space-y-5 max-h-[82vh] overflow-y-auto">
                        <!-- Sender & Ticket Info -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 bg-sanad-surface rounded-2xl border border-sanad-border p-4 text-xs">
                            <div>
                                <div class="text-[11px] font-bold text-slate-400">{{ $isAr ? 'المرسل' : 'Sender' }}</div>
                                <div class="font-extrabold text-slate-800 mt-0.5">{{ $viewingContact->name }}</div>
                            </div>
                            <div>
                                <div class="text-[11px] font-bold text-slate-400">{{ $isAr ? 'البريد الإلكتروني' : 'Email' }}</div>
                                <div class="font-bold text-sanad-primary mt-0.5 ltr-num inline-block">{{ $viewingContact->email }}</div>
                            </div>
                            <div class="sm:col-span-2">
                                <div class="text-[11px] font-bold text-slate-400">{{ $isAr ? 'موضوع الرسالة' : 'Subject' }}</div>
                                <div class="font-extrabold text-slate-800 mt-0.5">{{ $viewingContact->subject }}</div>
                            </div>
                            @if($viewingContact->order_number)
                                <div class="sm:col-span-2 pt-1 border-t border-sanad-border/70">
                                    <span class="text-[11px] font-bold text-slate-400">{{ $isAr ? 'رقم الطلب المذكور:' : 'Referenced Order #:' }}</span>
                                    <span class="font-black text-sanad-gold ms-1 ltr-num inline-block">#{{ ltrim($viewingContact->order_number, '#') }}</span>
                                </div>
                            @endif
                        </div>

                        <!-- Full Message -->
                        <div>
                            <div class="text-xs font-extrabold text-sanad-primary mb-1.5">
                                💬 {{ $isAr ? 'نص الرسالة' : 'Message Content' }}
                            </div>
                            <div class="rounded-2xl border border-sanad-border bg-white p-4 text-xs sm:text-sm text-slate-700 leading-relaxed whitespace-pre-line">
                                {{ $viewingContact->message }}
                            </div>
                        </div>

                        <!-- Direct Email Reply Form -->
                        <form wire:submit.prevent="sendContactReply" class="space-y-3 pt-4 border-t border-sanad-border">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <label class="text-xs font-extrabold text-sanad-primary">
                                    ✉ {{ $isAr ? 'إرسال رد عبر البريد الإلكتروني' : 'Reply via Email' }}
                                </label>
                                <span class="text-[11px] font-bold text-slate-500">
                                    {{ $isAr ? 'إلى:' : 'To:' }} <span class="text-sanad-primary ltr-num">{{ $viewingContact->email }}</span>
                                </span>
                            </div>

                            <textarea wire:model="contactReplyBody" rows="4"
                                      placeholder="{{ $isAr ? 'اكتب ردك هنا ليتم إرساله مباشرة إلى البريد الإلكتروني للمرسل...' : 'Write your reply here to send directly to the sender email...' }}"
                                      class="w-full rounded-2xl border border-sanad-border bg-sanad-surface px-4 py-3 text-xs sm:text-sm focus:outline-none focus:border-sanad-primary"></textarea>
                            @error('contactReplyBody')
                                <p class="text-xs font-bold text-rose-600">{{ $message }}</p>
                            @enderror

                            <div class="flex items-center justify-end gap-2.5 pt-1">
                                <button type="button" wire:click="closeContactModal"
                                        class="px-4 py-2.5 rounded-xl border border-sanad-border bg-white hover:bg-sanad-surface text-xs font-extrabold text-slate-600 transition">
                                    {{ $isAr ? 'إغلاق' : 'Close' }}
                                </button>
                                <button type="submit" wire:loading.attr="disabled" wire:target="sendContactReply"
                                        class="px-5 py-2.5 rounded-xl bg-sanad-primary hover:bg-sanad-primaryDark text-white text-xs font-extrabold shadow-sm transition inline-flex items-center gap-2">
                                    <span wire:loading.remove wire:target="sendContactReply">✉ {{ $isAr ? 'إرسال الرد إلى البريد الإلكتروني' : 'Send Email Reply' }}</span>
                                    <span wire:loading wire:target="sendContactReply">⏳ {{ $isAr ? 'جاري الإرسال...' : 'Sending...' }}</span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @endif

    {{-- ==================== ACTIVITY LOGS TAB ("سجل الحركات") ==================== --}}
    @elseif($activeTab === 'activity-logs')
        <!-- Search & Filter Bar -->
        <div class="bg-white rounded-2xl border border-sanad-border p-5 shadow-sm space-y-4">
            <div>
                <h2 class="text-base font-black text-sanad-primary">
                    📜 {{ $isAr ? 'سجل الحركات والتدقيق الشامل على النظام' : 'System Activity & Audit Trail' }}
                </h2>
                <p class="text-xs text-slate-500 mt-0.5">
                    {{ $isAr ? 'متابعة كافة الحركات المنفذة على المنصة (الطلبات وتغييرات حالتها، السلال والأصناف، النسخ الاحتياطي، وتسجيلات الدخول) مع التاريخ والمستخدم وعنوان IP.' : 'Full audit log of all orders, status changes, catalog edits, backups, and authentication events.' }}
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 pt-2 border-t border-sanad-border items-end">
                <div class="lg:col-span-5">
                    <label class="block text-[11px] font-bold text-slate-500 mb-1">{{ $isAr ? 'بحث في السجل' : 'Search Logs' }}</label>
                    <input type="text" wire:model.live.debounce.250ms="logSearch"
                           placeholder="🔍 {{ $isAr ? 'ابحث بوصف الحركة، اسم المستخدم، رقم الطلب أو IP...' : 'Search description, actor, order #, IP...' }}"
                           class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3.5 py-2 text-xs font-semibold">
                </div>
                <div class="lg:col-span-3">
                    <label class="block text-[11px] font-bold text-slate-500 mb-1">{{ $isAr ? 'القسم' : 'Category' }}</label>
                    <select wire:model.live="logCategory" class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3 py-2 text-xs font-bold">
                        <option value="all">{{ $isAr ? 'جميع الأقسام' : 'All Categories' }}</option>
                        <option value="orders">{{ $isAr ? 'الطلبات والتسليم' : 'Orders & Delivery' }}</option>
                        <option value="baskets">{{ $isAr ? 'السلال' : 'Baskets' }}</option>
                        <option value="items">{{ $isAr ? 'الأصناف الفردية' : 'Items' }}</option>
                        <option value="users">{{ $isAr ? 'المستخدمون والصلاحيات' : 'Users & Roles' }}</option>
                        <option value="backups">{{ $isAr ? 'النسخ الاحتياطي' : 'Backups' }}</option>
                        <option value="auth">{{ $isAr ? 'الدخول والتسجيل' : 'Authentication' }}</option>
                        <option value="settings">{{ $isAr ? 'الإعدادات' : 'Settings' }}</option>
                    </select>
                </div>
                <div class="lg:col-span-2">
                    <label class="block text-[11px] font-bold text-slate-500 mb-1">{{ $isAr ? 'الدور' : 'Role' }}</label>
                    <select wire:model.live="logRole" class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3 py-2 text-xs font-bold">
                        <option value="all">{{ $isAr ? 'جميع الأدوار' : 'All Roles' }}</option>
                        <option value="admin">{{ $isAr ? 'مدير النظام' : 'Admin' }}</option>
                        <option value="organization">{{ $isAr ? 'مؤسسة' : 'Organization' }}</option>
                        <option value="distributor">{{ $isAr ? 'موزع' : 'Distributor' }}</option>
                        <option value="customer">{{ $isAr ? 'زبون' : 'Customer' }}</option>
                        <option value="guest">{{ $isAr ? 'زائر / ضيف' : 'Guest' }}</option>
                    </select>
                </div>
                <div class="lg:col-span-2">
                    <button type="button" wire:click="resetLogFilters"
                            class="w-full py-2 rounded-xl border border-sanad-border text-xs font-bold text-slate-600 hover:border-sanad-primary hover:text-sanad-primary transition">
                        ↺ {{ $isAr ? 'إعادة ضبط' : 'Reset' }}
                    </button>
                </div>
            </div>
        </div>

        <!-- Activity Logs Table -->
        <div class="bg-white rounded-2xl border border-sanad-border overflow-hidden shadow-sm">
            <div class="px-5 py-3.5 border-b border-sanad-border flex items-center justify-between">
                <span class="font-extrabold text-sanad-primary text-sm">
                    {{ $isAr ? 'أحدث الحركات المسجلة' : 'Recorded Activity Events' }}
                    <span class="text-xs text-slate-400 font-bold ltr-num">({{ $activityLogs?->total() ?? 0 }})</span>
                </span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-xs sm:text-sm">
                    <thead class="bg-sanad-surface text-xs text-slate-500">
                        <tr>
                            <th class="px-4 py-3 text-start">{{ $isAr ? 'الوقت والتاريخ' : 'Timestamp' }}</th>
                            <th class="px-4 py-3 text-start">{{ $isAr ? 'المستخدم / الدور' : 'Actor / Role' }}</th>
                            <th class="px-4 py-3 text-center">{{ $isAr ? 'القسم' : 'Category' }}</th>
                            <th class="px-4 py-3 text-start">{{ $isAr ? 'تفاصيل الحركة' : 'Activity Description' }}</th>
                            <th class="px-4 py-3 text-end">IP</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-sanad-border">
                        @forelse($activityLogs ?? [] as $log)
                            @php
                                $catBadge = match($log->category) {
                                    'orders' => ['bg-sanad-goldLight text-sanad-goldDark', $isAr ? 'الطلبات' : 'Orders'],
                                    'baskets' => ['bg-sanad-primaryLight text-sanad-primary', $isAr ? 'السلال' : 'Baskets'],
                                    'items' => ['bg-sanad-emeraldLight text-sanad-emerald', $isAr ? 'الأصناف' : 'Items'],
                                    'backups' => ['bg-purple-50 text-purple-700', $isAr ? 'نسخ احتياطي' : 'Backups'],
                                    'auth' => ['bg-blue-50 text-blue-700', $isAr ? 'دخول / تسجيل' : 'Auth'],
                                    default => ['bg-slate-100 text-slate-600', $log->category],
                                };
                            @endphp
                            <tr class="hover:bg-sanad-surface/50 transition">
                                <td class="px-4 py-3 text-start text-xs text-slate-500 whitespace-nowrap">
                                    <span class="ltr-num">{{ $log->created_at?->format('Y-m-d H:i:s') }}</span>
                                </td>
                                <td class="px-4 py-3 text-start">
                                    <div class="font-extrabold text-sanad-primary">{{ $log->actor_name }}</div>
                                    <div class="text-[11px] text-slate-400 font-bold">{{ $log->actor_role }}</div>
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-extrabold {{ $catBadge[0] }}">
                                        {{ $catBadge[1] }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-start">
                                    <div class="font-bold text-sanad-slate">{{ $log->localizedDescription() }}</div>
                                    <div class="text-[10px] text-slate-400 mt-0.5"><span class="ltr-num">{{ $log->action }}</span></div>
                                </td>
                                <td class="px-4 py-3 text-end text-xs text-slate-500">
                                    <span class="ltr-num">{{ $log->ip_address ?? '—' }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-10 text-center text-slate-400 text-xs">
                                    {{ $isAr ? 'لا توجد حركات مسجلة بعد (تأكد من تشغيل php artisan migrate لتفعيل جدول سجل الحركات).' : 'No activity logs recorded yet (run php artisan migrate to create the activity_logs table).' }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($activityLogs && $activityLogs->hasPages())
                <div class="px-5 py-4 border-t border-sanad-border bg-sanad-surface/50" dir="ltr">
                    {{ $activityLogs->links() }}
                </div>
            @endif
        </div>

    {{-- ==================== DATABASE BACKUPS TAB ==================== --}}
    @elseif($activeTab === 'backups')
        <!-- Create Backup Action Card -->
        <div class="bg-white rounded-2xl border border-sanad-border p-6 space-y-4 shadow-sm">
            <div class="flex flex-wrap items-start justify-between gap-4">
                <div>
                    <h2 class="text-base font-black text-sanad-primary">
                        🗄 {{ $isAr ? 'النسخ الاحتياطي لقاعدة بيانات النظام' : 'System Database Backup Manager' }}
                    </h2>
                    <p class="text-xs text-slate-500 mt-1 leading-relaxed max-w-2xl">
                        {{ $isAr
                            ? 'قم بإنشاء نسخة احتياطية كاملة (SQL Dump) لجميع جداول وبيانات منصة هديتي وحفظها بأمان داخل أرشيف الموقع (storage/app/backups) أو تحميلها مباشرة على جهازك.'
                            : 'Generate a full SQL backup of all Hadeyati database tables, keep an archive inside the site, or download directly to your computer.' }}
                    </p>
                </div>
                <span class="px-3 py-1 rounded-full bg-sanad-emeraldLight text-sanad-emerald text-[11px] font-extrabold">
                    🔒 {{ $isAr ? 'مشفّر ومعزول لمدير النظام فقط' : 'Admin-Only Protected Archive' }}
                </span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-12 gap-3 pt-3 border-t border-sanad-border items-end">
                <div class="md:col-span-9">
                    <label class="block text-xs font-bold text-slate-600 mb-1">
                        {{ $isAr ? 'ملاحظة على النسخة (اختياري)' : 'Backup Note (Optional)' }}
                    </label>
                    <input type="text" wire:model="backupNote"
                           placeholder="{{ $isAr ? 'مثال: نسخة قبل تحديث السلال أو إغلاق حملة شهر رمضان...' : 'e.g. Pre-update snapshot...' }}"
                           class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3.5 py-2.5 text-xs font-semibold">
                </div>
                <div class="md:col-span-3">
                    <button type="button" wire:click="createDatabaseBackup" wire:loading.attr="disabled"
                            class="w-full py-2.5 px-4 rounded-xl bg-sanad-gold text-white text-xs font-extrabold hover:bg-sanad-goldDark transition shadow-sm">
                        <span wire:loading.remove wire:target="createDatabaseBackup">💾 {{ $isAr ? 'إنشاء نسخة احتياطية' : 'Create Backup' }}</span>
                        <span wire:loading wire:target="createDatabaseBackup">{{ $isAr ? 'جاري الإنشاء...' : 'Creating...' }}</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- Saved Backups History Archive Table -->
        <div class="bg-white rounded-2xl border border-sanad-border overflow-hidden">
            <div class="px-5 py-3.5 border-b border-sanad-border flex items-center justify-between">
                <span class="font-extrabold text-sanad-primary text-sm">
                    📂 {{ $isAr ? 'سجل النسخ الاحتياطية السابقة المحفوظة داخل الموقع' : 'Saved Database Backups Archive' }}
                    <span class="text-xs text-slate-400 font-bold ltr-num">({{ count($backupsList) }})</span>
                </span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-xs sm:text-sm">
                    <thead class="bg-sanad-surface text-xs text-slate-500">
                        <tr>
                            <th class="px-4 py-3 text-start">{{ $isAr ? 'اسم الملف' : 'Backup File' }}</th>
                            <th class="px-4 py-3 text-start">{{ $isAr ? 'التاريخ والوقت' : 'Created At' }}</th>
                            <th class="px-4 py-3 text-center">{{ $isAr ? 'الحجم' : 'Size' }}</th>
                            <th class="px-4 py-3 text-center">{{ $isAr ? 'الجداول / السجلات' : 'Tables / Rows' }}</th>
                            <th class="px-4 py-3 text-start">{{ $isAr ? 'ملاحظة / بواسطة' : 'Note / By' }}</th>
                            <th class="px-4 py-3 text-end">{{ $isAr ? 'إجراءات' : 'Actions' }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-sanad-border">
                        @forelse($backupsList as $bk)
                            <tr class="hover:bg-sanad-surface/50 transition">
                                <td class="px-4 py-3 text-start">
                                    <span class="font-extrabold text-sanad-primary ltr-num">{{ $bk['filename'] }}</span>
                                </td>
                                <td class="px-4 py-3 text-start text-slate-600 text-xs">
                                    <span class="ltr-num">{{ $bk['created_at'] }}</span>
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <span class="px-2.5 py-0.5 rounded-full bg-sanad-primaryLight text-sanad-primary font-extrabold text-xs ltr-num">
                                        {{ $bk['size_human'] }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-center text-xs font-bold text-slate-600">
                                    <span class="ltr-num">{{ $bk['tables_count'] ? ($bk['tables_count'] . ' / ' . number_format($bk['rows_count'])) : '—' }}</span>
                                </td>
                                <td class="px-4 py-3 text-xs">
                                    <div class="font-bold text-slate-700">{{ $bk['note'] ?: '—' }}</div>
                                    <div class="text-[11px] text-slate-400">{{ $bk['created_by'] }}</div>
                                </td>
                                <td class="px-4 py-3 text-end">
                                    <div class="inline-flex items-center gap-1.5">
                                        <a href="{{ route('admin.backups.download', ['filename' => $bk['filename']]) }}"
                                           class="px-3 py-1.5 rounded-xl bg-sanad-emeraldLight text-sanad-emerald text-xs font-extrabold hover:bg-sanad-emerald hover:text-white transition">
                                            ⬇ {{ $isAr ? 'تحميل' : 'Download' }}
                                        </a>
                                        <button type="button"
                                                wire:click="deleteDatabaseBackup('{{ $bk['filename'] }}')"
                                                wire:confirm="{{ $isAr ? 'هل أنت متأكد من حذف هذه النسخة الاحتياطية من الأرشيف؟' : 'Delete this backup file from archive?' }}"
                                                class="px-3 py-1.5 rounded-xl bg-red-50 text-red-600 border border-red-200 text-xs font-extrabold hover:bg-red-600 hover:text-white transition">
                                            🗑 {{ $isAr ? 'حذف' : 'Delete' }}
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-10 text-center text-slate-400 text-xs">
                                    {{ $isAr ? 'لا توجد نسخ احتياطية محفوظة بعد. اضغط «إنشاء نسخة احتياطية» للبدء.' : 'No backups saved yet. Click Create Backup to generate your first backup.' }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    {{-- ==================== USERS & PERMISSIONS TAB ==================== --}}
    @elseif($activeTab === 'users')
        @php
            $roleMeta = [
                'admin' => [
                    'label' => $isAr ? 'مدير النظام' : 'System Admin',
                    'badge' => 'bg-sanad-primary text-white',
                    'desc' => $isAr ? 'صلاحية كاملة على لوحة الإدارة' : 'Full Admin Panel Access',
                ],
                'organization' => [
                    'label' => $isAr ? 'مؤسسة / مبادر' : 'Organization',
                    'badge' => 'bg-sanad-goldLight text-sanad-goldDark border border-sanad-gold/40',
                    'desc' => $isAr ? 'لوحة المؤسسات والحملات والدفعات' : 'Organizations & Campaigns Portal',
                ],
                'distributor' => [
                    'label' => $isAr ? 'موزع / متجر معتمد' : 'Partner Store / Distributor',
                    'badge' => 'bg-sanad-emeraldLight text-sanad-emerald border border-sanad-emerald/35',
                    'desc' => $isAr ? 'بوابة الموزع وتسليم الطلبات' : 'Distributor Handover Portal',
                ],
                'customer' => [
                    'label' => $isAr ? 'زبون / مانح' : 'Customer / Donor',
                    'badge' => 'bg-slate-100 text-slate-700 border border-slate-200',
                    'desc' => $isAr ? 'لوحة مشترياتي وتتبع الهدايا' : 'Customer Purchases Dashboard',
                ],
            ];
        @endphp

        <!-- Role Summary Cards -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            @foreach(['admin', 'organization', 'distributor', 'customer'] as $rKey)
                <button type="button" wire:click="$set('userFilterRole', '{{ $userFilterRole === $rKey ? 'all' : $rKey }}')"
                        class="text-start bg-white rounded-2xl border p-4 transition hover:border-sanad-primary {{ $userFilterRole === $rKey ? 'border-sanad-primary ring-2 ring-sanad-primary/15' : 'border-sanad-border' }}">
                    <div class="flex items-center justify-between gap-2">
                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-extrabold {{ $roleMeta[$rKey]['badge'] }}">
                            {{ $roleMeta[$rKey]['label'] }}
                        </span>
                        <span class="text-2xl font-black text-sanad-primary ltr-num">{{ $userRoleCounts[$rKey] ?? 0 }}</span>
                    </div>
                    <div class="text-[11px] text-slate-500 mt-2 font-medium">{{ $roleMeta[$rKey]['desc'] }}</div>
                </button>
            @endforeach
        </div>

        <!-- Search & Filter Bar -->
        <div class="bg-white rounded-2xl border border-sanad-border p-4 shadow-sm">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 items-end">
                <div class="lg:col-span-5">
                    <label class="block text-[11px] font-bold text-slate-500 mb-1">{{ $isAr ? 'بحث بالاسم، البريد، الجوال أو المؤسسة' : 'Search name, email, phone, org' }}</label>
                    <input type="text" wire:model.live.debounce.300ms="userSearch"
                           placeholder="{{ $isAr ? 'ابحث عن مستخدم...' : 'Search users...' }}"
                           class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3.5 py-2 text-xs font-semibold focus:border-sanad-primary focus:outline-none">
                </div>
                <div class="lg:col-span-3">
                    <label class="block text-[11px] font-bold text-slate-500 mb-1">{{ $isAr ? 'الدور / الصلاحية' : 'Role / Permission' }}</label>
                    <select wire:model.live="userFilterRole" class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3 py-2 text-xs font-bold">
                        <option value="all">{{ $isAr ? 'جميع الأدوار' : 'All Roles' }} ({{ $userRoleCounts['all'] ?? 0 }})</option>
                        <option value="admin">{{ $roleMeta['admin']['label'] }}</option>
                        <option value="organization">{{ $roleMeta['organization']['label'] }}</option>
                        <option value="distributor">{{ $roleMeta['distributor']['label'] }}</option>
                        <option value="customer">{{ $roleMeta['customer']['label'] }}</option>
                    </select>
                </div>
                <div class="lg:col-span-2">
                    <label class="block text-[11px] font-bold text-slate-500 mb-1">{{ $isAr ? 'حالة الحساب' : 'Account Status' }}</label>
                    <select wire:model.live="userFilterStatus" class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3 py-2 text-xs font-bold">
                        <option value="all">{{ $isAr ? 'الكل' : 'All' }}</option>
                        <option value="active">{{ $isAr ? 'نشط' : 'Active' }}</option>
                        <option value="inactive">{{ $isAr ? 'موقوف' : 'Inactive' }}</option>
                    </select>
                </div>
                <div class="lg:col-span-2">
                    <button type="button" wire:click="resetUserFilters"
                            class="w-full py-2 rounded-xl border border-sanad-border text-xs font-bold text-slate-600 hover:border-sanad-primary hover:text-sanad-primary transition">
                        ↺ {{ $isAr ? 'إعادة ضبط' : 'Reset' }}
                    </button>
                </div>
            </div>
        </div>

        <!-- Users Table -->
        <div class="bg-white rounded-2xl border border-sanad-border overflow-hidden shadow-sm">
            <div class="px-5 py-3.5 border-b border-sanad-border flex flex-wrap items-center justify-between gap-2">
                <span class="font-extrabold text-sanad-primary text-sm">
                    👥 {{ $isAr ? 'حسابات المستخدمين' : 'User Accounts & Role Permissions' }}
                    <span class="text-xs text-slate-400 font-bold ltr-num">({{ $paginatedUsers?->total() ?? 0 }})</span>
                </span>
                <a href="{{ route('admin.users.create') }}"
                   class="px-3.5 py-1.5 rounded-xl bg-sanad-gold text-white text-xs font-extrabold hover:bg-sanad-goldDark transition">
                    + {{ $isAr ? 'إضافة مستخدم جديد' : 'Add User' }}
                </a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-xs sm:text-sm">
                    <thead class="bg-sanad-surface text-xs text-slate-500">
                        <tr>
                            <th class="px-4 py-3 text-start">{{ $isAr ? 'المستخدم' : 'User' }}</th>
                            <th class="px-4 py-3 text-start">{{ $isAr ? 'البريد الإلكتروني' : 'Email' }}</th>
                            <th class="px-4 py-3 text-start">{{ $isAr ? 'الجوال' : 'Phone' }}</th>
                            <th class="px-4 py-3 text-center">{{ $isAr ? 'الدور' : 'Role' }}</th>
                            <th class="px-4 py-3 text-center">{{ $isAr ? 'الحالة' : 'Status' }}</th>
                            <th class="px-4 py-3 text-end">{{ $isAr ? 'إجراءات' : 'Actions' }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-sanad-border">
                        @forelse($paginatedUsers ?? [] as $u)
                            @php
                                $isMe = $u->id === auth()->id();
                                $rm = $roleMeta[$u->role] ?? $roleMeta['customer'];
                            @endphp
                            <tr class="hover:bg-sanad-surface/50 transition {{ !$u->is_active ? 'bg-slate-50/70 opacity-80' : '' }}">
                                <td class="px-4 py-3 text-start">
                                    <div class="flex items-center gap-1.5 flex-wrap">
                                        <span class="font-extrabold text-sanad-primary">{{ $u->name }}</span>
                                        @if($isMe)
                                            <span class="px-2 py-0.5 rounded-full bg-sanad-primaryLight text-sanad-primary text-[10px] font-black">
                                                {{ $isAr ? 'حسابك الحالي' : 'You' }}
                                            </span>
                                        @endif
                                    </div>
                                    @if($u->organization_name)
                                        <div class="text-[11px] text-sanad-goldDark font-bold mt-0.5">🏢 {{ $u->organization_name }}</div>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-start text-xs font-semibold text-slate-600 ltr-num">
                                    {{ $u->email }}
                                </td>
                                <td class="px-4 py-3 text-start text-xs font-bold text-slate-700 ltr-num">
                                    {{ $u->phone ?: '—' }}
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <span class="px-3 py-1 rounded-full text-[11px] font-extrabold {{ $rm['badge'] }}">
                                        {{ $rm['label'] }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-center">
                                    @if($isMe)
                                        <span class="px-2.5 py-1 rounded-full text-[11px] font-extrabold bg-sanad-emeraldLight text-sanad-emerald">
                                            ● {{ $isAr ? 'نشط' : 'Active' }}
                                        </span>
                                    @else
                                        <button type="button" wire:click="toggleUserActive({{ $u->id }})"
                                                class="px-2.5 py-1 rounded-full text-[11px] font-extrabold transition {{ $u->is_active ? 'bg-sanad-emeraldLight text-sanad-emerald hover:bg-sanad-emerald hover:text-white' : 'bg-red-50 text-red-700 border border-red-200 hover:bg-red-600 hover:text-white' }}">
                                            {{ $u->is_active ? ($isAr ? '● نشط' : '● Active') : ($isAr ? '○ موقوف' : '○ Inactive') }}
                                        </button>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-end">
                                    <div class="inline-flex items-center gap-1.5">
                                        <a href="{{ route('admin.users.edit', $u) }}"
                                           class="px-3 py-1.5 rounded-xl bg-sanad-primaryLight text-sanad-primary text-xs font-extrabold hover:bg-sanad-primary hover:text-white transition">
                                            ✏ {{ $isAr ? 'تعديل والصلاحيات' : 'Edit & Permissions' }}
                                        </a>
                                        @if(!$isMe)
                                            <button type="button" wire:click="deleteUser({{ $u->id }})"
                                                    wire:confirm="{{ $isAr ? 'هل أنت متأكد من حذف هذا الحساب نهائياً؟' : 'Are you sure you want to permanently delete this user?' }}"
                                                    class="px-3 py-1.5 rounded-xl bg-red-50 text-red-600 border border-red-200 text-xs font-extrabold hover:bg-red-600 hover:text-white transition">
                                                🗑 {{ $isAr ? 'حذف' : 'Delete' }}
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-10 text-center text-slate-400 text-xs">
                                    {{ $isAr ? 'لا توجد حسابات مطابقة لخيارات البحث والفلترة.' : 'No users match your search or filters.' }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($paginatedUsers && $paginatedUsers->hasPages())
                <div class="px-5 py-4 border-t border-sanad-border bg-sanad-surface/50" dir="ltr">
                    {{ $paginatedUsers->links() }}
                </div>
            @endif
        </div>

        {{-- Add / Edit User & Permissions Popup Modal --}}
        @if($showUserModal)
            <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm"
                 wire:click.self="closeUserModal"
                 role="dialog" aria-modal="true">
                <div class="bg-white rounded-3xl border border-sanad-border shadow-2xl max-w-2xl w-full max-h-[90vh] overflow-y-auto p-6 space-y-5">
                    <div class="flex items-center justify-between border-b border-sanad-border pb-3">
                        <h3 class="text-base sm:text-lg font-black text-sanad-primary">
                            {{ $editingUserId ? ($isAr ? '✏ تعديل بيانات وصلاحيات المستخدم' : 'Edit User & Permissions') : ($isAr ? '➕ إضافة مستخدم جديد وتعيين الصلاحية' : 'Create User & Assign Role') }}
                        </h3>
                        <button type="button" wire:click="closeUserModal"
                                class="w-8 h-8 rounded-full bg-sanad-surface text-slate-500 hover:bg-red-50 hover:text-red-600 font-black">
                            ✕
                        </button>
                    </div>

                    <form wire:submit.prevent="saveUser" class="space-y-4 text-xs sm:text-sm">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-extrabold text-slate-600 mb-1">{{ $isAr ? 'الاسم الكامل *' : 'Full Name *' }}</label>
                                <input type="text" wire:model="userName" required
                                       class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3.5 py-2.5 text-sm font-semibold focus:border-sanad-primary focus:outline-none">
                                @error('userName') <p class="text-red-600 text-[11px] font-bold mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="block text-xs font-extrabold text-slate-600 mb-1">{{ $isAr ? 'البريد الإلكتروني *' : 'Email Address *' }}</label>
                                <input type="email" wire:model="userEmail" required dir="ltr"
                                       class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3.5 py-2.5 text-sm font-semibold focus:border-sanad-primary focus:outline-none">
                                @error('userEmail') <p class="text-red-600 text-[11px] font-bold mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-extrabold text-slate-600 mb-1">
                                    {{ $isAr ? 'الدور والصلاحية *' : 'Role & Permission *' }}
                                </label>
                                <select wire:model="userRole" @disabled($editingUserId === auth()->id())
                                        class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3.5 py-2.5 text-sm font-bold text-sanad-primary focus:border-sanad-primary focus:outline-none">
                                    <option value="admin">{{ $isAr ? 'مدير النظام (صلاحيات كاملة)' : 'System Admin (Full Access)' }}</option>
                                    <option value="organization">{{ $isAr ? 'مؤسسة / مبادر (بوابة المؤسسات)' : 'Organization (Org Portal)' }}</option>
                                    <option value="distributor">{{ $isAr ? 'موزع / متجر معتمد (بوابة الموزع)' : 'Distributor / Store (Handover Portal)' }}</option>
                                    <option value="customer">{{ $isAr ? 'زبون / مانح (لوحة المشتريات)' : 'Customer / Donor (My Purchases)' }}</option>
                                </select>
                                @error('userRole') <p class="text-red-600 text-[11px] font-bold mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="block text-xs font-extrabold text-slate-600 mb-1">
                                    {{ $editingUserId ? ($isAr ? 'كلمة المرور (اتركها فارغة للإبقاء عليها)' : 'Password (leave blank to keep)') : ($isAr ? 'كلمة المرور *' : 'Password *') }}
                                </label>
                                <input type="password" wire:model="userPassword" @required(!$editingUserId) dir="ltr"
                                       placeholder="••••••"
                                       class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3.5 py-2.5 text-sm font-semibold focus:border-sanad-primary focus:outline-none">
                                @error('userPassword') <p class="text-red-600 text-[11px] font-bold mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-xs font-extrabold text-slate-600 mb-1">{{ $isAr ? 'اسم المؤسسة / المتجر' : 'Org / Store Name' }}</label>
                                <input type="text" wire:model="userOrgName"
                                       placeholder="{{ $isAr ? 'اختياري' : 'Optional' }}"
                                       class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3.5 py-2.5 text-sm font-semibold focus:border-sanad-primary focus:outline-none">
                            </div>
                            <div>
                                <label class="block text-xs font-extrabold text-slate-600 mb-1">{{ $isAr ? 'رقم الجوال' : 'Phone Number' }}</label>
                                <input type="text" wire:model="userPhone" dir="ltr"
                                       placeholder="059xxxxxxx"
                                       class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3.5 py-2.5 text-sm font-semibold focus:border-sanad-primary focus:outline-none">
                            </div>
                            <div>
                                <label class="block text-xs font-extrabold text-slate-600 mb-1">{{ $isAr ? 'المحافظة' : 'Governorate' }}</label>
                                <select wire:model="userGovernorateId"
                                        class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3.5 py-2.5 text-sm font-semibold focus:border-sanad-primary focus:outline-none">
                                    <option value="">{{ $isAr ? '— غير محدد —' : '— None —' }}</option>
                                    @foreach($governorates as $gov)
                                        <option value="{{ $gov->id }}">{{ $gov->localized('name') }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="rounded-2xl bg-sanad-surface border border-sanad-border px-4 py-3 flex items-center justify-between">
                            <div>
                                <div class="font-extrabold text-sanad-primary text-xs">{{ $isAr ? 'حالة تفعيل الحساب' : 'Account Active Status' }}</div>
                                <div class="text-[11px] text-slate-500">{{ $isAr ? 'المستخدم الموقوف لا يستطيع تسجيل الدخول للنظام.' : 'Inactive users cannot sign in.' }}</div>
                            </div>
                            <label class="inline-flex items-center gap-2 cursor-pointer font-extrabold text-xs text-sanad-primary">
                                <input type="checkbox" wire:model="userIsActive" @disabled($editingUserId === auth()->id())
                                       class="w-4 h-4 rounded border-slate-300 text-sanad-emerald focus:ring-sanad-emerald">
                                <span>{{ $isAr ? 'حساب نشط' : 'Active' }}</span>
                            </label>
                        </div>

                        <div class="flex items-center justify-end gap-2 pt-3 border-t border-sanad-border">
                            <button type="button" wire:click="closeUserModal"
                                    class="px-5 py-2.5 rounded-xl bg-sanad-surface border border-sanad-border text-xs font-extrabold text-slate-600 hover:border-sanad-primary transition">
                                {{ $isAr ? 'إلغاء' : 'Cancel' }}
                            </button>
                            <button type="submit"
                                    class="px-6 py-2.5 rounded-xl bg-sanad-gold text-white text-xs font-extrabold hover:bg-sanad-goldDark transition shadow-sm">
                                {{ $editingUserId ? ($isAr ? 'حفظ التعديلات' : 'Save Changes') : ($isAr ? 'إنشاء الحساب' : 'Create Account') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        @endif
    @endif

    {{-- Global Order Details Popup Modal (Accessible from Overview & Orders Tabs) --}}
    @if($viewingOrder)
        @php
            $voInvoiceUrl = \Illuminate\Support\Facades\URL::signedRoute('orders.invoice', ['orderNumber' => $viewingOrder->order_number]);
        @endphp
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm"
             wire:click.self="closeOrderDetails"
             role="dialog" aria-modal="true">
            <div class="bg-white rounded-3xl border border-sanad-border shadow-2xl max-w-4xl w-full max-h-[90vh] overflow-y-auto p-6 space-y-5 relative">
                <!-- Modal Header -->
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-sanad-border pb-4">
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <h3 class="text-lg font-black text-sanad-primary ltr-num">{{ $viewingOrder->order_number }}</h3>
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-extrabold {{ $viewingOrder->payment_status === 'paid' ? 'bg-sanad-emeraldLight text-sanad-emerald' : 'bg-slate-100 text-slate-600' }}">
                                {{ $viewingOrder->payment_status }}
                            </span>
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-extrabold bg-sanad-goldLight text-sanad-goldDark">
                                {{ $viewingOrder->delivery_status }}
                            </span>
                        </div>
                        <div class="text-xs text-slate-500 mt-1 ltr-num">
                            {{ $isAr ? 'تاريخ الإنشاء:' : 'Created:' }} {{ $viewingOrder->created_at?->format('Y-m-d H:i') }}
                            @if($viewingOrder->paid_at)
                                • {{ $isAr ? 'الدفع:' : 'Paid:' }} {{ $viewingOrder->paid_at->format('Y-m-d H:i') }}
                            @endif
                            @if($viewingOrder->delivered_at)
                                • {{ $isAr ? 'التسليم:' : 'Delivered:' }} {{ $viewingOrder->delivered_at->format('Y-m-d H:i') }}
                            @endif
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <a href="{{ $voInvoiceUrl }}" target="_blank"
                           class="px-3.5 py-2 rounded-xl bg-sanad-primary text-white text-xs font-extrabold hover:bg-sanad-primaryDark transition">
                            🖨 {{ $isAr ? 'عرض / طباعة الفاتورة' : 'Print Invoice' }}
                        </a>
                        <button type="button" wire:click="closeOrderDetails"
                                class="w-9 h-9 rounded-xl bg-sanad-surface border border-sanad-border text-sanad-slate font-black text-sm hover:bg-red-50 hover:text-red-600 transition">
                            ✕
                        </button>
                    </div>
                </div>

                <!-- Donor & Recipient Info Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs">
                    <div class="rounded-2xl bg-sanad-surface border border-sanad-border p-4 space-y-2">
                        <div class="font-black text-sanad-primary text-sm border-b border-sanad-border pb-2">
                            💳 {{ $isAr ? 'بيانات المانح والدفع' : 'Donor & Payment Info' }}
                        </div>
                        <div class="flex justify-between gap-2"><span class="text-slate-500">{{ $isAr ? 'اسم المانح' : 'Donor' }}</span><span class="font-bold">{{ $viewingOrder->donor_name ?? '—' }}</span></div>
                        <div class="flex justify-between gap-2"><span class="text-slate-500">{{ $isAr ? 'البريد الإلكتروني' : 'Email' }}</span><span class="font-bold ltr-num">{{ $viewingOrder->donor_email ?? '—' }}</span></div>
                        <div class="flex justify-between gap-2"><span class="text-slate-500">{{ $isAr ? 'نوع الطلب' : 'Order Type' }}</span><span class="font-bold">{{ $viewingOrder->order_type }}</span></div>
                        <div class="flex justify-between gap-2"><span class="text-slate-500">{{ $isAr ? 'بوابة الدفع' : 'Gateway' }}</span><span class="font-bold">{{ $viewingOrder->payment_gateway ?? '—' }}</span></div>
                        <div class="flex justify-between gap-2"><span class="text-slate-500">{{ $isAr ? 'المرجع المالي' : 'Payment Ref' }}</span><span class="font-bold ltr-num">{{ $viewingOrder->payment_reference ?? '—' }}</span></div>
                        <div class="flex justify-between gap-2"><span class="text-slate-500">{{ $isAr ? 'إخفاء اسم المرسل' : 'Hide Sender' }}</span><span class="font-bold">{{ $viewingOrder->hide_sender ? ($isAr ? 'نعم (إهداء خفي)' : 'Yes') : ($isAr ? 'لا' : 'No') }}</span></div>
                        @if($viewingOrder->batch)
                            <div class="flex justify-between gap-2"><span class="text-slate-500">{{ $isAr ? 'دفعة المؤسسة' : 'Org Batch' }}</span><span class="font-bold ltr-num">{{ $viewingOrder->batch->batch_code }}</span></div>
                        @endif
                    </div>

                    <div class="rounded-2xl bg-sanad-surface border border-sanad-border p-4 space-y-2">
                        <div class="font-black text-sanad-primary text-sm border-b border-sanad-border pb-2">
                            📍 {{ $isAr ? 'بيانات المستلم والتوصيل' : 'Recipient & Delivery Info' }}
                        </div>
                        <div class="flex justify-between gap-2">
                            <span class="text-slate-500">{{ $isAr ? 'نمط الإهداء' : 'Mode' }}</span>
                            <span class="font-extrabold text-sanad-goldDark">{{ $viewingOrder->isBlindPool() ? ($isAr ? 'لا أعرف عائلة معينة (Blind Pool)' : 'Blind Pool') : ($isAr ? 'مستفيد محدد' : 'Specific Recipient') }}</span>
                        </div>
                        @if($viewingOrder->isBlindPool() && $viewingOrder->beneficiary)
                            <div class="flex justify-between gap-2"><span class="text-slate-500">{{ $isAr ? 'رمز الأسرة الموثقة' : 'Pool Code' }}</span><span class="font-black text-sanad-primary ltr-num">{{ $viewingOrder->beneficiary->code }}</span></div>
                            <div class="flex justify-between gap-2"><span class="text-slate-500">{{ $isAr ? 'اسم المستفيد (للمدير)' : 'Name (Admin)' }}</span><span class="font-bold">{{ $viewingOrder->beneficiary->full_name_encrypted }}</span></div>
                            <div class="flex justify-between gap-2"><span class="text-slate-500">{{ $isAr ? 'جوال المستفيد (للمدير)' : 'Phone (Admin)' }}</span><span class="font-bold ltr-num">{{ $viewingOrder->beneficiary->phone_encrypted }}</span></div>
                        @else
                            <div class="flex justify-between gap-2"><span class="text-slate-500">{{ $isAr ? 'اسم المستفيد' : 'Recipient' }}</span><span class="font-bold">{{ $viewingOrder->recipient_name_encrypted ?? '—' }}</span></div>
                            <div class="flex justify-between gap-2"><span class="text-slate-500">{{ $isAr ? 'رقم الجوال' : 'Phone' }}</span><span class="font-bold ltr-num">{{ $viewingOrder->recipient_phone_encrypted ?? '—' }}</span></div>
                        @endif
                        <div class="flex justify-between gap-2"><span class="text-slate-500">{{ $isAr ? 'المحافظة' : 'Governorate' }}</span><span class="font-bold">{{ $viewingOrder->governorate?->localized('name') ?? '—' }}</span></div>
                        @if($viewingOrder->city)
                            <div class="flex justify-between gap-2"><span class="text-slate-500">{{ $isAr ? 'المدينة / الحي' : 'City' }}</span><span class="font-bold">{{ $viewingOrder->city->localized('name') }}</span></div>
                        @endif
                        @if($viewingOrder->pickupPoint)
                            <div class="flex justify-between gap-2"><span class="text-slate-500">{{ $isAr ? 'نقطة الاستلام' : 'Pickup Point' }}</span><span class="font-bold text-sanad-emerald">{{ $viewingOrder->pickupPoint->localized('name') }}</span></div>
                        @elseif($viewingOrder->recipient_address_encrypted)
                            <div class="flex justify-between gap-2"><span class="text-slate-500">{{ $isAr ? 'العنوان التفصيلي' : 'Address' }}</span><span class="font-semibold text-end">{{ $viewingOrder->recipient_address_encrypted }}</span></div>
                        @endif
                        <div class="flex justify-between gap-2"><span class="text-slate-500">{{ $isAr ? 'الموزع / المتجر المسند' : 'Assigned Store' }}</span><span class="font-bold text-sanad-primary">{{ $viewingOrder->distributor?->name ?? ($isAr ? 'غير مسند بعد' : 'Unassigned') }}</span></div>
                    </div>
                </div>

                <!-- Purchased Items & Custom Basket Contents -->
                <div class="rounded-2xl border border-sanad-border overflow-hidden">
                    <div class="px-4 py-2.5 bg-sanad-primaryLight/70 font-black text-xs text-sanad-primary">
                        🎁 {{ $isAr ? 'تفاصيل السلال والأصناف المشتراة' : 'Purchased Items & Custom Components' }}
                    </div>
                    <table class="w-full text-xs">
                        <thead class="bg-sanad-surface text-slate-500">
                            <tr>
                                <th class="px-4 py-2.5 text-start">{{ $isAr ? 'الصنف / السلة' : 'Item' }}</th>
                                <th class="px-4 py-2.5 text-center">{{ $isAr ? 'الكمية' : 'Qty' }}</th>
                                <th class="px-4 py-2.5 text-end">{{ $isAr ? 'سعر الوحدة (₪)' : 'Unit (₪)' }}</th>
                                <th class="px-4 py-2.5 text-end">{{ $isAr ? 'الإجمالي (₪)' : 'Subtotal (₪)' }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-sanad-border">
                            @foreach($viewingOrder->items as $ordItem)
                                <tr>
                                    <td class="px-4 py-2.5">
                                        <div class="font-extrabold text-sanad-primary">{{ $ordItem->localizedSnapshotName() }}</div>
                                        @if(!empty($ordItem->custom_components_json) && is_array($ordItem->custom_components_json))
                                            <div class="mt-1.5 flex flex-wrap gap-1.5">
                                                @foreach($ordItem->custom_components_json as $cc)
                                                    <span class="px-2 py-0.5 rounded-md bg-sanad-surface border border-sanad-border text-[10px] font-bold text-slate-600">
                                                        {{ $isAr ? ($cc['label_ar'] ?? '') : ($cc['label_en'] ?? '') }} × {{ $cc['qty'] ?? 1 }}
                                                    </span>
                                                @endforeach
                                            </div>
                                        @endif
                                    </td>
                                    <td class="px-4 py-2.5 text-center font-bold"><span class="ltr-num">{{ $ordItem->quantity }}</span></td>
                                    <td class="px-4 py-2.5 text-end"><span class="ltr-num">₪{{ number_format(round((float) $ordItem->unit_price_usd_snapshot * $nisRate, 2), 2) }}</span></td>
                                    <td class="px-4 py-2.5 text-end font-black"><span class="ltr-num">₪{{ number_format(round((float) $ordItem->line_total_usd_snapshot * $nisRate, 2), 2) }}</span></td>
                                </tr>
                            @endforeach
                            @if($viewingOrder->packaging)
                                <tr>
                                    <td class="px-4 py-2.5 font-semibold text-slate-700">
                                        {{ $isAr ? 'التغليف: ' : 'Packaging: ' }}{{ $isAr ? $viewingOrder->packaging->packaging_name_ar_snapshot : $viewingOrder->packaging->packaging_name_en_snapshot }}
                                    </td>
                                    <td class="px-4 py-2.5 text-center"><span class="ltr-num">1</span></td>
                                    <td class="px-4 py-2.5 text-end"><span class="ltr-num">₪{{ number_format(round((float) $viewingOrder->packaging->price_usd_snapshot * $nisRate, 2), 2) }}</span></td>
                                    <td class="px-4 py-2.5 text-end font-bold"><span class="ltr-num">₪{{ number_format(round((float) $viewingOrder->packaging->price_usd_snapshot * $nisRate, 2), 2) }}</span></td>
                                </tr>
                            @endif
                            <tr>
                                <td colspan="3" class="px-4 py-2.5 font-semibold text-slate-600">{{ $isAr ? 'رسوم التوصيل' : 'Delivery Fee' }}</td>
                                <td class="px-4 py-2.5 text-end font-bold"><span class="ltr-num">₪{{ number_format(round((float) $viewingOrder->delivery_fee_usd * $nisRate, 2), 2) }}</span></td>
                            </tr>
                        </tbody>
                        <tfoot class="bg-sanad-goldLight/80 border-t border-sanad-gold/40">
                            <tr>
                                <td colspan="3" class="px-4 py-3 font-black text-sanad-primary text-sm">{{ $isAr ? 'الإجمالي النهائي للطلب' : 'Grand Total' }}</td>
                                <td class="px-4 py-3 text-end font-black text-sanad-primary text-base">
                                    <span class="ltr-num">₪{{ number_format(round((float) $viewingOrder->total_usd * $nisRate, 2), 2) }}</span>
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <!-- Gift Message & Blind OTP Verification Status -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs">
                    @if($viewingOrder->gift_message)
                        <div class="rounded-2xl bg-sanad-goldLight/60 border border-sanad-gold/40 p-4">
                            <div class="font-extrabold text-sanad-goldDark mb-1">💌 {{ $isAr ? 'رسالة بطاقة الإهداء' : 'Gift Card Message' }}</div>
                            <p class="text-slate-700 leading-relaxed">{{ $viewingOrder->gift_message }}</p>
                        </div>
                    @endif

                    @if($viewingOrder->verification)
                        <div class="rounded-2xl bg-sanad-emeraldLight/55 border border-sanad-emerald/35 p-4 space-y-1.5">
                            <div class="font-extrabold text-sanad-emerald">🔐 {{ $isAr ? 'حالة التوثيق (توثيق رمز استلام عبر الـ SMS)' : 'Verification Status (SMS Code)' }}</div>
                            <div><span class="text-slate-500">{{ $isAr ? 'طريقة التحقق:' : 'Method:' }}</span> <span class="font-bold">{{ $viewingOrder->verification->verification_method }}</span></div>
                            <div><span class="text-slate-500">{{ $isAr ? 'عدد المحاولات:' : 'Attempts:' }}</span> <span class="font-bold ltr-num">{{ $viewingOrder->verification->attempts_count }}</span></div>
                            @if($viewingOrder->verification->verified_at)
                                <div><span class="text-slate-500">{{ $isAr ? 'وقت التوثيق:' : 'Verified At:' }}</span> <span class="font-bold ltr-num">{{ $viewingOrder->verification->verified_at->format('Y-m-d H:i') }}</span></div>
                            @endif
                            @if($viewingOrder->verification->exception_reason)
                                <div class="text-sanad-goldDark font-bold">{{ $isAr ? 'سبب التسليم الاستثنائي:' : 'Exception Reason:' }} {{ $viewingOrder->verification->exception_reason }}</div>
                            @endif
                        </div>
                    @endif
                </div>

                <div class="flex items-center justify-end pt-2 border-t border-sanad-border">
                    <button type="button" wire:click="closeOrderDetails"
                            class="px-5 py-2.5 rounded-xl bg-sanad-surface border border-sanad-border text-xs font-extrabold text-sanad-slate hover:border-sanad-primary transition">
                        {{ $isAr ? 'إغلاق' : 'Close' }}
                    </button>
                </div>
            </div>
        </div>
    @endif

    {{-- Beneficiary Benefit History Modal (Campaigns & Baskets) --}}
    @if($historyBeneficiary)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm"
             wire:click.self="closeBeneficiaryHistory"
             role="dialog" aria-modal="true">
            <div class="bg-white rounded-3xl border border-sanad-border shadow-2xl max-w-2xl w-full max-h-[85vh] overflow-y-auto p-6 space-y-5">
                <div class="flex items-start justify-between gap-3 border-b border-sanad-border pb-3">
                    <div>
                        <h3 class="text-base sm:text-lg font-black text-sanad-primary">
                            📋 {{ $isAr ? 'سجل الحملات والسلال للمستفيد:' : 'Campaigns & Baskets History:' }} {{ $historyBeneficiary->full_name_encrypted }}
                        </h3>
                        <div class="text-xs text-slate-500 font-bold flex flex-wrap items-center gap-3 mt-1">
                            <span class="ltr-num">{{ $historyBeneficiary->code }}</span>
                            @if($historyBeneficiary->phone_encrypted)
                                <span class="ltr-num">📞 {{ $historyBeneficiary->phone_encrypted }}</span>
                            @endif
                            <span class="px-2 py-0.5 rounded-full bg-sanad-emeraldLight text-sanad-emerald font-black ltr-num">
                                {{ $isAr ? 'إجمالي الاستفادات:' : 'Total Benefits:' }} {{ (int) ($historyBeneficiary->benefits_count ?? 0) }}
                            </span>
                        </div>
                    </div>
                    <button type="button" wire:click="closeBeneficiaryHistory"
                            class="w-8 h-8 rounded-full bg-sanad-surface text-slate-500 hover:bg-red-50 hover:text-red-600 font-black">
                        ✕
                    </button>
                </div>

                <div class="space-y-2.5">
                    @forelse($historyOrders as $ho)
                        @php
                            $hoDelivered = in_array($ho->delivery_status, ['delivered_otp', 'delivered_exception'], true);
                        @endphp
                        <div class="rounded-2xl border p-3.5 flex flex-wrap items-center justify-between gap-3 {{ $hoDelivered ? 'bg-emerald-50/70 border-sanad-emerald/30' : 'bg-orange-50/60 border-sanad-gold/40' }}">
                            <div class="space-y-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    @if($ho->batch)
                                        <a href="{{ route('admin.campaigns.show', $ho->batch) }}"
                                           class="px-2.5 py-0.5 rounded-full bg-sanad-primary text-white text-[11px] font-extrabold hover:bg-sanad-primaryDark transition">
                                            🏢 {{ $ho->batch->title }}
                                        </a>
                                        <span class="text-[11px] font-bold text-slate-500">
                                            ({{ $ho->batch->organization?->organization_name ?: ($ho->batch->organization?->name ?? '—') }})
                                        </span>
                                    @else
                                        <span class="px-2.5 py-0.5 rounded-full bg-sanad-goldLight text-sanad-goldDark text-[11px] font-extrabold">
                                            🎁 {{ $isAr ? 'إهداء فردي / سلة' : 'Individual Gift / Basket' }}
                                        </span>
                                    @endif
                                    <a href="{{ route('admin.orders.show', $ho) }}" class="text-xs font-black text-sanad-primary hover:underline ltr-num">#{{ $ho->order_number }}</a>
                                </div>
                                <div class="text-xs font-bold text-slate-700">
                                    @foreach($ho->items as $hi)
                                        <span class="inline-block me-2">• {{ $hi->localizedSnapshotName() }} (×{{ $hi->quantity }})</span>
                                    @endforeach
                                </div>
                            </div>
                            <div class="text-end text-xs">
                                <span class="px-2.5 py-1 rounded-full font-extrabold {{ $hoDelivered ? 'bg-sanad-emerald text-white' : 'bg-sanad-gold text-white' }}">
                                    {{ $hoDelivered ? ($isAr ? '✓ تم التسليم' : '✓ Delivered') : ($isAr ? '⏳ قيد التسليم' : '⏳ Pending') }}
                                </span>
                                <div class="text-[11px] text-slate-500 mt-1 ltr-num">
                                    {{ ($ho->delivered_at ?? $ho->created_at)?->format('Y-m-d') }}
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-8 text-xs text-slate-400 font-bold">
                            {{ $isAr ? 'لا توجد حملات أو سلال مسجلة لهذا المستفيد بعد.' : 'No campaigns or baskets recorded for this beneficiary yet.' }}
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    @endif
</div>
