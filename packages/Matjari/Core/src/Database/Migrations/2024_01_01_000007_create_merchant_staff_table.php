<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * متجري | Matjari - موظفين المتجر
 * كل متجر يمكنه إضافة موظفين بصلاحيات محددة
 */
return new class extends Migration {
    public function up(): void
    {
        Schema::create('matjari_merchant_staff', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('store_id');
            $table->unsignedBigInteger('user_id');

            // الدور (مدير منتجات، مدير طلبات، إلخ)
            $table->string('role')->default('staff');

            // الصلاحيات (JSON Array)
            $table->json('permissions')->nullable();
            // مثال:
            // ["manage_products", "manage_orders", "manage_customers", "view_analytics"]

            // المعلومات
            $table->string('display_name')->nullable();
            $table->string('phone')->nullable();
            $table->text('notes')->nullable();

            // الحالة
            $table->boolean('is_active')->default(true);
            $table->timestamp('invited_at')->nullable();
            $table->timestamp('joined_at')->nullable();

            $table->timestamps();

            // Foreign Keys
            $table->foreign('store_id')->references('id')->on('matjari_stores')->cascadeOnDelete();
            $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();

            $table->unique(['store_id', 'user_id']);
            $table->index(['store_id', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('matjari_merchant_staff');
    }
};
