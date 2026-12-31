@php $isAr = app()->getLocale() === 'ar'; @endphp
<div class="space-y-6">
    <!-- Top Breadcrumb -->
    <nav aria-label="Breadcrumb" class="bg-white rounded-2xl border border-sanad-border px-5 py-3.5 flex flex-wrap items-center justify-between gap-3 shadow-sm">
        <ol class="flex items-center gap-2 text-xs sm:text-sm font-bold">
            <li>
                <a href="{{ route('admin.dashboard') }}" class="text-slate-500 hover:text-sanad-primary transition">
                    {{ $isAr ? 'لوحة مدير النظام' : 'Admin Dashboard' }}
                </a>
            </li>
            <li class="text-slate-300">/</li>
            <li>
                <a href="{{ route('admin.section', ['section' => 'beneficiaries']) }}" class="text-slate-500 hover:text-sanad-primary transition">
                    {{ $isAr ? 'الأسر المرشحة' : 'Nominated Families' }}
                </a>
            </li>
            <li class="text-slate-300">/</li>
            <li class="text-sanad-primary font-black">{{ $isAr ? 'إضافة أسرة جديدة' : 'Add New Family' }}</li>
        </ol>

        <a href="{{ route('admin.section', ['section' => 'beneficiaries']) }}"
           class="px-4 py-2 rounded-xl border border-sanad-border bg-sanad-surface text-xs font-extrabold text-sanad-slate hover:border-sanad-primary transition">
            {{ $isAr ? '← العودة للأسر المرشحة' : '← Back to Nominated Families' }}
        </a>
    </nav>

    <!-- Add Family Form Card -->
    <div class="bg-white rounded-3xl border border-sanad-border p-6 sm:p-8 shadow-sm max-w-3xl">
        <div class="border-b border-sanad-border pb-4 mb-6">
            <h1 class="text-xl font-black text-sanad-primary">
                👨‍👩‍👧‍👦 {{ $isAr ? 'إضافة أسرة جديدة إلى الأسر المرشحة' : 'Add New Nominated Family' }}
            </h1>
            <p class="text-xs text-slate-500 mt-1">
                {{ $isAr ? 'تُحفظ البيانات الحساسة (الاسم، رقم التواصل، والعنوان التفصيلي) مشفّرة بالكامل، ويبدأ عدّاد عدد مرات الاستفادة من 0 لضمان عدالة التوزيع.' : 'All sensitive fields are stored encrypted and benefits counter starts at 0 for fair distribution.' }}
            </p>
        </div>

        <form wire:submit="save" class="space-y-5">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1.5">{{ $isAr ? 'اسم رب الأسرة / العائلة *' : 'Family / Head Name *' }}</label>
                    <input type="text" wire:model="fullName"
                           placeholder="{{ $isAr ? 'مثال: محمد الكحلوت' : 'Family full name' }}"
                           class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-4 py-2.5 text-sm font-semibold focus:outline-none focus:border-sanad-primary">
                    @error('fullName') <span class="text-xs text-red-600 font-bold mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1.5">{{ $isAr ? 'رقم هوية رب الأسرة (9 أرقام) *' : 'Head National ID (9 digits) *' }}</label>
                    <input type="tel" wire:model="nationalId" dir="ltr" inputmode="numeric" maxlength="9"
                           placeholder="401234567"
                           oninput="this.value = this.value.replace(/\D/g, '').slice(0, 9)"
                           class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-4 py-2.5 text-sm font-bold focus:outline-none focus:border-sanad-primary">
                    @error('nationalId') <span class="text-xs text-red-600 font-bold mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1.5">{{ $isAr ? 'رقم التواصل (059 أو 056 — 10 أرقام) *' : 'Contact Mobile (059/056 — 10 digits) *' }}</label>
                    <input type="tel" wire:model="phone" dir="ltr" inputmode="numeric" maxlength="10"
                           pattern="(059|056)[0-9]{7}"
                           placeholder="0599123456"
                           title="{{ $isAr ? 'يجب أن يبدأ الرقم بـ 059 أو 056 ويتكون من 10 أرقام' : 'Must start with 059 or 056 and be 10 digits' }}"
                           oninput="this.value = this.value.replace(/\D/g, '').slice(0, 10)"
                           class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-4 py-2.5 text-sm font-bold focus:outline-none focus:border-sanad-primary">
                    @error('phone') <span class="text-xs text-red-600 font-bold mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1.5">{{ $isAr ? 'عدد أفراد الأسرة' : 'Family Size' }}</label>
                    <input type="number" min="1" max="25" wire:model="familySize" dir="ltr"
                           class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-4 py-2.5 text-sm font-bold focus:outline-none focus:border-sanad-primary">
                    @error('familySize') <span class="text-xs text-red-600 font-bold mt-1 block">{{ $message }}</span> @enderror
                </div>

                {{-- Structured 5-part Address: 1. المحافظة -> 2. المدينة -> 3. الحي -> 4. أقرب معلم -> 5. وصف العنوان التفصيلي --}}
                <div class="sm:col-span-2 pt-2 border-t border-sanad-border">
                    <div class="text-xs font-black text-sanad-primary mb-3">📍 {{ $isAr ? 'بيانات العنوان (مقسّمة)' : 'Structured Address Details' }}</div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1.5">{{ $isAr ? '1. المحافظة *' : '1. Governorate *' }}</label>
                            <select wire:model.live="governorateId" class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3.5 py-2.5 text-sm font-bold focus:outline-none focus:border-sanad-primary">
                                @foreach($governorates as $gov)
                                    <option value="{{ $gov->id }}">{{ $gov->localized('name') }}</option>
                                @endforeach
                            </select>
                            @error('governorateId') <span class="text-xs text-red-600 font-bold mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1.5">{{ $isAr ? '2. المدينة' : '2. City' }}</label>
                            <select wire:model="cityId" class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3.5 py-2.5 text-sm font-semibold focus:outline-none focus:border-sanad-primary">
                                <option value="">{{ $isAr ? '— اختر المدينة —' : '— Select City —' }}</option>
                                @foreach($cities as $city)
                                    <option value="{{ $city->id }}">{{ $city->localized('name') }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1.5">{{ $isAr ? '3. الحي *' : '3. Neighborhood *' }}</label>
                            <input type="text" wire:model="neighborhood"
                                   placeholder="{{ $isAr ? 'مثال: حي الرمال / تل الهوى / المعسكر...' : 'e.g. Al-Rimal / Tel Al-Hawa...' }}"
                                   class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-4 py-2.5 text-sm font-semibold focus:outline-none focus:border-sanad-primary">
                            @error('neighborhood') <span class="text-xs text-red-600 font-bold mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1.5">{{ $isAr ? '4. أقرب معلم *' : '4. Nearest Landmark *' }}</label>
                            <input type="text" wire:model="nearestLandmark"
                                   placeholder="{{ $isAr ? 'مثال: قرب مسجد / مدرسة / دوار معروف...' : 'e.g. Near mosque, school, roundabout...' }}"
                                   class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-4 py-2.5 text-sm font-semibold focus:outline-none focus:border-sanad-primary">
                            @error('nearestLandmark') <span class="text-xs text-red-600 font-bold mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div class="sm:col-span-2">
                            <label class="block text-xs font-bold text-slate-600 mb-1.5">{{ $isAr ? '5. وصف العنوان التفصيلي (مشفّر) *' : '5. Detailed Address Description (Encrypted) *' }}</label>
                            <textarea wire:model="address" rows="3"
                                      placeholder="{{ $isAr ? 'الشارع، رقم العمارة، الطابق، أو أي تفاصيل إضافية للوصول...' : 'Street, building, floor, delivery directions...' }}"
                                      class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-4 py-2.5 text-sm font-medium focus:outline-none focus:border-sanad-primary"></textarea>
                            @error('address') <span class="text-xs text-red-600 font-bold mt-1 block">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold text-slate-600 mb-1.5">{{ $isAr ? 'ملاحظات إضافية (اختياري)' : 'Additional Notes (Optional)' }}</label>
                    <input type="text" wire:model="notes"
                           placeholder="{{ $isAr ? 'مثال: تضم أطفالاً رضع أو كبار سن...' : 'Optional notes...' }}"
                           class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-4 py-2.5 text-sm font-medium focus:outline-none focus:border-sanad-primary">
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-sanad-border">
                <a href="{{ route('admin.section', ['section' => 'beneficiaries']) }}"
                   class="px-5 py-2.5 rounded-xl border border-sanad-border text-xs font-bold text-slate-600 hover:bg-sanad-surface transition">
                    {{ $isAr ? 'إلغاء' : 'Cancel' }}
                </a>
                <button type="submit" wire:loading.attr="disabled"
                        class="px-7 py-2.5 rounded-xl bg-sanad-gold text-white text-xs font-extrabold hover:bg-sanad-goldDark transition shadow-sm">
                    ✓ {{ $isAr ? 'حفظ وإضافة الأسرة للسجل' : 'Save & Add Family' }}
                </button>
            </div>
        </form>
    </div>
</div>
