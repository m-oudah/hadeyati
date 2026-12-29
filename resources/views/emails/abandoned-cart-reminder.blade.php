<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>استكمال إهدائك عبر منصة هديتي</title>
</head>
<body style="font-family: Tahoma, Arial, sans-serif; background:#f8fafc; margin:0; padding:24px; color:#1e293b;">
    <div style="max-width:600px; margin:0 auto; background:#ffffff; border-radius:20px; overflow:hidden; border:1px solid #e2e8f0;">
        <div style="background:#0F6A5F; color:#ffffff; padding:24px 28px;">
            <h1 style="margin:0; font-size:20px;">🎁 منصة هديتي — Hadeyati.com</h1>
            <p style="margin:6px 0 0; font-size:13px; opacity:0.9;">سلتك بانتظارك لإدخال السرور على أسرة في غزة</p>
        </div>

        <div style="padding:28px; line-height:1.8; font-size:14px;">
            <p style="margin-top:0;">السلام عليكم ورحمة الله وبركاته <strong>{{ $cartItem->user?->name ?? 'ضيفنا الكريم' }}</strong>،</p>
            <p>
                لاحظنا أنك بدأت باختيار <strong>{{ $cartItem->item?->name_ar ?? 'سلة إهداء' }}</strong>
                (الكمية: {{ $cartItem->quantity }}) في سلة الشراء الخاصة بك على منصة هديتي ولم تُستكمل عملية الدفع بعد.
            </p>
            <p>
                يمكنك العودة الآن واستكمال الدفع خلال ثوانٍ لتصل هديتك الكريمة بكل خصوصية وكرامة.
            </p>

            <div style="text-align:center; margin:26px 0;">
                <a href="{{ $resumeUrl }}"
                   style="display:inline-block; background:#EA7226; color:#ffffff; text-decoration:none; font-weight:bold; padding:13px 28px; border-radius:12px; font-size:14px;">
                    استكمال الدفع الآن ←
                </a>
            </div>

            <p style="font-size:12px; color:#64748b; margin-bottom:0;">
                إذا كنت قد أتممت طلبك بالفعل، يمكنك تجاهل هذه الرسالة. شكراً لعطائك الكريم عبر منصة هديتي.
            </p>
        </div>
    </div>
</body>
</html>
