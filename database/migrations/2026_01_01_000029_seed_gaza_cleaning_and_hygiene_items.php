<?php

use App\Models\Category;
use App\Models\CurrencyRate;
use App\Models\Governorate;
use App\Models\Item;
use App\Models\ItemGovernorateStock;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('categories') || !Schema::hasTable('items')) {
            return;
        }

        $ilsRate = (float) (CurrencyRate::query()->where('code', 'ILS')->value('rate_from_usd') ?: 3.70);
        if ($ilsRate <= 0.01) {
            $ilsRate = 3.70;
        }

        $hasScope = Schema::hasColumn('categories', 'scope');

        // Dedicated Cleaning & Personal Hygiene Category
        $catPayload = [
            'name_ar' => 'مواد التنظيف والنظافة الشخصية',
            'name_en' => 'Cleaning & Personal Hygiene',
            'description_ar' => 'مساحيق الغسيل، سوائل الجلي، المعقمات، الصابون، الشامبو، ومستلزمات النظافة اليومية للأسرة.',
            'description_en' => 'Laundry detergent, dishwashing liquid, bleach, soap, shampoo, and daily household hygiene essentials.',
            'icon' => '🧼',
            'sort_order' => 17,
            'is_active' => true,
        ];
        if ($hasScope) {
            $catPayload['scope'] = Category::SCOPE_SINGLE_ITEM;
        }

        $cleaningCat = Category::query()->updateOrCreate(
            ['slug' => 'gaza-cleaning-hygiene'],
            $catPayload
        );

        // Refine baby care category label if present
        Category::query()->where('slug', 'gaza-baby-hygiene')->update([
            'name_ar' => 'رعاية الأطفال والرضع',
            'name_en' => 'Baby & Infant Care',
        ]);

        // 10 Essential Gaza Local Market Cleaning & Hygiene Items (NIS ₪)
        $cleaningItems = [
            ['laundry-powder-3kg',     'مسحوق غسيل ملابس (3 كجم)',           'Laundry Detergent Powder (3 kg)',    '3 كجم',        '3 kg',        25.00, 'images/basket-baraka.jpg', true,  80],
            ['dishwashing-liquid-1l',  'سائل جلي الصحون المركز (1 لتر)',      'Concentrated Dishwashing Liquid (1 L)','1 لتر',      '1 L',          9.00, 'images/basket-baraka.jpg', false, 81],
            ['bleach-chlorine-2l',     'عبوة كلور مبيّض ومعقّم (2 لتر)',      'Bleach & Disinfectant (2 L)',        '2 لتر',        '2 L',         10.00, 'images/basket-baraka.jpg', false, 82],
            ['floor-disinfectant-2l',  'مطهّر ومنظّف أرضيات معطّر (2 لتر)',   'Scented Floor Disinfectant (2 L)',   '2 لتر',        '2 L',         12.00, 'images/basket-baraka.jpg', false, 83],
            ['bath-soap-6pack',        'عبوة صابون استحمام عائلي (6 قطع)',    'Family Bath Soap Pack (6 Bars)',     '6 قطع',        '6 Bars',      14.00, 'images/basket-baraka.jpg', true,  84],
            ['family-shampoo-700ml',   'شامبو شعر عائلي (700 مل)',            'Family Hair Shampoo (700 ml)',       '700 مل',       '700 ml',      18.00, 'images/basket-baraka.jpg', false, 85],
            ['toothpaste-brushes-set', 'طقم معجون أسنان وفرشاتين عائلي',      'Toothpaste & 2 Toothbrushes Set',    'طقم عائلي',    'Family Set',  15.00, 'images/basket-baraka.jpg', false, 86],
            ['handwash-liquid-500ml',  'سائل غسيل اليدين المعقّم (500 مل)',   'Antibacterial Hand Wash (500 ml)',   '500 مل',       '500 ml',      11.00, 'images/basket-baraka.jpg', false, 87],
            ['paper-towels-6rolls',    'عبوة ورق مطبخ ومناديل (6 رولات)',     'Kitchen Paper Towels (6 Rolls)',     '6 رولات',      '6 Rolls',     16.00, 'images/basket-baraka.jpg', false, 88],
            ['sponges-trashbags-pack', 'طقم إسفنج جلي وأكياس نفايات',         'Dish Sponges & Trash Bags Pack',     'طقم منزلي',    'Home Pack',   12.00, 'images/basket-baraka.jpg', false, 89],
        ];

        $govs = Governorate::query()->where('is_active', true)->get();

        foreach ($cleaningItems as [$slug, $nameAr, $nameEn, $unitAr, $unitEn, $priceNis, $img, $featured, $sort]) {
            $priceUsd = round($priceNis / $ilsRate, 2);

            $item = Item::query()->updateOrCreate(
                ['slug' => $slug],
                [
                    'category_id' => $cleaningCat->id,
                    'type' => 'single_item',
                    'name_ar' => $nameAr,
                    'name_en' => $nameEn,
                    'unit_size_ar' => $unitAr,
                    'unit_size_en' => $unitEn,
                    'short_desc_ar' => "{$nameAr} — متوفر وفق أسعار الأسواق المحلية في قطاع غزة.",
                    'short_desc_en' => "{$nameEn} — locally sourced at Gaza market pricing.",
                    'description_ar' => "مستلزم نظافة أساسي ({$nameAr} — {$unitAr}) متاح للإهداء الفردي أو ضمن حملات المؤسسات في محافظات قطاع غزة الخمس.",
                    'description_en' => "Essential household hygiene item ({$nameEn} — {$unitEn}) available for individual gifting or relief campaigns across Gaza.",
                    'price_usd' => $priceUsd,
                    'image_path' => $img,
                    'image_alt_ar' => "{$nameAr} — منصة هديتي",
                    'image_alt_en' => "{$nameEn} — Hadeyati Platform",
                    'show_orders_count' => true,
                    'is_featured' => $featured,
                    'is_active' => true,
                    'sort_order' => $sort,
                ]
            );

            foreach ($govs as $gov) {
                ItemGovernorateStock::query()->updateOrCreate(
                    ['item_id' => $item->id, 'governorate_id' => $gov->id],
                    [
                        'stock_quantity' => 100,
                        'low_stock_threshold' => 10,
                        'availability_status' => 'available',
                    ]
                );
            }
        }
    }

    public function down(): void
    {
        // Keep seeded cleaning items non-destructive on rollback
    }
};
