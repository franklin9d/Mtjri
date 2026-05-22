<?php

namespace Matjari\Core\Database\Seeders;

use Illuminate\Database\Seeder;
use Matjari\Core\Models\SubscriptionPlan;

/**
 * متجري | Matjari - خطط الاشتراك الثلاثة
 */
class SubscriptionPlansSeeder extends Seeder
{
    public function run(): void
    {
        $plans = [
            // ========== الخطة المجانية ==========
            [
                'key' => 'free',
                'name' => 'الخطة المجانية',
                'name_en' => 'Free',
                'description' => 'مناسبة للبداية والتجربة - متجر واحد و20 منتج',
                'price_monthly' => 0,
                'price_yearly' => 0,
                'currency' => 'IQD',
                'product_limit' => 20,
                'staff_limit' => 0,
                'store_limit' => 1,
                'order_limit_monthly' => 100,
                'storage_limit_mb' => 100,
                'custom_domain_enabled' => false,
                'analytics_enabled' => false,
                'advanced_analytics_enabled' => false,
                'coupons_enabled' => false,
                'whatsapp_checkout_enabled' => true,
                'multi_currency_enabled' => false,
                'priority_support' => false,
                'api_access' => false,
                'remove_branding' => false,
                'features' => [
                    'متجر واحد',
                    '20 منتج كحد أقصى',
                    'رابط فرعي matjari.com/متجرك',
                    'طلبات عبر واتساب',
                    'قالب واحد',
                    '100 طلب شهرياً',
                ],
                'sort_order' => 1,
                'color' => '#6b7280',
                'icon' => 'fa-rocket',
                'is_featured' => false,
                'is_active' => true,
            ],

            // ========== الخطة الاحترافية ==========
            [
                'key' => 'pro',
                'name' => 'الخطة الاحترافية',
                'name_en' => 'Pro',
                'description' => 'مناسبة للمتاجر النامية - 500 منتج وكوبونات وتحليلات',
                'price_monthly' => 25000,       // 25,000 د.ع شهرياً
                'price_yearly' => 250000,       // 250,000 د.ع سنوياً (شهرين مجاناً)
                'currency' => 'IQD',
                'product_limit' => 500,
                'staff_limit' => 2,
                'store_limit' => 2,
                'order_limit_monthly' => -1,    // غير محدود
                'storage_limit_mb' => 2048,     // 2 GB
                'custom_domain_enabled' => false,
                'analytics_enabled' => true,
                'advanced_analytics_enabled' => false,
                'coupons_enabled' => true,
                'whatsapp_checkout_enabled' => true,
                'multi_currency_enabled' => false,
                'priority_support' => false,
                'api_access' => false,
                'remove_branding' => false,
                'features' => [
                    'متجران',
                    '500 منتج',
                    'موظفان (Staff)',
                    'كوبونات وخصومات',
                    'تحليلات أساسية',
                    'طلبات غير محدودة',
                    'دعم فني عادي',
                    '2 GB تخزين للصور',
                ],
                'sort_order' => 2,
                'color' => '#047857',
                'icon' => 'fa-star',
                'is_featured' => true,          // الأكثر طلباً
                'is_active' => true,
            ],

            // ========== خطة الأعمال ==========
            [
                'key' => 'business',
                'name' => 'خطة الأعمال',
                'name_en' => 'Business',
                'description' => 'مناسبة للمتاجر الكبيرة - منتجات غير محدودة + دومين خاص',
                'price_monthly' => 75000,       // 75,000 د.ع شهرياً
                'price_yearly' => 750000,       // 750,000 د.ع سنوياً
                'currency' => 'IQD',
                'product_limit' => -1,          // غير محدود
                'staff_limit' => 10,
                'store_limit' => 5,
                'order_limit_monthly' => -1,
                'storage_limit_mb' => 10240,    // 10 GB
                'custom_domain_enabled' => true,
                'analytics_enabled' => true,
                'advanced_analytics_enabled' => true,
                'coupons_enabled' => true,
                'whatsapp_checkout_enabled' => true,
                'multi_currency_enabled' => true,
                'priority_support' => true,
                'api_access' => true,
                'remove_branding' => true,
                'features' => [
                    '5 متاجر',
                    'منتجات غير محدودة',
                    '10 موظفين',
                    'كوبونات متقدمة',
                    'تحليلات متقدمة',
                    'دومين خاص (yourbrand.com)',
                    'إزالة شعار متجري',
                    'API access',
                    'دعم فني مميز',
                    '10 GB تخزين',
                ],
                'sort_order' => 3,
                'color' => '#d4a574',
                'icon' => 'fa-crown',
                'is_featured' => false,
                'is_active' => true,
            ],
        ];

        foreach ($plans as $plan) {
            SubscriptionPlan::updateOrCreate(
                ['key' => $plan['key']],
                $plan
            );
        }

        $this->command->info('  ✓ تم إدخال ' . count($plans) . ' خطة اشتراك');
    }
}
