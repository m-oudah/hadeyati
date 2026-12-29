@php $isAr = app()->getLocale() === 'ar'; @endphp
<div class="space-y-6">
    <!-- Top Header Card -->
    <div class="bg-white rounded-2xl border border-sanad-border px-5 py-4 flex flex-wrap items-center justify-between gap-3 shadow-sm">
        <div>
            <h1 class="text-base sm:text-lg font-black text-sanad-primary">
                ✉ {{ $isAr ? 'إرسال رسائل SMS للتذكير بالاستلام' : 'Send Pickup Reminder SMS' }}
            </h1>
            <p class="text-xs text-slate-500 mt-0.5">
                {{ $isAr ? 'أرسل رسالة تذكير بعنوان الاستلام للمستفيدين الذين لم يحضروا بعد لاستلام الهدايا أو السلال.' : 'Send pickup reminder SMS with your store address to recipients who have not yet picked up their gifts.' }}
            </p>
        </div>
        <a href="{{ route('distributor.portal') }}"
           class="px-4 py-2 rounded-xl border border-sanad-border bg-sanad-surface text-xs font-extrabold text-sanad-slate hover:border-sanad-primary transition">
            📦 {{ $isAr ? 'العودة إلى الطلبات' : 'Back to Orders' }}
        </a>
    </div>

    @if($notice)
        <div class="rounded-2xl bg-sanad-emeraldLight border border-sanad-emerald/40 text-sanad-emeraldDark px-5 py-3.5 text-sm font-extrabold shadow-sm">
            {{ $notice }}
        </div>
    @endif

    @if($errorNotice)
        <div class="rounded-2xl bg-red-50 border border-red-200 text-red-700 px-5 py-3.5 text-sm font-extrabold shadow-sm">
            ⚠ {{ $errorNotice }}
        </div>
    @endif

    <!-- SMS Reminder Template & Pickup Address Card -->
    <div class="bg-white rounded-3xl border border-sanad-border p-6 shadow-sm space-y-4">
        <div class="font-black text-sm text-sanad-primary border-b border-sanad-border pb-3">
            📝 {{ $isAr ? 'نموذج رسالة التذكير بالاستلام وعنوان الاستلام' : 'Pickup Reminder Message Template & Address' }}
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
            <div class="lg:col-span-7 space-y-4">
                <div>
                    <label class="block text-xs font-extrabold text-slate-600 mb-1.5">
                        📍 {{ $isAr ? 'عنوان نقطة الاستلام / السوبرماركت *' : 'Pickup Point / Supermarket Address *' }}
                    </label>
                    <input type="text" wire:model.live.debounce.250ms="pickupAddress"
                           placeholder="{{ $isAr ? 'مثال: سوبرماركت البركة — شارع الجلاء مقابل...' : 'Enter pickup store name & address...' }}"
                           class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-4 py-2.5 text-xs sm:text-sm font-bold text-sanad-primary focus:border-sanad-primary focus:outline-none">
                    @error('pickupAddress') <p class="text-xs text-red-600 font-bold mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <div class="flex flex-wrap items-center justify-between gap-2 mb-1.5">
                        <label class="text-xs font-extrabold text-slate-600">
                            ✉ {{ $isAr ? 'نص رسالة التذكير SMS *' : 'Reminder SMS Message *' }}
                        </label>
                        <span class="text-[11px] font-bold text-slate-400">
                            {{ $isAr ? 'المتغيرات المتاحة:' : 'Placeholders:' }}
                            <code class="px-1.5 py-0.5 rounded bg-sanad-surface text-sanad-primary ltr-num">{order_number}</code>
                            <code class="px-1.5 py-0.5 rounded bg-sanad-surface text-sanad-primary ltr-num">{pickup_address}</code>
                        </span>
                    </div>
                    <textarea wire:model.live.debounce.250ms="smsMessage" rows="3"
                              class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-4 py-3 text-xs sm:text-sm font-semibold text-sanad-slate focus:border-sanad-primary focus:outline-none"></textarea>
                    @error('smsMessage') <p class="text-xs text-red-600 font-bold mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <!-- Live SMS Preview Box -->
            <div class="lg:col-span-5 rounded-2xl bg-sanad-primaryLight/45 border border-sanad-primary/20 p-4 flex flex-col justify-between gap-3">
                <div class="space-y-2">
                    <div class="text-xs font-black text-sanad-primary flex items-center gap-1.5">
                        <span>📱</span>
                        <span>{{ $isAr ? 'معاينة الرسالة التي ستصل للمستفيد' : 'Live SMS Preview' }}</span>
                    </div>
                    <div class="rounded-2xl bg-white border border-sanad-border p-4 text-xs sm:text-sm text-slate-700 leading-relaxed font-semibold shadow-xs">
                        {{ $samplePreview }}
                    </div>
                </div>
                <div class="text-[11px] text-slate-500 font-bold">
                    {{ $isAr ? 'سيتم استبدال رقم الطلب وعنوان الاستلام تلقائياً لكل مستفيد عند الإرسال.' : 'Order number and pickup address are substituted automatically per recipient.' }}
                </div>
            </div>
        </div>
    </div>

    <!-- Pending Recipients List -->
    <div class="bg-white rounded-3xl border border-sanad-border overflow-hidden shadow-sm">
        <div class="px-6 py-4 border-b border-sanad-border flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-3">
                <h2 class="font-black text-sm text-sanad-primary">
                    👨‍👩‍👧‍👦 {{ $isAr ? 'قائمة المستفيدين بانتظار الاستلام' : 'Recipients Pending Pickup' }}
                    <span class="px-2.5 py-0.5 rounded-full bg-sanad-goldLight text-sanad-goldDark text-xs font-black ltr-num ms-1">{{ $pendingOrders->count() }}</span>
                </h2>

                @if(count($selectedOrderIds) > 0)
                    <button type="button" wire:click="sendBulkSms" wire:loading.attr="disabled"
                            class="px-4 py-2 rounded-xl bg-sanad-gold text-white text-xs font-extrabold hover:bg-sanad-goldDark transition shadow-sm">
                        ✉ {{ $isAr ? 'إرسال رسالة تذكير للمحددين' : 'Send SMS to Selected' }} (<span class="ltr-num">{{ count($selectedOrderIds) }}</span>)
                    </button>
                @endif
            </div>

            <div class="w-full sm:w-72">
                <input type="text" wire:model.live.debounce.250ms="search"
                       placeholder="{{ $isAr ? '🔍 ابحث باسم المستفيد، رقم الطلب، أو الجوال...' : '🔍 Search recipient, order # or phone...' }}"
                       class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3.5 py-2 text-xs font-semibold focus:border-sanad-primary focus:outline-none">
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-xs sm:text-sm">
                <thead class="bg-sanad-surface text-xs text-slate-500 border-b border-sanad-border">
                    <tr>
                        <th class="px-4 py-3 text-center w-12">
                            <input type="checkbox" wire:click="toggleSelectAll"
                                   @checked($pendingOrders->isNotEmpty() && count($selectedOrderIds) === $pendingOrders->count())
                                   class="w-4 h-4 rounded border-slate-300 text-sanad-primary focus:ring-sanad-primary">
                        </th>
                        <th class="px-4 py-3 text-start">{{ $isAr ? 'رقم الطلب والصنف' : 'Order & Item' }}</th>
                        <th class="px-4 py-3 text-start">{{ $isAr ? 'المستفيد' : 'Recipient' }}</th>
                        <th class="px-4 py-3 text-start">{{ $isAr ? 'رقم الجوال' : 'Mobile Phone' }}</th>
                        <th class="px-4 py-3 text-start">{{ $isAr ? 'المحافظة' : 'Governorate' }}</th>
                        <th class="px-4 py-3 text-end">{{ $isAr ? 'إرسال تذكير SMS' : 'Send SMS' }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-sanad-border">
                    @forelse($pendingOrders as $order)
                        @php
                            $recName = $order->isBlindPool()
                                ? ($order->beneficiary?->full_name_encrypted ?? ($isAr ? 'أسرة موثقة' : 'Verified Family'))
                                : ($order->recipient_name_encrypted ?: '—');
                            $recPhone = $order->resolveRecipientPhoneForSms();
                            $sentTime = $sentOrderLog[$order->id] ?? null;
                        @endphp
                        <tr wire:key="sms-ord-{{ $order->id }}" class="hover:bg-orange-50/50 transition">
                            <td class="px-4 py-3.5 text-center">
                                <input type="checkbox" wire:model.live="selectedOrderIds" value="{{ $order->id }}"
                                       class="w-4 h-4 rounded border-slate-300 text-sanad-primary focus:ring-sanad-primary">
                            </td>
                            <td class="px-4 py-3.5">
                                <div class="font-black text-sanad-primary ltr-num">#{{ $order->order_number }}</div>
                                <div class="text-[11px] text-slate-500 mt-0.5">
                                    {{ $order->items->first()?->localizedSnapshotName() ?? '—' }}
                                </div>
                            </td>
                            <td class="px-4 py-3.5 font-extrabold text-slate-800">
                                {{ $recName }}
                            </td>
                            <td class="px-4 py-3.5 font-black text-sanad-emerald ltr-num">
                                {{ $recPhone ?: '—' }}
                            </td>
                            <td class="px-4 py-3.5 text-slate-700 font-bold">
                                {{ $order->governorate?->localized('name') ?? '—' }}
                            </td>
                            <td class="px-4 py-3.5 text-end">
                                <div class="inline-flex items-center gap-2">
                                    @if($sentTime)
                                        <span class="px-2 py-0.5 rounded-full bg-sanad-emeraldLight text-sanad-emerald text-[10px] font-extrabold ltr-num">
                                            ✓ {{ $isAr ? 'أُرسل' : 'Sent' }} {{ $sentTime }}
                                        </span>
                                    @endif
                                    <button type="button" wire:click="sendSingleSms({{ $order->id }})"
                                            wire:loading.attr="disabled"
                                            @disabled(!$recPhone)
                                            class="px-3.5 py-1.5 rounded-xl text-xs font-extrabold transition shadow-xs {{ $recPhone ? 'bg-sanad-primary text-white hover:bg-sanad-primaryDark' : 'bg-slate-100 text-slate-400 cursor-not-allowed' }}">
                                        ✉ {{ $isAr ? 'إرسال تذكير' : 'Send Reminder' }}
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-12 text-center text-slate-400 text-xs font-semibold">
                                {{ $isAr ? 'لا يوجد مستفيدون بانتظار الاستلام حالياً — تم تسليم جميع الطلبات.' : 'No recipients pending pickup right now.' }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
