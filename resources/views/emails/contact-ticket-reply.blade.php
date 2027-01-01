<!DOCTYPE html>
<html lang="{{ $isAr ? 'ar' : 'en' }}" dir="{{ $isAr ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <title>{{ $isAr ? 'رد فريق دعم هديتي' : 'Hadeyati Support Reply' }}</title>
</head>
<body style="margin:0;padding:24px;background:#F8FAFC;font-family:'Segoe UI',Tahoma,Arial,sans-serif;color:#1E293B;">
    <div style="max-width:620px;margin:0 auto;background:#FFFFFF;border:1px solid #E2E8F0;border-radius:18px;overflow:hidden;">
        <div style="background:linear-gradient(135deg,#083D37,#0F6A5F);color:#FFFFFF;padding:24px 28px;display:flex;align-items:center;gap:14px;">
            <div style="width:52px;height:52px;border-radius:14px;background:#FFFFFF;padding:5px;flex-shrink:0;">
                <img src="{{ asset('images/logo-hadeyati.png') }}?v=4" alt="هديتي" style="width:100%;height:100%;object-fit:contain;display:block;">
            </div>
            <div>
                <div style="font-size:20px;font-weight:900;">{{ $isAr ? 'منصة هديتي — Hadeyati' : 'Hadeyati Platform' }}</div>
                <div style="font-size:13px;opacity:0.88;margin-top:4px;">
                    {{ $isAr ? 'رد فريق الدعم على تذكرة التواصل الخاصة بك' : 'Support Team Reply to Your Ticket' }}
                </div>
            </div>
        </div>

        <div style="padding:26px 28px;line-height:1.85;font-size:14px;">
            <p style="margin:0 0 12px 0;font-weight:700;">
                {{ $isAr ? "السلام عليكم {$ticket->name}،" : "Hello {$ticket->name}," }}
            </p>
            <p style="margin:0 0 16px 0;color:#475569;">
                {{ $isAr
                    ? "نشكرك على تواصلك مع منصة هديتي. فيما يلي رد فريق الدعم على تذكرتك رقم ({$ticket->ticket_number}):"
                    : "Thank you for contacting Hadeyati. Here is our support team's reply to your ticket ({$ticket->ticket_number}):" }}
            </p>

            <!-- Admin Reply Box -->
            <div style="background:#ECFDF5;border:1px solid #A7F3D0;border-radius:14px;padding:18px 20px;margin-bottom:20px;color:#064E3B;font-size:14px;">
                <div style="font-size:11px;font-weight:800;color:#0F6A5F;margin-bottom:8px;">
                    ✉ {{ $isAr ? 'رد فريق الدعم:' : 'Support Reply:' }}
                </div>
                <div style="color:#1E293B;line-height:1.9;">
                    {!! nl2br(e($replyMessage)) !!}
                </div>
            </div>

            <!-- Original Ticket Reference -->
            <div style="background:#F8FAFC;border:1px solid #E2E8F0;border-radius:14px;padding:16px 18px;margin-bottom:18px;font-size:12.5px;color:#475569;">
                <div style="font-weight:800;color:#334155;margin-bottom:8px;border-bottom:1px solid #E2E8F0;padding-bottom:6px;">
                    {{ $isAr ? 'تفاصيل رسالتك الأصلية' : 'Your Original Message' }}
                </div>
                <table style="width:100%;border-collapse:collapse;font-size:12.5px;">
                    <tr>
                        <td style="padding:3px 0;color:#64748B;width:34%;font-weight:700;">{{ $isAr ? 'رقم التذكرة:' : 'Ticket #:' }}</td>
                        <td style="padding:3px 0;color:#0F6A5F;font-weight:800;direction:ltr;">{{ $ticket->ticket_number }}</td>
                    </tr>
                    <tr>
                        <td style="padding:3px 0;color:#64748B;font-weight:700;">{{ $isAr ? 'نوع الطلب:' : 'Request Type:' }}</td>
                        <td style="padding:3px 0;color:#1E293B;font-weight:700;">{{ $inquiryTypeLabel }}</td>
                    </tr>
                    @if($ticket->order_number)
                        <tr>
                            <td style="padding:3px 0;color:#64748B;font-weight:700;">{{ $isAr ? 'رقم الطلب:' : 'Order #:' }}</td>
                            <td style="padding:3px 0;color:#C95B16;font-weight:800;direction:ltr;">#{{ ltrim($ticket->order_number, '#') }}</td>
                        </tr>
                    @endif
                    <tr>
                        <td style="padding:3px 0;color:#64748B;font-weight:700;">{{ $isAr ? 'الموضوع:' : 'Subject:' }}</td>
                        <td style="padding:3px 0;color:#1E293B;font-weight:700;">{{ $ticket->subject }}</td>
                    </tr>
                </table>
                <div style="margin-top:10px;padding-top:8px;border-top:1px dashed #CBD5E1;color:#475569;">
                    {!! nl2br(e($ticket->message)) !!}
                </div>
            </div>

            <p style="margin:0;font-size:12px;color:#64748B;">
                {{ $isAr ? "مع خالص التحية، {$adminName} — منصة هديتي (Hadeyati.com)." : "Warm regards, {$adminName} — Hadeyati Platform (Hadeyati.com)." }}
            </p>
        </div>
    </div>
</body>
</html>
