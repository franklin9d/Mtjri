<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * متجري | Matjari - خطط الاشتراك
 * Free / Pro / Business
 */
return new class extends Migration {
    public function up(): void
    {
        Schema::create('matjari_subscription_plans', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();        // free, pro, business
            $table->string('name');                  // الاسم العربي
            $table->string('name_en')->nullable();
            $table->text('description')->nullable();

            // التسعير
            $table->decimal('price_monthly', 12, 2)->default(0);
            $table->decimal('price_yearly', 12, 2)->default(0);
            $table->string('currency', 3)->default('IQD');

            // الحدود
            $table->integer('product_limit')->default(20);      // -1 = unlimited
            $table->integer('staff_limit')->default(0);
            $table->integer('store_limit')->default(1);
            $table->integer('order_limit_monthly')->default(-1);
            $table->bigInteger('storage_limit_mb')->default(100);

            // المميزات (Boolean flags)
            $table->boolean('custom_domain_enabled')->default(false);
            $table->boolean('analytics_enabled')->default(false);
            $table->boolean('advanced_analytics_enabled')->default(false);
            $table->boolean('coupons_enabled')->default(false);
            $table->boolean('whatsapp_checkout_enabled')->default(true);
            $table->boolean('multi_currency_enabled')->default(false);
            $table->boolean('priority_support')->default(false);
            $table->boolean('api_access')->default(false);
            $table->boolean('remove_branding')->default(false);

            // الميزات الإضافية (JSON for flexibility)
            $table->json('features')->nullable();

            // المظهر والترتيب
            $table->integer('sort_order')->default(0);
            $table->string('color')->default('#047857');
            $table->string('icon')->nullable();
            $table->boolean('is_featured')->default(false);     // الأكثر طلباً
            $table->boolean('is_active')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('matjari_subscription_plans');
    }
};
