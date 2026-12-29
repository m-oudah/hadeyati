<?php

use App\Models\City;
use App\Models\Governorate;
use App\Models\PickupPoint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('governorates') || !Schema::hasTable('cities')) {
            return;
        }

        $geo = [
            [
                'code' => 'north',
                'name_ar' => 'محافظة شمال غزة',
                'name_en' => 'North Gaza',
                'base_delivery_fee_usd' => 5.00,
                'sort_order' => 1,
                'cities' => [
                    ['name_ar' => 'جباليا', 'name_en' => 'Jabalia', 'fee' => null],
                    ['name_ar' => 'مخيم جباليا', 'name_en' => 'Jabalia Camp', 'fee' => null],
                    ['name_ar' => 'بيت لاهيا', 'name_en' => 'Beit Lahia', 'fee' => 6.00],
                    ['name_ar' => 'بيت حانون', 'name_en' => 'Beit Hanoun', 'fee' => 6.50],
                    ['name_ar' => 'أم النصر (القرية البدوية)', 'name_en' => 'Umm al-Nasser', 'fee' => 6.00],
                    ['name_ar' => 'عزبة بيت حانون', 'name_en' => 'Izbat Beit Hanoun', 'fee' => 6.50],
                ],
            ],
            [
                'code' => 'gaza',
                'name_ar' => 'محافظة غزة',
                'name_en' => 'Gaza Governorate',
                'base_delivery_fee_usd' => 4.00,
                'sort_order' => 2,
                'cities' => [
                    ['name_ar' => 'مدينة غزة', 'name_en' => 'Gaza City', 'fee' => 3.50],
                    ['name_ar' => 'الرمال', 'name_en' => 'Al-Rimal', 'fee' => 3.50],
                    ['name_ar' => 'مخيم الشاطئ', 'name_en' => 'Al-Shati Camp', 'fee' => 4.00],
                    ['name_ar' => 'الشجاعية', 'name_en' => "Al-Shuja'iya", 'fee' => 4.50],
                    ['name_ar' => 'تل الهوى', 'name_en' => 'Tel Al-Hawa', 'fee' => 4.00],
                    ['name_ar' => 'الشيخ رضوان', 'name_en' => 'Sheikh Radwan', 'fee' => 4.00],
                    ['name_ar' => 'النصر', 'name_en' => 'Al-Nasr', 'fee' => 4.00],
                    ['name_ar' => 'الصبرة', 'name_en' => 'Al-Sabra', 'fee' => 4.00],
                    ['name_ar' => 'الزيتون', 'name_en' => 'Al-Zeitoun', 'fee' => 4.50],
                    ['name_ar' => 'التفاح', 'name_en' => 'Al-Tuffah', 'fee' => 4.50],
                    ['name_ar' => 'الدرج', 'name_en' => 'Al-Daraj', 'fee' => 4.00],
                    ['name_ar' => 'الشيخ عجلين', 'name_en' => 'Sheikh Ajleen', 'fee' => 4.50],
                    ['name_ar' => 'المغراقة', 'name_en' => 'Al-Mughraqa', 'fee' => 4.50],
                    ['name_ar' => 'مدينة الزهراء', 'name_en' => 'Al-Zahra', 'fee' => 4.50],
                    ['name_ar' => 'جحر الديك', 'name_en' => 'Juhor ad-Dik', 'fee' => 5.00],
                ],
            ],
            [
                'code' => 'middle',
                'name_ar' => 'المحافظة الوسطى',
                'name_en' => 'Middle Area (Deir al-Balah)',
                'base_delivery_fee_usd' => 4.00,
                'sort_order' => 3,
                'cities' => [
                    ['name_ar' => 'دير البلح', 'name_en' => 'Deir al-Balah', 'fee' => 3.50],
                    ['name_ar' => 'مخيم دير البلح', 'name_en' => 'Deir al-Balah Camp', 'fee' => 3.50],
                    ['name_ar' => 'النصيرات', 'name_en' => 'Nuseirat', 'fee' => 4.00],
                    ['name_ar' => 'مخيم النصيرات', 'name_en' => 'Nuseirat Camp', 'fee' => 4.00],
                    ['name_ar' => 'البريج', 'name_en' => 'Bureij', 'fee' => 4.00],
                    ['name_ar' => 'مخيم المغازي', 'name_en' => 'Maghazi Camp', 'fee' => 4.00],
                    ['name_ar' => 'الزوايدة', 'name_en' => 'Al-Zawayda', 'fee' => 4.00],
                    ['name_ar' => 'المصدر', 'name_en' => 'Al-Musaddar', 'fee' => 4.50],
                    ['name_ar' => 'وادي السلقا', 'name_en' => 'Wadi al-Salqa', 'fee' => 4.50],
                ],
            ],
            [
                'code' => 'khan_yunis',
                'name_ar' => 'محافظة خانيونس',
                'name_en' => 'Khan Yunis',
                'base_delivery_fee_usd' => 4.50,
                'sort_order' => 4,
                'cities' => [
                    ['name_ar' => 'خانيونس المركز', 'name_en' => 'Khan Yunis Central', 'fee' => 4.00],
                    ['name_ar' => 'مخيم خانيونس', 'name_en' => 'Khan Yunis Camp', 'fee' => 4.00],
                    ['name_ar' => 'المواصي', 'name_en' => 'Al-Mawasi', 'fee' => 5.00],
                    ['name_ar' => 'بني سهيلا', 'name_en' => 'Bani Suheila', 'fee' => 4.50],
                    ['name_ar' => 'عبسان الكبيرة', 'name_en' => 'Abasan al-Kabira', 'fee' => 5.00],
                    ['name_ar' => 'عبسان الجديدة', 'name_en' => 'Abasan al-Jadida', 'fee' => 5.00],
                    ['name_ar' => 'القرارة', 'name_en' => 'Al-Qarara', 'fee' => 4.50],
                    ['name_ar' => 'خزاعة', 'name_en' => "Khuza'a", 'fee' => 5.00],
                    ['name_ar' => 'الفخاري', 'name_en' => 'Al-Fukhari', 'fee' => 5.00],
                    ['name_ar' => 'حي الأمل', 'name_en' => 'Al-Amal', 'fee' => 4.00],
                    ['name_ar' => 'مدينة حمد', 'name_en' => 'Hamad City', 'fee' => 4.50],
                ],
            ],
            [
                'code' => 'rafah',
                'name_ar' => 'محافظة رفح',
                'name_en' => 'Rafah',
                'base_delivery_fee_usd' => 5.00,
                'sort_order' => 5,
                'cities' => [
                    ['name_ar' => 'رفح المركز', 'name_en' => 'Rafah Central', 'fee' => 4.50],
                    ['name_ar' => 'تل السلطان', 'name_en' => 'Tel al-Sultan', 'fee' => 5.00],
                    ['name_ar' => 'مخيم الشابورة', 'name_en' => 'Al-Shaboura Camp', 'fee' => 4.50],
                    ['name_ar' => 'مخيم يبنا', 'name_en' => 'Yibna Camp', 'fee' => 4.50],
                    ['name_ar' => 'الحي السعودي', 'name_en' => 'Al-Saudi Neighborhood', 'fee' => 5.00],
                    ['name_ar' => 'الجنينة', 'name_en' => 'Al-Jeneina', 'fee' => 4.50],
                    ['name_ar' => 'خربة العدس', 'name_en' => 'Khirbet al-Adas', 'fee' => 5.00],
                    ['name_ar' => 'مصبح', 'name_en' => 'Musbah', 'fee' => 5.00],
                    ['name_ar' => 'النصر (البيوك)', 'name_en' => 'Al-Nasr (Al-Bayuk)', 'fee' => 5.00],
                    ['name_ar' => 'الشوكة', 'name_en' => 'Al-Shawka', 'fee' => 5.50],
                    ['name_ar' => 'موراج', 'name_en' => 'Morag', 'fee' => 5.50],
                ],
            ],
        ];

        $hasPickupPoints = Schema::hasTable('pickup_points');

        foreach ($geo as $g) {
            $gov = Governorate::query()->firstOrCreate(
                ['code' => $g['code']],
                [
                    'name_ar' => $g['name_ar'],
                    'name_en' => $g['name_en'],
                    'base_delivery_fee_usd' => $g['base_delivery_fee_usd'],
                    'sort_order' => $g['sort_order'],
                    'is_active' => true,
                ]
            );

            foreach ($g['cities'] as $c) {
                $city = City::query()->updateOrCreate(
                    ['governorate_id' => $gov->id, 'name_en' => $c['name_en']],
                    [
                        'name_ar' => $c['name_ar'],
                        'delivery_fee_override_usd' => $c['fee'],
                        'is_active' => true,
                    ]
                );

                if ($hasPickupPoints && !PickupPoint::query()->where('city_id', $city->id)->exists()) {
                    PickupPoint::query()->create([
                        'city_id' => $city->id,
                        'name_ar' => 'نقطة استلام ' . $c['name_ar'],
                        'name_en' => $c['name_en'] . ' Pickup Point',
                        'address_ar' => $c['name_ar'] . ' - ' . $gov->name_ar,
                        'address_en' => $c['name_en'] . ', ' . $gov->name_en,
                        'delivery_fee_override_usd' => 0.00,
                        'is_active' => true,
                    ]);
                }
            }
        }
    }

    public function down(): void
    {
        // Keep seeded cities intact on rollback to avoid breaking existing foreign keys on orders/beneficiaries.
    }
};
