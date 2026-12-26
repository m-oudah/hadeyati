@php
    $isAr = app()->getLocale() === 'ar';
    $roleLabels = [
        'admin' => $isAr ? 'مدير النظام' : 'System Admin',
        'organization' => $isAr ? 'مؤسسة / مبادر' : 'Organization / Initiative',
        'distributor' => $isAr ? 'موزع / متجر معتمد' : 'Partner Store / Distributor',
        'customer' => $isAr ? 'زبون / مانح' : 'Customer / Donor',
    ];
    $homeRoute = match($user?->role) {
        'admin' => route('admin.dashboard'),
        'organization' => route('organization.dashboard'),
        'distributor' => route('distributor.portal'),
        'customer' => route('customer.dashboard'),
        default => route('home'),
    };
@endphp

<div class="max-w-4xl mx-auto space-y-6">
    <!-- Breadcrumb -->
    <nav aria-label="Breadcrumb" class="bg-white rounded-2xl border border-sanad-border px-5 py-3.5 flex flex-wrap items-center justify-between gap-3 shadow-sm">
        <ol class="flex items-center gap-2 text-xs sm:text-sm font-bold">
            <li>
                <a href="{{ $homeRoute }}" class="text-slate-500 hover:text-sanad-primary transition">
                    {{ $isAr ? 'لوحة التحكم' : 'Dashboard' }}
                </a>
            </li>
            <li class="text-slate-300">/</li>
            <li class="text-sanad-primary font-black">{{ $isAr ? 'الملف الشخصي' : 'My Profile' }}</li>
        </ol>
        <span class="px-3 py-1 rounded-full bg-sanad-primaryLight text-sanad-primary text-xs font-extrabold">
            {{ $roleLabels[$user?->role] ?? $user?->role }}
        </span>
    </nav>

    <!-- Profile Details Card -->
    <div class="bg-white rounded-2xl border border-sanad-border p-6 shadow-sm space-y-5">
        <div class="flex items-center gap-4 border-b border-sanad-border pb-4">
            <div class="w-12 h-12 rounded-2xl bg-sanad-primary text-white flex items-center justify-center text-lg font-black shrink-0">
                {{ mb_substr($user?->name ?? 'U', 0, 1) }}
            </div>
            <div class="min-w-0">
                <h2 class="text-base sm:text-lg font-black text-sanad-primary truncate">{{ $user?->name }}</h2>
                <div class="text-xs text-slate-500 ltr-num truncate">{{ $user?->email }}</div>
            </div>
        </div>

        @if($notice)
            <div class="rounded-xl bg-sanad-emeraldLight border border-sanad-emerald/35 text-sanad-emeraldDark px-4 py-3 text-xs sm:text-sm font-bold">
                ✓ {{ $notice }}
            </div>
        @endif

        <form wire:submit.prevent="saveProfile" class="space-y-4">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-extrabold text-slate-600 mb-1">{{ $isAr ? 'الاسم الكامل *' : 'Full Name *' }}</label>
                    <input type="text" wire:model="name" required
                           class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3.5 py-2.5 text-sm font-semibold focus:border-sanad-primary focus:outline-none">
                    @error('name') <p class="text-red-600 text-[11px] font-bold mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-xs font-extrabold text-slate-600 mb-1">{{ $isAr ? 'البريد الإلكتروني *' : 'Email Address *' }}</label>
                    <input type="email" wire:model="email" required dir="ltr"
                           class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3.5 py-2.5 text-sm font-semibold focus:border-sanad-primary focus:outline-none">
                    @error('email') <p class="text-red-600 text-[11px] font-bold mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-extrabold text-slate-600 mb-1">{{ $isAr ? 'رقم الجوال' : 'Phone Number' }}</label>
                    <input type="text" wire:model="phone" dir="ltr" placeholder="059xxxxxxx"
                           class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3.5 py-2.5 text-sm font-semibold focus:border-sanad-primary focus:outline-none">
                    @error('phone') <p class="text-red-600 text-[11px] font-bold mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-xs font-extrabold text-slate-600 mb-1">{{ $isAr ? 'اسم المؤسسة / المتجر' : 'Organization / Store' }}</label>
                    <input type="text" wire:model="organizationName" placeholder="{{ $isAr ? 'اختياري' : 'Optional' }}"
                           class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3.5 py-2.5 text-sm font-semibold focus:border-sanad-primary focus:outline-none">
                    @error('organizationName') <p class="text-red-600 text-[11px] font-bold mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-xs font-extrabold text-slate-600 mb-1">{{ $isAr ? 'المحافظة' : 'Governorate' }}</label>
                    <select wire:model="governorateId"
                            class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3.5 py-2.5 text-sm font-semibold focus:border-sanad-primary focus:outline-none">
                        <option value="">{{ $isAr ? '— غير محدد —' : '— None —' }}</option>
                        @foreach($governorates as $gov)
                            <option value="{{ $gov->id }}">{{ $gov->localized('name') }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="flex justify-end pt-2">
                <button type="submit"
                        class="px-6 py-2.5 rounded-xl bg-sanad-primary text-white text-xs sm:text-sm font-extrabold hover:bg-sanad-primaryDark transition shadow-sm">
                    {{ $isAr ? 'حفظ التغييرات' : 'Save Profile' }}
                </button>
            </div>
        </form>
    </div>

    <!-- Change Password Card -->
    <div class="bg-white rounded-2xl border border-sanad-border p-6 shadow-sm space-y-4">
        <div class="border-b border-sanad-border pb-3">
            <h3 class="text-sm sm:text-base font-black text-sanad-primary">🔒 {{ $isAr ? 'تغيير كلمة المرور' : 'Change Password' }}</h3>
            <p class="text-xs text-slate-500 mt-0.5">{{ $isAr ? 'استخدم كلمة مرور قوية لا تقل عن 6 أحرف لحماية حسابك.' : 'Use a strong password of at least 6 characters.' }}</p>
        </div>

        @if($passwordNotice)
            <div class="rounded-xl bg-sanad-emeraldLight border border-sanad-emerald/35 text-sanad-emeraldDark px-4 py-3 text-xs sm:text-sm font-bold">
                ✓ {{ $passwordNotice }}
            </div>
        @endif

        <form wire:submit.prevent="updatePassword" class="space-y-4">
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-extrabold text-slate-600 mb-1">{{ $isAr ? 'كلمة المرور الحالية *' : 'Current Password *' }}</label>
                    <input type="password" wire:model="currentPassword" required dir="ltr"
                           class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3.5 py-2.5 text-sm font-semibold focus:border-sanad-primary focus:outline-none">
                    @error('currentPassword') <p class="text-red-600 text-[11px] font-bold mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-xs font-extrabold text-slate-600 mb-1">{{ $isAr ? 'كلمة المرور الجديدة *' : 'New Password *' }}</label>
                    <input type="password" wire:model="newPassword" required dir="ltr"
                           class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3.5 py-2.5 text-sm font-semibold focus:border-sanad-primary focus:outline-none">
                    @error('newPassword') <p class="text-red-600 text-[11px] font-bold mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-xs font-extrabold text-slate-600 mb-1">{{ $isAr ? 'تأكيد كلمة المرور *' : 'Confirm Password *' }}</label>
                    <input type="password" wire:model="newPasswordConfirmation" required dir="ltr"
                           class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3.5 py-2.5 text-sm font-semibold focus:border-sanad-primary focus:outline-none">
                </div>
            </div>

            <div class="flex justify-end pt-2">
                <button type="submit"
                        class="px-6 py-2.5 rounded-xl bg-sanad-gold text-white text-xs sm:text-sm font-extrabold hover:bg-sanad-goldDark transition shadow-sm">
                    {{ $isAr ? 'تحديث كلمة المرور' : 'Update Password' }}
                </button>
            </div>
        </form>
    </div>
</div>
