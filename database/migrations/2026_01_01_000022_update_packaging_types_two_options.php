<?php

use App\Models\CurrencyRate;
use App\Models\PackagingType;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('packaging_types')) {
            return;
        }

        // Allow 4 decimal places so 9.90 NIS converts accurately at any ILS rate
        try {
            DB::statement('ALTER TABLE packaging_types MODIFY price_usd DECIMAL(10,4) NOT NULL DEFAULT 0.0000');
        } catch (\Throwable $e) {
            // Ignore if DB driver does not support MODIFY syntax
        }

        $ilsRate = 3.70;
        if (Schema::hasTable('currency_rates')) {
            $rate = CurrencyRate::query()->where('code', 'ILS')->value('rate_from_usd');
            if ($rate && (float) $rate > 0) {
                $ilsRate = (float) $rate;
            }
        }
        $customBagUsd = round(9.90 / $ilsRate, 4);

        PackagingType::query()->updateOrCreate(
            ['code' => 'dignified_standard'],
            [
                'name_ar' => 'تغليف إهداء كريم (مجاني)',
                'name_en' => 'Dignified Gift Wrap (Free)',
                'description_ar' => 'تغليف نظيف ومحكم الإغلاق يحفظ الخصوصية والكرامة.',
                'description_en' => 'Clean sealed gift wrap preserving dignity and privacy.',
                'price_usd' => 0.0000,
                'is_default' => true,
                'is_active' => true,
                'sort_order' => 1,
            ]
        );

        PackagingType::query()->updateOrCreate(
            ['code' => 'sand_gold_card'],
            [
                'name_ar' => 'تغليف بكيس مخصص مع بطاقة إهداء مخصصة',
                'name_en' => 'Custom Gift Bag & Personalized Gift Card',
                'description_ar' => 'تغليف أنيق بكيس مخصص مع كتابة بطاقة إهداء تحمل رسالتك الخاصة للمستفيد.',
                'description_en' => 'Custom gift bag with a personalized gift card carrying your message.',
                'price_usd' => $customBagUsd,
                'is_default' => false,
                'is_active' => true,
                'sort_order' => 2,
            ]
        );

        // Deactivate any extra options (e.g. family_keepsake_box) without deleting historical FKs
        PackagingType::query()
            ->whereNotIn('code', ['dignified_standard', 'sand_gold_card'])
            ->update(['is_active' => false, 'is_default' => false]);
    }

    public function down(): void
    {
        // Non-destructive rollback
    }
};
