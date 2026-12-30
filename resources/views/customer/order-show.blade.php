@extends('layouts.dashboard')

@section('content')
@php
    $isAr = app()->getLocale() === 'ar';
    $fx = (float) ($order->fx_rate_snapshot ?: 1);
    $fmt = fn ($usd) => number_format(round((float) $usd * $fx, 2), 2) . ' ' . $order->currency;
    $invoiceViewUrl = \Illuminate\Support\Facades\URL::signedRoute('orders.invoice', ['orderNumber' => $order->order_number]);
    $invoiceDownloadUrl = \Illuminate\Support\Facades\URL::signedRoute('orders.invoice.download', ['orderNumber' => $order->order_number]);

    $isCancelled = $order->delivery_status === 'cancelled';
    $isDelivered = in_array($order->delivery_status, ['delivered_otp', 'delivered_exception'], true);
    $isOutForDelivery = $order->delivery_status === 'out_for_delivery';
    $isPrepared = $order->delivery_status === 'assigned';

    $stageNum = match(true) {
        $isCancelled => 0,
        $isDelivered => 4,
        $isOutForDelivery => 3,
        $isPrepared => 2,
        default => 1,
    };

    $statusBadge = match(true) {
        $isCancelled => ['bg-red-600 text-white', $isAr ? '✕ ملغى' : '✕ Cancelled'],
        $isDelivered => ['bg-sanad-emerald text-white', $isAr ? '✓ تم التسليم الكامل' : '✓ Fully Delivered'],
        $isOutForDelivery => ['bg-sanad-gold text-white', $isAr ? '🚚 بالطريق للتسليم' : '🚚 Out for Delivery'],
        $isPrepared => ['bg-sky-600 text-white', $isAr ? '📦 تم التجهيز' : '📦 Prepared'],
        default => ['bg-sanad-primaryLight text-sanad-primary border border-sanad-primary/25', $isAr ? 'قيد المراجعة والتجهيز' : 'Pending Preparation'],
    };
@endphp

<div class="space-y-6">
    <!-- Top Breadcrumb & Quick Actions -->
    <nav aria-label="Breadcrumb" class="bg-white rounded-2xl border border-sanad-border px-5 py-3.5 flex flex-wrap items-center justify-between gap-3 shadow-sm">
        <ol class="flex items-center gap-2 text-xs sm:text-sm font-bold">
            <li>
                <a href="{{ route('customer.orders') }}" class="text-slate-500 hover:text-sanad-primary transition">
                    {{ $isAr ? 'مشترياتي وتتبع الحالة' : 'My Purchases' }}
                </a>
            </li>
            <li class="text-slate-300">/</li>
            <li class="text-sanad-primary font-black"><span class="ltr-num">#{{ $order->order_number }}</span></li>
        </ol>

        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ $invoiceViewUrl }}" target="_blank"
               class="px-4 py-2 rounded-xl bg-sanad-primary text-white text-xs font-extrabold hover:bg-sanad-primaryDark transition shadow-sm">
                🖨 {{ $isAr ? 'عرض وطباعة الوصل / حفظ PDF' : 'View / Print Receipt (PDF)' }}
            </a>
            <a href="{{ $invoiceDownloadUrl }}"
               class="px-4 py-2 rounded-xl bg-sanad-gold text-white text-xs font-extrabold hover:bg-sanad-goldDark transition shadow-sm">
                ⬇ {{ $isAr ? 'تحميل الوصل' : 'Download Receipt' }}
            </a>
            <a href="{{ route('customer.orders') }}"
               class="px-4 py-2 rounded-xl border border-sanad-border bg-sanad-surface text-xs font-extrabold text-sanad-slate hover:border-sanad-primary transition">
                {{ $isAr ? '← العودة لطلباتي' : '← Back to My Orders' }}
            </a>
        </div>
    </nav>

    @if(session('error'))
        <div class="rounded-2xl bg-red-50 border border-red-200 text-red-700 px-5 py-3.5 text-sm font-bold shadow-sm">
            ⚠ {{ session('error') }}
        </div>
    @endif

    <!-- Order Hero Summary & Status Progress -->
    <div class="bg-white rounded-3xl border border-sanad-border shadow-sm overflow-hidden">
        <div class="px-6 py-5 bg-gradient-to-l from-sanad-primaryDark to-sanad-primary text-white flex flex-wrap items-center justify-between gap-4">
            <div>
                <div class="flex flex-wrap items-center gap-2.5">
                    <span class="text-xs font-bold text-white/70">{{ $isAr ? 'طلب رقم' : 'Order' }}</span>
                    <h1 class="text-2xl font-black tracking-tight ltr-num">#{{ $order->order_number }}</h1>
                    <span class="px-3 py-1 rounded-full text-xs font-extrabold {{ $statusBadge[0] }}">
                        {{ $statusBadge[1] }}
                    </span>
                </div>
                <div class="text-xs text-white/80 mt-2 flex flex-wrap items-center gap-x-4 gap-y-1">
                    <span>{{ $isAr ? 'تاريخ الطلب:' : 'Created:' }} <strong class="ltr-num">{{ $order->created_at?->format('Y-m-d H:i') }}</strong></span>
                    @if($order->paid_at)
                        <span>{{ $isAr ? 'تاريخ الدفع:' : 'Paid:' }} <strong class="ltr-num">{{ $order->paid_at->format('Y-m-d H:i') }}</strong></span>
                    @endif
                    @if($order->delivered_at)
                        <span>{{ $isAr ? 'تاريخ التسليم:' : 'Delivered:' }} <strong class="ltr-num">{{ $order->delivered_at->format('Y-m-d H:i') }}</strong></span>
                    @endif
                </div>
            </div>

            <div class="text-end bg-white/10 border border-white/15 rounded-2xl px-5 py-3">
                <div class="text-[11px] font-bold text-white/75">{{ $isAr ? 'المبلغ الإجمالي المدفوع' : 'Total Paid' }}</div>
                <div class="text-2xl font-black ltr-num">{{ number_format((float) $order->total_charged, 2) }} {{ $order->currency }}</div>
            </div>
        </div>

        <!-- Order Progress Stepper -->
        <div class="px-6 py-5 bg-sanad-surface/70 border-b border-sanad-border">
            @if($isCancelled)
                <div class="rounded-2xl bg-red-50 border border-red-200 p-4 text-xs sm:text-sm font-bold text-red-700">
                    ✕ {{ $isAr ? 'تم إلغاء هذا الطلب بناءً على طلبكم ولن يتم متابعة تجهيزه أو توصيله.' : 'This order has been cancelled and will not be fulfilled.' }}
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                    <div class="rounded-2xl p-4 border flex items-center gap-3 {{ $stageNum > 1 ? 'bg-sanad-emeraldLight/70 border-sanad-emerald/40' : 'bg-white border-sanad-gold shadow-sm ring-2 ring-sanad-gold/20' }}">
                        <div class="w-9 h-9 rounded-xl flex items-center justify-center font-black text-sm shrink-0 {{ $stageNum > 1 ? 'bg-sanad-emerald text-white' : 'bg-sanad-gold text-white' }}">
                            {{ $stageNum > 1 ? '✓' : '1' }}
                        </div>
                        <div>
                            <div class="text-[11px] font-extrabold {{ $stageNum > 1 ? 'text-sanad-emerald' : 'text-sanad-goldDark' }}">{{ $isAr ? 'المرحلة 1' : 'Stage 1' }}</div>
                            <div class="text-xs font-black text-sanad-primary">{{ $isAr ? 'استلام الطلب والمراجعة' : 'Order Received & Review' }}</div>
                        </div>
                    </div>

                    <div class="rounded-2xl p-4 border flex items-center gap-3 {{ $stageNum > 2 ? 'bg-sanad-emeraldLight/70 border-sanad-emerald/40' : ($stageNum === 2 ? 'bg-white border-sanad-gold shadow-sm ring-2 ring-sanad-gold/20' : 'bg-slate-50 border-sanad-border opacity-70') }}">
                        <div class="w-9 h-9 rounded-xl flex items-center justify-center font-black text-sm shrink-0 {{ $stageNum > 2 ? 'bg-sanad-emerald text-white' : ($stageNum === 2 ? 'bg-sanad-gold text-white' : 'bg-slate-200 text-slate-500') }}">
                            {{ $stageNum > 2 ? '✓' : '2' }}
                        </div>
                        <div>
                            <div class="text-[11px] font-extrabold {{ $stageNum > 2 ? 'text-sanad-emerald' : ($stageNum === 2 ? 'text-sanad-goldDark' : 'text-slate-400') }}">{{ $isAr ? 'المرحلة 2' : 'Stage 2' }}</div>
                            <div class="text-xs font-black {{ $stageNum >= 2 ? 'text-sanad-primary' : 'text-slate-400' }}">{{ $isAr ? 'تجهيز الطلب والتسليم للموزع' : 'Prepared & Dispatched' }}</div>
                        </div>
                    </div>

                    <div class="rounded-2xl p-4 border flex items-center gap-3 {{ $stageNum === 4 ? 'bg-sanad-emeraldLight border-sanad-emerald shadow-sm' : ($stageNum === 3 ? 'bg-white border-sanad-gold shadow-sm ring-2 ring-sanad-gold/20' : 'bg-slate-50 border-sanad-border opacity-70') }}">
                        <div class="w-9 h-9 rounded-xl flex items-center justify-center font-black text-sm shrink-0 {{ $stageNum === 4 ? 'bg-sanad-emerald text-white' : ($stageNum === 3 ? 'bg-sanad-gold text-white' : 'bg-slate-200 text-slate-500') }}">
                            {{ $stageNum === 4 ? '✓' : '3' }}
                        </div>
                        <div>
                            <div class="text-[11px] font-extrabold {{ $stageNum === 4 ? 'text-sanad-emerald' : ($stageNum === 3 ? 'text-sanad-goldDark' : 'text-slate-400') }}">{{ $isAr ? 'المرحلة 3' : 'Stage 3' }}</div>
                            <div class="text-xs font-black {{ $stageNum >= 3 ? ($stageNum === 4 ? 'text-sanad-emeraldDark' : 'text-sanad-primary') : 'text-slate-400' }}">{{ $isAr ? 'تم التسليم الكامل للمستفيد' : 'Delivered to Recipient' }}</div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>

    <!-- Purchased Items & Cost Breakdown -->
    <div class="bg-white rounded-2xl border border-sanad-border overflow-hidden shadow-sm">
        <div class="px-5 py-3.5 bg-sanad-primaryLight/70 font-black text-sm text-sanad-primary">
            🎁 {{ $isAr ? 'تفاصيل السلال والأصناف المشتراة' : 'Purchased Baskets & Items' }}
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-xs sm:text-sm">
                <thead class="bg-sanad-surface text-xs text-slate-500">
                    <tr>
                        <th class="px-4 py-3 text-start">{{ $isAr ? 'الصنف / السلة' : 'Item / Basket' }}</th>
                        <th class="px-4 py-3 text-center">{{ $isAr ? 'الكمية' : 'Qty' }}</th>
                        <th class="px-4 py-3 text-end">{{ $isAr ? 'سعر الوحدة' : 'Unit Price' }}</th>
                        <th class="px-4 py-3 text-end">{{ $isAr ? 'الإجمالي' : 'Subtotal' }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-sanad-border">
                    @foreach($order->items as $ordItem)
                        <tr>
                            <td class="px-4 py-3">
                                <div class="font-extrabold text-sanad-primary">{{ $ordItem->localizedSnapshotName() }}</div>
                                @if(!empty($ordItem->custom_components_json) && is_array($ordItem->custom_components_json))
                                    <div class="mt-1.5 flex flex-wrap gap-1.5">
                                        @foreach($ordItem->custom_components_json as $cc)
                                            <span class="px-2 py-0.5 rounded-md bg-sanad-surface border border-sanad-border text-[11px] font-bold text-slate-600">
                                                {{ $isAr ? ($cc['label_ar'] ?? '') : ($cc['label_en'] ?? '') }} × {{ $cc['qty'] ?? 1 }}
                                            </span>
                                        @endforeach
                                    </div>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-center font-bold"><span class="ltr-num">{{ $ordItem->quantity }}</span></td>
                            <td class="px-4 py-3 text-end"><span class="ltr-num">{{ $fmt($ordItem->unit_price_usd_snapshot) }}</span></td>
                            <td class="px-4 py-3 text-end font-black"><span class="ltr-num">{{ $fmt($ordItem->line_total_usd_snapshot) }}</span></td>
                        </tr>
                    @endforeach
                    @if($order->packaging)
                        <tr>
                            <td class="px-4 py-3 font-semibold text-slate-700">
                                {{ $isAr ? 'التغليف: ' : 'Packaging: ' }}{{ $isAr ? $order->packaging->packaging_name_ar_snapshot : $order->packaging->packaging_name_en_snapshot }}
                            </td>
                            <td class="px-4 py-3 text-center"><span class="ltr-num">1</span></td>
                            <td class="px-4 py-3 text-end"><span class="ltr-num">{{ $fmt($order->packaging->price_usd_snapshot) }}</span></td>
                            <td class="px-4 py-3 text-end font-bold"><span class="ltr-num">{{ $fmt($order->packaging->price_usd_snapshot) }}</span></td>
                        </tr>
                    @endif
                    <tr>
                        <td colspan="3" class="px-4 py-3 font-semibold text-slate-600">{{ $isAr ? 'رسوم التوصيل' : 'Delivery Fee' }}</td>
                        <td class="px-4 py-3 text-end font-bold"><span class="ltr-num">{{ $fmt($order->delivery_fee_usd) }}</span></td>
                    </tr>
                </tbody>
                <tfoot class="bg-sanad-goldLight/80 border-t border-sanad-gold/40">
                    <tr>
                        <td colspan="3" class="px-4 py-3.5 font-black text-sanad-primary text-sm">{{ $isAr ? 'الإجمالي النهائي المدفوع' : 'Grand Total Paid' }}</td>
                        <td class="px-4 py-3.5 text-end font-black text-sanad-primary text-lg">
                            <span class="ltr-num">{{ number_format((float) $order->total_charged, 2) }} {{ $order->currency }}</span>
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    <!-- Payment & Recipient Details Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-5 text-xs sm:text-sm">
        <div class="bg-white rounded-2xl border border-sanad-border p-5 space-y-2.5 shadow-sm">
            <div class="font-black text-sanad-primary text-sm border-b border-sanad-border pb-2.5">
                💳 {{ $isAr ? 'بيانات الدفع والمانح' : 'Payment & Donor Info' }}
            </div>
            <div class="flex justify-between gap-2"><span class="text-slate-500">{{ $isAr ? 'طريقة الدفع' : 'Payment Gateway' }}</span><span class="font-bold">{{ $order->payment_gateway === 'jawwal_pay' ? ($isAr ? 'جوال بي (Jawwal Pay)' : 'Jawwal Pay') : ($order->payment_gateway === 'wallet' ? ($isAr ? 'الرصيد المتاح (المحفظة)' : 'Account Balance (Wallet)') : ($isAr ? 'البطاقة البنكية (Stripe)' : 'Bank Card (Stripe)')) }}</span></div>
            <div class="flex justify-between gap-2"><span class="text-slate-500">{{ $isAr ? 'المرجع المالي' : 'Payment Ref' }}</span><span class="font-bold ltr-num">{{ $order->payment_reference ?? '—' }}</span></div>
            <div class="flex justify-between gap-2"><span class="text-slate-500">{{ $isAr ? 'اسم المانح' : 'Donor Name' }}</span><span class="font-bold">{{ $order->donor_name ?? '—' }}</span></div>
            <div class="flex justify-between gap-2"><span class="text-slate-500">{{ $isAr ? 'البريد الإلكتروني' : 'Email' }}</span><span class="font-bold ltr-num">{{ $order->donor_email ?? '—' }}</span></div>
            <div class="flex justify-between gap-2"><span class="text-slate-500">{{ $isAr ? 'إخفاء اسم المرسل' : 'Hide Sender' }}</span><span class="font-bold">{{ $order->hide_sender ? ($isAr ? 'نعم (صدقة خفية)' : 'Yes (Discreet)') : ($isAr ? 'لا' : 'No') }}</span></div>
        </div>

        <div class="bg-white rounded-2xl border border-sanad-border p-5 space-y-2.5 shadow-sm">
            <div class="font-black text-sanad-primary text-sm border-b border-sanad-border pb-2.5">
                📍 {{ $isAr ? 'بيانات المستفيد والتوصيل' : 'Recipient & Delivery Info' }}
            </div>
            <div class="flex justify-between gap-2">
                <span class="text-slate-500">{{ $isAr ? 'نمط الإهداء' : 'Mode' }}</span>
                <span class="font-extrabold text-sanad-goldDark">{{ $order->isBlindPool() ? ($isAr ? 'أسرة موثقة (صدقة خفية)' : 'Verified Family (Discreet)') : ($isAr ? 'مستفيد محدد' : 'Specific Recipient') }}</span>
            </div>
            <div class="flex justify-between gap-2"><span class="text-slate-500">{{ $isAr ? 'المستفيد' : 'Recipient' }}</span><span class="font-bold">{{ $order->donorSafeRecipientLabel() }}</span></div>
            @if(!$order->isBlindPool() && $order->recipient_phone_encrypted)
                <div class="flex justify-between gap-2"><span class="text-slate-500">{{ $isAr ? 'رقم الجوال' : 'Mobile' }}</span><span class="font-bold ltr-num">{{ $order->recipient_phone_encrypted }}</span></div>
            @endif
            <div class="flex justify-between gap-2"><span class="text-slate-500">{{ $isAr ? 'المحافظة' : 'Governorate' }}</span><span class="font-bold">{{ $order->governorate?->localized('name') ?? '—' }}</span></div>
            @if($order->city)
                <div class="flex justify-between gap-2"><span class="text-slate-500">{{ $isAr ? 'المدينة' : 'City' }}</span><span class="font-bold">{{ $order->city->localized('name') }}</span></div>
            @endif
            @if(!$order->isBlindPool() && !empty($order->recipient_neighborhood))
                <div class="flex justify-between gap-2"><span class="text-slate-500">{{ $isAr ? 'الحي' : 'Neighborhood' }}</span><span class="font-bold">{{ $order->recipient_neighborhood }}</span></div>
            @endif
            @if(!$order->isBlindPool() && !empty($order->recipient_nearest_landmark))
                <div class="flex justify-between gap-2"><span class="text-slate-500">{{ $isAr ? 'أقرب معلم' : 'Nearest Landmark' }}</span><span class="font-bold">{{ $order->recipient_nearest_landmark }}</span></div>
            @endif
            @if($order->pickupPoint)
                <div class="flex justify-between gap-2"><span class="text-slate-500">{{ $isAr ? 'نقطة الاستلام' : 'Pickup Point' }}</span><span class="font-bold text-sanad-emerald">{{ $order->pickupPoint->localized('name') }}</span></div>
            @elseif(!$order->isBlindPool() && $order->recipient_address_encrypted)
                <div class="flex justify-between gap-2"><span class="text-slate-500">{{ $isAr ? 'وصف العنوان التفصيلي' : 'Detailed Address' }}</span><span class="font-semibold text-end">{{ $order->recipient_address_encrypted }}</span></div>
            @endif
        </div>
    </div>

    @if($order->gift_message)
        <div class="rounded-2xl bg-sanad-goldLight/60 border border-sanad-gold/40 p-5 text-xs sm:text-sm">
            <div class="font-extrabold text-sanad-goldDark mb-1">💌 {{ $isAr ? 'رسالة بطاقة الإهداء' : 'Gift Card Message' }}</div>
            <p class="text-slate-700 leading-relaxed">{{ $order->gift_message }}</p>
        </div>
    @endif

    <!-- Cancel Order Section (Available ONLY before Stage 2 / Preparation) with Custom Confirmation Modal -->
    @if($canCancel)
        <div x-data="{ showCancelModal: false }">
            <div class="bg-white rounded-2xl border border-red-200 p-5 flex flex-wrap items-center justify-between gap-4 shadow-sm">
                <div>
                    <div class="text-sm font-black text-red-700">{{ $isAr ? 'إلغاء الطلب' : 'Cancel Order' }}</div>
                    <p class="text-xs text-slate-500 mt-0.5">
                        {{ $isAr ? 'يمكنك إلغاء الطلب الآن طالما لم ينتقل بعد إلى المرحلة الثانية (تم التجهيز)، وسيُعاد المبلغ تلقائياً إلى رصيد حسابك.' : 'You may cancel this order before Stage 2 (Preparation) and the amount will be credited back to your balance.' }}
                    </p>
                </div>
                <button type="button"
                        @click="showCancelModal = true"
                        class="px-6 py-2.5 rounded-xl bg-red-600 text-white text-xs sm:text-sm font-extrabold hover:bg-red-700 transition shadow-sm">
                    ✕ {{ $isAr ? 'إلغاء الطلب' : 'Cancel Order' }}
                </button>
            </div>

            <!-- Custom Styled Cancel Confirmation Popup Modal -->
            <div x-show="showCancelModal"
                 x-cloak
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 @keydown.escape.window="showCancelModal = false"
                 @click.self="showCancelModal = false"
                 class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm"
                 role="dialog" aria-modal="true">
                <div x-show="showCancelModal"
                     x-transition:enter="transition ease-out duration-250"
                     x-transition:enter-start="opacity-0 scale-95 translate-y-4"
                     x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                     x-transition:leave="transition ease-in duration-150"
                     x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                     x-transition:leave-end="opacity-0 scale-95 translate-y-2"
                     class="bg-white rounded-3xl border border-red-200 shadow-2xl max-w-md w-full p-6 space-y-5">
                    <div class="flex items-start gap-3.5">
                        <div class="w-12 h-12 rounded-2xl bg-red-50 border border-red-200 text-red-600 flex items-center justify-center shrink-0">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <h3 class="text-base sm:text-lg font-black text-red-700">
                                {{ $isAr ? 'تأكيد إلغاء الطلب' : 'Confirm Order Cancellation' }}
                            </h3>
                            <p class="text-xs sm:text-sm text-slate-600 mt-1 leading-relaxed">
                                {{ $isAr ? 'هل أنت متأكد من رغبتك في إلغاء الطلب رقم' : 'Are you sure you want to cancel order' }}
                                <strong class="text-sanad-primary ltr-num">#{{ $order->order_number }}</strong>{{ $isAr ? '؟' : '?' }}
                            </p>
                        </div>
                    </div>

                    <div class="rounded-2xl bg-sanad-emeraldLight/70 border border-sanad-emerald/30 px-4 py-3 text-xs font-bold text-sanad-emeraldDark">
                        💰 {{ $isAr
                            ? 'ملاحظة: سيتم إعادة قيمة الطلب المدفوعة تلقائياً إلى رصيد حسابك المتاح لتتمكن من الشراء به مجدداً في أي وقت.'
                            : 'Note: The paid amount will be automatically credited back to your available account balance.' }}
                    </div>

                    <div class="flex items-center justify-end gap-2.5 pt-2 border-t border-sanad-border">
                        <button type="button"
                                @click="showCancelModal = false"
                                class="px-5 py-2.5 rounded-xl border border-sanad-border bg-sanad-surface text-xs sm:text-sm font-extrabold text-slate-600 hover:border-sanad-primary hover:text-sanad-primary transition">
                            {{ $isAr ? 'تراجع' : 'Keep Order' }}
                        </button>
                        <form method="POST" action="{{ route('customer.orders.cancel', $order) }}">
                            @csrf
                            <button type="submit"
                                    class="px-5 py-2.5 rounded-xl bg-red-600 text-white text-xs sm:text-sm font-extrabold hover:bg-red-700 transition shadow-sm">
                                ✕ {{ $isAr ? 'نعم، تأكيد إلغاء الطلب' : 'Yes, Cancel Order' }}
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @elseif(!$isDelivered && !$isCancelled)
        <div class="rounded-2xl bg-slate-50 border border-sanad-border px-5 py-4 text-xs text-slate-500 font-semibold">
            ℹ {{ $isAr ? 'خيار إلغاء الطلب غير متاح حالياً نظراً لانتقال الطلب إلى مرحلة التجهيز / التوصيل.' : 'Order cancellation is no longer available because preparation/delivery has already started.' }}
        </div>
    @endif
</div>
@endsection
