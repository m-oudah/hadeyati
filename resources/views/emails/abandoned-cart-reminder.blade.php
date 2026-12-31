<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>أكمل إهداءك الكريم عبر منصة هديتي</title>
</head>
<body style="font-family: Tahoma, Arial, sans-serif; background:#f4f7f6; margin:0; padding:24px; color:#1e293b;">
    <div style="max-width:620px; margin:0 auto; background:#ffffff; border-radius:22px; overflow:hidden; border:1px solid #dbe7e4; box-shadow:0 8px 30px rgba(15,106,95,0.08);">
        <!-- Header -->
        <div style="background:linear-gradient(135deg, #083D37, #0F6A5F); color:#ffffff; padding:28px 30px; text-align:center;">
            <div style="width:62px; height:62px; margin:0 auto 12px; border-radius:16px; background:#ffffff; padding:6px; box-shadow:0 4px 14px rgba(0,0,0,0.18);">
                <img src="{{ asset('images/logo-hadeyati.png') }}?v=4" alt="هديتي" style="width:100%; height:100%; object-fit:contain; display:block;">
            </div>
            <div style="font-size:24px; font-weight:900; margin-bottom:6px;">منصة هديتي — Hadeyati.com</div>
            <p style="margin:0; font-size:13px; color:#d1fae5;">الإهداء الكريم وحفظ الكرامة لأهلنا في قطاع غزة</p>
        </div>

        <!-- Body -->
        <div style="padding:30px; line-height:1.95; font-size:14.5px;">
            <p style="margin-top:0;">
                السلام عليكم ورحمة الله وبركاته أخانا الكريم <strong>{{ $cartItem->user?->name ?? 'فاعل الخير' }}</strong>،
            </p>

            <p>
                بارك الله في نيتك الطيبة وكتب لك أجر السعي في إدخال السرور على قلوب أهلنا في غزة.
                فقد بشّر النبي ﷺ بأعظم فضل لمن يُنفق في الخفاء حفظاً لكرامة أخيه، فقال عليه الصلاة والسلام:
            </p>

            <!-- Noble Hadith Callout Box -->
            <div style="background:#FFF7F0; border-right:4px solid #EA7226; border-radius:14px; padding:18px 20px; margin:20px 0;">
                <div style="font-size:12px; font-weight:bold; color:#C85B14; margin-bottom:6px;">قال رسول الله ﷺ:</div>
                <p style="margin:0; font-size:15px; font-weight:bold; color:#0A4D45; line-height:1.9;">
                    «سَبْعَةٌ يُظِلُّهُمُ اللَّهُ فِي ظِلِّهِ يَوْمَ لَا ظِلَّ إِلَّا ظِلُّهُ... وَرَجُلٌ تَصَدَّقَ بِصَدَقَةٍ فَأَخْفَاهَا حَتَّى لَا تَعْلَمَ شِمَالُهُ مَا تُنْفِقُ يَمِينُهُ»
                </p>
                <div style="font-size:11px; color:#64748b; margin-top:6px;">— متفق عليه (رواه البخاري ومسلم)</div>
            </div>

            <p>
                لعلّ انشغالاً عارضاً حال دون إتمامك لخطوات الإهداء؛ فقد حفظنا لك اختيارك في سلة المشتريات بانتظارك:
            </p>

            <!-- Saved Item Summary -->
            <div style="background:#F8FAFC; border:1px solid #E2E8F0; border-radius:14px; padding:16px 20px; margin:18px 0;">
                <div style="font-size:15px; font-weight:bold; color:#0F6A5F;">
                    🎁 {{ $cartItem->item?->name_ar ?? 'سلة إهداء كريمة' }}
                </div>
                <div style="font-size:13px; color:#475569; margin-top:6px;">
                    الكمية: <strong>× {{ $cartItem->quantity }}</strong>
                    &nbsp;|&nbsp;
                    القيمة التقريبية: <strong style="color:#0F6A5F;">₪{{ number_format((float) ($subtotalNis ?? 0), 2) }}</strong>
                </div>
            </div>

            <p>
                بضغطة زر واحدة يمكنك استكمال إهدائك من حيث توقّفت، لتصل هديتك مغلّفة بكرامة وخصوصية تامة وتكون سبباً في فرج وسرور أسرة كريمة اليوم.
            </p>

            <!-- Primary CTA -->
            <div style="text-align:center; margin:28px 0;">
                <a href="{{ $resumeUrl }}"
                   style="display:inline-block; background:#EA7226; color:#ffffff; text-decoration:none; font-weight:bold; padding:14px 32px; border-radius:14px; font-size:15px; box-shadow:0 6px 16px rgba(234,114,38,0.28);">
                    استكمال إهدائك الآن ←
                </a>
            </div>

            <p style="font-size:12px; color:#64748b; margin-bottom:0; border-top:1px solid #e2e8f0; padding-top:16px;">
                نسأل الله أن يتقبل منكم ويبارك في أموالكم وأهليكم. إذا كنت قد أتممت طلبك بالفعل، يمكنك تجاهل هذه الرسالة.
            </p>
        </div>
    </div>
</body>
</html>
