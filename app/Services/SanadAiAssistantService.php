<?php

namespace App\Services;

use App\Models\Governorate;
use App\Models\Item;
use App\Models\Order;
use Illuminate\Support\Facades\Http;

class SanadAiAssistantService
{
    public function __construct(
        protected CurrencyService $currencyService
    ) {}

    /**
     * Generate a helpful, bilingual (AR/EN) reply grounded in live Hadeyati data
     * and up-to-date platform features. Uses Gemini API when GEMINI_API_KEY is set,
     * with a comprehensive live-database local assistant fallback.
     */
    public function reply(string $userMessage, string $locale = 'ar', string $currency = 'ILS'): string
    {
        $clean = trim($userMessage);
        if ($clean === '') {
            return $locale === 'ar'
                ? 'أهلاً بك في مساعد هديتي الذكي! كيف يمكنني مساعدتك اليوم؟'
                : 'Welcome to Hadeyati AI Assistant! How can I help you today?';
        }

        // Instant privacy-safe live order lookup if the user enters a 10-digit Hadeyati order number
        if (preg_match('/\b(20\d{8})\b/', $clean, $m)) {
            $liveStatus = $this->lookupPublicOrderStatus($m[1], $locale);
            if ($liveStatus !== null) {
                return $liveStatus;
            }
        }

        // Optional live Gemini API integration if GEMINI_API_KEY is configured in .env
        $geminiKey = env('GEMINI_API_KEY');
        if (!empty($geminiKey)) {
            $liveReply = $this->callGemini($clean, $locale, $currency, $geminiKey);
            if ($liveReply) {
                return $liveReply;
            }
        }

        return $this->localSmartReply($clean, $locale, $currency);
    }

    protected function lookupPublicOrderStatus(string $orderNumber, string $locale): ?string
    {
        $order = Order::query()
            ->with(['governorate', 'items'])
            ->where('order_number', $orderNumber)
            ->first();

        if (!$order) {
            return null;
        }

        $isAr = $locale === 'ar';
        $statusText = match (true) {
            $order->delivery_status === 'cancelled' => $isAr ? 'ملغي' : 'Cancelled',
            in_array($order->delivery_status, ['delivered_otp', 'delivered_exception'], true) => $isAr ? '✓ تم التسليم للمستفيد بنجاح' : '✓ Delivered Successfully',
            $order->delivery_status === 'out_for_delivery' => $isAr ? '🏪 جاهز للاستلام / لدى الموزع المعتمد' : '🏪 Ready for Pickup / With Distributor',
            $order->delivery_status === 'assigned' => $isAr ? '📦 تم التجهيز والتغليف' : '📦 Prepared & Packaged',
            $order->payment_status === 'paid' => $isAr ? '✓ تم الدفع — قيد التجهيز' : '✓ Paid — Preparing',
            default => $isAr ? '⏳ بانتظار تأكيد الدفع' : '⏳ Pending Payment',
        };

        $gov = $order->governorate?->localized('name') ?? '—';

        return $isAr
            ? "🔍 حالة الطلب رقم #{$order->order_number}:\n• الحالة الحالية: {$statusText}\n• المحافظة: {$gov}\n\nللاطلاع على الجدول الزمني الكامل للطلب يمكنك زيارة صفحة «تتبع طلبك» (/track) في أي وقت دون الحاجة لتسجيل الدخول."
            : "🔍 Status for Order #{$order->order_number}:\n• Current Status: {$statusText}\n• Governorate: {$gov}\n\nFor the full timeline, visit our Order Tracking page (/track) anytime without signing in.";
    }

    protected function callGemini(string $prompt, string $locale, string $currency, string $apiKey): ?string
    {
        try {
            $baskets = Item::query()->where('is_active', true)->where('type', 'basket')->orderBy('sort_order')->take(6)->get()
                ->map(fn (Item $i) => "- [سلة] {$i->name_ar} ({$i->name_en}): " . $this->currencyService->format((float) $i->price_usd, $currency))
                ->implode("\n");
            $singles = Item::query()->where('is_active', true)->where('type', '!=', 'basket')->orderBy('sort_order')->take(8)->get()
                ->map(fn (Item $i) => "- [صنف] {$i->name_ar} ({$i->name_en}): " . $this->currencyService->format((float) $i->price_usd, $currency))
                ->implode("\n");

            $system = "You are the official AI assistant for Hadeyati (هديتي — Hadeyati.com), a privacy-first dignified gifting platform serving all 5 Gaza Strip governorates (North Gaza, Gaza, Middle Area, Khan Yunis, Rafah — 52 cities/camps).\n"
                . "Latest accurate platform facts (ALWAYS follow these, NEVER use the term 'Blind OTP'):\n"
                . "1. Catalog (/gifts): Ready food baskets (سلال جاهزة) & individual essentials (أصناف منفردة) priced in ILS (₪). Clicking an item title opens its full contents popup.\n"
                . "2. Checkout (5 steps): (1) Basket/item & quantity, (2) Recipient: 'Specific person/family I know' OR 'I don't know a specific family' (fair distribution sorted from fewest benefits_count first, no cooldown blocking, strict privacy separation), (3) Delivery: Free accredited pickup point (default) OR direct delivery with 5-part address (Governorate, City, Neighborhood, Nearest Landmark, Details), (4) Packaging: Free dignified gift wrap OR Custom gift bag + personalized gift card for ₪9.90 (with option to hide sender name), (5) Payment: Stripe (Visa/Mastercard), Jawwal Pay (with manual OTP confirm button), or Customer Wallet Balance.\n"
                . "3. Shopping Cart: Clicking 'Gift Now' automatically saves unpaid items to the customer's cart (/my-cart) so they can resume later.\n"
                . "4. Verification & Privacy: Zero face photography. Delivery is verified via SMS Code (توثيق رمز استلام عبر الـ SMS) sent exclusively to the recipient.\n"
                . "5. Cancellation & Wallet Balance: Individual orders can be cancelled before Stage 2 (preparation/dispatch); the paid amount is refunded automatically to the customer's Hadeyati wallet balance for reuse. Organization campaign child orders cannot be cancelled individually.\n"
                . "6. Guest Order Tracking (/track): Any donor can track order status by order number without signing in (privacy-safe, hides recipient PII).\n"
                . "7. Organizations (/for-organizations): 5-step campaign builder with auto-saved drafts, adaptive Excel column mapping, beneficiary registry with Excel/PDF export, admin payment confirmation before distributor dispatch, automatic OTP & SMS upon payment confirmation.\n"
                . "8. Distributors (/for-distributors): Local Gaza partner stores/supermarkets receive paid individual orders & paid organization campaigns, verify handover via SMS Code (OTP), and send SMS pickup reminders.\n"
                . "9. Support: WhatsApp +970 599 000 001, Email info@hadeyati.com, Daily 8:00 AM – 10:00 PM Palestine Time (avg response within 2 hours), Contact page (/contact), Forgot Password (/forgot-password).\n"
                . "Reply warmly, clearly, and concisely in " . ($locale === 'ar' ? 'Arabic' : 'English') . ".\n"
                . "Live Catalog:\n{$baskets}\n{$singles}";

            $response = Http::timeout(8)->post(
                "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash:generateContent?key={$apiKey}",
                [
                    'contents' => [
                        ['role' => 'user', 'parts' => [['text' => $system . "\n\nUser question: " . $prompt]]],
                    ],
                ]
            );

            if ($response->successful()) {
                return trim((string) data_get($response->json(), 'candidates.0.content.parts.0.text'));
            }
        } catch (\Throwable) {
            // Fall back gracefully to live-database smart assistant
        }

        return null;
    }

    protected function localSmartReply(string $message, string $locale, string $currency): string
    {
        $lower = mb_strtolower($message);
        $isAr = $locale === 'ar';

        // 1. Order Tracking (Guest / Without Login)
        if (preg_match('/(تتبع|متابع[ةه]|وين وصل|اين وصل|حال[ةه] الطلب|رقم الطلب|track|status|where is my order)/u', $lower)) {
            return $isAr
                ? "يمكنك تتبع حالة طلبك في أي وقت بدون تسجيل دخول عبر صفحة «تتبع حالة طلبك» (/track) بإدخال رقم الطلب الموجود في الفاتورة (أو اكتب رقم الطلب هنا مباشرة وسأتحقق منه لك فوراً!).\n\nتظهر لك المراحل الأربع (استلام الطلب والدفع ← التجهيز والتغليف ← لدى الموزع المعتمد ← تم التسليم) مع حفظ تام لخصوصية المستفيد."
                : "You can track your gift anytime without signing in via our Order Tracking page (/track) using your invoice order number (or paste the 10-digit order number right here!).\n\nIt shows all 4 stages from payment to verified delivery while protecting recipient privacy.";
        }

        // 2. Cancellation & Wallet Balance / Refund
        if (preg_match('/(إلغاء|الغاء|ألغي|الغي|استرداد|استرجاع|رصيد|محفظ[ةه]|cancel|refund|wallet|balance)/u', $lower)) {
            return $isAr
                ? "سياسة الإلغاء والرصيد في هديتي:\n• يمكنك إلغاء الطلب الفردي من صفحة «طلباتي» طالما لم ينتقل إلى المرحلة الثانية (التجهيز والتوزيع).\n• عند الإلغاء (سواء من المشتري أو الإدارة)، يعود كامل المبلغ تلقائياً إلى «الرصيد المتاح» في حسابك ويمكنك استخدامه للشراء مرة أخرى في خطوة الدفع.\n• ملاحظة: طلبات حملات المؤسسات الفرعية لا تقبل الإلغاء الفردي."
                : "Cancellation & Account Balance Policy:\n• Individual orders can be cancelled from My Orders prior to entering Stage 2 (preparation/dispatch).\n• Upon cancellation, the full paid amount is automatically credited to your Hadeyati wallet balance so you can reuse it on future gifts.\n• Note: Organization campaign child orders cannot be cancelled individually.";
        }

        // 3. Packaging, Gift Card & Hiding Sender Name
        if (preg_match('/(تغليف|كيس|بطاق[ةه]|إهداء|اهداء|رسالة|دعاء|إخفاء|اخفاء|مجهول|صدقة خفية|packag|wrap|gift card|hide sender|anonymous)/u', $lower)) {
            return $isAr
                ? "خيارات التغليف وبطاقة الإهداء (الخطوة 4):\n• تغليف إهداء كريم: مجاني تماماً.\n• تغليف بكيس مخصص مع كتابة بطاقة إهداء مخصصة: بسعر ₪9.90 فقط.\n• يمكنك أيضاً تفعيل خيار «إخفاء اسم المرسل (صدقة خفية)» لتصل الهدية باسم منصة هديتي دون إظهار اسمك."
                : "Packaging & Gift Card Options (Step 4):\n• Dignified Gift Wrap: Free.\n• Custom Gift Bag + Personalized Gift Card: ₪9.90.\n• You can also enable “Hide Sender Name” so your gift arrives discreetly from Hadeyati.";
        }

        // 4. Shopping Cart & Saving Unpaid Orders
        if (preg_match('/(سل[ةه] الشراء|سل[ةه] المشتريات|استكمال|حفظ الطلب|cart|resume|saved)/u', $lower)) {
            return $isAr
                ? "بمجرد الضغط على «أهدِ الآن» لأي سلة أو صنف، يتم حفظه تلقائياً في «سلة المشتريات» (/my-cart) بحالة «لم يتم الدفع» مع حفظ خطواتك، لتتمكن من العودة واستكمال الإهداء والدفع في أي وقت لاحق."
                : "As soon as you click “Gift Now” on any basket or item, it is automatically saved to your Shopping Cart (/my-cart) along with your progress so you can resume checkout anytime later.";
        }

        // 5. Catalog / Baskets / Prices
        if (preg_match('/(سل[ةه]|سلال|أصناف|اصناف|منتج|سعر|أسعار|اسعار|بكم|متوفر|basket|item|price|catalog|flour|طحين|زيت|رز|سكر)/u', $lower)) {
            $baskets = Item::query()->where('is_active', true)->where('type', 'basket')->orderBy('sort_order')->take(4)->get();
            $singles = Item::query()->where('is_active', true)->where('type', '!=', 'basket')->orderBy('sort_order')->take(4)->get();

            $basketList = $baskets->map(fn (Item $i) => "• {$i->localized('name')} (" . $this->currencyService->format((float) $i->price_usd, $currency) . ")")->implode("\n");
            $singleList = $singles->map(fn (Item $i) => "• {$i->localized('name')} (" . $this->currencyService->format((float) $i->price_usd, $currency) . ")")->implode("\n");

            if ($isAr) {
                return "إليك أبرز السلال الجاهزة والأصناف المنفردة المتوفرة حالياً على هديتي:\n\n🎁 السلال الجاهزة:\n{$basketList}\n\n📦 أصناف منفردة:\n{$singleList}\n\nيمكنك تصفح كافة الأصناف والبحث بينها من صفحة «الهدايا والسلال» (/gifts) والضغط على اسم أي سلة لعرض مكوناتها التفصيلية.";
            }

            return "Here are our featured ready baskets and individual essentials currently available on Hadeyati:\n\n🎁 Ready Baskets:\n{$basketList}\n\n📦 Individual Items:\n{$singleList}\n\nBrowse the full catalog on /gifts and click any item title to inspect its full contents.";
        }

        // 6. "I don't know a specific family" (Blind Pool)
        if (preg_match('/(لا أعرف|لا اعرف|عائل[ةه]|أسر[ةه]|اسر[ةه]|مرشح|blind|pool|family|fair|عدال)/u', $lower)) {
            return $isAr
                ? "ميزة «لا أعرف عائلة معينة» تتيح لك إهداء أسرة موثقة في المحافظة التي تختارها دون الحاجة لمعرفة عائلة محددة:\n• تقوم إدارة المنصة بإسناد إهدائك لأسرة أو أكثر (بما لا يتجاوز عدد السلال أو الأصناف المشتراة) مرتّبة حسب العدالة من الأقل استفادة إلى الأكثر.\n• تُحفظ بيانات الأسرة بتشفير وخصوصية تامة دون تصوير أو إحراج."
                : "Our “I Don’t Know a Specific Family” option lets you gift verified families in your chosen governorate:\n• Platform administration assigns one or more families (up to the number of baskets/items purchased), prioritized fairly from least to most benefited.\n• All beneficiary identities remain strictly encrypted and private.";
        }

        // 7. SMS Code Verification & Privacy
        if (preg_match('/(otp|sms|code|خصوصي|كرام|تصوير|صور|توثيق|رمز|كود|privacy|verify|proof)/u', $lower)) {
            return $isAr
                ? "في هديتي، الخصوصية والكرامة أولاً: لا يتم تصوير وجوه المستفيدين نهائياً.\nيتم توثيق الاستلام عبر «توثيق رمز استلام عبر الـ SMS (SMS Code)»؛ حيث يصل رمز تحقق مكوّن من 6 أرقام إلى جوال المستفيد فقط، ويقوم بتقديمه لنقطة التوزيع المعتمدة عند الاستلام لتأكيد التسليم وإغلاق الطلب فوراً."
                : "At Hadeyati, dignity and privacy come first: zero face photography.\nDeliveries are verified via SMS Code — a private 6-digit pickup code sent exclusively to the recipient's phone and verified by the accredited distribution point upon handover.";
        }

        // 8. Payment Methods (Stripe, Jawwal Pay, Wallet) & Invoices
        if (preg_match('/(دفع|بطاق|فيزا|ماستر|جوال|فاتور|وصل|pdf|stripe|jawwal|pay|عمل[ةه]|شيكل|invoice|receipt)/u', $lower)) {
            return $isAr
                ? "طرق الدفع الآمنة المتوفرة في الخطوة الخامسة من الشراء:\n• البطاقة البنكية الدولية (Stripe — Visa / Mastercard)\n• محفظة جوال بي الفلسطينية (Jawwal Pay) مع التحقق برمز التأكيد OTP\n• الدفع من رصيد حسابك المتاح (المحفظة) في حال كان لديك رصيد مسترد\n\nالعملة المعتمدة هي الشيكل (₪ ILS)، ويصدر لك وصل فاتورة فوري قابل للطباعة والتحميل بصيغة PDF."
                : "Secure payment methods available in Step 5 of checkout:\n• International Bank Card (Stripe — Visa / Mastercard)\n• Palestinian Jawwal Pay e-wallet (with OTP confirmation)\n• Available Account Balance (Wallet)\n\nPricing is in ILS (₪), with an instant printable and downloadable PDF receipt.";
        }

        // 9. Governorates, Cities & Delivery Options
        if (preg_match('/(محافظ|مدين|مخيم|عنوان|توصيل|ديليفري|غزة|شمال|وسطى|خانيونس|رفح|نقط[ةه]|استلام|deliver|gaza|rafah|khan|north|pickup|address)/u', $lower)) {
            $govs = Governorate::query()->where('is_active', true)->orderBy('sort_order')->get()
                ->map(fn (Governorate $g) => $isAr ? $g->name_ar : $g->name_en)
                ->implode($isAr ? '، ' : ', ');

            return $isAr
                ? "نغطي جميع محافظات قطاع غزة الخمس ({$govs}) وتشمل 52 مدينة وحياً ومخيماً.\nخيارات الاستلام:\n• استلام من نقطة استلام معتمدة (مجاني — الخيار الافتراضي).\n• توصيل مباشر لعنوان المستفيد (بتفصيل: المحافظة، المدينة، الحي، أقرب معلم، الوصف التفصيلي) بتسعيرة واضحة لكل محافظة."
                : "We cover all 5 Gaza Strip governorates ({$govs}) spanning 52 cities, towns, and camps.\nDelivery options:\n• Free pickup from an accredited distribution point (default).\n• Direct doorstep delivery using our 5-part structured address with clear per-governorate fees.";
        }

        // 10. Organizations & Campaigns
        if (preg_match('/(مؤسس|جمعي|مبادر|حمل[ةه]|حملات|كمي|إكسل|اكسل|مسود|excel|org|bulk|campaign|batch|تقرير|تقارير)/u', $lower)) {
            return $isAr
                ? "بوابة المؤسسات والمبادرين (/for-organizations) تتيح لك:\n• إنشاء حملات إغاثية في 5 خطوات مع حفظ تلقائي كـ «مسودة» للعودة واستكمالها في أي وقت.\n• استيراد أي ملف Excel مع مطابقة ذكية لأعمدة الملف وفحص التكرار مع سجل المستفيدين.\n• إدارة موحدة للمستفيدين والمرشحين مع فلترة فورية وتصدير Excel وطباعة PDF.\n• بعد اعتماد الدفع من إدارة المنصة، تُفعّل الحملة فوراً لدى الموزع المعتمد وتُرسل أكواد الاستلام والـ SMS تلقائياً للمستفيدين."
                : "Our Organization Portal (/for-organizations) offers:\n• A 5-step campaign builder with automatic draft saving.\n• Adaptive Excel column mapping & duplicate detection against your beneficiary registry.\n• Unified beneficiary management with instant filters and Excel/PDF exports.\n• Once Admin confirms payment, the campaign activates immediately at the assigned distributor with automatic OTP & SMS dispatch.";
        }

        // 11. Distributors / Partner Stores
        if (preg_match('/(موزع|متجر|سوبرماركت|نقط[ةه] توزيع|شريك|distributor|store|supermarket|partner)/u', $lower)) {
            return $isAr
                ? "بوابة الموزعين والمتاجر المعتمدة (/for-distributors) مخصصة لنقاط التوزيع والسوبرماركت داخل قطاع غزة:\n• استقبال الطلبات الفردية وحملات المؤسسات (فور اعتماد دفعها) في لوحة خفيفة وسريعة.\n• عرض تفاصيل الأصناف والكميات قبل التسليم، وتوثيق التسليم بإدخال رمز الاستلام (SMS Code / OTP).\n• صفحة مخصصة لإرسال رسائل SMS تذكيرية للمستفيدين المتأخرين عن الاستلام."
                : "Our Accredited Distributors Portal (/for-distributors) empowers local partner stores in Gaza to:\n• Receive paid individual orders and organization campaigns in a lightweight dashboard.\n• Verify item quantities and confirm handover via 6-digit SMS Code (OTP).\n• Send pickup reminder SMS messages to pending beneficiaries.";
        }

        // 12. Account, Login, Register, Forgot Password
        if (preg_match('/(حساب|تسجيل|دخول|كلمة المرور|باسورد|نسيت|مشترياتي|طلباتي|login|register|account|password|forgot)/u', $lower)) {
            return $isAr
                ? "يمكنك الإهداء كزائر دون حساب، أو إنشاء حساب مشتري مجاني (/register) للاستفادة من:\n• تتبع جميع طلباتك وتحميل فواتير PDF وإلغاء الطلبات قبل التجهيز.\n• حفظ سلة المشتريات والرصيد المسترد في محفظتك.\n• الاحتفاظ بسجل المستفيدين لتكرار الإهداء بسهولة.\nوفي حال نسيت كلمة المرور يمكنك استعادتها عبر رابط «نسيت كلمة المرور؟» (/forgot-password)."
                : "You can gift as a guest or create a free buyer account (/register) to:\n• Track all orders, download PDF receipts, and cancel orders before preparation.\n• Save your shopping cart and reuse refunded wallet balance.\n• Keep a recipients log for quick re-gifting.\nIf you forget your password, reset it anytime via /forgot-password.";
        }

        // 13. Contact / Support / Working Hours / Greeting
        if (preg_match('/(تواصل|دعم|واتساب|واتس|مساعد|شكوى|استفسار|هاتف|إيميل|ايميل|أوقات|دوام|contact|support|whatsapp|help|hello|hi|مرحبا|أهلا|اهلا|السلام)/u', $lower)) {
            return $isAr
                ? "أهلاً بك في منصة هديتي! 🎁 يسعدني مساعدتك في أي استفسار.\nقنوات الدعم المباشر:\n• واتساب الدعم المباشر: +970 599 000 001\n• البريد الإلكتروني: info@hadeyati.com\n• صفحة تواصل معنا: /contact (مع رقم تذكرة وإيميل تأكيد فوري)\n• أوقات العمل: يومياً من 8:00 صباحاً حتى 10:00 مساءً (متوسط الرد خلال ساعتين)."
                : "Welcome to Hadeyati! 🎁 I'm happy to help.\nDirect Support Channels:\n• WhatsApp Support: +970 599 000 001\n• Email: info@hadeyati.com\n• Contact Page: /contact (instant ticket # & confirmation email)\n• Hours: Daily 8:00 AM – 10:00 PM Palestine Time (avg response within 2 hours).";
        }

        return $isAr
            ? "أهلاً بك في مساعد هديتي الذكي! يمكنك سؤالي عن أي مما يلي:\n• السلال الجاهزة والأصناف المنفردة وأسعارها\n• تتبع حالة طلبك بدون تسجيل دخول (أو أرسل رقم الطلب هنا مباشرة)\n• ميزة «لا أعرف عائلة معينة» وتوثيق رمز الاستلام عبر الـ SMS\n• التغليف، بطاقة الإهداء، وطرق الدفع (Stripe، جوال بي، أو الرصيد)\n• سياسة الإلغاء ورصيد الحساب\n• حملات المؤسسات أو الانضمام كموزع معتمد."
            : "Welcome to Hadeyati AI Assistant! Feel free to ask me about:\n• Ready baskets, individual items & live prices\n• Guest order tracking (or paste your 10-digit order # right here)\n• “I don’t know a specific family” & SMS Code privacy\n• Gift wrap, payment methods (Stripe, Jawwal Pay, Wallet) & cancellations\n• Organization campaigns or becoming an accredited distributor.";
    }
}
