@php $isAr = app()->getLocale() === 'ar'; @endphp

<div class="w-full space-y-6">
    <!-- Top Breadcrumb & Excel Export Button -->
    <nav aria-label="Breadcrumb" class="bg-white rounded-2xl border border-sanad-border px-5 py-3.5 flex flex-wrap items-center justify-between gap-3 shadow-sm">
        <ol class="flex items-center gap-2 text-xs sm:text-sm font-bold">
            <li>
                <a href="{{ route('organization.beneficiaries') }}" class="text-slate-500 hover:text-sanad-primary transition">
                    {{ $isAr ? 'إدارة المستفيدين' : 'Beneficiaries Management' }}
                </a>
            </li>
            <li class="text-slate-300">/</li>
            <li class="text-sanad-primary font-black">{{ $isAr ? 'إضافة مرشح جديد / استيراد وتصدير Excel' : 'Add Candidate / Excel Import & Export' }}</li>
        </ol>

        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('organization.candidates.export') }}"
               class="px-4 py-2 rounded-xl bg-sanad-emeraldLight text-sanad-emerald border border-sanad-emerald/30 text-xs font-extrabold hover:bg-sanad-emerald hover:text-white transition">
                ⬇ {{ $isAr ? 'تصدير بيانات المستفيدين (Excel)' : 'Export Excel' }}
            </a>
            <a href="{{ route('organization.beneficiaries') }}"
               class="px-4 py-2 rounded-xl border border-sanad-border bg-sanad-surface text-xs font-extrabold text-sanad-slate hover:border-sanad-primary transition">
                {{ $isAr ? '← العودة لإدارة المستفيدين' : '← Back to Beneficiaries' }}
            </a>
        </div>
    </nav>

    @if($notice)
        <div class="rounded-2xl bg-sanad-emeraldLight border border-sanad-emerald/40 text-sanad-emeraldDark px-5 py-3.5 text-sm font-bold shadow-sm">
            ✓ {{ $notice }}
        </div>
    @endif

    <div class="grid grid-cols-1 xl:grid-cols-12 gap-6">
        <!-- Main Card: Manual Add Candidate Form -->
        <div class="xl:col-span-8 bg-white rounded-3xl border border-sanad-border p-6 shadow-sm space-y-5">
            <div class="border-b border-sanad-border pb-4">
                <h1 class="text-lg sm:text-xl font-black text-sanad-primary">
                    👤 {{ $isAr ? 'إضافة مرشح جديد للاستفادة' : 'Add New Beneficiary Candidate' }}
                </h1>
                <p class="text-xs text-slate-500 mt-1">
                    {{ $isAr ? 'أدخل بيانات رب الأسرة والهوية والتواصل والعنوان والأولوية (تُحفظ البيانات الحساسة مشفّرة بالكامل ويُمنع التكرار برقم الهوية).' : 'Enter head of family details, National ID, contact, address, and priority (PII encrypted, deduplicated by National ID).' }}
                </p>
            </div>

            <form wire:submit.prevent="save" class="space-y-4">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-extrabold text-slate-600 mb-1.5">{{ $isAr ? 'اسم رب الأسرة *' : 'Head of Family Name *' }}</label>
                        <input type="text" wire:model="fullName" required placeholder="{{ $isAr ? 'مثال: محمد أحمد الكحلوت' : 'Full name' }}"
                               class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-4 py-2.5 text-sm font-semibold focus:border-sanad-primary focus:outline-none">
                        @error('fullName') <p class="text-red-600 text-xs font-bold mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-extrabold text-slate-600 mb-1.5">{{ $isAr ? 'رقم الهوية (9 أرقام) *' : 'National ID (9 digits) *' }}</label>
                        <input type="tel" wire:model="nationalId" required dir="ltr" inputmode="numeric" maxlength="9" placeholder="401234567"
                               oninput="this.value = this.value.replace(/\D/g, '').slice(0, 9)"
                               class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-4 py-2.5 text-sm font-bold focus:border-sanad-primary focus:outline-none">
                        @error('nationalId') <p class="text-red-600 text-xs font-bold mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-extrabold text-slate-600 mb-1.5">{{ $isAr ? 'رقم التواصل (059 أو 056 — 10 أرقام) *' : 'Contact Mobile (059/056 — 10 digits) *' }}</label>
                        <input type="tel" wire:model="phone" required dir="ltr" inputmode="numeric" maxlength="10"
                               pattern="(059|056)[0-9]{7}" placeholder="0599123456"
                               title="{{ $isAr ? 'يجب أن يبدأ الرقم بـ 059 أو 056 ويتكون من 10 أرقام' : 'Must start with 059 or 056 and be 10 digits' }}"
                               oninput="this.value = this.value.replace(/\D/g, '').slice(0, 10)"
                               class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-4 py-2.5 text-sm font-bold focus:border-sanad-primary focus:outline-none">
                        @error('phone') <p class="text-red-600 text-xs font-bold mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-extrabold text-slate-600 mb-1.5">{{ $isAr ? 'عدد الأفراد *' : 'Family Size *' }}</label>
                        <input type="number" min="1" max="25" wire:model="familySize" dir="ltr" required
                               class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-4 py-2.5 text-sm font-bold focus:border-sanad-primary focus:outline-none">
                        @error('familySize') <p class="text-red-600 text-xs font-bold mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-extrabold text-slate-600 mb-1.5">{{ $isAr ? 'الأولوية *' : 'Priority *' }}</label>
                        <select wire:model="priority" class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-4 py-2.5 text-sm font-bold text-sanad-primary focus:border-sanad-primary focus:outline-none">
                            <option value="high">{{ $isAr ? '🔴 عالية / عاجلة' : '🔴 High / Urgent' }}</option>
                            <option value="medium">{{ $isAr ? '🟠 متوسطة' : '🟠 Medium' }}</option>
                            <option value="low">{{ $isAr ? '🟢 عادية' : '🟢 Normal' }}</option>
                        </select>
                        @error('priority') <p class="text-red-600 text-xs font-bold mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="sm:col-span-2 pt-2 border-t border-sanad-border">
                        <div class="text-xs font-black text-sanad-primary mb-3">📍 {{ $isAr ? 'بيانات العنوان (مقسّمة)' : 'Structured Address Details' }}</div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-extrabold text-slate-600 mb-1.5">{{ $isAr ? '1. المحافظة *' : '1. Governorate *' }}</label>
                                <select wire:model.live="governorateId" class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-4 py-2.5 text-sm font-bold focus:border-sanad-primary focus:outline-none">
                                    @foreach($governorates as $gov)
                                        <option value="{{ $gov->id }}">{{ $gov->localized('name') }}</option>
                                    @endforeach
                                </select>
                                @error('governorateId') <p class="text-red-600 text-xs font-bold mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="block text-xs font-extrabold text-slate-600 mb-1.5">{{ $isAr ? '2. المدينة' : '2. City' }}</label>
                                <select wire:model="cityId" class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-4 py-2.5 text-sm font-semibold focus:border-sanad-primary focus:outline-none">
                                    <option value="">{{ $isAr ? '— اختر المدينة —' : '— Select City —' }}</option>
                                    @foreach($cities as $city)
                                        <option value="{{ $city->id }}">{{ $city->localized('name') }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="block text-xs font-extrabold text-slate-600 mb-1.5">{{ $isAr ? '3. الحي *' : '3. Neighborhood *' }}</label>
                                <input type="text" wire:model="neighborhood" required
                                       placeholder="{{ $isAr ? 'مثال: حي الرمال / تل الهوى / المعسكر...' : 'e.g. Al-Rimal / Tel Al-Hawa...' }}"
                                       class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-4 py-2.5 text-sm font-semibold focus:border-sanad-primary focus:outline-none">
                                @error('neighborhood') <p class="text-red-600 text-xs font-bold mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="block text-xs font-extrabold text-slate-600 mb-1.5">{{ $isAr ? '4. أقرب معلم *' : '4. Nearest Landmark *' }}</label>
                                <input type="text" wire:model="nearestLandmark" required
                                       placeholder="{{ $isAr ? 'مثال: قرب مسجد / مدرسة / دوار معروف...' : 'e.g. Near mosque, school, roundabout...' }}"
                                       class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-4 py-2.5 text-sm font-semibold focus:border-sanad-primary focus:outline-none">
                                @error('nearestLandmark') <p class="text-red-600 text-xs font-bold mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div class="sm:col-span-2">
                                <label class="block text-xs font-extrabold text-slate-600 mb-1.5">{{ $isAr ? '5. وصف العنوان التفصيلي *' : '5. Detailed Address Description *' }}</label>
                                <textarea wire:model="address" rows="2" required
                                          placeholder="{{ $isAr ? 'الشارع، رقم العمارة، الطابق، أو أي تفاصيل إضافية للوصول...' : 'Street, building, floor, delivery details...' }}"
                                          class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-4 py-2.5 text-sm font-medium focus:border-sanad-primary focus:outline-none"></textarea>
                                @error('address') <p class="text-red-600 text-xs font-bold mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>
                    </div>

                    <div class="sm:col-span-2">
                        <label class="block text-xs font-extrabold text-slate-600 mb-1.5">{{ $isAr ? 'ملاحظات (اختياري)' : 'Notes (Optional)' }}</label>
                        <input type="text" wire:model="notes"
                               placeholder="{{ $isAr ? 'مثال: أسرة نازحة، تضم أطفالاً رضع أو حالة مرضية...' : 'Optional notes...' }}"
                               class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-4 py-2.5 text-sm font-medium focus:border-sanad-primary focus:outline-none">
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3 pt-4 border-t border-sanad-border">
                    <a href="{{ route('organization.beneficiaries') }}"
                       class="px-5 py-2.5 rounded-xl border border-sanad-border bg-white text-xs sm:text-sm font-extrabold text-slate-600">
                        {{ $isAr ? 'إلغاء' : 'Cancel' }}
                    </a>
                    <button type="submit" wire:loading.attr="disabled"
                            class="px-7 py-2.5 rounded-xl bg-sanad-gold text-white text-xs sm:text-sm font-extrabold hover:bg-sanad-goldDark transition shadow-sm">
                        ✓ {{ $isAr ? 'حفظ وإضافة المرشح' : 'Save Candidate' }}
                    </button>
                </div>
            </form>
        </div>

        <!-- Side Card: Excel Import & Export -->
        <div class="xl:col-span-4 space-y-5">
            <!-- Import from Excel -->
            <div class="bg-white rounded-3xl border border-sanad-border p-6 shadow-sm space-y-4">
                <div class="border-b border-sanad-border pb-3">
                    <h2 class="text-base font-black text-sanad-primary">
                        ⬆ {{ $isAr ? 'استيراد بيانات المستفيدين (Excel)' : 'Import Beneficiaries (Excel)' }}
                    </h2>
                    <p class="text-xs text-slate-500 mt-1">
                        {{ $isAr ? 'ارفع ملف Excel (.xlsx أو .csv) لإضافة عدة أسر دفعة واحدة مع منع التكرار برقم الهوية.' : 'Upload .xlsx or .csv to bulk-import candidates deduplicated by National ID.' }}
                    </p>
                </div>

                <div class="rounded-2xl bg-sanad-primaryLight/45 border border-sanad-primary/20 p-3.5 space-y-2 text-[11px]">
                    <div class="font-extrabold text-sanad-primary">{{ $isAr ? 'ترتيب الأعمدة المدعوم:' : 'Supported Columns:' }}</div>
                    <div class="text-slate-600 font-semibold leading-relaxed">
                        {{ $isAr ? 'اسم رب الأسرة | رقم الهوية | رقم التواصل | عدد الأفراد | الأولوية | المحافظة | العنوان التفصيلي | ملاحظات' : 'Name | National ID | Phone | Size | Priority | Governorate | Address | Notes' }}
                    </div>
                    <a href="{{ route('organization.candidates.template') }}"
                       class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-white border border-sanad-primary/30 text-sanad-primary font-extrabold hover:bg-sanad-primary hover:text-white transition">
                        ⬇ {{ $isAr ? 'تحميل نموذج Excel جاهز' : 'Download Excel Template' }}
                    </a>
                </div>

                <form wire:submit.prevent="importExcel" class="space-y-3">
                    <input type="file" wire:model="importFile" accept=".xlsx,.csv,.txt"
                           class="block w-full text-xs text-slate-600 border border-dashed border-sanad-border rounded-2xl p-3.5 bg-sanad-surface file:me-3 file:py-1.5 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-extrabold file:bg-sanad-primary file:text-white">
                    @error('importFile') <p class="text-red-600 text-xs font-bold">{{ $message }}</p> @enderror

                    <button type="submit" wire:loading.attr="disabled"
                            class="w-full py-2.5 rounded-xl bg-sanad-emerald text-white text-xs font-extrabold hover:bg-sanad-emeraldDark transition shadow-sm">
                        <span wire:loading.remove wire:target="importExcel">⬆ {{ $isAr ? 'بدء استيراد ملف Excel' : 'Start Excel Import' }}</span>
                        <span wire:loading wire:target="importExcel">{{ $isAr ? 'جاري الاستيراد...' : 'Importing...' }}</span>
                    </button>
                </form>
            </div>

            <!-- Export to Excel -->
            <div class="bg-white rounded-3xl border border-sanad-border p-6 shadow-sm space-y-3">
                <h2 class="text-base font-black text-sanad-primary">
                    ⬇ {{ $isAr ? 'تصدير بيانات المستفيدين (Excel)' : 'Export Beneficiaries (Excel)' }}
                </h2>
                <p class="text-xs text-slate-500 leading-relaxed">
                    {{ $isAr ? 'تحميل سجل كافة المرشحين والمستفيدين الخاص بالمؤسسة في ملف Excel (.xlsx) منسق بالكامل.' : 'Download all organization candidates in a formatted .xlsx file.' }}
                </p>
                <a href="{{ route('organization.candidates.export') }}"
                   class="w-full inline-flex items-center justify-center gap-2 py-2.5 rounded-xl bg-sanad-primary text-white text-xs font-extrabold hover:bg-sanad-primaryDark transition shadow-sm">
                    ⬇ {{ $isAr ? 'تحميل ملف Excel الآن' : 'Download Excel Now' }}
                </a>
            </div>
        </div>
    </div>
</div>
