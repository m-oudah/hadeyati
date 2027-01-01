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
                        <th class="px-4 py-3.5 text-start">{{ $isAr ? 'صنف الطلب / السلة الجاهزة' : 'Order Item / Ready Basket' }}</th>
                        <th class="px-4 py-3.5 text-start">{{ $isAr ? 'رقم الجوال (SMS Code)' : 'Mobile (SMS Code)' }}</th>
                        <th class="px-4 py-3.5 text-start">{{ $isAr ? 'حالة التسليم / إدخال رمز الاستلام' : 'Delivery Status / SMS Code' }}</th>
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
                                <button type="button" wire:click="viewOrder({{ $order->id }})"
                                        class="font-black text-sanad-primary hover:text-sanad-gold hover:underline ltr-num text-start">
                                    #{{ $order->order_number }}
                                </button>
                                <div class="text-[11px] text-slate-500 mt-0.5 ltr-num">{{ $order->created_at?->format('Y-m-d H:i') }}</div>
                            </td>

                            <!-- Order Item / Ready Basket (Summary label — click to view full items modal) -->
                            <td class="px-4 py-4 align-top">
                                @php
                                    $firstItem = $order->items->first();
                                    $isSingleBasket = $order->items->count() === 1
                                        && $firstItem
                                        && (in_array($firstItem->item?->type, ['basket', 'custom_basket'], true) || !empty($firstItem->custom_components_json));
                                @endphp
                                @if($order->items->isEmpty())
                                    <span class="text-slate-400">—</span>
                                @elseif($isSingleBasket)
                                    <button type="button" wire:click="viewOrder({{ $order->id }})"
                                            class="group inline-flex items-center gap-2 text-start px-3 py-1.5 rounded-xl bg-white border border-sanad-gold/40 hover:border-sanad-primary hover:bg-sanad-primaryLight/40 transition shadow-2xs">
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold bg-sanad-goldLight text-sanad-goldDark shrink-0">
                                            {{ $isAr ? 'سلة جاهزة' : 'Basket' }}
                                        </span>
                                        <span class="font-extrabold text-sanad-primary group-hover:underline">
                                            {{ $firstItem->localizedSnapshotName() }}
                                        </span>
                                        @if($firstItem->quantity > 1)
                                            <span class="text-xs font-black text-sanad-goldDark ltr-num">(×{{ $firstItem->quantity }})</span>
                                        @endif
                                    </button>
                                @else
                                    <button type="button" wire:click="viewOrder({{ $order->id }})"
                                            class="group inline-flex items-center gap-2 text-start px-3 py-1.5 rounded-xl bg-white border border-sanad-primary/25 hover:border-sanad-primary hover:bg-sanad-primaryLight/40 transition shadow-2xs">
                                        <span class="font-extrabold text-sanad-primary group-hover:underline">
                                            {{ $isAr ? 'أصناف متنوعة' : 'Assorted Items' }}
                                        </span>
                                        <span class="px-2 py-0.5 rounded-full bg-sanad-primaryLight text-sanad-primary text-[10px] font-black ltr-num">
                                            {{ $order->items->count() }}
                                        </span>
                                    </button>
                                @endif
                            </td>

                            <!-- Recipient Phone (SMS Code Phone) -->
                            <td class="px-4 py-4 align-top">
                                <span class="font-black text-sanad-primary ltr-num text-sm">
                                    {{ $recipientPhone ?: '—' }}
                                </span>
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
                                        <div class="flex flex-wrap items-center gap-2">
                                            <input type="text"
                                                   wire:model="otpInputs.{{ $order->id }}"
                                                   wire:keydown.enter.prevent="verifyDelivery({{ $order->id }})"
                                                   dir="ltr"
                                                   maxlength="6"
                                                   inputmode="numeric"
                                                   oninput="this.value = this.value.replace(/\D/g, '').slice(0, 6)"
                                                   placeholder="{{ $isAr ? 'رمز الاستلام (6 أرقام)' : '6-digit SMS Code' }}"
                                                   class="w-40 rounded-xl border-2 {{ $rowError ? 'border-red-500 bg-red-50/50' : 'border-sanad-gold/60 bg-white' }} px-3 py-2 text-center font-black tracking-[0.25em] text-sm focus:outline-none focus:border-sanad-primary">
                                            <button type="button"
                                                    wire:click="verifyDelivery({{ $order->id }})"
                                                    wire:loading.attr="disabled"
                                                    wire:target="verifyDelivery({{ $order->id }})"
                                                    class="px-3.5 py-2 rounded-xl bg-sanad-primary text-white text-xs font-extrabold hover:bg-sanad-primaryDark transition shadow-sm shrink-0">
                                                <span wire:loading.remove wire:target="verifyDelivery({{ $order->id }})">✓ {{ $isAr ? 'التحقق من OTP' : 'Verify OTP' }}</span>
                                                <span wire:loading wire:target="verifyDelivery({{ $order->id }})">{{ $isAr ? 'جاري الفحص...' : 'Checking...' }}</span>
                                            </button>
                                        </div>

                                        @if($rowError)
                                            <div class="text-xs font-extrabold text-red-600 flex items-center gap-1">
                                                <span>⚠</span>
                                                <span>{{ $rowError }}</span>
                                            </div>
                                        @endif
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-4 py-12 text-center text-slate-400 text-xs font-semibold">
                                {{ $isAr ? 'لا توجد طلبات واردة لنقطة التوزيع حالياً.' : 'No orders assigned to this distribution point yet.' }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($orders->hasPages())
            <div class="px-6 py-4 border-t border-sanad-border bg-sanad-surface/50">
                {{ $orders->links('vendor.livewire.hadeyati-pagination') }}
            </div>
        @endif
    </div>

    {{-- ==================== ORDER DETAILS & ITEMS VERIFICATION MODAL ==================== --}}
    @if($viewingOrder)
        @php
            $modalDelivered = in_array($viewingOrder->delivery_status, ['delivered_otp', 'delivered_exception'], true);
            $modalPhone = $viewingOrder->resolveRecipientPhoneForSms();
        @endphp
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm"
             wire:click.self="closeOrderModal"
             role="dialog" aria-modal="true">
            <div class="bg-white rounded-3xl border border-sanad-border shadow-2xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
                <!-- Modal Header -->
                <div class="px-6 py-4 border-b border-sanad-border flex items-center justify-between gap-3 sticky top-0 bg-white z-10">
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <h2 class="text-base sm:text-lg font-black text-sanad-primary">
                                📦 {{ $isAr ? 'تفاصيل وأصناف الطلب' : 'Order Items & Details' }}
                                <span class="ltr-num text-sanad-gold">#{{ $viewingOrder->order_number }}</span>
                            </h2>
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-extrabold {{ $modalDelivered ? 'bg-sanad-emeraldLight text-sanad-emerald' : 'bg-sanad-goldLight text-sanad-goldDark' }}">
                                {{ $modalDelivered ? ($isAr ? '✓ تم التسليم' : '✓ Delivered') : ($isAr ? 'بانتظار التسليم' : 'Pending Handover') }}
                            </span>
                        </div>
                        <div class="text-[11px] text-slate-500 font-semibold mt-0.5 ltr-num">
                            {{ $viewingOrder->created_at?->format('Y-m-d H:i') }}
                        </div>
                    </div>
                    <button type="button" wire:click="closeOrderModal"
                            class="w-8 h-8 rounded-full bg-sanad-surface text-slate-500 hover:bg-red-50 hover:text-red-600 font-black transition">
                        ✕
                    </button>
                </div>

                <!-- Modal Body -->
                <div class="p-6 space-y-5">
                    <!-- Quick Info Strip -->
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs">
                        <div class="rounded-2xl bg-sanad-surface border border-sanad-border p-3.5">
                            <div class="text-[11px] text-slate-400 font-bold">{{ $isAr ? 'رقم الجوال (SMS Code)' : 'Mobile (SMS Code)' }}</div>
                            <div class="font-black text-sanad-primary ltr-num mt-1">{{ $modalPhone ?: '—' }}</div>
                        </div>
                        <div class="rounded-2xl bg-sanad-surface border border-sanad-border p-3.5">
                            <div class="text-[11px] text-slate-400 font-bold">{{ $isAr ? 'المحافظة' : 'Governorate' }}</div>
                            <div class="font-extrabold text-slate-700 mt-1">{{ $viewingOrder->governorate?->localized('name') ?? '—' }}</div>
                        </div>
                        <div class="rounded-2xl bg-sanad-surface border border-sanad-border p-3.5">
                            <div class="text-[11px] text-slate-400 font-bold">{{ $isAr ? 'طريقة التغليف' : 'Packaging' }}</div>
                            <div class="font-extrabold text-sanad-emerald mt-1">
                                {{ $viewingOrder->packaging ? ($isAr ? $viewingOrder->packaging->packaging_name_ar_snapshot : $viewingOrder->packaging->packaging_name_en_snapshot) : ($isAr ? 'تغليف كريم' : 'Standard') }}
                            </div>
                        </div>
                    </div>

                    <!-- Full Itemized List with Photos & Quantities -->
                    <div class="space-y-3">
                        <div class="text-xs font-black text-sanad-primary">
                            🛒 {{ $isAr ? 'الأصناف والمكونات المطلوب تسليمها للمستفيد:' : 'Items & Components to Hand Over:' }}
                        </div>

                        @foreach($viewingOrder->items as $ordItem)
                            @php
                                $itemImg = $ordItem->item?->imageUrl() ?? asset('images/fallback-basket.jpg');
                            @endphp
                            <div class="rounded-2xl border border-sanad-border overflow-hidden bg-white">
                                <div class="p-4 flex items-center justify-between gap-4 bg-sanad-surface/50 border-b border-sanad-border/70">
                                    <div class="flex items-center gap-3 min-w-0">
                                        <img src="{{ $itemImg }}" alt="{{ $ordItem->localizedSnapshotName() }}"
                                             onerror="this.onerror=null;this.src='{{ asset('images/fallback-basket.jpg') }}'"
                                             class="w-14 h-14 rounded-xl object-cover border border-sanad-border shrink-0 bg-white">
                                        <div class="min-w-0">
                                            <div class="font-black text-sm text-sanad-primary truncate">{{ $ordItem->localizedSnapshotName() }}</div>
                                            @if($ordItem->item?->unit_size_ar || $ordItem->item?->unit_size_en)
                                                <div class="text-[11px] text-slate-500 font-semibold mt-0.5">{{ $ordItem->item->localized('unit_size') }}</div>
                                            @endif
                                        </div>
                                    </div>
                                    <span class="px-3 py-1 rounded-xl bg-sanad-primary text-white text-xs font-black ltr-num shrink-0">
                                        × {{ $ordItem->quantity }}
                                    </span>
                                </div>

                                @if(!empty($ordItem->custom_components_json) && is_array($ordItem->custom_components_json))
                                    <div class="divide-y divide-sanad-border/60 px-4 bg-white">
                                        @foreach($ordItem->custom_components_json as $cc)
                                            <div class="py-2.5 flex items-center justify-between gap-3 text-xs">
                                                <div class="flex items-center gap-2 font-bold text-slate-700">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-sanad-gold shrink-0"></span>
                                                    <span>{{ $isAr ? ($cc['label_ar'] ?? '') : ($cc['label_en'] ?? '') }}</span>
                                                    @if(!empty($cc['unit_label_ar']) || !empty($cc['unit_label_en']))
                                                        <span class="text-[11px] text-slate-400">({{ $isAr ? ($cc['unit_label_ar'] ?? '') : ($cc['unit_label_en'] ?? '') }})</span>
                                                    @endif
                                                </div>
                                                <span class="px-2 py-0.5 rounded-lg bg-sanad-surface border border-sanad-border font-black text-sanad-primary ltr-num shrink-0">
                                                    × {{ $cc['qty'] ?? 1 }}
                                                </span>
                                            </div>
                                        @endforeach
                                    </div>
                                @elseif($ordItem->item && $ordItem->item->basketItems->isNotEmpty())
                                    <div class="divide-y divide-sanad-border/60 px-4 bg-white">
                                        @foreach($ordItem->item->basketItems as $bi)
                                            <div class="py-2.5 flex items-center justify-between gap-3 text-xs">
                                                <div class="flex items-center gap-2 font-bold text-slate-700">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-sanad-gold shrink-0"></span>
                                                    <span>{{ $bi->localized('label') }}</span>
                                                    @if($bi->unit_label_ar || $bi->unit_label_en)
                                                        <span class="text-[11px] text-slate-400">({{ $bi->localized('unit_label') }})</span>
                                                    @endif
                                                </div>
                                                <span class="px-2 py-0.5 rounded-lg bg-sanad-surface border border-sanad-border font-black text-sanad-primary ltr-num shrink-0">
                                                    × {{ $bi->quantity }}
                                                </span>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>

                    @if($viewingOrder->gift_message)
                        <div class="rounded-2xl bg-sanad-goldLight/60 border border-sanad-gold/40 p-4 text-xs">
                            <div class="font-extrabold text-sanad-goldDark mb-1">💌 {{ $isAr ? 'رسالة بطاقة الإهداء المرفقة:' : 'Gift Card Message:' }}</div>
                            <p class="text-slate-700 font-semibold leading-relaxed">{{ $viewingOrder->gift_message }}</p>
                        </div>
                    @endif
                </div>

                <!-- Modal Footer -->
                <div class="px-6 py-3.5 border-t border-sanad-border bg-sanad-surface/50 flex justify-end">
                    <button type="button" wire:click="closeOrderModal"
                            class="px-5 py-2 rounded-xl bg-sanad-primary text-white text-xs font-extrabold hover:bg-sanad-primaryDark transition">
                        {{ $isAr ? 'إغلاق' : 'Close' }}
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>
