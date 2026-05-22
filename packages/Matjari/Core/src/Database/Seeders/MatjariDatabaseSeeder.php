<?php

namespace Matjari\Core\Database\Seeders;

use Illuminate\Database\Seeder;

/**
 * متجري | Matjari - Seeder الرئيسي
 * يشغل كل الـ Seeders بالترتيب الصحيح
 */
class MatjariDatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('🌱 بدء إدخال بيانات متجري التجريبية...');

        $this->call([
            GovernoratesSeeder::class,          // محافظات العراق
            SubscriptionPlansSeeder::class,     // خطط الاشتراك
            DemoStoresSeeder::class,            // متاجر تجريبية
            DemoProductsSeeder::class,          // منتجات تجريبية
        ]);

        $this->command->info('✅ تم إدخال البيانات بنجاح!');
    }
}
