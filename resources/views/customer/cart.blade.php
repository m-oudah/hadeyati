@extends('layouts.dashboard')

@section('content')
@php
    $isAr = app()->getLocale() === 'ar';
    $unpaidTotalNis = round((float) $unpaidItems->sum('subtotal_usd') * $nisRate, 2);
@endphp

<div class="space-y-6">
    <!-- Cart KPIs (Matching Customer Dashboard Cards) -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white rounded-2xl border border-sanad-border p-5">
            <div class="text-xs font-bold text-slate-500">{{ $isAr ? 'أصناف بانتظار الدفع' : 'Unpaid Cart Items' }}</div>
            <div class="text-3xl font-black text-sanad-gold mt-1 ltr-num">{{ $unpaidItems->count() }}</div>
        </div>
        <div class="bg-white rounded-2xl border border-sanad-border p-5">
            <div class="text-xs font-bold text-slate-500">{{ $isAr ? 'إجمالي قيمة السلة (شيكل)' : 'Cart Total (NIS)' }}</div>
            <div class="text-3xl font-black text-sanad-primary mt-1 ltr-num">₪{{ number_format($unpaidTotalNis, 2) }}</div>
        </div>
        <div class="bg-white rounded-2xl border border-sanad-border p-5">
            <div class="text-xs font-bold text-slate-500">{{ $isAr ? 'تم إتمام دفعها مؤخراً' : 'Recently Paid' }}</div>
            <div class="text-3xl font-black text-sanad-emerald mt-1 ltr-num">{{ $paidItems->count() }}</div>
        </div>
    </div>

    <!-- Unpaid Cart Items Table ("لم يتم الدفع") -->
    <div class="bg-white rounded-2xl border border-sanad-border overflow-hidden shadow-sm">
        <div class="px-6 py-4 border-b border-sanad-border flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-2">
                <span class="font-extrabold text-sanad-primary text-sm">
                    🛒 {{ $isAr ? 'سلة المشتريات — بانتظار استكمال الدفع' : 'Shopping Cart — Pending Payment' }}
                </span>
                <span class="text-xs font-bold text-slate-400 ltr-num">({{ $unpaidItems->count() }})</span>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                @if($unpaidItems->isNotEmpty())
                    <a href="{{ route('gift.checkout', ['from_bag' => 1]) }}"
                       class="px-4 py-2 rounded-xl bg-sanad-emerald text-white text-xs font-extrabold hover:bg-sanad-emeraldDark transition shadow-sm">
                        🎁 {{ $isAr ? 'استكمال الدفع لجميع الأصناف معاً' : 'Checkout All Items Together' }}
                    </a>
                @endif
                <a href="{{ route('gifts.index') }}"
                   class="px-4 py-2 rounded-xl bg-sanad-gold text-white text-xs font-extrabold hover:bg-sanad-goldDark transition shadow-sm">
                    + {{ $isAr ? 'تصفح السلال والأصناف' : 'Browse Gifts' }}
                </a>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-xs sm:text-sm">
                <thead class="bg-sanad-surface text-xs text-slate-500">
                    <tr>
                        <th class="px-4 py-3 text-start">{{ $isAr ? 'الصنف / السلة' : 'Basket / Item' }}</th>
                        <th class="px-4 py-3 text-center">{{ $isAr ? 'الكمية' : 'Qty' }}</th>
                        <th class="px-4 py-3 text-center">{{ $isAr ? 'الإجمالي (شيكل)' : 'Subtotal (NIS)' }}</th>
                        <th class="px-4 py-3 text-start">{{ $isAr ? 'تاريخ الإضافة' : 'Added Date' }}</th>
                        <th class="px-4 py-3 text-center">{{ $isAr ? 'الحالة' : 'Status' }}</th>
                        <th class="px-4 py-3 text-end">{{ $isAr ? 'إجراءات' : 'Actions' }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-sanad-border">
                    @forelse($unpaidItems as $cartItem)
                        @php
                            $item = $cartItem->item;
                            $img = $item?->imageUrl() ?? asset('images/fallback-basket.jpg');
                            $subtotalNis = round((float) $cartItem->subtotal_usd * $nisRate, 2);
                        @endphp
                        <tr class="hover:bg-sanad-surface/50 transition">
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-3">
                                    <img src="{{ $img }}" alt="{{ $item?->localized('name') ?? '' }}"
                                         onerror="this.onerror=null;this.src='{{ asset('images/fallback-basket.jpg') }}'"
                                         class="w-12 h-12 rounded-xl object-cover border border-sanad-border shrink-0 bg-sanad-surface">
                                    <div>
                                        <div class="font-extrabold text-sanad-primary">
                                            {{ $item?->localized('name') ?? ($isAr ? 'صنف محذوف' : 'Item') }}
                                        </div>
                                        @php
                                            $stepNum = max(1, min(5, (int) ($cartItem->current_step ?? 1)));
                                            $stepLabel = match($stepNum) {
                                                1 => $isAr ? 'تخصيص السلة' : 'Customize Basket',
                                                2 => $isAr ? 'بيانات المستفيد' : 'Recipient',
                                                3 => $isAr ? 'عنوان التسليم' : 'Delivery Address',
                                                4 => $isAr ? 'طريقة التغليف' : 'Packaging',
                                                5 => $isAr ? 'الدفع والتأكيد' : 'Payment',
                                                default => $isAr ? 'تخصيص السلة' : 'Customize Basket',
                                            };
                                        @endphp
                                        <div class="text-[11px] text-slate-400 font-semibold mt-0.5">
                                            {{ $isAr ? "توقّفت عند الخطوة {$stepNum}: {$stepLabel}" : "Saved at Step {$stepNum}: {$stepLabel}" }}
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3 text-center font-black text-sanad-primary ltr-num">
                                × {{ $cartItem->quantity }}
                            </td>
                            <td class="px-4 py-3 text-center font-black text-sanad-emerald ltr-num">
                                ₪{{ number_format($subtotalNis, 2) }}
                            </td>
                            <td class="px-4 py-3 text-xs font-semibold text-slate-500 ltr-num whitespace-nowrap">
                                {{ $cartItem->updated_at?->format('Y-m-d H:i') }}
                            </td>
                            <td class="px-4 py-3 text-center">
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-sanad-goldLight text-sanad-goldDark text-xs font-extrabold">
                                    ● {{ $isAr ? 'لم يتم الدفع' : 'Unpaid' }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-end">
                                <div class="inline-flex items-center gap-2">
                                    @if($item && $item->is_active)
                                        <a href="{{ route('gift.checkout', ['item' => $item->slug, 'cart_item' => $cartItem->id]) }}"
                                           class="px-3.5 py-1.5 rounded-xl bg-sanad-gold text-white text-xs font-extrabold hover:bg-sanad-goldDark transition shadow-sm">
                                            💳 {{ $isAr ? 'استكمال الدفع' : 'Complete Payment' }}
                                        </a>
                                    @endif
                                    <form method="POST" action="{{ route('cart.destroy', $cartItem) }}"
                                          onsubmit="return confirm('{{ $isAr ? 'هل تريد حذف هذا الصنف من سلة المشتريات؟' : 'Remove this item from your cart?' }}');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="px-3 py-1.5 rounded-xl border border-red-200 bg-red-50 text-red-600 text-xs font-extrabold hover:bg-red-600 hover:text-white transition">
                                            ✕ {{ $isAr ? 'حذف' : 'Remove' }}
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-10 text-center text-slate-400 text-xs space-y-2">
                                <div>{{ $isAr ? 'سلة المشتريات فارغة حالياً — أي صنف تبدأ إهداءه سيُحفظ هنا بحالة «لم يتم الدفع».' : 'Your shopping cart is empty.' }}</div>
                                <a href="{{ route('gifts.index') }}"
                                   class="inline-block px-4 py-2 rounded-xl bg-sanad-gold text-white font-extrabold">
                                    🎁 {{ $isAr ? 'تصفح السلال والأصناف' : 'Browse Gifts' }}
                                </a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Recently Completed Purchases from Cart -->
    @if($paidItems->isNotEmpty())
        <div class="bg-white rounded-2xl border border-sanad-border overflow-hidden shadow-sm">
            <div class="px-6 py-4 border-b border-sanad-border font-extrabold text-sanad-emeraldDark text-sm">
                ✓ {{ $isAr ? 'طلبات تم إتمام دفعها مؤخراً' : 'Recently Paid Items' }}
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-xs sm:text-sm">
                    <thead class="bg-sanad-surface text-xs text-slate-500">
                        <tr>
                            <th class="px-4 py-3 text-start">{{ $isAr ? 'رقم الطلب' : 'Order #' }}</th>
                            <th class="px-4 py-3 text-start">{{ $isAr ? 'الصنف / السلة' : 'Basket / Item' }}</th>
                            <th class="px-4 py-3 text-center">{{ $isAr ? 'القيمة (شيكل)' : 'Amount (NIS)' }}</th>
                            <th class="px-4 py-3 text-center">{{ $isAr ? 'الحالة' : 'Status' }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-sanad-border">
                        @foreach($paidItems as $paid)
                            <tr class="hover:bg-sanad-surface/50 transition">
                                <td class="px-4 py-3">
                                    @if($paid->order)
                                        <a href="{{ route('customer.orders.show', $paid->order) }}"
                                           class="font-extrabold text-sanad-primary hover:text-sanad-gold hover:underline ltr-num">
                                            #{{ $paid->order->order_number }}
                                        </a>
                                    @else
                                        <span class="text-slate-400">—</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 font-bold text-sanad-slate">{{ $paid->item?->localized('name') ?? '—' }}</td>
                                <td class="px-4 py-3 text-center font-black text-sanad-primary ltr-num">
                                    ₪{{ number_format(round((float) $paid->subtotal_usd * $nisRate, 2), 2) }}
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <span class="px-2.5 py-1 rounded-full bg-sanad-emeraldLight text-sanad-emerald text-xs font-extrabold">
                                        ✓ {{ $isAr ? 'تم الدفع' : 'Paid' }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</div>
@endsection
