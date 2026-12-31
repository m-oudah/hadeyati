<!DOCTYPE html>
<html lang="{{ $isAr ? 'ar' : 'en' }}" dir="{{ $isAr ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <title>{{ $isAr ? 'تأكيد استلام رسالتك — هديتي' : 'Message Confirmation — Hadeyati' }}</title>
</head>
<body style="margin:0;padding:24px;background:#F8FAFC;font-family:'Segoe UI',Tahoma,Arial,sans-serif;color:#1E293B;">
    <div style="max-width:600px;margin:0 auto;background:#FFFFFF;border:1px solid #E2E8F0;border-radius:18px;overflow:hidden;">
        <div style="background:#0F6A5F;color:#FFFFFF;padding:24px 28px;display:flex;align-items:center;gap:14px;">
            <div style="width:52px;height:52px;border-radius:14px;background:#FFFFFF;padding:5px;flex-shrink:0;">
                <img src="{{ asset('images/logo-hadeyati.png') }}?v=4" alt="هديتي" style="width:100%;height:100%;object-fit:contain;display:block;">
            </div>
            <div>
                <div style="font-size:20px;font-weight:900;">{{ $isAr ? 'منصة هديتي — Hadeyati' : 'Hadeyati Platform' }}</div>
                <div style="font-size:13px;opacity:0.85;margin-top:4px;">
                    {{ $isAr ? 'تأكيد استلام تذكرة التواصل' : 'Support Ticket Confirmation' }}
                </div>
            </div>
        </div>

        <div style="padding:26px 28px;line-height:1.8;font-size:14px;">
            <p style="margin:0 0 12px 0;font-weight:700;">
                {{ $isAr ? "السلام عليكم {$ticket->name}،" : "Hello {$ticket->name}," }}
            </p>
            <p style="margin:0 0 16px 0;color:#475569;">
                {{ $isAr
                    ? 'شكراً لتواصلك مع فريق منصة هديتي. لقد استلمنا رسالتك بنجاح وسيتواصل معك فريق الدعم خلال ساعتين (ضمن أوقات العمل اليومية من 8 صباحاً حتى 10 مساءً).'
                    : 'Thank you for contacting Hadeyati. We have received your message and our support team will respond shortly.' }}
            </p>

            <div style="background:#F8FAFC;border:1px solid #E2E8F0;border-radius:12px;padding:16px;margin-bottom:18px;">
                <div style="font-size:12px;color:#64748B;font-weight:700;">{{ $isAr ? 'رقم التذكرة المرجعي:' : 'Reference Ticket #:' }}</div>
                <div style="font-size:18px;font-weight:900;color:#0F6A5F;direction:ltr;display:inline-block;margin-top:2px;">{{ $ticket->ticket_number }}</div>

                <div style="margin-top:12px;font-size:13px;">
                    <strong>{{ $isAr ? 'الموضوع:' : 'Subject:' }}</strong> {{ $ticket->subject }}
                </div>
                @if($ticket->order_number)
                    <div style="margin-top:6px;font-size:13px;">
                        <strong>{{ $isAr ? 'رقم الطلب:' : 'Order #:' }}</strong>
                        <span style="direction:ltr;display:inline-block;">{{ $ticket->order_number }}</span>
                    </div>
                @endif
                <div style="margin-top:8px;font-size:13px;color:#475569;border-top:1px solid #E2E8F0;padding-top:8px;">
                    {{ $ticket->message }}
                </div>
            </div>

            <p style="margin:0;font-size:12px;color:#64748B;">
                {{ $isAr ? 'مع خالص التحية، فريق دعم منصة هديتي.' : 'Warm regards, Hadeyati Support Team.' }}
            </p>
        </div>
    </div>
</body>
</html>
