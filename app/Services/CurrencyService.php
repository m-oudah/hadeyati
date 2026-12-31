<?php

namespace App\Services;

use App\Models\CurrencyRate;
use Illuminate\Support\Collection;

/**
 * Platform operates strictly in Israeli New Shekel (ILS / ₪).
 * Zero database queries — pure in-memory fixed ILS conversion & formatting.
 */
class CurrencyService
{
    public const ILS_RATE = 3.70;

    protected static ?CurrencyRate $ilsRateInstance = null;

    protected static function ilsRateModel(): CurrencyRate
    {
        if (self::$ilsRateInstance === null) {
            self::$ilsRateInstance = new CurrencyRate([
                'code' => 'ILS',
                'symbol' => '₪',
                'name_ar' => 'شيكل إسرائيلي',
                'name_en' => 'Israeli Shekel',
                'rate_from_usd' => self::ILS_RATE,
                'is_active' => true,
            ]);
        }

        return self::$ilsRateInstance;
    }

    public function activeCurrencies(): Collection
    {
        return collect([self::ilsRateModel()]);
    }

    public function getRate(?string $currencyCode = 'ILS'): CurrencyRate
    {
        return self::ilsRateModel();
    }

    public function convertFromUsd(float $amountUsd, ?string $currencyCode = 'ILS'): float
    {
        return round($amountUsd * self::ILS_RATE, 2);
    }

    public function format(float $amountUsd, ?string $currencyCode = 'ILS'): string
    {
        $converted = round($amountUsd * self::ILS_RATE, 2);

        return '₪' . number_format($converted, 2);
    }
}
