<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * متجري | Matjari - جدول المتاجر
 * كل تاجر يمكنه إنشاء متجر أو أكثر حسب الخطة
 */
return new class extends Migration {
    public function up(): void
    {
        Schema::create('matjari_stores', function (Blueprint $table) {
            $table->id();

            // مالك المتجر (يربط بجدول users في Bagisto)
            $table->unsignedBigInteger('owner_id');

            // المعلومات الأساسية
            $table->string('name');
            $table->string('slug')->unique()->index();          // matjari.com/{slug}
            $table->string('domain')->nullable()->index();      // dominio خاص لاحقاً
            $table->text('description')->nullable();
            $table->text('about')->nullable();

            // الصور
            $table->string('logo')->nullable();
            $table->string('cover')->nullable();
            $table->string('favicon')->nullable();

            // معلومات الاتصال
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->string('whatsapp_number')->nullable();
            $table->boolean('whatsapp_enabled')->default(true);

            // العنوان
            $table->string('governorate')->nullable();
            $table->string('city')->nullable();
            $table->text('address')->nullable();

            // مواقع التواصل
            $table->string('instagram_url')->nullable();
            $table->string('facebook_url')->nullable();
            $table->string('tiktok_url')->nullable();
            $table->string('snapchat_url')->nullable();
            $table->string('twitter_url')->nullable();
            $table->string('youtube_url')->nullable();

            // التصميم
            $table->string('template_key')->default('default');
            $table->string('primary_color')->default('#047857');
            $table->string('secondary_color')->default('#d4a574');

            // السياسات
            $table->text('delivery_policy')->nullable();
            $table->text('return_policy')->nullable();
            $table->text('privacy_policy')->nullable();
            $table->text('terms')->nullable();

            // أوقات العمل (JSON)
            $table->json('working_hours')->nullable();

            // الخطة
            $table->unsignedBigInteger('plan_id')->nullable();
            $table->timestamp('plan_expires_at')->nullable();

            // الحالة
            $table->enum('status', [
                'pending',      // بانتظار المراجعة
                'active',       // نشط
                'suspended',    // موقوف
                'rejected'      // مرفوض
            ])->default('pending')->index();

            // التوثيق
            $table->boolean('is_verified')->default(false);
            $table->timestamp('verified_at')->nullable();
            $table->json('verification_documents')->nullable();

            // SEO
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->string('meta_keywords')->nullable();

            // إحصائيات (cached)
            $table->unsignedInteger('products_count')->default(0);
            $table->unsignedInteger('orders_count')->default(0);
            $table->unsignedBigInteger('total_sales')->default(0);
            $table->unsignedInteger('visits_count')->default(0);

            $table->timestamps();
            $table->softDeletes();

            // Foreign Keys
            $table->foreign('owner_id')->references('id')->on('users')->cascadeOnDelete();

            // Indexes
            $table->index(['status', 'is_verified']);
            $table->index('owner_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('matjari_stores');
    }
};
