@php $isAr = app()->getLocale() === 'ar'; @endphp
<div class="space-y-6">
    <!-- Top Compact KPI Strip -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white rounded-2xl border border-sanad-gold/40 p-5 shadow-sm flex items-center justify-between gap-3">
            <div>
                <div class="text-xs font-bold text-slate-500">{{ $isAr ? 'طلبات جديدة بانتظار التسليم' : 'Pending Orders' }}</div>
                <div class="text-3xl font-black text-sanad-gold mt-1 ltr-num">{{ $pendingCount }}</div>
            </div>
            @if($pendingCount > 0)
                <span class="px-3 py-1 rounded-full bg-red-600 text-white text-xs font-black animate-pulse ltr-num">
                    {{ $pendingCount }} {{ $isAr ? 'جديد' : 'New' }}
                </span>
            @endif
        </div>
        <div class="bg-white rounded-2xl border border-sanad-emerald/35 p-5 shadow-sm">
            <div class="text-xs font-bold text-slate-500">{{ $isAr ? 'طلبات مكتملة التسليم' : 'Delivered Orders' }}</div>
            <div class="text-3xl font-black text-sanad-emerald mt-1 ltr-num">{{ $completedCount }}</div>
        </div>
        <div class="bg-white rounded-2xl border border-sanad-border p-5 shadow-sm">
            <div class="text-xs font-bold text-slate-500">{{ $isAr ? 'نقطة التوزيع / المحافظة' : 'Distribution Point / Zone' }}</div>
            <div class="text-base font-extrabold text-sanad-primary mt-2">
                {{ auth()->user()->organization_name ?: auth()->user()->name }}
                @if(auth()->user()->governorate)
                    <span class="text-xs text-slate-500 font-bold">— {{ auth()->user()->governorate->localized('name') }}</span>
                @endif
            </div>
        </div>
    </div>

    @if($feedbackMessage)
        <div class="rounded-2xl px-5 py-3.5 text-sm font-extrabold shadow-sm {{ $feedbackSuccess ? 'bg-sanad-emeraldLight text-sanad-emeraldDark border border-sanad-emerald/40' : 'bg-red-50 text-red-700 border border-red-200' }}">
            {{ $feedbackMessage }}
        </div>
    @endif

    <!-- Unified Orders Table (Pending in Orange with Live OTP Input + Completed in Green) -->
    <div class="bg-white rounded-3xl border border-sanad-border overflow-hidden shadow-sm">
        <div class="px-6 py-4 border-b border-sanad-border flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-2.5">
                <h1 class="font-black text-base text-sanad-primary">
                    📦 {{ $isAr ? 'الطلبات' : 'Orders' }}
                </h1>
                @if($pendingCount > 0)
                    <span class="px-2.5 py-0.5 rounded-full bg-sanad-goldLight text-sanad-goldDark text-xs font-extrabold ltr-num">
                        {{ $pendingCount }} {{ $isAr ? 'بانتظار التسليم' : 'pending' }}
                    </span>
                @endif
            </div>

            <div class="w-full sm:w-72">
                <input type="text" wire:model.live.debounce.250ms="search"
                       placeholder="{{ $isAr ? '🔍 ابحث برقم الطلب أو رقم الجوال...' : '🔍 Search by order # or phone...' }}"
                       class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3.5 py-2 text-xs font-semibold focus:border-sanad-primary focus:outline-none">
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-xs sm:text-sm">
                <thead class="bg-sanad-surface text-xs text-slate-500 border-b border-sanad-border">
                    <tr>
                        <th class="px-4 py-3.5 text-start">{{ $isAr ? 'رقم الطلب' : 'Order #' }}</th>
                        <th class="px-4 py-3.5 text-start">{{ $isAr ? 'محافظة التسليم' : 'Delivery Governorate' }}</th>
                        <th class="px-4 py-3.5 text-center">{{ $isAr ? 'طريقة التوثيق' : 'Verification Method' }}</th>
                        <th class="px-4 py-3.5 text-start">{{ $isAr ? 'رقم الجوال (SMS OTP)' : 'Mobile (SMS OTP)' }}</th>
                        <th class="px-4 py-3.5 text-start">{{ $isAr ? 'حالة التسليم / إدخال OTP' : 'Delivery Status / OTP' }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-sanad-border">
                    @forelse($orders as $order)
                        @php
                            $isDelivered = in_array($order->delivery_status, ['delivered_otp', 'delivered_exception'], true);
                            $recipientPhone = $order->resolveRecipientPhoneForSms();
                            $rowError = $otpErrors[$order->id] ?? null;
                        @endphp
                        <tr wire:key="dist-order-{{ $order->id }}"
                            class="transition {{ $isDelivered ? 'bg-emerald-50/75 hover:bg-emerald-50 border-s-4 border-s-sanad-emerald' : 'bg-orange-50/80 hover:bg-orange-50 border-s-4 border-s-sanad-gold' }}">
                            <!-- Order # -->
                            <td class="px-4 py-4 align-top">
                                <div class="font-black text-sanad-primary ltr-num">#{{ $order->order_number }}</div>
                                <div class="text-[11px] text-slate-500 mt-0.5 ltr-num">{{ $order->created_at?->format('Y-m-d H:i') }}</div>
                                <div class="mt-1 space-y-0.5 text-[11px] text-slate-600 font-semibold">
                                    @foreach($order->items as $it)
                                        <div>• {{ $it->localizedSnapshotName() }} (×<span class="ltr-num">{{ $it->quantity }}</span>)</div>
                                    @endforeach
                                </div>
                            </td>

                            <!-- Governorate -->
                            <td class="px-4 py-4 align-top">
                                <div class="font-extrabold text-slate-800">{{ $order->governorate?->localized('name') ?? '—' }}</div>
                                @if($order->city)
                                    <div class="text-[11px] text-slate-500 mt-0.5">{{ $order->city->localized('name') }}</div>
                                @endif
                            </td>

                            <!-- Verification Method -->
                            <td class="px-4 py-4 text-center align-top">
                                @if($isDelivered)
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-emerald-100 text-emerald-800 text-[11px] font-extrabold">
                                        🔐 {{ $isAr ? 'موثق بـ OTP' : 'Verified OTP' }}
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-orange-100 text-orange-800 text-[11px] font-extrabold">
                                        📩 {{ $isAr ? 'رمز SMS OTP' : 'SMS OTP' }}
                                    </span>
                                @endif
                            </td>

                            <!-- Recipient Phone (SMS OTP Phone) -->
                            <td class="px-4 py-4 align-top">
                                <span class="font-black text-sanad-primary ltr-num text-sm">
                                    {{ $recipientPhone ?: '—' }}
                                </span>
                                <div class="text-[10px] text-slate-500 mt-0.5">
                                    {{ $isAr ? 'رقم استلام رسالة OTP' : 'OTP SMS Recipient' }}
                                </div>
                            </td>

                            <!-- Delivery Status + Live OTP Input for Undelivered Rows -->
                            <td class="px-4 py-4 align-top min-w-[230px]">
                                @if($isDelivered)
                                    <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-sanad-emerald text-white text-xs font-extrabold shadow-xs">
                                        <span>✓</span>
                                        <span>{{ $isAr ? 'تم التسليم بنجاح' : 'Delivered' }}</span>
                                    </div>
                                    @if($order->delivered_at)
                                        <div class="text-[11px] text-emerald-800 font-bold mt-1.5 ltr-num">
                                            🕒 {{ $order->delivered_at->format('Y-m-d H:i') }}
                                        </div>
                                    @endif
                                @else
                                    <div class="space-y-2">
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-sanad-gold text-white text-[11px] font-extrabold">
                                            ● {{ $isAr ? 'لم يتم التسليم بعد' : 'Pending Delivery' }}
                                        </span>

                                        <div class="flex items-center gap-2">
                                            <input type="text"
                                                   wire:model.live="otpInputs.{{ $order->id }}"
                                                   dir="ltr"
                                                   maxlength="6"
                                                   inputmode="numeric"
                                                   oninput="this.value = this.value.replace(/\D/g, '').slice(0, 6)"
                                                   placeholder="{{ $isAr ? 'أدخل كود OTP (6 أرقام)' : 'Enter 6-digit OTP' }}"
                                                   class="w-44 rounded-xl border-2 {{ $rowError ? 'border-red-500 bg-red-50/50' : 'border-sanad-gold/60 bg-white' }} px-3 py-2 text-center font-black tracking-[0.25em] text-sm focus:outline-none focus:border-sanad-primary">
                                            <span wire:loading wire:target="otpInputs.{{ $order->id }}" class="text-[11px] font-extrabold text-sanad-primary">
                                                {{ $isAr ? 'جاري الفحص...' : 'Checking...' }}
                                            </span>
                                        </div>

                                        @if($rowError)
                                            <div class="text-xs font-extrabold text-red-600 flex items-center gap-1">
                                                <span>⚠</span>
                                                <span>{{ $rowError }}</span>
                                            </div>
                                        @else
                                            <div class="text-[10px] text-orange-800/80 font-semibold">
                                                {{ $isAr ? 'يتم التحقق والتسليم تلقائياً فور إدخال الكود المكون من 6 أرقام.' : 'Auto-verifies immediately upon entering 6 digits.' }}
                                            </div>
                                        @endif
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-12 text-center text-slate-400 text-xs font-semibold">
                                {{ $isAr ? 'لا توجد طلبات واردة لنقطة التوزيع حالياً.' : 'No orders assigned to this distribution point yet.' }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
