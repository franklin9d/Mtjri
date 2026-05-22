<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * متجري | Matjari - البلاغات (شكاوى وتنبيهات)
 */
return new class extends Migration {
    public function up(): void
    {
        Schema::create('matjari_reports', function (Blueprint $table) {
            $table->id();

            // من قدّم البلاغ
            $table->unsignedBigInteger('reporter_id')->nullable();
            $table->string('reporter_type')->nullable();        // customer, merchant, guest
            $table->string('reporter_name')->nullable();
            $table->string('reporter_email')->nullable();
            $table->string('reporter_phone')->nullable();

            // ضد ماذا
            $table->string('entity_type');                      // store, product, order
            $table->unsignedBigInteger('entity_id');
            $table->unsignedBigInteger('store_id')->nullable();

            // نوع البلاغ
            $table->enum('type', [
                'fake_store',           // متجر وهمي
                'violating_product',    // منتج مخالف
                'delayed_order',        // تأخير طلب
                'payment_issue',        // مشكلة دفع
                'customer_complaint',   // شكوى عميل
                'merchant_complaint',   // شكوى تاجر
                'spam',                 // سبام
                'other',                // غير ذلك
            ]);

            // التفاصيل
            $table->string('subject');
            $table->text('description');
            $table->json('attachments')->nullable();            // صور/ملفات مرفقة

            // الحالة
            $table->enum('status', [
                'new',          // جديد
                'investigating',// قيد التحقيق
                'resolved',     // تم الحل
                'closed',       // مغلق
                'dismissed'     // مرفوض
            ])->default('new')->index();

            $table->enum('priority', ['low', 'normal', 'high', 'urgent'])->default('normal');

            // المعالجة
            $table->unsignedBigInteger('assigned_to')->nullable();
            $table->timestamp('resolved_at')->nullable();
            $table->text('admin_response')->nullable();
            $table->text('resolution_note')->nullable();

            $table->timestamps();

            $table->index(['entity_type', 'entity_id']);
            $table->index(['type', 'status']);
            $table->index('store_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('matjari_reports');
    }
};
