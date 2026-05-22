<?php

namespace Matjari\Core\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Matjari\Core\Models\Store;
use Matjari\Core\Models\Governorate;
use Matjari\Core\Models\SubscriptionPlan;
use Matjari\Core\Models\StoreShippingZone;
use Matjari\Core\Models\StorePaymentMethod;

/**
 * متجري | Matjari - متاجر تجريبية عراقية
 */
class DemoStoresSeeder extends Seeder
{
    public function run(): void
    {
        // ====== إنشاء حسابات تجار (admins) أولاً ======
        $merchants = [
            ['name' => 'محمد العراقي', 'email' => 'merchant@matjari.com', 'password' => 'merchant123'],
            ['name' => 'أحمد البصري',  'email' => 'ahmed@matjari.com',    'password' => 'merchant123'],
            ['name' => 'سارة الكاظمية', 'email' => 'sara@matjari.com',     'password' => 'merchant123'],
            ['name' => 'علي النجفي',   'email' => 'ali@matjari.com',      'password' => 'merchant123'],
            ['name' => 'ليلى البغدادية', 'email' => 'layla@matjari.com',    'password' => 'merchant123'],
        ];

        $merchantIds = [];

        foreach ($merchants as $merchant) {
            // تحقق إذا الجدول users موجود
            if (DB::getSchemaBuilder()->hasTable('users')) {
                $userId = DB::table('users')->where('email', $merchant['email'])->value('id');

                if (!$userId) {
                    $userId = DB::table('users')->insertGetId([
                        'name' => $merchant['name'],
                        'email' => $merchant['email'],
                        'password' => Hash::make($merchant['password']),
                        'status' => 1,
                        'role_id' => 2,             // عادة 2 = customer/merchant، 1 = admin
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }

                $merchantIds[$merchant['email']] = $userId;
            }
        }

        // إذا ما تم إنشاء أي تاجر، خروج
        if (empty($merchantIds)) {
            $this->command->warn('  ⚠ لا يمكن إنشاء حسابات التجار - تخطي المتاجر التجريبية');
            return;
        }

        // ====== الخطط ======
        $freePlan = SubscriptionPlan::where('key', 'free')->first();
        $proPlan = SubscriptionPlan::where('key', 'pro')->first();
        $businessPlan = SubscriptionPlan::where('key', 'business')->first();

        // ====== المحافظات (للشحن) ======
        $governorates = Governorate::iraqi()->active()->get()->keyBy('code');

        // ====== المتاجر التجريبية ======
        $stores = [
            [
                'owner_email' => 'merchant@matjari.com',
                'name' => 'عطور الندى',
                'slug' => 'al-nada-perfumes',
                'description' => 'عطور شرقية وغربية فاخرة بأفضل الأسعار',
                'about' => 'متخصصون في بيع العطور الأصلية منذ 2015. نوفر تشكيلة واسعة من العطور الشرقية والغربية بأفضل الأسعار وأعلى جودة.',
                'whatsapp_number' => '07712345678',
                'phone' => '07712345678',
                'governorate' => 'بغداد',
                'city' => 'الكرادة',
                'address' => 'شارع الكرادة الرئيسي، قرب جامع البيلاني',
                'instagram_url' => 'https://instagram.com/al_nada_perfumes',
                'template_key' => 'luxury_brand',
                'primary_color' => '#7c3aed',
                'secondary_color' => '#d4a574',
                'plan_id' => $proPlan?->id,
                'status' => 'active',
                'is_verified' => true,
                'verified_at' => now(),
                'delivery_policy' => 'التوصيل خلال 2-4 أيام عمل لجميع المحافظات',
                'return_policy' => 'يمكن استبدال المنتج خلال 7 أيام من الاستلام بشرط أن يكون بحالته الأصلية',
            ],
            [
                'owner_email' => 'ahmed@matjari.com',
                'name' => 'حلويات السلطان',
                'slug' => 'sultan-sweets',
                'description' => 'أشهى الحلويات العراقية والشرقية',
                'about' => 'حلويات السلطان - تراث عائلي منذ 1990. نوفر أفضل الحلويات العراقية الأصيلة والشرقية للمناسبات والأعياد.',
                'whatsapp_number' => '07811234567',
                'phone' => '07811234567',
                'governorate' => 'البصرة',
                'city' => 'المعقل',
                'address' => 'شارع الكورنيش، قرب فندق البصرة',
                'instagram_url' => 'https://instagram.com/sultan_sweets',
                'template_key' => 'sweets',
                'primary_color' => '#dc2626',
                'secondary_color' => '#f59e0b',
                'plan_id' => $proPlan?->id,
                'status' => 'active',
                'is_verified' => true,
                'verified_at' => now(),
                'delivery_policy' => 'التوصيل في نفس اليوم داخل البصرة',
                'return_policy' => 'لا يمكن إرجاع الحلويات بعد التسليم',
            ],
            [
                'owner_email' => 'sara@matjari.com',
                'name' => 'كافيه روز',
                'slug' => 'rose-cafe',
                'description' => 'قهوة فاخرة وحلويات يومية',
                'about' => 'كافيه روز - تجربة قهوة استثنائية مع أجود أنواع البن والحلويات الفرنسية.',
                'whatsapp_number' => '07901234567',
                'phone' => '07901234567',
                'governorate' => 'بغداد',
                'city' => 'الجادرية',
                'address' => 'شارع الجادرية، مجمع روزماري',
                'instagram_url' => 'https://instagram.com/rose_cafe_iq',
                'template_key' => 'restaurant',
                'primary_color' => '#be185d',
                'secondary_color' => '#fbbf24',
                'plan_id' => $freePlan?->id,
                'status' => 'active',
                'is_verified' => false,
                'delivery_policy' => 'التوصيل خلال 30-60 دقيقة',
                'return_policy' => 'استبدال أو استرجاع المبلغ في حال وصول الطلب بمشكلة',
            ],
            [
                'owner_email' => 'ali@matjari.com',
                'name' => 'براند لمسة',
                'slug' => 'lamsa-brand',
                'description' => 'أزياء نسائية عصرية بلمسة عراقية',
                'about' => 'براند لمسة - الأزياء النسائية العصرية. نقدم لكِ أحدث صيحات الموضة بأسعار مناسبة.',
                'whatsapp_number' => '07707654321',
                'phone' => '07707654321',
                'governorate' => 'النجف',
                'city' => 'مركز المدينة',
                'address' => 'شارع الكوفة، قرب مول النجف',
                'instagram_url' => 'https://instagram.com/lamsa_brand',
                'tiktok_url' => 'https://tiktok.com/@lamsa_brand',
                'template_key' => 'clothing',
                'primary_color' => '#ec4899',
                'secondary_color' => '#a78bfa',
                'plan_id' => $businessPlan?->id,
                'status' => 'active',
                'is_verified' => true,
                'verified_at' => now(),
                'delivery_policy' => 'شحن مجاني للطلبات فوق 75,000 د.ع',
                'return_policy' => 'إمكانية الاستبدال خلال 14 يوم',
            ],
            [
                'owner_email' => 'layla@matjari.com',
                'name' => 'هدايا بغداد',
                'slug' => 'baghdad-gifts',
                'description' => 'هدايا مميزة لكل المناسبات',
                'about' => 'هدايا بغداد - وجهتك الأولى للهدايا الراقية. نوفر تشكيلة واسعة من الهدايا للمناسبات الخاصة.',
                'whatsapp_number' => '07612345678',
                'phone' => '07612345678',
                'governorate' => 'بغداد',
                'city' => 'المنصور',
                'address' => 'شارع المنصور التجاري',
                'instagram_url' => 'https://instagram.com/baghdad_gifts',
                'template_key' => 'gifts',
                'primary_color' => '#d4a574',
                'secondary_color' => '#047857',
                'plan_id' => $freePlan?->id,
                'status' => 'pending',  // بانتظار المراجعة
                'is_verified' => false,
                'delivery_policy' => 'التوصيل خلال 1-3 أيام لجميع المحافظات',
                'return_policy' => 'الإرجاع متاح خلال 3 أيام',
            ],
        ];

        foreach ($stores as $storeData) {
            $email = $storeData['owner_email'];
            unset($storeData['owner_email']);

            if (!isset($merchantIds[$email])) continue;

            $storeData['owner_id'] = $merchantIds[$email];
            $storeData['whatsapp_enabled'] = true;

            $store = Store::updateOrCreate(
                ['slug' => $storeData['slug']],
                $storeData
            );

            // ====== مناطق الشحن ======
            $this->setupShippingZones($store, $governorates);

            // ====== طرق الدفع ======
            $this->setupPaymentMethods($store);
        }

        $this->command->info('  ✓ تم إنشاء ' . count($stores) . ' متجر تجريبي');
        $this->command->info('  ✓ بريد التاجر الافتراضي: merchant@matjari.com');
        $this->command->info('  ✓ كلمة المرور: merchant123');
    }

    /**
     * إعداد مناطق الشحن للمتجر
     */
    private function setupShippingZones(Store $store, $governorates): void
    {
        // أسعار شحن نموذجية حسب المحافظة (بالدينار العراقي)
        $shippingPrices = [
            'baghdad' => 3000,         // بغداد - أرخص
            'babylon' => 5000,
            'karbala' => 5000,
            'najaf' => 5000,
            'wasit' => 5000,
            'diyala' => 5000,
            'qadisiyyah' => 6000,
            'salahuddin' => 6000,
            'anbar' => 7000,
            'basra' => 7000,
            'maysan' => 7000,
            'dhi_qar' => 7000,
            'muthanna' => 7000,
            'mosul' => 8000,
            'kirkuk' => 7000,
            'erbil' => 8000,
            'sulaymaniyah' => 8000,
            'dohuk' => 9000,
        ];

        foreach ($shippingPrices as $code => $price) {
            if (!isset($governorates[$code])) continue;

            StoreShippingZone::updateOrCreate(
                [
                    'store_id' => $store->id,
                    'governorate_id' => $governorates[$code]->id,
                ],
                [
                    'price' => $price,
                    'estimated_days_min' => $code === 'baghdad' ? 1 : 2,
                    'estimated_days_max' => $code === 'baghdad' ? 2 : 4,
                    'free_shipping_threshold' => 75000,
                    'cod_enabled' => true,
                    'cod_extra_fee' => 0,
                    'is_active' => true,
                ]
            );
        }
    }

    /**
     * إعداد طرق الدفع الافتراضية لكل متجر
     */
    private function setupPaymentMethods(Store $store): void
    {
        // الدفع عند الاستلام (COD)
        StorePaymentMethod::updateOrCreate(
            ['store_id' => $store->id, 'method' => 'cod'],
            [
                'label' => 'الدفع عند الاستلام',
                'instructions' => 'ادفع نقداً عند استلام الطلب من المندوب',
                'is_active' => true,
                'requires_proof' => false,
                'sort_order' => 1,
            ]
        );

        // زين كاش
        StorePaymentMethod::updateOrCreate(
            ['store_id' => $store->id, 'method' => 'zaincash'],
            [
                'label' => 'زين كاش',
                'details' => [
                    'wallet_number' => $store->whatsapp_number,
                    'wallet_name' => 'صاحب المتجر',
                ],
                'instructions' => 'حوّل المبلغ إلى الرقم المذكور، ثم ارفع صورة الإيصال',
                'is_active' => true,
                'requires_proof' => true,
                'sort_order' => 2,
            ]
        );

        // Qi
        StorePaymentMethod::updateOrCreate(
            ['store_id' => $store->id, 'method' => 'qi'],
            [
                'label' => 'كي كارد (Qi)',
                'details' => [
                    'wallet_number' => $store->whatsapp_number,
                    'wallet_name' => 'صاحب المتجر',
                ],
                'instructions' => 'حوّل المبلغ عبر تطبيق Qi، ثم ارفع صورة الإيصال',
                'is_active' => true,
                'requires_proof' => true,
                'sort_order' => 3,
            ]
        );

        // تحويل مصرفي
        StorePaymentMethod::updateOrCreate(
            ['store_id' => $store->id, 'method' => 'bank_transfer'],
            [
                'label' => 'تحويل مصرفي',
                'details' => [
                    'bank_name' => 'مصرف الرافدين',
                    'account_number' => '1234567890',
                    'account_name' => 'اسم صاحب المتجر',
                    'iban' => 'IQ00RAFB123456789012345',
                ],
                'instructions' => 'حوّل المبلغ للحساب أعلاه، ثم ارفع صورة الإيصال',
                'is_active' => false,    // معطل افتراضياً
                'requires_proof' => true,
                'sort_order' => 4,
            ]
        );
    }
}
