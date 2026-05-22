<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * متجري | Matjari - سجل الأحداث (Audit Log)
 * لتتبع كل الإجراءات المهمة (أمان وامتثال)
 */
return new class extends Migration {
    public function up(): void
    {
        Schema::create('matjari_audit_logs', function (Blueprint $table) {
            $table->id();

            // من قام بالإجراء
            $table->unsignedBigInteger('actor_id')->nullable();
            $table->string('actor_type')->nullable();           // user, admin, customer
            $table->string('actor_name')->nullable();
            $table->string('actor_email')->nullable();

            // المتجر المرتبط (إذا الإجراء له علاقة بمتجر)
            $table->unsignedBigInteger('store_id')->nullable();

            // الإجراء
            $table->string('action');                           // create, update, delete, login, logout
            $table->string('entity_type')->nullable();          // store, product, order, plan
            $table->unsignedBigInteger('entity_id')->nullable();
            $table->string('entity_name')->nullable();          // اسم الكيان للعرض

            // التفاصيل
            $table->text('description')->nullable();
            $table->json('old_values')->nullable();             // القيم القديمة (للتعديلات)
            $table->json('new_values')->nullable();             // القيم الجديدة
            $table->json('metadata')->nullable();               // بيانات إضافية

            // معلومات تقنية
            $table->string('ip_address', 45)->nullable();
            $table->string('user_agent')->nullable();
            $table->string('request_method', 10)->nullable();
            $table->text('request_url')->nullable();

            // التصنيف (للفلترة)
            $table->enum('severity', ['info', 'warning', 'critical'])->default('info');
            $table->string('category')->nullable();             // auth, store, order, payment, settings

            $table->timestamps();

            // Indexes
            $table->index(['actor_id', 'actor_type']);
            $table->index(['entity_type', 'entity_id']);
            $table->index('store_id');
            $table->index('action');
            $table->index('category');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('matjari_audit_logs');
    }
};
