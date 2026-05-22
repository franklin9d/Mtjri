<?php

namespace Matjari\Core\Database\Seeders;

use Illuminate\Database\Seeder;
use Matjari\Core\Models\Governorate;

/**
 * متجري | Matjari - محافظات العراق الـ 18
 */
class GovernoratesSeeder extends Seeder
{
    public function run(): void
    {
        $governorates = [
            // الوسط
            ['code' => 'baghdad',      'name_ar' => 'بغداد',                  'name_en' => 'Baghdad',      'region' => 'center',    'sort_order' => 1],
            ['code' => 'anbar',        'name_ar' => 'الأنبار',                'name_en' => 'Anbar',        'region' => 'center',    'sort_order' => 2],
            ['code' => 'babylon',      'name_ar' => 'بابل',                   'name_en' => 'Babylon',      'region' => 'center',    'sort_order' => 3],
            ['code' => 'karbala',      'name_ar' => 'كربلاء',                 'name_en' => 'Karbala',      'region' => 'center',    'sort_order' => 4],
            ['code' => 'najaf',        'name_ar' => 'النجف',                  'name_en' => 'Najaf',        'region' => 'center',    'sort_order' => 5],
            ['code' => 'wasit',        'name_ar' => 'واسط',                   'name_en' => 'Wasit',        'region' => 'center',    'sort_order' => 6],
            ['code' => 'diyala',       'name_ar' => 'ديالى',                  'name_en' => 'Diyala',       'region' => 'center',    'sort_order' => 7],
            ['code' => 'salahuddin',   'name_ar' => 'صلاح الدين',             'name_en' => 'Salah Al-Din', 'region' => 'center',    'sort_order' => 8],
            ['code' => 'qadisiyyah',   'name_ar' => 'القادسية',               'name_en' => 'Qadisiyyah',   'region' => 'center',    'sort_order' => 9],

            // الجنوب
            ['code' => 'basra',        'name_ar' => 'البصرة',                 'name_en' => 'Basra',        'region' => 'south',     'sort_order' => 10],
            ['code' => 'maysan',       'name_ar' => 'ميسان',                  'name_en' => 'Maysan',       'region' => 'south',     'sort_order' => 11],
            ['code' => 'dhi_qar',      'name_ar' => 'ذي قار',                 'name_en' => 'Dhi Qar',      'region' => 'south',     'sort_order' => 12],
            ['code' => 'muthanna',     'name_ar' => 'المثنى',                 'name_en' => 'Muthanna',     'region' => 'south',     'sort_order' => 13],

            // الشمال
            ['code' => 'mosul',        'name_ar' => 'نينوى',                  'name_en' => 'Nineveh',      'region' => 'north',     'sort_order' => 14],
            ['code' => 'kirkuk',       'name_ar' => 'كركوك',                  'name_en' => 'Kirkuk',       'region' => 'north',     'sort_order' => 15],

            // إقليم كردستان
            ['code' => 'erbil',        'name_ar' => 'أربيل',                  'name_en' => 'Erbil',        'name_ku' => 'هەولێر',  'region' => 'kurdistan', 'sort_order' => 16],
            ['code' => 'sulaymaniyah', 'name_ar' => 'السليمانية',             'name_en' => 'Sulaymaniyah', 'name_ku' => 'سلێمانی', 'region' => 'kurdistan', 'sort_order' => 17],
            ['code' => 'dohuk',        'name_ar' => 'دهوك',                   'name_en' => 'Dohuk',        'name_ku' => 'دهۆک',    'region' => 'kurdistan', 'sort_order' => 18],
        ];

        foreach ($governorates as $gov) {
            Governorate::updateOrCreate(
                ['code' => $gov['code']],
                array_merge($gov, ['country_code' => 'IQ', 'is_active' => true])
            );
        }

        $this->command->info('  ✓ تم إدخال ' . count($governorates) . ' محافظة عراقية');
    }
}
