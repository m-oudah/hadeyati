<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            if (!Schema::hasColumn('categories', 'scope')) {
                $table->string('scope', 20)->default('both')->index()->after('slug');
            }
        });

        // Seed rich individual-item categories (بقوليات، معلبات، أجبان وألبان، دقيق وقمح، مسليات ومكسرات، إلخ)
        $itemCategories = [
            ['slug' => 'legumes',            'name_ar' => 'بقوليات وحبوب',         'name_en' => 'Legumes & Grains',      'icon' => '🫘', 'sort_order' => 10],
            ['slug' => 'canned-foods',       'name_ar' => 'معلبات',                'name_en' => 'Canned Foods',          'icon' => '🥫', 'sort_order' => 11],
            ['slug' => 'dairy-cheese',       'name_ar' => 'أجبان وألبان',          'name_en' => 'Dairy & Cheese',        'icon' => '🧀', 'sort_order' => 12],
            ['slug' => 'flour-wheat',        'name_ar' => 'دقيق وقمح وأرز',        'name_en' => 'Flour, Wheat & Rice',   'icon' => '🌾', 'sort_order' => 13],
            ['slug' => 'snacks-nuts',        'name_ar' => 'مسليات ومكسرات',        'name_en' => 'Snacks & Nuts',         'icon' => '🥜', 'sort_order' => 14],
            ['slug' => 'oils-ghee',          'name_ar' => 'زيوت وسمن',             'name_en' => 'Oils & Ghee',           'icon' => '🫒', 'sort_order' => 15],
            ['slug' => 'beverages-tea',      'name_ar' => 'مشروبات وسكر وشاي',     'name_en' => 'Beverages, Sugar & Tea', 'icon' => '☕', 'sort_order' => 16],
            ['slug' => 'household-cleaning', 'name_ar' => 'منظفات ومستلزمات منزلية', 'name_en' => 'Cleaning & Household',  'icon' => '🧴', 'sort_order' => 17],
            ['slug' => 'baby-care-items',    'name_ar' => 'مستلزمات أطفال وحليب',  'name_en' => 'Baby Care & Formula',   'icon' => '🍼', 'sort_order' => 18],
        ];

        $now = now();
        foreach ($itemCategories as $cat) {
            $exists = DB::table('categories')->where('slug', $cat['slug'])->exists();
            if (!$exists) {
                DB::table('categories')->insert([
                    'slug' => $cat['slug'],
                    'scope' => 'single_item',
                    'name_ar' => $cat['name_ar'],
                    'name_en' => $cat['name_en'],
                    'icon' => $cat['icon'],
                    'sort_order' => $cat['sort_order'],
                    'is_active' => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }

        // Seed starter individual items across the new categories (idempotent by slug)
        $catIds = DB::table('categories')->pluck('id', 'slug');
        $starterItems = [
            ['cat' => 'legumes',            'slug' => 'red-lentils-1kg',       'name_ar' => 'عدس أحمر مجروش',         'name_en' => 'Red Split Lentils',     'size_ar' => '1 كجم',       'size_en' => '1 kg',     'price_usd' => 2.20, 'img' => 'images/item-flour.jpg'],
            ['cat' => 'legumes',            'slug' => 'dried-chickpeas-1kg',   'name_ar' => 'حمص حب ناشف',            'name_en' => 'Dried Chickpeas',       'size_ar' => '1 كجم',       'size_en' => '1 kg',     'price_usd' => 2.50, 'img' => 'images/item-flour.jpg'],
            ['cat' => 'canned-foods',       'slug' => 'canned-fava-beans-400g','name_ar' => 'علبة فول مدمس',          'name_en' => 'Canned Fava Beans',     'size_ar' => '400 جم',      'size_en' => '400g',     'price_usd' => 1.10, 'img' => 'images/item-oil.jpg'],
            ['cat' => 'canned-foods',       'slug' => 'canned-tuna-pack-3',    'name_ar' => 'عبوة تونة (3 علب)',      'name_en' => 'Canned Tuna (3-Pack)',  'size_ar' => '3 × 160 جم',  'size_en' => '3 x 160g', 'price_usd' => 4.20, 'img' => 'images/item-oil.jpg'],
            ['cat' => 'dairy-cheese',       'slug' => 'white-cheese-500g',     'name_ar' => 'جبنة بيضاء طازجة',       'name_en' => 'Fresh White Cheese',    'size_ar' => '500 جم',      'size_en' => '500g',     'price_usd' => 3.50, 'img' => 'images/item-baby.jpg'],
            ['cat' => 'dairy-cheese',       'slug' => 'labneh-jar-500g',       'name_ar' => 'لبنة بلدية فاخرة',       'name_en' => 'Traditional Labneh',    'size_ar' => '500 جم',      'size_en' => '500g',     'price_usd' => 3.00, 'img' => 'images/item-baby.jpg'],
            ['cat' => 'flour-wheat',        'slug' => 'white-flour-25kg',      'name_ar' => 'كيس طحين أبيض',          'name_en' => 'White Wheat Flour Bag', 'size_ar' => '25 كجم',      'size_en' => '25 kg',    'price_usd' => 16.00,'img' => 'images/item-flour.jpg'],
            ['cat' => 'flour-wheat',        'slug' => 'basmati-rice-5kg',      'name_ar' => 'كيس أرز بسمتي فاخر',     'name_en' => 'Basmati Rice Bag',      'size_ar' => '5 كجم',       'size_en' => '5 kg',     'price_usd' => 9.50, 'img' => 'images/item-flour.jpg'],
            ['cat' => 'snacks-nuts',        'slug' => 'mixed-nuts-500g',       'name_ar' => 'مكسرات مشكلة محمصة',     'name_en' => 'Roasted Mixed Nuts',    'size_ar' => '500 جم',      'size_en' => '500g',     'price_usd' => 6.80, 'img' => 'images/basket-ramadan.jpg'],
            ['cat' => 'snacks-nuts',        'slug' => 'medjool-dates-1kg',     'name_ar' => 'تمر مجدول فاخر',         'name_en' => 'Premium Medjool Dates', 'size_ar' => '1 كجم',       'size_en' => '1 kg',     'price_usd' => 5.50, 'img' => 'images/basket-ramadan.jpg'],
            ['cat' => 'oils-ghee',          'slug' => 'sunflower-oil-3l',      'name_ar' => 'زيت نباتي للقلي والطبخ', 'name_en' => 'Sunflower Cooking Oil', 'size_ar' => '3 لتر',       'size_en' => '3L',       'price_usd' => 6.20, 'img' => 'images/item-oil.jpg'],
            ['cat' => 'beverages-tea',      'slug' => 'sugar-tea-combo',       'name_ar' => 'سكر أبيض وشاي أسود',     'name_en' => 'White Sugar & Black Tea','size_ar' => '2 كجم + علبة','size_en' => '2kg + Box','price_usd' => 4.80, 'img' => 'images/basket-karama.jpg'],
            ['cat' => 'household-cleaning', 'slug' => 'detergent-pack-3kg',    'name_ar' => 'مسحوق غسيل ومنظفات',     'name_en' => 'Laundry Detergent Pack','size_ar' => '3 كجم',       'size_en' => '3 kg',     'price_usd' => 5.40, 'img' => 'images/item-hygiene.jpg'],
            ['cat' => 'baby-care-items',    'slug' => 'baby-milk-formula-800g','name_ar' => 'علبة حليب أطفال رضع',    'name_en' => 'Infant Milk Formula',   'size_ar' => '800 جم',      'size_en' => '800g',     'price_usd' => 11.50,'img' => 'images/item-baby.jpg'],
        ];

        $hasUnitSize = Schema::hasColumn('items', 'unit_size_ar');
        $govIds = DB::table('governorates')->pluck('id');

        foreach ($starterItems as $si) {
            if (!isset($catIds[$si['cat']])) {
                continue;
            }
            if (DB::table('items')->where('slug', $si['slug'])->exists()) {
                continue;
            }

            $itemPayload = [
                'category_id' => $catIds[$si['cat']],
                'slug' => $si['slug'],
                'type' => 'single_item',
                'name_ar' => $si['name_ar'],
                'name_en' => $si['name_en'],
                'short_desc_ar' => $si['size_ar'],
                'short_desc_en' => $si['size_en'],
                'price_usd' => $si['price_usd'],
                'image_path' => $si['img'],
                'orders_count' => 0,
                'show_orders_count' => false,
                'is_featured' => false,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ];
            if ($hasUnitSize) {
                $itemPayload['unit_size_ar'] = $si['size_ar'];
                $itemPayload['unit_size_en'] = $si['size_en'];
            }

            $itemId = DB::table('items')->insertGetId($itemPayload);

            foreach ($govIds as $gid) {
                DB::table('item_governorate_stocks')->insert([
                    'item_id' => $itemId,
                    'governorate_id' => $gid,
                    'stock_quantity' => 999,
                    'low_stock_threshold' => 10,
                    'availability_status' => 'available',
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }
    }

    public function down(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            if (Schema::hasColumn('categories', 'scope')) {
                $table->dropIndex(['scope']);
                $table->dropColumn('scope');
            }
        });
    }
};
