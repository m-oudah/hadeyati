<!DOCTYPE html>
<html lang="{{ $isAr ? 'ar' : 'en' }}" dir="{{ $isAr ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <title>{{ $isAr ? 'تأكيد استلام رسالتك — هديتي' : 'Message Confirmation — Hadeyati' }}</title>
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
                    {{ $isAr ? 'تأكيد استلام تذكرة التواصل وبيانات الطلب' : 'Support Ticket & Request Confirmation' }}
                </div>
            </div>
        </div>

        <div style="padding:26px 28px;line-height:1.8;font-size:14px;">
            <p style="margin:0 0 12px 0;font-weight:700;">
                {{ $isAr ? "السلام عليكم {$ticket->name}،" : "Hello {$ticket->name}," }}
            </p>
            <p style="margin:0 0 18px 0;color:#475569;">
                {{ $isAr
                    ? 'شكراً لتواصلك مع فريق منصة هديتي. لقد استلمنا رسالتك بنجاح وسيتواصل معك فريق الدعم خلال ساعتين (ضمن أوقات العمل اليومية من 8 صباحاً حتى 10 مساءً). فيما يلي نسخة كاملة من بيانات طلبك/رسالتك:'
                    : 'Thank you for contacting Hadeyati. We have received your message and our support team will respond shortly. Below is a full summary of your request:' }}
            </p>

            <!-- Ticket / Request Details Card -->
            <div style="background:#F8FAFC;border:1px solid #E2E8F0;border-radius:14px;padding:18px;margin-bottom:18px;">
                <div style="display:flex;justify-content:space-between;align-items:center;border-bottom:1px solid #E2E8F0;padding-bottom:10px;margin-bottom:12px;">
                    <div>
                        <div style="font-size:11px;color:#64748B;font-weight:700;">{{ $isAr ? 'رقم التذكرة المرجعي' : 'Reference Ticket #' }}</div>
                        <div style="font-size:18px;font-weight:900;color:#0F6A5F;direction:ltr;display:inline-block;">{{ $ticket->ticket_number }}</div>
                    </div>
                    <div style="font-size:11px;color:#64748B;direction:ltr;">
                        {{ $ticket->created_at?->format('Y-m-d H:i') }}
                    </div>
                </div>

                <table style="width:100%;border-collapse:collapse;font-size:13px;">
                    <tr>
                        <td style="padding:4px 0;color:#64748B;width:36%;font-weight:700;">{{ $isAr ? 'اسم المرسل:' : 'Sender Name:' }}</td>
                        <td style="padding:4px 0;color:#1E293B;font-weight:700;">{{ $ticket->name }}</td>
                    </tr>
                    <tr>
                        <td style="padding:4px 0;color:#64748B;font-weight:700;">{{ $isAr ? 'البريد الإلكتروني:' : 'Email:' }}</td>
                        <td style="padding:4px 0;color:#1E293B;direction:ltr;">{{ $ticket->email }}</td>
                    </tr>
                    <tr>
                        <td style="padding:4px 0;color:#64748B;font-weight:700;">{{ $isAr ? 'نوع الاستفسار:' : 'Inquiry Type:' }}</td>
                        <td style="padding:4px 0;color:#0F6A5F;font-weight:700;">{{ $inquiryTypeLabel ?? $ticket->inquiry_type }}</td>
                    </tr>
                    @if($ticket->order_number)
                        <tr>
                            <td style="padding:4px 0;color:#64748B;font-weight:700;">{{ $isAr ? 'رقم الطلب المذكور:' : 'Referenced Order #:' }}</td>
                            <td style="padding:4px 0;color:#C95B16;font-weight:800;direction:ltr;">#{{ ltrim($ticket->order_number, '#') }}</td>
                        </tr>
                    @endif
                    <tr>
                        <td style="padding:4px 0;color:#64748B;font-weight:700;">{{ $isAr ? 'عنوان الرسالة:' : 'Subject:' }}</td>
                        <td style="padding:4px 0;color:#1E293B;font-weight:700;">{{ $ticket->subject }}</td>
                    </tr>
                </table>

                <div style="margin-top:12px;padding-top:10px;border-top:1px solid #E2E8F0;font-size:13px;color:#334155;">
                    <div style="font-size:11px;color:#64748B;font-weight:700;margin-bottom:4px;">{{ $isAr ? 'نص الرسالة:' : 'Message:' }}</div>
                    {!! nl2br(e($ticket->message)) !!}
                </div>
            </div>

            <!-- Related Order Details Card (Automatically Included When Order # Matches) -->
            @if(!empty($orderSummary))
                <div style="background:#FFF7F0;border:1px solid #FDBA74;border-radius:14px;padding:18px;margin-bottom:18px;">
                    <div style="font-size:14px;font-weight:900;color:#0F6A5F;border-bottom:1px solid #FED7AA;padding-bottom:8px;margin-bottom:10px;">
                        🎁 {{ $isAr ? 'بيانات الطلب المرتبط برسالتك' : 'Related Order Details' }}
                        <span style="color:#EA7226;direction:ltr;display:inline-block;">#{{ $orderSummary['order_number'] }}</span>
                    </div>

                    <table style="width:100%;border-collapse:collapse;font-size:13px;">
                        <tr>
                            <td style="padding:4px 0;color:#64748B;width:36%;font-weight:700;">{{ $isAr ? 'حالة الطلب الحالية:' : 'Current Status:' }}</td>
                            <td style="padding:4px 0;color:#0F6A5F;font-weight:800;">{{ $orderSummary['status_label'] }}</td>
                        </tr>
                        <tr>
                            <td style="padding:4px 0;color:#64748B;font-weight:700;">{{ $isAr ? 'تاريخ الطلب:' : 'Order Date:' }}</td>
                            <td style="padding:4px 0;color:#1E293B;direction:ltr;">{{ $orderSummary['created_at'] }}</td>
                        </tr>
                        <tr>
                            <td style="padding:4px 0;color:#64748B;font-weight:700;">{{ $isAr ? 'محافظة التوزيع:' : 'Governorate:' }}</td>
                            <td style="padding:4px 0;color:#1E293B;font-weight:700;">{{ $orderSummary['governorate'] }}</td>
                        </tr>
                        <tr>
                            <td style="padding:4px 0;color:#64748B;font-weight:700;">{{ $isAr ? 'التغليف:' : 'Packaging:' }}</td>
                            <td style="padding:4px 0;color:#1E293B;">{{ $orderSummary['packaging'] }}</td>
                        </tr>
                        <tr>
                            <td style="padding:4px 0;color:#64748B;font-weight:700;">{{ $isAr ? 'إجمالي الطلب:' : 'Order Total:' }}</td>
                            <td style="padding:4px 0;color:#0F6A5F;font-weight:900;direction:ltr;">₪{{ $orderSummary['total_nis'] }}</td>
                        </tr>
                    </table>

                    @if(!empty($orderSummary['items']))
                        <div style="margin-top:10px;padding-top:8px;border-top:1px solid #FED7AA;font-size:12.5px;">
                            <div style="font-weight:800;color:#9A3412;margin-bottom:4px;">{{ $isAr ? 'الأصناف / السلال:' : 'Items / Baskets:' }}</div>
                            @foreach($orderSummary['items'] as $oi)
                                <div style="padding:2px 0;color:#334155;">• {{ $oi['name'] }} <strong style="direction:ltr;display:inline-block;">(×{{ $oi['quantity'] }})</strong></div>
                            @endforeach
                        </div>
                    @endif

                    <div style="margin-top:14px;text-align:center;">
                        <a href="{{ $orderSummary['track_url'] }}"
                           style="display:inline-block;background:#0F6A5F;color:#FFFFFF;text-decoration:none;font-weight:800;font-size:12.5px;padding:10px 22px;border-radius:10px;">
                            🔍 {{ $isAr ? 'تتبع حالة الطلب لحظياً' : 'Track Order Live' }}
                        </a>
                    </div>
                </div>
            @endif

            <p style="margin:0;font-size:12px;color:#64748B;">
                {{ $isAr ? 'مع خالص التحية، فريق دعم منصة هديتي (Hadeyati.com).' : 'Warm regards, Hadeyati Support Team (Hadeyati.com).' }}
            </p>
        </div>
    </div>
</body>
</html>
