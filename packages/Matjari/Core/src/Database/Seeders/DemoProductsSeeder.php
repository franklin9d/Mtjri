<?php

namespace Matjari\Core\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Matjari\Core\Models\Store;

/**
 * متجري | Matjari - منتجات تجريبية عربية
 *
 * ملاحظة: هذا seeder يحاول الإدخال إلى جدول Bagisto الأصلي للمنتجات
 * إذا الجدول غير موجود (الإعداد لم يكتمل) يتم تخطيه بأمان.
 */
class DemoProductsSeeder extends Seeder
{
    public function run(): void
    {
        // فحص وجود جدول products في Bagisto
        if (!DB::getSchemaBuilder()->hasTable('products')) {
            $this->command->warn('  ⚠ جدول products غير موجود - تخطي المنتجات التجريبية');
            $this->command->info('  💡 سيتم إضافة المنتجات من لوحة التاجر بعد التثبيت');
            return;
        }

        // قائمة منتجات نموذجية لكل متجر
        $productsByStore = [
            'al-nada-perfumes' => [
                ['name' => 'عطر ملكي للرجال', 'sku' => 'PERF001', 'price' => 85000, 'stock' => 25],
                ['name' => 'عطر روز للنساء', 'sku' => 'PERF002', 'price' => 95000, 'stock' => 18],
                ['name' => 'عطر عود فاخر', 'sku' => 'PERF003', 'price' => 150000, 'stock' => 12],
                ['name' => 'بوكس هدايا - 3 عطور', 'sku' => 'PERF004', 'price' => 200000, 'stock' => 8],
                ['name' => 'مسك أبيض أصلي', 'sku' => 'PERF005', 'price' => 45000, 'stock' => 30],
            ],
            'sultan-sweets' => [
                ['name' => 'كيكة شوكولاتة فاخرة', 'sku' => 'CAKE001', 'price' => 35000, 'stock' => 15],
                ['name' => 'بقلاوة بالفستق - كيلو', 'sku' => 'SWT001', 'price' => 25000, 'stock' => 40],
                ['name' => 'حلويات مشكلة - علبة كبيرة', 'sku' => 'SWT002', 'price' => 50000, 'stock' => 20],
                ['name' => 'كنافة بالقشطة', 'sku' => 'SWT003', 'price' => 30000, 'stock' => 25],
                ['name' => 'تشيز كيك بالفراولة', 'sku' => 'CAKE002', 'price' => 40000, 'stock' => 10],
            ],
            'rose-cafe' => [
                ['name' => 'قهوة عربية أصلية - 250غ', 'sku' => 'COF001', 'price' => 15000, 'stock' => 50],
                ['name' => 'قهوة تركية مطحونة - 250غ', 'sku' => 'COF002', 'price' => 12000, 'stock' => 60],
                ['name' => 'كاكاو ساخن (مع التوصيل)', 'sku' => 'DRK001', 'price' => 5000, 'stock' => 100],
                ['name' => 'إسبريسو دبل شوت', 'sku' => 'DRK002', 'price' => 6000, 'stock' => 100],
                ['name' => 'تشيز كيك قطعة', 'sku' => 'DST001', 'price' => 8000, 'stock' => 30],
            ],
            'lamsa-brand' => [
                ['name' => 'فستان سهرة - أسود', 'sku' => 'DRES001', 'price' => 120000, 'stock' => 15],
                ['name' => 'تيشيرت قطن نسائي', 'sku' => 'TS001', 'price' => 25000, 'stock' => 50],
                ['name' => 'حقيبة يد جلدية', 'sku' => 'BAG001', 'price' => 75000, 'stock' => 20],
                ['name' => 'بنطلون جينز - مقاسات متعددة', 'sku' => 'JEN001', 'price' => 45000, 'stock' => 35],
                ['name' => 'عباءة عصرية مطرزة', 'sku' => 'AB001', 'price' => 95000, 'stock' => 12],
                ['name' => 'ساعة نسائية ذهبية', 'sku' => 'WT001', 'price' => 150000, 'stock' => 8],
            ],
            'baghdad-gifts' => [
                ['name' => 'باقة ورد طبيعي - 25 وردة', 'sku' => 'GFT001', 'price' => 35000, 'stock' => 20],
                ['name' => 'بوكس هدايا فاخر', 'sku' => 'GFT002', 'price' => 50000, 'stock' => 15],
                ['name' => 'دب كبير قطيفة', 'sku' => 'GFT003', 'price' => 40000, 'stock' => 25],
                ['name' => 'شوكولاتة بلجيكية - علبة', 'sku' => 'GFT004', 'price' => 30000, 'stock' => 30],
            ],
        ];

        $totalProducts = 0;

        foreach ($productsByStore as $storeSlug => $products) {
            $store = Store::where('slug', $storeSlug)->first();
            if (!$store) continue;

            foreach ($products as $product) {
                // إذا الجدول يحتوي على matjari_store_id (تمت Migration)
                $data = [
                    'sku' => $product['sku'] . '-' . $store->id,
                    'type' => 'simple',
                    'attribute_family_id' => 1,
                    'parent_id' => null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];

                if (DB::getSchemaBuilder()->hasColumn('products', 'matjari_store_id')) {
                    $data['matjari_store_id'] = $store->id;
                }

                // تحقق من عدم التكرار
                $exists = DB::table('products')->where('sku', $data['sku'])->exists();
                if (!$exists) {
                    try {
                        DB::table('products')->insert($data);
                        $totalProducts++;
                    } catch (\Exception $e) {
                        // تجاهل أخطاء الـ insert (احتمالاً بنية مختلفة)
                    }
                }
            }

            // تحديث عداد المنتجات في المتجر
            $store->update(['products_count' => count($products)]);
        }

        if ($totalProducts > 0) {
            $this->command->info("  ✓ تم إنشاء {$totalProducts} منتج تجريبي");
        } else {
            $this->command->info('  ℹ المنتجات التجريبية تتطلب إعداد كامل لـ attribute_families');
            $this->command->info('  💡 أضف المنتجات من لوحة التاجر بعد التثبيت');
        }
    }
}
