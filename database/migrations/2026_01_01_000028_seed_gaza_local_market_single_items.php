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

        // 1. Curated Gaza Local Market Single-Item Categories
        $categoriesDef = [
            [
                'slug' => 'gaza-grains-flour',
                'name_ar' => 'الطحين والحبوب والأرز',
                'name_en' => 'Flour, Rice & Grains',
                'description_ar' => 'الطحين الأبيض والأرز البسمتي والمصري والبرغل الأساسي للمائدة اليومية.',
                'description_en' => 'White flour, basmati & Egyptian rice, and bulgur staples.',
                'icon' => '🌾',
                'sort_order' => 10,
            ],
            [
                'slug' => 'gaza-oils-ghee',
                'name_ar' => 'الزيوت والسمنة',
                'name_en' => 'Cooking Oils & Ghee',
                'description_ar' => 'زيت الطهي النباتي وزيت الزيتون الفلسطيني البكر والسمنة.',
                'description_en' => 'Vegetable cooking oil, Palestinian extra virgin olive oil, and ghee.',
                'icon' => '🫒',
                'sort_order' => 11,
            ],
            [
                'slug' => 'gaza-legumes-pasta',
                'name_ar' => 'البقوليات والمكرونة',
                'name_en' => 'Legumes & Pasta',
                'description_ar' => 'العدس الأحمر والحمص والفاصولياء البيضاء والمكرونة المتنوعة.',
                'description_en' => 'Red lentils, chickpeas, white beans, and assorted pasta.',
                'icon' => '🫘',
                'sort_order' => 12,
            ],
            [
                'slug' => 'gaza-canned-goods',
                'name_ar' => 'المعلبات والصلصات',
                'name_en' => 'Canned Goods & Sauces',
                'description_ar' => 'الفول المدمس وصلصة الطماطم والتونة واللحوم الحلال والحلاوة.',
                'description_en' => 'Fava beans, tomato paste, tuna, halal canned meat, and halawa.',
                'icon' => '🥫',
                'sort_order' => 13,
            ],
            [
                'slug' => 'gaza-sugar-tea-coffee',
                'name_ar' => 'السكر والشاي والقهوة',
                'name_en' => 'Sugar, Tea & Coffee',
                'description_ar' => 'السكر الأبيض والشاي الأسود والقهوة العربية المحمصة بالهيل.',
                'description_en' => 'White sugar, black tea, and cardamom Arabic coffee.',
                'icon' => '☕',
                'sort_order' => 14,
            ],
            [
                'slug' => 'gaza-dairy-eggs',
                'name_ar' => 'الأجبان والألبان والبيض',
                'name_en' => 'Dairy, Cheese & Eggs',
                'description_ar' => 'البيض الطازج والأجبان وحليب البودرة كامل الدسم.',
                'description_en' => 'Fresh eggs, cheese, and full-cream powdered milk.',
                'icon' => '🧀',
                'sort_order' => 15,
            ],
            [
                'slug' => 'gaza-baby-hygiene',
                'name_ar' => 'رعاية الأطفال والمنظفات',
                'name_en' => 'Baby Care & Cleaning',
                'description_ar' => 'حليب الأطفال والحفاضات ومنظفات الغسيل الأساسية للأسرة.',
                'description_en' => 'Infant formula, diapers, and household laundry essentials.',
                'icon' => '👶',
                'sort_order' => 16,
            ],
        ];

        $catMap = [];
        foreach ($categoriesDef as $c) {
            $payload = [
                'name_ar' => $c['name_ar'],
                'name_en' => $c['name_en'],
                'description_ar' => $c['description_ar'],
                'description_en' => $c['description_en'],
                'icon' => $c['icon'],
                'sort_order' => $c['sort_order'],
                'is_active' => true,
            ];
            if ($hasScope) {
                $payload['scope'] = Category::SCOPE_SINGLE_ITEM;
            }
            $catMap[$c['slug']] = Category::query()->updateOrCreate(['slug' => $c['slug']], $payload);
        }

        // 2. Gaza Local Market Single Items (Prices in ILS ₪ converted cleanly to USD)
        $singleItems = [
            // Flour, Rice & Grains
            ['flour-sack-25kg',      'gaza-grains-flour',     'كيس طحين أبيض (25 كجم)',           'White Flour Sack (25 kg)',          '25 كجم',       '25 kg',       75.00, 'images/item-flour.jpg',    true,  10],
            ['flour-sack-10kg',      'gaza-grains-flour',     'كيس طحين أبيض عائلي (10 كجم)',     'Family White Flour (10 kg)',        '10 كجم',       '10 kg',       32.00, 'images/item-flour.jpg',    false, 11],
            ['basmati-rice-1kg',     'gaza-grains-flour',     'أرز بسمتي حبة طويلة (1 كجم)',      'Premium Basmati Rice (1 kg)',       '1 كجم',        '1 kg',        12.00, 'images/item-flour.jpg',    false, 12],
            ['egyptian-rice-5kg',    'gaza-grains-flour',     'كيس أرز مصري حبة قصيرة (5 كجم)',   'Egyptian Short-Grain Rice (5 kg)',  '5 كجم',        '5 kg',        42.00, 'images/item-flour.jpg',    true,  13],
            ['bulgur-1kg',           'gaza-grains-flour',     'برغل بلدي خشن / ناعم (1 كجم)',     'Local Bulgur Wheat (1 kg)',         '1 كجم',        '1 kg',        10.00, 'images/item-flour.jpg',    false, 14],

            // Oils & Ghee
            ['cooking-oil-box-5l',   'gaza-oils-ghee',        'عبوة زيت طهي نباتي (5 لتر)',       'Vegetable Cooking Oil (5 L)',       '5 لتر',        '5 L',         52.00, 'images/item-oil.jpg',      true,  20],
            ['cooking-oil-1l',       'gaza-oils-ghee',        'زجاجة زيت طهي نباتي (1 لتر)',      'Vegetable Cooking Oil (1 L)',       '1 لتر',        '1 L',         12.00, 'images/item-oil.jpg',      false, 21],
            ['olive-oil-1l',         'gaza-oils-ghee',        'زيت زيتون فلسطيني بكر (1 لتر)',    'Palestinian Virgin Olive Oil (1 L)','1 لتر',        '1 L',         48.00, 'images/item-oil.jpg',      true,  22],
            ['vegetable-ghee-1kg',   'gaza-oils-ghee',        'علبة سمنة نباتية (1 كجم)',         'Vegetable Ghee Tin (1 kg)',         '1 كجم',        '1 kg',        22.00, 'images/item-oil.jpg',      false, 23],

            // Legumes & Pasta
            ['red-lentils-1kg',      'gaza-legumes-pasta',    'عدس أحمر مجروش (1 كجم)',           'Split Red Lentils (1 kg)',          '1 كجم',        '1 kg',        11.00, 'images/basket-baraka.jpg', false, 30],
            ['chickpeas-1kg',        'gaza-legumes-pasta',    'حمص حب بلدي (1 كجم)',              'Dry Chickpeas (1 kg)',              '1 كجم',        '1 kg',        12.00, 'images/basket-baraka.jpg', false, 31],
            ['white-beans-1kg',      'gaza-legumes-pasta',    'فاصولياء بيضاء جافة (1 كجم)',      'Dry White Beans (1 kg)',            '1 كجم',        '1 kg',        14.00, 'images/basket-baraka.jpg', false, 32],
            ['pasta-pack-3x500g',    'gaza-legumes-pasta',    'حزمة مكرونة متنوعة (3 عبوات)',     'Assorted Pasta Pack (3×500 g)',     '1.5 كجم',      '1.5 kg',      13.50, 'images/basket-baraka.jpg', false, 33],

            // Canned Goods & Sauces
            ['fava-beans-can-400g',  'gaza-canned-goods',     'علبة فول مدمس جاهز (400 جم)',      'Canned Fava Beans (400 g)',         '400 جم',       '400 g',        5.50, 'images/basket-baraka.jpg', false, 40],
            ['tomato-paste-800g',    'gaza-canned-goods',     'معجون صلصة طماطم (800 جم)',        'Tomato Paste Can (800 g)',          '800 جم',       '800 g',       11.00, 'images/basket-baraka.jpg', false, 41],
            ['tuna-pack-3x160g',     'gaza-canned-goods',     'حزمة تونة بالزيت (3 علب)',         'Tuna in Oil Pack (3×160 g)',        '3 علب',        '3 Cans',      21.00, 'images/basket-baraka.jpg', false, 42],
            ['halal-beef-can-340g',  'gaza-canned-goods',     'علبة لحم بقر حلال معلب (340 جم)',  'Halal Canned Beef (340 g)',         '340 جم',       '340 g',       16.00, 'images/basket-baraka.jpg', false, 43],
            ['halawa-500g',          'gaza-canned-goods',     'حلاوة طحينية سادة (500 جم)',       'Plain Tahini Halawa (500 g)',       '500 جم',       '500 g',       15.00, 'images/basket-baraka.jpg', false, 44],

            // Sugar, Tea & Coffee
            ['white-sugar-5kg',      'gaza-sugar-tea-coffee', 'كيس سكر أبيض ناعم (5 كجم)',        'Fine White Sugar (5 kg)',           '5 كجم',        '5 kg',        28.00, 'images/item-flour.jpg',    true,  50],
            ['black-tea-100bags',    'gaza-sugar-tea-coffee', 'عبوة شاي أسود فاخر (100 كيس)',     'Premium Black Tea (100 Bags)',      '100 كيس',      '100 Bags',    16.00, 'images/basket-baraka.jpg', false, 51],
            ['arabic-coffee-500g',   'gaza-sugar-tea-coffee', 'قهوة عربية محمصة بالهيل (500 جم)', 'Cardamom Arabic Coffee (500 g)',    '500 جم',       '500 g',       26.00, 'images/basket-baraka.jpg', false, 52],

            // Dairy, Cheese & Eggs
            ['fresh-eggs-30',        'gaza-dairy-eggs',       'كرتونة بيض طازج (30 بيضة)',        'Fresh Eggs Tray (30 Eggs)',         '30 بيضة',      '30 Eggs',     24.00, 'images/basket-produce.jpg',false, 60],
            ['white-cheese-500g',    'gaza-dairy-eggs',       'علبة جبنة بيضاء / مثلثات (500 جم)','White / Spread Cheese (500 g)',     '500 جم',       '500 g',       15.00, 'images/basket-baraka.jpg', false, 61],
            ['powdered-milk-900g',   'gaza-dairy-eggs',       'حليب بودرة كامل الدسم (900 جم)',   'Full-Cream Milk Powder (900 g)',    '900 جم',       '900 g',       34.00, 'images/basket-baby.jpg',   false, 62],

            // Baby Care & Cleaning
            ['infant-formula-400g',  'gaza-baby-hygiene',     'علبة حليب أطفال رضع (400 جم)',     'Infant Formula Tin (400 g)',        '400 جم',       '400 g',       38.00, 'images/basket-baby.jpg',   true,  70],
            ['baby-diapers-pack',    'gaza-baby-hygiene',     'عبوة حفاضات أطفال اقتصادية',       'Economy Baby Diapers Pack',         'عبوة عائلية',  'Family Pack', 35.00, 'images/basket-baby.jpg',   false, 71],
            ['laundry-powder-3kg',   'gaza-baby-hygiene',     'مسحوق غسيل ملابس (3 كجم)',         'Laundry Detergent Powder (3 kg)',   '3 كجم',        '3 kg',        25.00, 'images/basket-baraka.jpg', false, 72],
        ];

        $keepSlugs = [];
        $govs = Governorate::query()->where('is_active', true)->get();

        foreach ($singleItems as [$slug, $catSlug, $nameAr, $nameEn, $unitAr, $unitEn, $priceNis, $img, $featured, $sort]) {
            $keepSlugs[] = $slug;
            $priceUsd = round($priceNis / $ilsRate, 2);

            $item = Item::query()->updateOrCreate(
                ['slug' => $slug],
                [
                    'category_id' => $catMap[$catSlug]->id,
                    'type' => 'single_item',
                    'name_ar' => $nameAr,
                    'name_en' => $nameEn,
                    'unit_size_ar' => $unitAr,
                    'unit_size_en' => $unitEn,
                    'short_desc_ar' => "{$nameAr} — متوفر وفق أسعار الأسواق المحلية في قطاع غزة.",
                    'short_desc_en' => "{$nameEn} — sourced locally at Gaza market pricing.",
                    'description_ar' => "صنف أساسي عالي الجودة ({$nameAr} — {$unitAr}) متاح للإهداء الفردي أو ضمن حملات المؤسسات في جميع محافظات قطاع غزة.",
                    'description_en' => "Quality essential item ({$nameEn} — {$unitEn}) available for individual gifting or institutional relief campaigns across Gaza.",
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

        // Safely deactivate legacy single_item rows not in the new curated Gaza catalog (preserves old order history)
        Item::query()
            ->where('type', 'single_item')
            ->whereNotIn('slug', $keepSlugs)
            ->update(['is_active' => false]);
    }

    public function down(): void
    {
        // Keep seeded catalog non-destructive on rollback
    }
};
