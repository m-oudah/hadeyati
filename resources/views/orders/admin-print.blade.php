@php
    $isAr = app()->getLocale() === 'ar';
    $fmtNis = fn ($usd) => '₪' . number_format(round((float) $usd * $nisRate, 2), 2);
    $statusLabel = match($order->delivery_status) {
        'delivered_otp', 'delivered_exception' => $isAr ? 'تم التسليم الكامل' : 'Fully Delivered',
        'out_for_delivery' => $isAr ? 'مع الموزع / قيد التوصيل' : 'Out for Delivery',
        'assigned' => $isAr ? 'تم التجهيز — بانتظار الموزع' : 'Prepared — Awaiting Dispatch',
        'cancelled' => $isAr ? 'ملغى' : 'Cancelled',
        default => $isAr ? 'طلب جديد / قيد التجهيز' : 'Pending Preparation',
    };
    $statusColor = match($order->delivery_status) {
        'delivered_otp', 'delivered_exception' => '#147D70',
        'out_for_delivery' => '#EA7226',
        'assigned' => '#0284C7',
        'cancelled' => '#DC2626',
        default => '#0F6A5F',
    };
@endphp
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ $isAr ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <link rel="icon" type="image/png" href="{{ asset('images/logo-hadeyati.png') }}?v=4">
    <title>{{ $isAr ? 'نموذج طباعة الطلب — ' : 'Order Print Sheet — ' }}{{ $order->order_number }}</title>
    @if(file_exists(public_path('vendor/fonts/cairo.css')))
        <link rel="stylesheet" href="{{ asset('vendor/fonts/cairo.css') }}">
    @else
        <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800;900&display=swap" rel="stylesheet">
    @endif
    <style>
        * { box-sizing: border-box; font-family: 'Cairo', sans-serif; }
        body { background: #F8FAFC; color: #1E293B; margin: 0; padding: 24px; }
        .sheet { max-width: 860px; margin: 0 auto; background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 20px; overflow: hidden; box-shadow: 0 12px 32px rgba(15,106,95,0.08); }
        .header { background: linear-gradient(120deg, #083D37, #0F6A5F); color: #FFFFFF; padding: 24px 30px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px; }
        .brand { font-size: 22px; font-weight: 900; }
        .brand span { color: #EA7226; }
        .status-pill { display: inline-block; padding: 6px 14px; border-radius: 999px; font-size: 12px; font-weight: 800; color: #FFFFFF; }
        .body { padding: 24px 30px; }
        .ops-banner { background: #FFF4EC; border: 1.5px solid rgba(234,114,38,0.45); border-radius: 16px; padding: 16px 20px; margin-bottom: 20px; }
        .ops-banner h3 { margin: 0 0 10px 0; font-size: 14px; color: #C95B16; font-weight: 900; }
        .ops-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 12px; font-size: 12.5px; }
        .ops-item { background: #FFFFFF; border: 1px solid #F1E3D8; border-radius: 10px; padding: 10px 12px; }
        .ops-item .k { color: #64748B; font-size: 11px; font-weight: 700; display: block; }
        .ops-item .v { color: #0F6A5F; font-size: 13px; font-weight: 900; margin-top: 2px; display: block; }
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 16px; margin-bottom: 20px; }
        .card { background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 14px; padding: 16px 18px; }
        .card h3 { margin: 0 0 10px 0; font-size: 14px; color: #0F6A5F; font-weight: 900; border-bottom: 1px solid #E2E8F0; padding-bottom: 8px; }
        .row { display: flex; justify-content: space-between; gap: 12px; font-size: 12.5px; margin-bottom: 6px; }
        .label { color: #64748B; font-weight: 600; }
        .val { font-weight: 800; color: #1E293B; text-align: end; }
        .ltr { direction: ltr; unicode-bidi: isolate; display: inline-block; }
        td.ltr, th.ltr { display: table-cell; }
        table { width: 100%; border-collapse: collapse; margin-top: 8px; font-size: 12.5px; }
        th { background: #E6F4F1; color: #0A4D45; text-align: start; padding: 10px 12px; font-weight: 800; }
        td { padding: 10px 12px; border-bottom: 1px solid #E2E8F0; }
        .chip { display: inline-block; padding: 2px 8px; border-radius: 6px; background: #F1F5F9; border: 1px solid #E2E8F0; font-size: 11px; font-weight: 700; color: #475569; margin: 4px 4px 0 0; }
        .totals { margin-top: 16px; max-width: 340px; margin-inline-start: auto; background: #FFF4EC; border: 1px solid rgba(234,114,38,0.4); border-radius: 14px; padding: 14px 18px; }
        .totals .grand { border-top: 1px solid rgba(234,114,38,0.35); padding-top: 10px; margin-top: 8px; font-size: 16px; font-weight: 900; color: #0F6A5F; }
        .signatures { display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; margin-top: 24px; padding-top: 16px; border-top: 1px dashed #CBD5E1; font-size: 12px; text-align: center; }
        .sig-box { border: 1px solid #E2E8F0; border-radius: 12px; padding: 12px; min-height: 76px; display: flex; flex-direction: column; justify-content: space-between; }
        .footer { background: #F8FAFC; border-top: 1px solid #E2E8F0; padding: 14px 30px; font-size: 11px; color: #64748B; display: flex; justify-content: space-between; flex-wrap: wrap; gap: 10px; }
        .actions { max-width: 860px; margin: 0 auto 16px; display: flex; justify-content: flex-end; gap: 10px; }
        .btn { padding: 10px 22px; border-radius: 12px; border: none; font-weight: 800; font-size: 13px; cursor: pointer; text-decoration: none; }
        .btn-primary { background: #0F6A5F; color: #FFFFFF; }
        .btn-light { background: #FFFFFF; color: #1E293B; border: 1px solid #CBD5E1; }
        @page { size: A4; margin: 0; }
        @media print {
            html, body { background: #FFFFFF; margin: 0; padding: 10mm; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            .actions { display: none !important; }
            .sheet { box-shadow: none; border: 1px solid #E2E8F0; max-width: 100%; }
        }
    </style>
</head>
<body>
    <div class="actions">
        <button onclick="window.print()" class="btn btn-primary">🖨 {{ $isAr ? 'طباعة الطلب / حفظ PDF' : 'Print Order / Save PDF' }}</button>
        <button onclick="window.close()" class="btn btn-light">{{ $isAr ? 'إغلاق' : 'Close' }}</button>
    </div>

    <div class="sheet">
        <!-- Header -->
        <div class="header">
            <div style="display:flex; align-items:center; gap:14px;">
                <div style="width:50px; height:50px; border-radius:14px; background:#FFFFFF; padding:4px; display:flex; align-items:center; justify-content:center; flex-shrink:0;">
                    <img src="{{ asset('images/logo-hadeyati.png') }}?v=4" alt="هديتي" style="width:100%; height:100%; object-fit:contain;">
                </div>
                <div>
                    <div class="brand">{{ $isAr ? 'منصة هديتي' : 'Hadeyati' }}<span>.</span></div>
                    <div style="font-size:12px; opacity:0.88;">{{ $isAr ? 'نموذج طباعة تفاصيل الطلب والتوزيع الميداني' : 'Order Operations & Distribution Print Sheet' }}</div>
                </div>
            </div>
            <div style="text-align: end;">
                <span class="status-pill" style="background: {{ $statusColor }};">{{ $statusLabel }}</span>
                <div style="font-size:14px; margin-top:6px; font-weight:900;" class="ltr">{{ $order->order_number }}</div>
            </div>
        </div>

        <div class="body">
            <!-- Operations, Status & Assigned Distributor Summary -->
            <div class="ops-banner">
                <h3>📦 {{ $isAr ? 'حالة الطلب وبيانات الإسناد والتسليم' : 'Order Status, Distributor Assignment & Delivery Details' }}</h3>
                <div class="ops-grid">
                    <div class="ops-item">
                        <span class="k">{{ $isAr ? 'حالة الطلب الحالية' : 'Current Status' }}</span>
                        <span class="v" style="color: {{ $statusColor }};">{{ $statusLabel }}</span>
                    </div>
                    <div class="ops-item">
                        <span class="k">{{ $isAr ? 'الموزع / المتجر المسند له' : 'Assigned Store / Distributor' }}</span>
                        <span class="v">{{ $order->distributor?->name ?? ($isAr ? 'لم يتم الإسناد بعد' : 'Not Assigned Yet') }}</span>
                    </div>
                    <div class="ops-item">
                        <span class="k">{{ $isAr ? 'جوال الموزع / المتجر' : 'Distributor Phone' }}</span>
                        <span class="v ltr">{{ $order->distributor?->phone ?? '—' }}</span>
                    </div>
                    <div class="ops-item">
                        <span class="k">{{ $isAr ? 'تاريخ التسليم الفعلي' : 'Delivered At' }}</span>
                        <span class="v ltr">{{ $order->delivered_at?->format('Y-m-d H:i') ?? ($isAr ? 'قيد التسليم' : 'Pending') }}</span>
                    </div>
                </div>
            </div>

            <!-- Donor & Recipient Details -->
            <div class="grid">
                <div class="card">
                    <h3>💳 {{ $isAr ? 'بيانات الطلب والمانح' : 'Order & Donor Info' }}</h3>
                    <div class="row"><span class="label">{{ $isAr ? 'رقم الطلب' : 'Order #' }}</span><span class="val ltr">{{ $order->order_number }}</span></div>
                    <div class="row"><span class="label">{{ $isAr ? 'تاريخ الطلب' : 'Created At' }}</span><span class="val ltr">{{ $order->created_at?->format('Y-m-d H:i') }}</span></div>
                    <div class="row"><span class="label">{{ $isAr ? 'حالة الدفع' : 'Payment Status' }}</span><span class="val">{{ $order->payment_status === 'paid' ? ($isAr ? 'مدفوع ومؤكد' : 'Paid') : $order->payment_status }}</span></div>
                    <div class="row"><span class="label">{{ $isAr ? 'بوابة الدفع' : 'Gateway' }}</span><span class="val">{{ $order->payment_gateway === 'jawwal_pay' ? ($isAr ? 'جوال بي (Jawwal Pay)' : 'Jawwal Pay') : ($isAr ? 'البطاقة البنكية (Stripe)' : 'Bank Card (Stripe)') }}</span></div>
                    <div class="row"><span class="label">{{ $isAr ? 'المرجع المالي' : 'Payment Ref' }}</span><span class="val ltr">{{ $order->payment_reference ?? '—' }}</span></div>
                    <div class="row"><span class="label">{{ $isAr ? 'اسم المانح' : 'Donor' }}</span><span class="val">{{ $order->donor_name ?? '—' }}</span></div>
                    <div class="row"><span class="label">{{ $isAr ? 'البريد الإلكتروني' : 'Email' }}</span><span class="val ltr">{{ $order->donor_email ?? '—' }}</span></div>
                    <div class="row"><span class="label">{{ $isAr ? 'إخفاء اسم المرسل' : 'Hide Sender' }}</span><span class="val">{{ $order->hide_sender ? ($isAr ? 'نعم (صدقة خفية)' : 'Yes') : ($isAr ? 'لا' : 'No') }}</span></div>
                </div>

                <div class="card">
                    <h3>📍 {{ $isAr ? 'بيانات المستلم وعنوان التسليم' : 'Recipient & Delivery Address' }}</h3>
                    <div class="row"><span class="label">{{ $isAr ? 'نمط الإهداء' : 'Mode' }}</span><span class="val">{{ $order->isBlindPool() ? ($isAr ? 'لا أعرف عائلة معينة' : 'Blind Pool') : ($isAr ? 'مستفيد محدد' : 'Specific Recipient') }}</span></div>
                    @if($order->isBlindPool() && $order->beneficiary)
                        <div class="row"><span class="label">{{ $isAr ? 'رمز الأسرة' : 'Family Code' }}</span><span class="val ltr">{{ $order->beneficiary->code }}</span></div>
                        <div class="row"><span class="label">{{ $isAr ? 'اسم المستلم' : 'Recipient Name' }}</span><span class="val">{{ $order->beneficiary->full_name_encrypted }}</span></div>
                        <div class="row"><span class="label">{{ $isAr ? 'رقم الجوال' : 'Mobile' }}</span><span class="val ltr">{{ $order->beneficiary->phone_encrypted }}</span></div>
                    @elseif($order->isBlindPool())
                        <div class="row"><span class="label">{{ $isAr ? 'العائلة' : 'Family' }}</span><span class="val">{{ $isAr ? 'بانتظار تعيين عائلة' : 'Pending Assignment' }}</span></div>
                    @else
                        <div class="row"><span class="label">{{ $isAr ? 'اسم المستلم' : 'Recipient Name' }}</span><span class="val">{{ $order->recipient_name_encrypted ?? '—' }}</span></div>
                        <div class="row"><span class="label">{{ $isAr ? 'رقم الجوال' : 'Mobile' }}</span><span class="val ltr">{{ $order->recipient_phone_encrypted ?? '—' }}</span></div>
                    @endif
                    <div class="row"><span class="label">{{ $isAr ? 'المحافظة' : 'Governorate' }}</span><span class="val">{{ $order->governorate?->localized('name') ?? '—' }}</span></div>
                    @if($order->city)
                        <div class="row"><span class="label">{{ $isAr ? 'المدينة / الحي' : 'City' }}</span><span class="val">{{ $order->city->localized('name') }}</span></div>
                    @endif
                    @if($order->pickupPoint)
                        <div class="row"><span class="label">{{ $isAr ? 'نقطة الاستلام' : 'Pickup Hub' }}</span><span class="val">{{ $order->pickupPoint->localized('name') }}</span></div>
                    @elseif($order->recipient_address_encrypted)
                        <div class="row"><span class="label">{{ $isAr ? 'العنوان التفصيلي' : 'Address' }}</span><span class="val">{{ $order->recipient_address_encrypted }}</span></div>
                    @endif
                    @if($order->verification)
                        <div class="row"><span class="label">{{ $isAr ? 'توثيق التسليم' : 'Verification' }}</span><span class="val">{{ $order->verification->verification_method }}</span></div>
                    @endif
                </div>
            </div>

            <!-- Items & Custom Basket Contents -->
            <h3 style="font-size:14px; color:#0F6A5F; font-weight:900; margin:0 0 8px 0;">
                🎁 {{ $isAr ? 'الأصناف والسلال المطلوب تجهيزها وتسليمها' : 'Items & Baskets to Prepare and Deliver' }}
            </h3>
            <table>
                <thead>
                    <tr>
                        <th>{{ $isAr ? 'الصنف / السلة ومكوناتها' : 'Item / Basket & Contents' }}</th>
                        <th style="text-align:center;">{{ $isAr ? 'الكمية' : 'Qty' }}</th>
                        <th style="text-align:end;">{{ $isAr ? 'سعر الوحدة' : 'Unit' }}</th>
                        <th style="text-align:end;">{{ $isAr ? 'الإجمالي' : 'Subtotal' }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($order->items as $ordItem)
                        <tr>
                            <td>
                                <div style="font-weight:800; color:#0F6A5F;">{{ $ordItem->localizedSnapshotName() }}</div>
                                @if(!empty($ordItem->custom_components_json) && is_array($ordItem->custom_components_json))
                                    <div>
                                        @foreach($ordItem->custom_components_json as $cc)
                                            <span class="chip">{{ $isAr ? ($cc['label_ar'] ?? '') : ($cc['label_en'] ?? '') }} × {{ $cc['qty'] ?? 1 }}</span>
                                        @endforeach
                                    </div>
                                @endif
                            </td>
                            <td style="text-align:center;" class="ltr">{{ $ordItem->quantity }}</td>
                            <td style="text-align:end;" class="ltr">{{ $fmtNis($ordItem->unit_price_usd_snapshot) }}</td>
                            <td style="text-align:end; font-weight:800;" class="ltr">{{ $fmtNis($ordItem->line_total_usd_snapshot) }}</td>
                        </tr>
                    @endforeach
                    @if($order->packaging)
                        <tr>
                            <td>{{ $isAr ? 'التغليف وبطاقة الإهداء: ' : 'Packaging & Card: ' }}{{ $isAr ? $order->packaging->packaging_name_ar_snapshot : $order->packaging->packaging_name_en_snapshot }}</td>
                            <td style="text-align:center;" class="ltr">1</td>
                            <td style="text-align:end;" class="ltr">{{ $fmtNis($order->packaging->price_usd_snapshot) }}</td>
                            <td style="text-align:end; font-weight:800;" class="ltr">{{ $fmtNis($order->packaging->price_usd_snapshot) }}</td>
                        </tr>
                    @endif
                </tbody>
            </table>

            @if($order->gift_message)
                <div class="card" style="margin-top:14px; background:#FFF4EC; border-color:rgba(234,114,38,0.35);">
                    <div style="font-size:12px; font-weight:800; color:#C95B16;">💌 {{ $isAr ? 'رسالة بطاقة الإهداء المرفقة:' : 'Attached Gift Card Message:' }}</div>
                    <div style="font-size:13px; margin-top:4px;">{{ $order->gift_message }}</div>
                </div>
            @endif

            <!-- Financial Totals (NIS) -->
            <div class="totals">
                <div class="row"><span class="label">{{ $isAr ? 'قيمة الأصناف' : 'Items Subtotal' }}</span><span class="val ltr">{{ $fmtNis($order->subtotal_usd) }}</span></div>
                <div class="row"><span class="label">{{ $isAr ? 'رسوم التغليف' : 'Packaging Fee' }}</span><span class="val ltr">{{ $fmtNis($order->packaging_fee_usd) }}</span></div>
                <div class="row"><span class="label">{{ $isAr ? 'رسوم التوصيل' : 'Delivery Fee' }}</span><span class="val ltr">{{ $fmtNis($order->delivery_fee_usd) }}</span></div>
                <div class="row grand">
                    <span>{{ $isAr ? 'الإجمالي النهائي' : 'Grand Total' }}</span>
                    <span class="ltr">{{ $fmtNis($order->total_usd) }}</span>
                </div>
            </div>

            <!-- Operational Signatures for Handover -->
            <div class="signatures">
                <div class="sig-box">
                    <div style="font-weight:800; color:#0F6A5F;">{{ $isAr ? 'إدارة منصة هديتي' : 'Hadeyati Admin' }}</div>
                    <div style="color:#94A3B8; font-size:11px;">{{ $isAr ? 'التوقيع / الختم' : 'Signature / Stamp' }}</div>
                </div>
                <div class="sig-box">
                    <div style="font-weight:800; color:#0F6A5F;">{{ $isAr ? 'توقيع الموزع / المتجر' : 'Distributor / Store' }}</div>
                    <div style="color:#64748B; font-size:11px;">{{ $order->distributor?->name ?? '....................' }}</div>
                </div>
                <div class="sig-box">
                    <div style="font-weight:800; color:#0F6A5F;">{{ $isAr ? 'تأكيد استلام المستفيد' : 'Recipient Confirmation' }}</div>
                    <div style="color:#94A3B8; font-size:11px;">{{ $isAr ? 'التاريخ / الملاحظات' : 'Date / Notes' }}</div>
                </div>
            </div>
        </div>

        <div class="footer">
            <span>{{ $isAr ? 'منصة هديتي (Hadeyati.com) — نموذج تشغيلي داخلي للطباعة والتسليم' : 'Hadeyati (Hadeyati.com) — Internal Order Print Sheet' }}</span>
            <span class="ltr">{{ now()->format('Y-m-d H:i') }}</span>
        </div>
    </div>
</body>
</html>
