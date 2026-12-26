@php
    $isAr = app()->getLocale() === 'ar';
    $sectionTitles = [
        'overview' => $isAr ? 'الرئيسية' : 'Home',
        'baskets' => $isAr ? 'إدارة السلال' : 'Manage Baskets',
        'catalog' => $isAr ? 'إدارة الأصناف' : 'Manage Items',
        'pricing' => $isAr ? 'تسعيرة المحافظات' : 'Delivery Pricing',
        'beneficiaries' => $isAr ? 'سجل الأسر (Blind Pool)' : 'Beneficiary Pool',
        'orders' => $isAr ? 'الطلبات' : 'Orders',
        'blind-orders' => $isAr ? 'طلبات لا أعرف عائلة' : 'Blind Pool Orders',
        'users' => $isAr ? 'حسابات وصلاحيات المستخدمين' : 'Users & Permissions',
        'sms-settings' => $isAr ? 'قوالب SMS والإعدادات' : 'SMS & Settings',
        'contacts' => $isAr ? 'رسائل التواصل' : 'Contact Messages',
        'activity-logs' => $isAr ? 'سجل الحركات' : 'Activity Logs',
        'backups' => $isAr ? 'النسخ الاحتياطي لقاعدة البيانات' : 'Database Backups',
    ];
    $currentTitle = $sectionTitles[$activeTab] ?? $sectionTitles['overview'];
@endphp
<div class="space-y-6">
    <!-- Top Breadcrumb Navigation -->
    <nav aria-label="Breadcrumb" class="bg-white rounded-2xl border border-sanad-border px-5 py-3.5 flex flex-wrap items-center justify-between gap-3 shadow-sm">
        <ol class="flex items-center gap-2 text-xs sm:text-sm font-bold">
            <li>
                <a href="{{ route('admin.dashboard') }}" class="text-slate-500 hover:text-sanad-primary transition">
                    {{ $isAr ? 'لوحة مدير النظام' : 'Admin Dashboard' }}
                </a>
            </li>
            @if($activeTab !== 'overview')
                <li class="text-slate-300">/</li>
                <li class="text-sanad-primary font-black">{{ $currentTitle }}</li>
            @else
                <li class="text-slate-300">/</li>
                <li class="text-sanad-primary font-black">{{ $sectionTitles['overview'] }}</li>
            @endif
        </ol>

        @if($activeTab === 'baskets')
            <button type="button" wire:click="openCreateBasketModal"
                    class="px-4 py-2 rounded-xl bg-sanad-gold text-white text-xs font-extrabold hover:bg-sanad-goldDark transition shadow-sm">
                + {{ $isAr ? 'أضف سلة جديدة' : 'Add New Basket' }}
            </button>
        @elseif($activeTab === 'catalog')
            <button type="button" wire:click="openCreateItemModal"
                    class="px-4 py-2 rounded-xl bg-sanad-gold text-white text-xs font-extrabold hover:bg-sanad-goldDark transition shadow-sm">
                + {{ $isAr ? 'أضف صنف جديد' : 'Add New Item' }}
            </button>
        @elseif($activeTab === 'beneficiaries')
            <a href="{{ route('admin.beneficiaries.create') }}"
               class="px-4 py-2 rounded-xl bg-sanad-gold text-white text-xs font-extrabold hover:bg-sanad-goldDark transition shadow-sm">
                + {{ $isAr ? 'إضافة أسرة جديدة' : 'Add New Family' }}
            </a>
        @elseif($activeTab === 'users')
            <button type="button" wire:click="openCreateUserModal"
                    class="px-4 py-2 rounded-xl bg-sanad-gold text-white text-xs font-extrabold hover:bg-sanad-goldDark transition shadow-sm">
                + {{ $isAr ? 'إضافة مستخدم جديد' : 'Add New User' }}
            </button>
        @else
            <a href="{{ route('admin.section', ['section' => 'baskets']) }}"
               class="px-3.5 py-1.5 rounded-xl bg-sanad-gold text-white text-xs font-extrabold hover:bg-sanad-goldDark transition">
                🎁 {{ $isAr ? 'إدارة السلال' : 'Manage Baskets' }}
            </a>
        @endif
    </nav>

    @if($notice)
        <div class="rounded-2xl bg-sanad-emeraldLight border border-sanad-emerald/35 text-sanad-emeraldDark px-4 py-3 text-sm font-bold">
            ✓ {{ $notice }}
        </div>
    @endif

    {{-- ==================== OVERVIEW TAB ==================== --}}
    @if($activeTab === 'overview')
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white rounded-2xl border border-sanad-border p-5">
                <div class="text-xs font-bold text-slate-500">{{ $isAr ? 'الطلبات المدفوعة' : 'Paid Orders' }}</div>
                <div class="text-3xl font-black text-sanad-primary mt-1 ltr-num">{{ $kpis['paid_orders'] }}</div>
            </div>
            <div class="bg-white rounded-2xl border border-sanad-border p-5">
                <div class="text-xs font-bold text-slate-500">{{ $isAr ? 'إجمالي الإهداءات (شيكل NIS)' : 'Total Gifting (NIS ₪)' }}</div>
                <div class="text-3xl font-black text-sanad-emerald mt-1 ltr-num">₪{{ number_format($kpis['revenue_nis'], 2) }}</div>
            </div>
            <div class="bg-white rounded-2xl border border-sanad-border p-5">
                <div class="text-xs font-bold text-slate-500">{{ $isAr ? 'تسليم Blind OTP / استثنائي' : 'Blind OTP / Exceptions' }}</div>
                <div class="text-2xl font-black mt-1 ltr-num">
                    <span class="text-sanad-emerald">{{ $kpis['delivered_otp'] }}</span>
                    <span class="text-slate-300">/</span>
                    <span class="text-sanad-gold">{{ $kpis['delivered_exception'] }}</span>
                </div>
            </div>
            <div class="bg-white rounded-2xl border border-sanad-border p-5">
                <div class="text-xs font-bold text-slate-500">{{ $isAr ? 'الأسر الموثقة (Blind Pool)' : 'Verified Blind Pool' }}</div>
                <div class="text-3xl font-black text-sanad-primary mt-1 ltr-num">{{ $kpis['beneficiaries'] }}</div>
            </div>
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

        <!-- Latest 10 Orders Card -->
        <div class="bg-white rounded-2xl border border-sanad-border overflow-hidden shadow-sm">
            <div class="px-5 py-3.5 border-b border-sanad-border flex flex-wrap items-center justify-between gap-2">
                <span class="font-extrabold text-sanad-primary text-sm">
                    📋 {{ $isAr ? 'آخر 10 طلبات' : 'Latest 10 Orders' }}
                </span>
                <a href="{{ route('admin.section', ['section' => 'orders']) }}"
                   class="text-xs font-extrabold text-sanad-gold hover:text-sanad-goldDark transition">
                    {{ $isAr ? 'عرض كافة الطلبات ←' : 'View All Orders →' }}
                </a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-xs sm:text-sm">
                    <thead class="bg-sanad-surface text-xs text-slate-500">
                        <tr>
                            <th class="px-4 py-3 text-start">{{ $isAr ? 'رقم الطلب' : 'Order #' }}</th>
                            <th class="px-4 py-3 text-start">{{ $isAr ? 'المانح' : 'Donor' }}</th>
                            <th class="px-4 py-3 text-start">{{ $isAr ? 'المحافظة' : 'Governorate' }}</th>
                            <th class="px-4 py-3 text-center">{{ $isAr ? 'الإجمالي (NIS ₪)' : 'Total (NIS ₪)' }}</th>
                            <th class="px-4 py-3 text-center">{{ $isAr ? 'الدفع / التسليم' : 'Status' }}</th>
                            <th class="px-4 py-3 text-center">{{ $isAr ? 'التاريخ' : 'Date' }}</th>
                            <th class="px-4 py-3 text-end">{{ $isAr ? 'التفاصيل' : 'Details' }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-sanad-border">
                        @forelse($recentOrders->take(10) as $order)
                            <tr class="hover:bg-sanad-surface/50 transition">
                                <td class="px-4 py-3 text-start">
                                    <a href="{{ route('admin.orders.show', $order) }}"
                                       class="font-extrabold text-sanad-primary hover:text-sanad-gold hover:underline">
                                        <span class="ltr-num">{{ $order->order_number }}</span>
                                    </a>
                                </td>
                                <td class="px-4 py-3 text-start font-semibold text-slate-700">{{ $order->donor_name ?? '—' }}</td>
                                <td class="px-4 py-3 text-start">{{ $order->governorate?->localized('name') ?? '—' }}</td>
                                <td class="px-4 py-3 text-center font-black text-sanad-primary">
                                    <span class="ltr-num">₪{{ number_format(round((float) $order->total_usd * $nisRate, 2), 2) }}</span>
                                </td>
                                <td class="px-4 py-3 text-center text-xs font-bold">
                                    <span class="px-2 py-0.5 rounded-full {{ $order->payment_status === 'paid' ? 'bg-sanad-emeraldLight text-sanad-emerald' : 'bg-slate-100 text-slate-600' }}">{{ $order->payment_status }}</span>
                                    <span class="text-slate-300 mx-0.5">/</span>
                                    <span class="px-2 py-0.5 rounded-full bg-sanad-primaryLight text-sanad-primary">{{ $order->delivery_status }}</span>
                                </td>
                                <td class="px-4 py-3 text-center text-xs text-slate-500">
                                    <span class="ltr-num">{{ $order->created_at?->format('Y-m-d H:i') }}</span>
                                </td>
                                <td class="px-4 py-3 text-end">
                                    <a href="{{ route('admin.orders.show', $order) }}"
                                       class="inline-block px-3 py-1 rounded-lg bg-sanad-primaryLight text-sanad-primary text-xs font-extrabold hover:bg-sanad-primary hover:text-white transition">
                                        👁 {{ $isAr ? 'التفاصيل' : 'Details' }}
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-8 text-center text-slate-400 text-xs">
                                    {{ $isAr ? 'لا توجد طلبات مسجلة بعد.' : 'No orders recorded yet.' }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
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
                           placeholder="🔍 {{ $isAr ? 'ابحث باسم الصنف أو الحجم (مثال: طحين، فول، 1 كجم)...' : 'Search by item name or size...' }}"
                           class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3.5 py-2.5 text-xs font-semibold">
                </div>
                <div class="sm:col-span-3">
                    <select wire:model.live="itemFilterCategoryId" class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3 py-2.5 text-xs font-bold">
                        <option value="">{{ $isAr ? 'كل التصنيفات' : 'All Categories' }}</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->localized('name') }}</option>
                        @endforeach
                    </select>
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
                    <span class="text-xs text-slate-400 font-bold ltr-num">({{ $singleItemsList->count() }})</span>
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
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}">{{ $cat->localized('name') }}</option>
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

    {{-- ==================== DELIVERY PRICING TAB ==================== --}}
    @elseif($activeTab === 'pricing')
        <div class="bg-white rounded-2xl border border-sanad-border overflow-hidden">
            <div class="px-5 py-4 border-b border-sanad-border font-extrabold text-sanad-primary text-sm">
                {{ $isAr ? 'تسعيرة التوصيل الهرمية للمحافظات الخمس (شيكل NIS ₪)' : 'Hierarchical Governorate Delivery Fees (NIS ₪)' }}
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
                    <label class="block text-[11px] font-bold text-slate-500 mb-1">{{ $isAr ? 'بحث برمز الأسرة أو الملاحظة' : 'Search Code or Notes' }}</label>
                    <input type="text" wire:model.live.debounce.250ms="benSearch"
                           placeholder="🔍 {{ $isAr ? 'مثال: BEN-GAZ-...' : 'e.g. BEN-GAZ-...' }}"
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
                    👨‍👩‍👧‍👦 {{ $isAr ? 'سجل الأسر الموثقة (مرتّب حسب عدالة مرات الاستفادة)' : 'Verified Families Registry' }}
                    <span class="text-xs text-slate-400 font-bold ltr-num">({{ $paginatedBeneficiaries?->total() ?? 0 }})</span>
                </span>
                <a href="{{ route('admin.beneficiaries.create') }}"
                   class="px-4 py-1.5 rounded-xl bg-sanad-gold text-white text-xs font-extrabold hover:bg-sanad-goldDark transition shadow-sm">
                    + {{ $isAr ? 'إضافة أسرة جديدة' : 'Add New Family' }}
                </a>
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
                            <th class="px-4 py-3 text-end">{{ $isAr ? 'الحالة' : 'Status' }}</th>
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
                                    <div class="text-[11px] text-slate-400 font-bold"><span class="ltr-num">{{ $ben->code }}</span></div>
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
                                    </div>
                                    <div class="text-[11px] text-slate-500 mt-0.5 line-clamp-1">{{ $ben->address_encrypted ?: '—' }}</div>
                                </td>
                                <td class="px-4 py-3 text-center font-bold">
                                    <span class="ltr-num">{{ $ben->family_size }}</span>
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-black ltr-num {{ $bCount === 0 ? 'bg-sanad-emeraldLight text-sanad-emerald' : 'bg-sanad-goldLight text-sanad-goldDark' }}">
                                        {{ $bCount }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-end">
                                    <button wire:click="toggleBeneficiaryActive({{ $ben->id }})" class="px-3 py-1 rounded-lg text-xs font-bold {{ $ben->is_active ? 'bg-sanad-emeraldLight text-sanad-emerald' : 'bg-slate-100 text-slate-500' }}">
                                        {{ $ben->is_active ? ($isAr ? 'نشطة' : 'Active') : ($isAr ? 'موقوفة' : 'Paused') }}
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-10 text-center text-slate-400 text-xs">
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
                        <option value="out_for_delivery">{{ $isAr ? '📦 تم التسليم للموزع' : '📦 Handed to Distributor' }}</option>
                        <option value="delivered_otp">{{ $isAr ? '✓ تم التسليم' : '✓ Delivered' }}</option>
                        <option value="pending">{{ $isAr ? 'قيد التجهيز (طلب جديد)' : 'Pending' }}</option>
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
                                $ordStatus = match($order->delivery_status) {
                                    'delivered_otp', 'delivered_exception' => ['bg-sanad-emeraldLight text-sanad-emerald', $isAr ? '✓ تم التسليم' : '✓ Delivered'],
                                    'out_for_delivery', 'assigned' => ['bg-sanad-goldLight text-sanad-goldDark', $isAr ? '📦 تم التسليم للموزع' : '📦 With Distributor'],
                                    'cancelled' => ['bg-red-50 text-red-600', $isAr ? 'ملغى' : 'Cancelled'],
                                    default => ['bg-sanad-primaryLight text-sanad-primary', $isAr ? 'طلب جديد / قيد التجهيز' : 'Pending'],
                                };
                            @endphp
                            <tr class="hover:bg-sanad-surface/50 transition {{ $isSelected ? 'bg-sanad-goldLight/40' : '' }}">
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
                                    <span class="px-2.5 py-1 rounded-full text-xs font-extrabold {{ $ordStatus[0] }}">
                                        {{ $ordStatus[1] }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="px-4 py-10 text-center text-slate-400 text-xs">{{ $isAr ? 'لا توجد طلبات مطابقة لخيارات البحث والفلترة.' : 'No orders match your filters.' }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($paginatedOrders && $paginatedOrders->hasPages())
                <div class="px-5 py-4 border-t border-sanad-border bg-sanad-surface/50" dir="ltr">
                    {{ $paginatedOrders->links() }}
                </div>
            @endif
        </div>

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
                        <option value="out_for_delivery">{{ $isAr ? '📦 تم التسليم للموزع' : '📦 Handed to Distributor' }}</option>
                        <option value="delivered_otp">{{ $isAr ? '✓ تم التسليم' : '✓ Delivered' }}</option>
                        <option value="pending">{{ $isAr ? 'قيد التجهيز (طلب جديد)' : 'Pending' }}</option>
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
                                    @elseif(!$isDelivered)
                                        <div class="flex items-center gap-1.5">
                                            <select wire:model="orderBeneficiary.{{ $order->id }}" class="rounded-lg border border-sanad-gold/60 bg-white px-2 py-1 text-xs max-w-[180px]">
                                                <option value="">{{ $isAr ? '— تعيين عائلة —' : '— Assign Family —' }}</option>
                                                @foreach($allActiveBeneficiaries as $ben)
                                                    <option value="{{ $ben->id }}">
                                                        {{ $ben->full_name_encrypted }} ({{ $ben->governorate?->localized('name') }})
                                                    </option>
                                                @endforeach
                                            </select>
                                            <button type="button" wire:click="assignBeneficiaryToBlindOrder({{ $order->id }})"
                                                    class="px-2.5 py-1 rounded-lg bg-sanad-gold text-white text-xs font-extrabold hover:bg-sanad-goldDark transition shrink-0">
                                                {{ $isAr ? 'تعيين' : 'Assign' }}
                                            </button>
                                        </div>
                                    @else
                                        <span class="text-xs text-slate-400">—</span>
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
                                    <span class="px-2.5 py-1 rounded-full text-xs font-extrabold {{ $ordStatus[0] }}">
                                        {{ $ordStatus[1] }}
                                    </span>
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
        <div class="bg-white rounded-2xl border border-sanad-border overflow-hidden">
            <table class="w-full text-xs sm:text-sm">
                <thead class="bg-sanad-surface text-xs text-slate-500">
                    <tr>
                        <th class="px-4 py-3 text-start">{{ $isAr ? 'التذكرة' : 'Ticket' }}</th>
                        <th class="px-4 py-3 text-start">{{ $isAr ? 'المرسل' : 'Sender' }}</th>
                        <th class="px-4 py-3 text-start">{{ $isAr ? 'الموضوع والرسالة' : 'Subject & Message' }}</th>
                        <th class="px-4 py-3 text-end">{{ $isAr ? 'الحالة' : 'Status' }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-sanad-border">
                    @forelse($contactMessages as $msg)
                        <tr>
                            <td class="px-4 py-3 font-extrabold text-sanad-primary ltr-num">{{ $msg->ticket_number }}</td>
                            <td class="px-4 py-3">
                                <div class="font-bold">{{ $msg->name }}</div>
                                <div class="text-xs text-slate-500 ltr-num">{{ $msg->email }}</div>
                            </td>
                            <td class="px-4 py-3">
                                <div class="font-bold">{{ $msg->subject }}</div>
                                <div class="text-xs text-slate-600">{{ $msg->message }}</div>
                            </td>
                            <td class="px-4 py-3 text-end">
                                @if($msg->status !== 'resolved')
                                    <button wire:click="markTicketResolved({{ $msg->id }})" class="px-3 py-1 rounded-lg bg-sanad-emerald text-white text-xs font-bold">{{ $isAr ? 'تم الحل' : 'Resolve' }}</button>
                                @else
                                    <span class="px-2.5 py-1 rounded-full bg-sanad-emeraldLight text-sanad-emerald text-xs font-bold">✓ {{ $isAr ? 'مغلقة' : 'Resolved' }}</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-4 py-8 text-center text-slate-400">{{ $isAr ? 'لا توجد رسائل تواصل بعد.' : 'No contact tickets yet.' }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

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
                    'desc' => $isAr ? 'بوابة الموزع وتسليم Blind OTP' : 'Distributor Handover Portal',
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
                    👥 {{ $isAr ? 'حسابات وصلاحيات المستخدمين' : 'User Accounts & Role Permissions' }}
                    <span class="text-xs text-slate-400 font-bold ltr-num">({{ $paginatedUsers?->total() ?? 0 }})</span>
                </span>
                <button type="button" wire:click="openCreateUserModal"
                        class="px-3.5 py-1.5 rounded-xl bg-sanad-gold text-white text-xs font-extrabold hover:bg-sanad-goldDark transition">
                    + {{ $isAr ? 'إضافة مستخدم جديد' : 'Add User' }}
                </button>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-xs sm:text-sm">
                    <thead class="bg-sanad-surface text-xs text-slate-500">
                        <tr>
                            <th class="px-4 py-3 text-start">{{ $isAr ? 'المستخدم والبريد' : 'User & Email' }}</th>
                            <th class="px-4 py-3 text-start">{{ $isAr ? 'الجوال والمحافظة' : 'Phone & Governorate' }}</th>
                            <th class="px-4 py-3 text-start">{{ $isAr ? 'الدور والصلاحية' : 'Role & Permission' }}</th>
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
                                    <div class="text-[11px] text-slate-500 ltr-num">{{ $u->email }}</div>
                                    @if($u->organization_name)
                                        <div class="text-[11px] text-sanad-goldDark font-bold mt-0.5">🏢 {{ $u->organization_name }}</div>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-start text-xs">
                                    <div class="font-bold text-slate-700 ltr-num">{{ $u->phone ?: '—' }}</div>
                                    <div class="text-[11px] text-slate-500">{{ $u->governorate?->localized('name') ?? '—' }}</div>
                                </td>
                                <td class="px-4 py-3 text-start">
                                    @if($isMe)
                                        <span class="px-2.5 py-1 rounded-full text-[11px] font-extrabold {{ $rm['badge'] }}">
                                            {{ $rm['label'] }}
                                        </span>
                                    @else
                                        <select wire:change="updateUserRole({{ $u->id }}, $event.target.value)"
                                                class="rounded-xl border border-sanad-border bg-white px-2.5 py-1.5 text-xs font-extrabold text-sanad-primary focus:border-sanad-primary focus:outline-none">
                                            <option value="admin" @selected($u->role === 'admin')>{{ $roleMeta['admin']['label'] }}</option>
                                            <option value="organization" @selected($u->role === 'organization')>{{ $roleMeta['organization']['label'] }}</option>
                                            <option value="distributor" @selected($u->role === 'distributor')>{{ $roleMeta['distributor']['label'] }}</option>
                                            <option value="customer" @selected($u->role === 'customer')>{{ $roleMeta['customer']['label'] }}</option>
                                        </select>
                                    @endif
                                    <div class="text-[10px] text-slate-400 mt-1">{{ $rm['desc'] }}</div>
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
                                        <button type="button" wire:click="openEditUserModal({{ $u->id }})"
                                                class="px-3 py-1.5 rounded-xl bg-sanad-primaryLight text-sanad-primary text-xs font-extrabold hover:bg-sanad-primary hover:text-white transition">
                                            ✏ {{ $isAr ? 'تعديل' : 'Edit' }}
                                        </button>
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
                                <td colspan="5" class="px-4 py-10 text-center text-slate-400 text-xs">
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
                            <div class="font-extrabold text-sanad-emerald">🔐 {{ $isAr ? 'حالة التوثيق (Blind OTP)' : 'Verification Status (Blind OTP)' }}</div>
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
</div>
