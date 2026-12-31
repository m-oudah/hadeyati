@php $isAr = app()->getLocale() === 'ar'; @endphp
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ $isAr ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <link rel="icon" type="image/png" href="{{ asset('images/logo-hadeyati.png') }}?v=4">
    <title>{{ $isAr ? 'كشف حساب — ' : 'Account Statement — ' }}{{ $account->name }}</title>
    @if(file_exists(public_path('vendor/fonts/cairo.css')))
        <link rel="stylesheet" href="{{ asset('vendor/fonts/cairo.css') }}">
    @else
        <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800;900&display=swap" rel="stylesheet">
    @endif
    <style>
        * { box-sizing: border-box; font-family: 'Cairo', sans-serif; }
        body { background: #F8FAFC; color: #1E293B; margin: 0; padding: 24px; }
        .actions { max-width: 900px; margin: 0 auto 16px; display: flex; justify-content: flex-end; gap: 10px; }
        .btn { padding: 10px 22px; border-radius: 12px; border: none; font-weight: 800; font-size: 13px; cursor: pointer; text-decoration: none; }
        .btn-primary { background: #0F6A5F; color: #FFFFFF; }
        .btn-light { background: #FFFFFF; color: #1E293B; border: 1px solid #CBD5E1; }
        .sheet { max-width: 900px; margin: 0 auto; background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 20px; overflow: hidden; box-shadow: 0 12px 32px rgba(15,106,95,0.08); }
        .header { background: linear-gradient(120deg, #083D37, #0F6A5F); color: #FFFFFF; padding: 24px 30px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px; }
        .brand { font-size: 22px; font-weight: 900; }
        .brand span { color: #EA7226; }
        .body { padding: 24px 30px; }
        .info-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 14px; margin-bottom: 20px; }
        .card { background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 14px; padding: 14px 18px; font-size: 12.5px; }
        .card .k { color: #64748B; font-size: 11px; font-weight: 700; }
        .card .v { color: #0F6A5F; font-size: 14px; font-weight: 900; margin-top: 2px; }
        .kpis { display: grid; grid-template-columns: repeat(4, 1fr); gap: 12px; margin-bottom: 20px; text-align: center; }
        .kpi { background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 14px; padding: 12px; }
        .kpi.highlight { background: #FFF4EC; border-color: rgba(234,114,38,0.45); }
        .kpi .k { font-size: 11px; color: #64748B; font-weight: 700; }
        .kpi .v { font-size: 16px; font-weight: 900; margin-top: 4px; }
        table { width: 100%; border-collapse: collapse; font-size: 12.5px; }
        th { background: #E6F4F1; color: #0A4D45; text-align: start; padding: 10px 12px; font-weight: 800; border-bottom: 1px solid #CBD5E1; }
        td { padding: 10px 12px; border-bottom: 1px solid #E2E8F0; }
        .ltr { direction: ltr; unicode-bidi: isolate; display: inline-block; }
        td.ltr, th.ltr { display: table-cell; }
        .text-center { text-align: center; }
        .red { color: #DC2626; font-weight: 800; }
        .green { color: #0F6A5F; font-weight: 800; }
        .signatures { display: grid; grid-template-columns: repeat(2, 1fr); gap: 18px; margin-top: 28px; padding-top: 16px; border-top: 1px dashed #CBD5E1; text-align: center; font-size: 12px; }
        .sig-box { border: 1px solid #E2E8F0; border-radius: 12px; padding: 14px; min-height: 76px; display: flex; flex-direction: column; justify-content: space-between; }
        .footer { background: #F8FAFC; border-top: 1px solid #E2E8F0; padding: 14px 30px; font-size: 11px; color: #64748B; display: flex; justify-content: space-between; flex-wrap: wrap; gap: 10px; }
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
        <button onclick="window.print()" class="btn btn-primary">🖨 {{ $isAr ? 'طباعة كشف الحساب / حفظ PDF' : 'Print / Save PDF' }}</button>
        <button onclick="window.close()" class="btn btn-light">{{ $isAr ? 'إغلاق' : 'Close' }}</button>
    </div>

    <div class="sheet">
        <div class="header">
            <div style="display:flex; align-items:center; gap:14px;">
                <div style="width:50px; height:50px; border-radius:14px; background:#FFFFFF; padding:4px; display:flex; align-items:center; justify-content:center; flex-shrink:0;">
                    <img src="{{ asset('images/logo-hadeyati.png') }}?v=4" alt="هديتي" style="width:100%; height:100%; object-fit:contain;">
                </div>
                <div>
                    <div class="brand">{{ $isAr ? 'منصة هديتي' : 'Hadeyati' }}<span>.</span></div>
                    <div style="font-size:12px; opacity:0.88;">{{ $isAr ? 'كشف حساب مالي تفصيلي (بالشيكل ₪)' : 'Detailed Financial Account Statement (NIS ₪)' }}</div>
                </div>
            </div>
            <div style="text-align: end; font-size: 12px;">
                <div style="font-weight:900; font-size:14px;">{{ $account->shortTypeLabel($isAr) }}</div>
                <div style="opacity:0.85; margin-top:4px;" class="ltr">{{ now()->format('Y-m-d H:i') }}</div>
            </div>
        </div>

        <div class="body">
            <!-- Account Information -->
            <div class="info-grid">
                <div class="card">
                    <div class="k">{{ $isAr ? 'اسم التاجر / الموزع المعتمد' : 'Merchant / Distributor' }}</div>
                    <div class="v">{{ $account->name }}</div>
                    <div style="font-size:11.5px; color:#475569; margin-top:3px;">{{ $account->typeLabel($isAr) }}</div>
                </div>
                <div class="card">
                    <div class="k">{{ $isAr ? 'بيانات التواصل والموقع' : 'Contact & Location' }}</div>
                    <div class="v ltr">{{ $account->phone ?: '—' }}</div>
                    <div style="font-size:11.5px; color:#475569; margin-top:3px;">
                        {{ implode(' — ', array_filter([$account->governorate?->localized('name'), $account->address])) ?: '—' }}
                    </div>
                </div>
                <div class="card">
                    <div class="k">{{ $isAr ? 'فترة كشف الحساب' : 'Statement Period' }}</div>
                    <div class="v">
                        @if($dateFrom || $dateTo)
                            <span class="ltr">{{ $dateFrom ?: '…' }} → {{ $dateTo ?: '…' }}</span>
                        @else
                            {{ $isAr ? 'كامل الحركات المسجّلة' : 'All Recorded Transactions' }}
                        @endif
                    </div>
                </div>
            </div>

            <!-- 4 KPI Summary -->
            <div class="kpis">
                <div class="kpi">
                    <div class="k">{{ $isAr ? 'الرصيد الافتتاحي' : 'Opening Balance' }}</div>
                    <div class="v ltr">₪{{ number_format($openingBalance, 2) }}</div>
                </div>
                <div class="kpi">
                    <div class="k">{{ $isAr ? 'إجمالي المستحقات (+)' : 'Total Charges (+)' }}</div>
                    <div class="v ltr" style="color:#0F6A5F;">₪{{ number_format($periodCharges, 2) }}</div>
                </div>
                <div class="kpi">
                    <div class="k">{{ $isAr ? 'إجمالي الدفعات (−)' : 'Total Payments (−)' }}</div>
                    <div class="v ltr" style="color:#147D70;">₪{{ number_format($periodPayments, 2) }}</div>
                </div>
                <div class="kpi highlight">
                    <div class="k">{{ $isAr ? 'الرصيد المتبقي للدفع' : 'Closing Balance Due' }}</div>
                    <div class="v ltr" style="color:{{ $closingBalance > 0 ? '#DC2626' : '#0F6A5F' }};">₪{{ number_format($closingBalance, 2) }}</div>
                </div>
            </div>

            <!-- Transactions Table -->
            <table>
                <thead>
                    <tr>
                        <th>{{ $isAr ? 'التاريخ' : 'Date' }}</th>
                        <th>{{ $isAr ? 'البيان / طريقة الدفع / المرجع' : 'Description / Method / Ref' }}</th>
                        <th class="text-center">{{ $isAr ? 'مستحق (+)' : 'Charge (+)' }}</th>
                        <th class="text-center">{{ $isAr ? 'مدفوع (−)' : 'Payment (−)' }}</th>
                        <th class="text-center">{{ $isAr ? 'الرصيد التراكمي' : 'Balance' }}</th>
                    </tr>
                </thead>
                <tbody>
                    <tr style="background:#F8FAFC; font-weight:700;">
                        <td>—</td>
                        <td>{{ $isAr ? 'رصيد افتتاحي / مرحّل' : 'Opening Balance' }}</td>
                        <td class="text-center">—</td>
                        <td class="text-center">—</td>
                        <td class="text-center ltr" style="font-weight:900;">₪{{ number_format($openingBalance, 2) }}</td>
                    </tr>
                    @forelse($rows as $row)
                        @php
                            $tx = $row['tx'];
                            $isPay = $tx->type === \App\Models\MerchantTransaction::TYPE_PAYMENT;
                        @endphp
                        <tr>
                            <td style="font-weight:700; white-space:nowrap; text-align:start;"><span class="ltr">{{ $tx->transaction_date?->format('Y-m-d') }}</span></td>
                            <td>
                                <div style="font-weight:800;">{{ $tx->description }}</div>
                                <div style="font-size:11px; color:#64748B;">
                                    @if($tx->payment_method) {{ $tx->paymentMethodLabel($isAr) }} @endif
                                    @if($tx->reference_no) • #{{ $tx->reference_no }} @endif
                                    @if($tx->notes) • {{ $tx->notes }} @endif
                                </div>
                            </td>
                            <td class="text-center ltr {{ !$isPay ? 'red' : '' }}">
                                {{ !$isPay ? ('₪' . number_format((float) $tx->amount_nis, 2)) : '—' }}
                            </td>
                            <td class="text-center ltr {{ $isPay ? 'green' : '' }}">
                                {{ $isPay ? ('₪' . number_format((float) $tx->amount_nis, 2)) : '—' }}
                            </td>
                            <td class="text-center ltr" style="font-weight:900; color:#0F6A5F;">
                                ₪{{ number_format($row['running_balance'], 2) }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center" style="padding:24px; color:#94A3B8;">
                                {{ $isAr ? 'لا توجد حركات مالية مسجّلة خلال هذه الفترة.' : 'No transactions recorded in this period.' }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <!-- Signatures -->
            <div class="signatures">
                <div class="sig-box">
                    <div style="font-weight:800; color:#0F6A5F;">{{ $isAr ? 'إدارة الحسابات — منصة هديتي' : 'Accounts Department — Hadeyati' }}</div>
                    <div style="color:#94A3B8; font-size:11px;">{{ $isAr ? 'التوقيع والختم' : 'Signature & Stamp' }}</div>
                </div>
                <div class="sig-box">
                    <div style="font-weight:800; color:#0F6A5F;">{{ $isAr ? 'توقيع التاجر / الموزع المعتمد' : 'Merchant / Distributor Signature' }}</div>
                    <div style="color:#64748B; font-size:11px;">{{ $account->name }}</div>
                </div>
            </div>
        </div>

        <div class="footer">
            <span>{{ $isAr ? 'منصة هديتي (Hadeyati.com) — إدارة الحسابات والتسويات المالية' : 'Hadeyati (Hadeyati.com) — Accounts & Financial Settlements' }}</span>
            <span class="ltr">{{ now()->format('Y-m-d H:i') }}</span>
        </div>
    </div>
</body>
</html>
