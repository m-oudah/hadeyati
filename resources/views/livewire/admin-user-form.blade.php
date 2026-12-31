@php
    $isAr = app()->getLocale() === 'ar';
    $rolesList = [
        'admin' => [
            'title' => $isAr ? 'مدير النظام' : 'System Admin',
            'desc' => $isAr ? 'إدارة أقسام المنصة مع تخصيص الصلاحيات التفصيلية' : 'Manage platform sections with custom permissions',
            'icon' => '🛡',
        ],
        'organization' => [
            'title' => $isAr ? 'مؤسسة / مبادر' : 'Organization / Initiative',
            'desc' => $isAr ? 'بوابة المؤسسات، الحملات، SMS، وأسر المؤسسة المستقلة' : 'Org portal, campaigns, SMS & private families',
            'icon' => '🏢',
        ],
        'distributor' => [
            'title' => $isAr ? 'موزع / متجر معتمد' : 'Partner Store / Distributor',
            'desc' => $isAr ? 'بوابة الموزع لتسليم الطلبات والتحقق عبر توثيق رمز استلام عبر الـ SMS (SMS Code)' : 'Store portal for SMS Code handover tasks',
            'icon' => '🏪',
        ],
        'customer' => [
            'title' => $isAr ? 'زبون / مانح' : 'Customer / Donor',
            'desc' => $isAr ? 'لوحة مشترياتي وتتبع الطلبات وسجل المستفيدين' : 'Personal gift tracking and recipients history',
            'icon' => '👤',
        ],
    ];
@endphp

<div class="w-full space-y-6">
    <!-- Top Breadcrumb -->
    <nav aria-label="Breadcrumb" class="bg-white rounded-2xl border border-sanad-border px-5 py-3.5 flex flex-wrap items-center justify-between gap-3 shadow-sm">
        <ol class="flex items-center gap-2 text-xs sm:text-sm font-bold">
            <li>
                <a href="{{ route('admin.dashboard') }}" class="text-slate-500 hover:text-sanad-primary transition">
                    {{ $isAr ? 'الرئيسية' : 'Home' }}
                </a>
            </li>
            <li class="text-slate-300">/</li>
            <li>
                <a href="{{ route('admin.section', ['section' => 'users']) }}" class="text-slate-500 hover:text-sanad-primary transition">
                    {{ $isAr ? 'حسابات المستخدمين' : 'Users & Permissions' }}
                </a>
            </li>
            <li class="text-slate-300">/</li>
            <li class="text-sanad-primary font-black">
                {{ $isEditing ? ($isAr ? 'تعديل حساب وصلاحيات المستخدم' : 'Edit User & Permissions') : ($isAr ? 'إضافة مستخدم جديد' : 'Add New User') }}
            </li>
        </ol>

        <a href="{{ route('admin.section', ['section' => 'users']) }}"
           class="px-4 py-2 rounded-xl border border-sanad-border bg-sanad-surface text-xs font-extrabold text-sanad-slate hover:border-sanad-primary transition">
            {{ $isAr ? '← العودة لقائمة المستخدمين' : '← Back to Users' }}
        </a>
    </nav>

    <form wire:submit.prevent="save" class="space-y-6">
        <!-- Card 1: Account Basic Details -->
        <div class="bg-white rounded-2xl border border-sanad-border p-6 shadow-sm space-y-5">
            <div class="border-b border-sanad-border pb-3">
                <h1 class="text-base sm:text-lg font-black text-sanad-primary">
                    👤 {{ $isAr ? 'أولاً: البيانات الأساسية للحساب' : '1. Account Details' }}
                </h1>
                <p class="text-xs text-slate-500 mt-0.5">
                    {{ $isAr ? 'أدخل بيانات تسجيل الدخول ومعلومات التواصل الخاصة بالمستخدم.' : 'Enter sign-in credentials and contact information.' }}
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-extrabold text-slate-600 mb-1.5">{{ $isAr ? 'الاسم الكامل *' : 'Full Name *' }}</label>
                    <input type="text" wire:model="name" required placeholder="{{ $isAr ? 'مثال: أحمد محمد العودة' : 'Full name' }}"
                           class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-4 py-2.5 text-sm font-semibold focus:border-sanad-primary focus:outline-none">
                    @error('name') <p class="text-red-600 text-xs font-bold mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-xs font-extrabold text-slate-600 mb-1.5">{{ $isAr ? 'البريد الإلكتروني *' : 'Email Address *' }}</label>
                    <input type="email" wire:model="email" required dir="ltr" placeholder="user@hadeyati.com"
                           class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-4 py-2.5 text-sm font-semibold focus:border-sanad-primary focus:outline-none">
                    @error('email') <p class="text-red-600 text-xs font-bold mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-xs font-extrabold text-slate-600 mb-1.5">
                        {{ $isEditing ? ($isAr ? 'كلمة المرور الجديدة (اتركها فارغة للإبقاء عليها)' : 'New Password (optional)') : ($isAr ? 'كلمة المرور *' : 'Password *') }}
                    </label>
                    <input type="password" wire:model="password" @required(!$isEditing) dir="ltr" placeholder="••••••"
                           class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-4 py-2.5 text-sm font-semibold focus:border-sanad-primary focus:outline-none">
                    @error('password') <p class="text-red-600 text-xs font-bold mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-xs font-extrabold text-slate-600 mb-1.5">
                        {{ $isEditing ? ($isAr ? 'تأكيد كلمة المرور الجديدة' : 'Confirm New Password') : ($isAr ? 'تأكيد كلمة المرور *' : 'Confirm Password *') }}
                    </label>
                    <input type="password" wire:model="passwordConfirmation" @required(!$isEditing) dir="ltr" placeholder="••••••"
                           class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-4 py-2.5 text-sm font-semibold focus:border-sanad-primary focus:outline-none">
                </div>

                <div>
                    <label class="block text-xs font-extrabold text-slate-600 mb-1.5">{{ $isAr ? 'رقم الجوال (059 / 056 — 10 أرقام)' : 'Mobile (059 / 056 — 10 digits)' }}</label>
                    <input type="tel" wire:model="phone" dir="ltr" inputmode="numeric" maxlength="10"
                           pattern="(059|056)[0-9]{7}" placeholder="0599123456"
                           title="{{ $isAr ? 'يجب أن يبدأ الرقم بـ 059 أو 056 ويتكون من 10 أرقام' : 'Must start with 059 or 056 and be 10 digits' }}"
                           oninput="this.value = this.value.replace(/\D/g, '').slice(0, 10)"
                           class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-4 py-2.5 text-sm font-semibold focus:border-sanad-primary focus:outline-none">
                    @error('phone') <p class="text-red-600 text-xs font-bold mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-xs font-extrabold text-slate-600 mb-1.5">{{ $isAr ? 'اسم المؤسسة / المتجر (اختياري)' : 'Organization / Store Name (Optional)' }}</label>
                    <input type="text" wire:model="organizationName" placeholder="{{ $isAr ? 'مثال: جمعية الخير / سوبرماركت الأمل' : 'Org or store name' }}"
                           class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-4 py-2.5 text-sm font-semibold focus:border-sanad-primary focus:outline-none">
                </div>

                <div>
                    <label class="block text-xs font-extrabold text-slate-600 mb-1.5">{{ $isAr ? 'المحافظة' : 'Governorate' }}</label>
                    <select wire:model="governorateId"
                            class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-4 py-2.5 text-sm font-semibold focus:border-sanad-primary focus:outline-none">
                        <option value="">{{ $isAr ? '— غير محدد —' : '— None —' }}</option>
                        @foreach($governorates as $gov)
                            <option value="{{ $gov->id }}">{{ $gov->localized('name') }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="flex items-end">
                    <label class="w-full flex items-center justify-between gap-3 rounded-xl border px-4 py-2.5 cursor-pointer transition {{ $isActive ? 'bg-sanad-emeraldLight/60 border-sanad-emerald/40' : 'bg-red-50/70 border-red-200' }}">
                        <div>
                            <div class="text-xs font-extrabold {{ $isActive ? 'text-sanad-emeraldDark' : 'text-red-700' }}">
                                {{ $isActive ? ($isAr ? 'حساب نشط ومفعّل' : 'Account Active') : ($isAr ? 'حساب موقوف' : 'Account Inactive') }}
                            </div>
                            <div class="text-[11px] text-slate-500">
                                {{ $isAr ? 'المستخدم الموقوف لا يمكنه تسجيل الدخول' : 'Inactive users cannot log in' }}
                            </div>
                        </div>
                        <input type="checkbox" wire:model.live="isActive" @disabled($isSelf)
                               class="w-4 h-4 rounded border-slate-300 text-sanad-emerald focus:ring-sanad-emerald">
                    </label>
                </div>
            </div>
        </div>

        <!-- Card 2: Role Selection & Granular Checkboxes Permissions -->
        <div class="bg-white rounded-2xl border border-sanad-border p-6 shadow-sm space-y-5">
            <div class="border-b border-sanad-border pb-3">
                <h2 class="text-base sm:text-lg font-black text-sanad-primary">
                    🔐 {{ $isAr ? 'ثانياً: نوع الحساب وتخصيص الصلاحيات التفصيلية' : '2. Role & Granular Permissions' }}
                </h2>
                <p class="text-xs text-slate-500 mt-0.5">
                    {{ $isAr ? 'اختر نوع الحساب (مدير نظام، مؤسسة، موزع، أو زبون) ثم حدد الصلاحيات الدقيقة المسموح بها لهذا المستخدم.' : 'Select the account role and toggle exact permissions via checkboxes.' }}
                </p>
            </div>

            <!-- Role Selector Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                @foreach($rolesList as $rKey => $rInfo)
                    @php $isRoleSelected = $role === $rKey; @endphp
                    <label class="relative rounded-2xl border p-4 cursor-pointer transition {{ $isRoleSelected ? 'border-sanad-primary bg-sanad-primaryLight/60 ring-2 ring-sanad-primary/20 shadow-sm' : 'border-sanad-border bg-sanad-surface/50 hover:border-sanad-primary/50' }} {{ ($isSelf && !$isRoleSelected) ? 'opacity-50 pointer-events-none' : '' }}">
                        <input type="radio" wire:model.live="role" value="{{ $rKey }}" class="sr-only" @disabled($isSelf)>
                        <div class="flex items-center justify-between gap-2 mb-1.5">
                            <span class="text-xl">{{ $rInfo['icon'] }}</span>
                            <span class="w-4 h-4 rounded-full border-2 flex items-center justify-center {{ $isRoleSelected ? 'border-sanad-primary bg-sanad-primary' : 'border-slate-300 bg-white' }}">
                                @if($isRoleSelected)<span class="w-1.5 h-1.5 rounded-full bg-white"></span>@endif
                            </span>
                        </div>
                        <div class="text-xs sm:text-sm font-black text-sanad-primary">{{ $rInfo['title'] }}</div>
                        <div class="text-[11px] text-slate-500 mt-0.5 leading-relaxed">{{ $rInfo['desc'] }}</div>
                    </label>
                @endforeach
            </div>

            @if($role === 'organization')
                <div class="rounded-2xl bg-sanad-goldLight/60 border border-sanad-gold/40 px-4 py-3 text-xs font-bold text-sanad-goldDark">
                    ℹ {{ $isAr ? 'ملاحظة: صلاحية «إدارة وإضافة بيانات الأسر الخاصة بالمؤسسة» تتيح للمؤسسة إدارة سجل أسرها ومرشحيها الخاص بشكل مستقل ومعزول تماماً عن سجل الأسر المرشحة لدى إدارة المنصة.' : 'Note: Organization family data is completely isolated from the platform admin nominated families registry.' }}
                </div>
            @endif

            <!-- Granular Permissions Checkboxes Grid -->
            <div class="space-y-3 pt-2">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div class="text-xs sm:text-sm font-black text-sanad-primary">
                        ✓ {{ $isAr ? 'الصلاحيات التفصيلية المتاحة لهذا الدور' : 'Available Granular Permissions' }}
                        <span class="px-2 py-0.5 rounded-full bg-sanad-primaryLight text-sanad-primary text-[11px] font-black ltr-num ms-1">
                            {{ count($selectedPermissions) }} / {{ count($rolePermissions) }}
                        </span>
                    </div>
                    <div class="flex items-center gap-2">
                        <button type="button" wire:click="selectAllPermissions"
                                class="px-3 py-1 rounded-lg bg-sanad-primaryLight text-sanad-primary text-xs font-extrabold hover:bg-sanad-primary hover:text-white transition">
                            {{ $isAr ? 'تحديد الكل' : 'Select All' }}
                        </button>
                        <button type="button" wire:click="clearAllPermissions"
                                class="px-3 py-1 rounded-lg bg-slate-100 text-slate-600 text-xs font-extrabold hover:bg-slate-200 transition">
                            {{ $isAr ? 'إلغاء التحديد' : 'Clear All' }}
                        </button>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3">
                    @foreach($rolePermissions as $permKey => $permMeta)
                        @php $isChecked = in_array($permKey, $selectedPermissions, true); @endphp
                        <label class="flex items-start gap-3 p-3.5 rounded-2xl border cursor-pointer transition {{ $isChecked ? 'bg-sanad-primaryLight/45 border-sanad-primary/50 shadow-sm' : 'bg-white border-sanad-border hover:border-sanad-primary/40' }}">
                            <input type="checkbox" wire:model.live="selectedPermissions" value="{{ $permKey }}"
                                   class="mt-0.5 w-4 h-4 rounded border-slate-300 text-sanad-primary focus:ring-sanad-primary shrink-0">
                            <div class="min-w-0">
                                <div class="text-xs font-black text-sanad-primary">
                                    {{ $isAr ? $permMeta['ar'] : $permMeta['en'] }}
                                </div>
                                <div class="text-[11px] text-slate-500 mt-0.5 leading-relaxed">
                                    {{ $isAr ? $permMeta['desc_ar'] : $permMeta['desc_en'] }}
                                </div>
                            </div>
                        </label>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Submit Footer -->
        <div class="flex items-center justify-end gap-3">
            <a href="{{ route('admin.section', ['section' => 'users']) }}"
               class="px-5 py-2.5 rounded-xl bg-white border border-sanad-border text-xs sm:text-sm font-extrabold text-slate-600 hover:border-sanad-primary transition">
                {{ $isAr ? 'إلغاء' : 'Cancel' }}
            </a>
            <button type="submit" wire:loading.attr="disabled"
                    class="px-7 py-2.5 rounded-xl bg-sanad-gold text-white text-xs sm:text-sm font-extrabold hover:bg-sanad-goldDark transition shadow-sm">
                ✓ {{ $isEditing ? ($isAr ? 'حفظ التعديلات والصلاحيات' : 'Save Changes & Permissions') : ($isAr ? 'إنشاء الحساب وحفظ الصلاحيات' : 'Create User & Save Permissions') }}
            </button>
        </div>
    </form>
</div>
