<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * متجري | Matjari - إضافة store_id لجداول Bagisto الأصلية
 * هذا يجعل المنصة Multi-Tenant فعلياً
 *
 * ملاحظة: يتم فحص وجود الجدول قبل التعديل للأمان
 */
return new class extends Migration {
    public function up(): void
    {
        // المنتجات
        if (Schema::hasTable('products') && !Schema::hasColumn('products', 'matjari_store_id')) {
            Schema::table('products', function (Blueprint $table) {
                $table->unsignedBigInteger('matjari_store_id')->nullable()->after('id');
                $table->index('matjari_store_id');
                // لا نضع foreign key حتى ما نكسر منتجات قديمة
            });
        }

        // الطلبات
        if (Schema::hasTable('orders') && !Schema::hasColumn('orders', 'matjari_store_id')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->unsignedBigInteger('matjari_store_id')->nullable()->after('id');
                $table->index('matjari_store_id');
            });
        }

        // الأقسام
        if (Schema::hasTable('categories') && !Schema::hasColumn('categories', 'matjari_store_id')) {
            Schema::table('categories', function (Blueprint $table) {
                $table->unsignedBigInteger('matjari_store_id')->nullable()->after('id');
                $table->index('matjari_store_id');
            });
        }

        // العملاء
        if (Schema::hasTable('customers') && !Schema::hasColumn('customers', 'matjari_store_id')) {
            Schema::table('customers', function (Blueprint $table) {
                $table->unsignedBigInteger('matjari_store_id')->nullable()->after('id');
                $table->index('matjari_store_id');
            });
        }

        // الكوبونات
        if (Schema::hasTable('cart_rule_coupons') && !Schema::hasColumn('cart_rule_coupons', 'matjari_store_id')) {
            Schema::table('cart_rule_coupons', function (Blueprint $table) {
                $table->unsignedBigInteger('matjari_store_id')->nullable();
                $table->index('matjari_store_id');
            });
        }

        // البنرات (إذا موجودة في Bagisto)
        if (Schema::hasTable('sliders') && !Schema::hasColumn('sliders', 'matjari_store_id')) {
            Schema::table('sliders', function (Blueprint $table) {
                $table->unsignedBigInteger('matjari_store_id')->nullable();
                $table->index('matjari_store_id');
            });
        }
    }

    public function down(): void
    {
        foreach (['products', 'orders', 'categories', 'customers', 'cart_rule_coupons', 'sliders'] as $tableName) {
            if (Schema::hasTable($tableName) && Schema::hasColumn($tableName, 'matjari_store_id')) {
                Schema::table($tableName, function (Blueprint $table) {
                    $table->dropColumn('matjari_store_id');
                });
            }
        }
    }
};
