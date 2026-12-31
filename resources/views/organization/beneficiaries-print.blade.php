@php $isAr = app()->getLocale() === 'ar'; @endphp
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ $isAr ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <link rel="icon" type="image/png" href="{{ asset('images/logo-hadeyati.png') }}?v=4">
    <title>{{ $isAr ? 'سجل مستفيدي المؤسسة — ' : 'Organization Beneficiaries Report — ' }}{{ $organizationName }}</title>
    @if(file_exists(public_path('vendor/fonts/cairo.css')))
        <link rel="stylesheet" href="{{ asset('vendor/fonts/cairo.css') }}">
    @else
        <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800;900&display=swap" rel="stylesheet">
    @endif
    <style>
        * { box-sizing: border-box; font-family: 'Cairo', sans-serif; }
        body { background: #F8FAFC; color: #1E293B; margin: 0; padding: 24px; }
        .actions { max-width: 1000px; margin: 0 auto 16px; display: flex; justify-content: flex-end; gap: 10px; }
        .btn { padding: 10px 22px; border-radius: 12px; border: none; font-weight: 800; font-size: 13px; cursor: pointer; text-decoration: none; }
        .btn-primary { background: #0F6A5F; color: #FFFFFF; }
        .btn-light { background: #FFFFFF; color: #1E293B; border: 1px solid #CBD5E1; }
        .sheet { max-width: 1000px; margin: 0 auto; background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 18px; overflow: hidden; box-shadow: 0 12px 32px rgba(15,106,95,0.08); }
        .header { background: #FFFFFF; border-bottom: 2px solid #0F6A5F; padding: 20px 26px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 14px; }
        .brand { font-size: 20px; font-weight: 900; color: #0F6A5F; }
        .brand span { color: #EA7226; }
        .meta { font-size: 12px; color: #64748B; font-weight: 700; }
        .body { padding: 20px 26px; }
        table { width: 100%; border-collapse: collapse; font-size: 12px; }
        th { background: #E6F4F1; color: #0A4D45; text-align: start; padding: 10px; font-weight: 800; border-bottom: 1px solid #CBD5E1; }
        td { padding: 9px 10px; border-bottom: 1px solid #E2E8F0; }
        .ltr { direction: ltr; unicode-bidi: isolate; display: inline-block; }
        td.ltr, th.ltr { display: table-cell; }
        .badge { display: inline-block; padding: 2px 8px; border-radius: 999px; font-size: 11px; font-weight: 800; background: #E6F4F1; color: #0F6A5F; }
        .footer { background: #F8FAFC; border-top: 1px solid #E2E8F0; padding: 12px 26px; font-size: 11px; color: #64748B; display: flex; justify-content: space-between; }
        @page { size: A4 landscape; margin: 0; }
        @media print {
            html, body { background: #FFFFFF; margin: 0; padding: 10mm; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            .actions { display: none !important; }
            .sheet { box-shadow: none; border: none; max-width: 100%; }
        }
    </style>
</head>
<body>
    <div class="actions">
        <button onclick="window.print()" class="btn btn-primary">🖨 {{ $isAr ? 'طباعة / حفظ كملف PDF' : 'Print / Save as PDF' }}</button>
        <button onclick="window.close()" class="btn btn-light">{{ $isAr ? 'إغلاق' : 'Close' }}</button>
    </div>

    <div class="sheet">
        <div class="header">
            <div style="display:flex; align-items:center; gap:12px;">
                <img src="{{ asset('images/logo-hadeyati.png') }}?v=4" alt="هديتي" style="width:42px; height:42px; object-fit:contain;">
                <div>
                    <div class="brand">{{ $isAr ? 'منصة هديتي' : 'Hadeyati' }}<span>.</span> — {{ $organizationName }}</div>
                    <div class="meta">{{ $isAr ? 'كشف المستفيدين والمرشحين وعدد مرات الاستفادة' : 'Beneficiaries & Candidates Registry' }}</div>
                </div>
            </div>
            <div class="meta" style="text-align:end;">
                <div>{{ $isAr ? 'تاريخ الطباعة:' : 'Printed:' }} <span class="ltr">{{ now()->format('Y-m-d H:i') }}</span></div>
                <div>{{ $isAr ? 'إجمالي المستفيدين:' : 'Total:' }} <strong class="ltr">{{ $unifiedBeneficiaries->count() }}</strong></div>
            </div>
        </div>

        <div class="body">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>{{ $isAr ? 'اسم رب الأسرة' : 'Head of Family' }}</th>
                        <th>{{ $isAr ? 'رقم الهوية' : 'National ID' }}</th>
                        <th>{{ $isAr ? 'رقم التواصل' : 'Phone' }}</th>
                        <th>{{ $isAr ? 'الأفراد' : 'Size' }}</th>
                        <th>{{ $isAr ? 'المحافظة' : 'Governorate' }}</th>
                        <th>{{ $isAr ? 'العنوان التفصيلي' : 'Address' }}</th>
                        <th>{{ $isAr ? 'مرات الاستفادة' : 'Benefits' }}</th>
                        <th>{{ $isAr ? 'ملاحظات' : 'Notes' }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($unifiedBeneficiaries as $idx => $ben)
                        <tr>
                            <td class="ltr">{{ $idx + 1 }}</td>
                            <td><strong>{{ $ben['name'] }}</strong></td>
                            <td class="ltr">{{ $ben['national_id'] ?: '—' }}</td>
                            <td class="ltr">{{ $ben['phone'] ?: '—' }}</td>
                            <td class="ltr">{{ $ben['family_size'] ?: '—' }}</td>
                            <td>{{ $ben['governorate'] }}</td>
                            <td>{{ $ben['address'] ?: '—' }}</td>
                            <td><span class="badge ltr">{{ (int) ($ben['benefits_count'] ?? 0) }}</span></td>
                            <td>{{ $ben['notes'] ?: '—' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="9" style="text-align:center; padding:24px; color:#94A3B8;">{{ $isAr ? 'لا توجد سجلات.' : 'No records.' }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="footer">
            <span>{{ $isAr ? 'صادر عن بوابة المؤسسات — منصة هديتي (Hadeyati.com)' : 'Generated by Hadeyati Organization Portal' }}</span>
            <span class="ltr">{{ now()->format('Y-m-d') }}</span>
        </div>
    </div>
</body>
</html>
