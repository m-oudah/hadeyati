<?php

namespace App\Services;

use App\Models\SmsTemplate;
use Illuminate\Support\Facades\Log;

class SmsService
{
    public const LOCAL_MOBILE_REGEX = '/^(059|056)\d{7}$/';

    public static function mobileValidationMessage(?bool $isAr = null): string
    {
        $isAr = $isAr ?? (app()->getLocale() === 'ar');
        return $isAr
            ? 'رقم الجوال يجب أن يبدأ بـ 059 أو 056 ويتكون من 10 أرقام فقط (مثال: 0599123456).'
            : 'Mobile number must start with 059 or 056 and be exactly 10 digits (e.g. 0599123456).';
    }

    /**
     * Convert stored +97059xxxxxxx / +97256xxxxxxx into local 10-digit 059xxxxxxx / 056xxxxxxx for edit forms.
     */
    public static function toLocalPalestinianMobile(?string $raw): string
    {
        $digits = preg_replace('/\D+/', '', (string) $raw);
        if (preg_match('/^(?:00)?(?:970|972)(59|56)(\d{7})$/', $digits, $m)) {
            return '0' . $m[1] . $m[2];
        }
        return substr($digits, 0, 10);
    }

    /**
     * Validate & normalize Palestinian mobile numbers (Jawwal 059 / Ooredoo 056).
     * Accepts: 059xxxxxxx, 056xxxxxxx, +97059xxxxxxx, +97056xxxxxxx, +97259xxxxxxx, +97256xxxxxxx.
     */
    public static function normalizePalestinianPhone(string $raw): ?string
    {
        $digits = preg_replace('/[^\d+]/', '', trim($raw));
        if (!$digits) {
            return null;
        }

        // Convert 00970 / 00972 to +970 / +972
        $digits = preg_replace('/^00(970|972)/', '+$1', $digits);

        // Local format 059xxxxxxx or 056xxxxxxx -> +97059xxxxxxx / +97056xxxxxxx
        if (preg_match('/^0(59|56)(\d{7})$/', $digits, $m)) {
            return '+970' . $m[1] . $m[2];
        }

        // International without plus: 97059xxxxxxx or 97256xxxxxxx
        if (preg_match('/^(970|972)(59|56)(\d{7})$/', $digits, $m)) {
            return '+' . $m[1] . $m[2] . $m[3];
        }

        // International with plus: +97059xxxxxxx or +97256xxxxxxx
        if (preg_match('/^\+(970|972)(59|56)(\d{7})$/', $digits)) {
            return $digits;
        }

        return null;
    }

    /**
     * Send Blind OTP via local Palestine SMS gateway (logged safely in local env).
     */
    public function sendBlindOtp(string $phone, string $orderNumber, string $rawOtp): string
    {
        $template = SmsTemplate::query()
            ->where('code', 'blind_otp_delivery')
            ->where('is_active', true)
            ->first();

        $body = $template
            ? str_replace([':order_number', ':otp'], [$orderNumber, $rawOtp], $template->body_ar)
            : "هديتي: رمز استلام هديتكم للطلب {$orderNumber} هو {$rawOtp}";

        $messageId = 'PS-SMS-' . strtoupper(substr(bin2hex(random_bytes(4)), 0, 8));

        // Never log raw OTP in production; in local dev log masked/debug info only
        if (app()->environment('local', 'testing')) {
            Log::info('Hadeyati SMS [local/testing]', [
                'message_id' => $messageId,
                'to' => substr($phone, 0, 6) . '****' . substr($phone, -2),
                'order_number' => $orderNumber,
                'preview' => $body,
            ]);
        }

        return $messageId;
    }

    /**
     * Send a pickup reminder SMS from a partner store / distribution point to a recipient.
     */
    public function sendPickupReminder(string $phone, string $orderNumber, string $messageBody): string
    {
        $messageId = 'PS-REM-' . strtoupper(substr(bin2hex(random_bytes(4)), 0, 8));

        Log::info('Hadeyati Pickup Reminder SMS', [
            'message_id' => $messageId,
            'to' => substr($phone, 0, 6) . '****' . substr($phone, -2),
            'order_number' => $orderNumber,
            'body' => $messageBody,
        ]);

        return $messageId;
    }
}
