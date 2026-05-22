<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * متجري | Matjari - مناطق الشحن لكل متجر
 * كل متجر يحدد المحافظات التي يشحن إليها وسعرها
 */
return new class extends Migration {
    public function up(): void
    {
        Schema::create('matjari_store_shipping_zones', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('store_id');
            $table->unsignedBigInteger('governorate_id');

            // السعر والمدة
            $table->decimal('price', 12, 2)->default(0);
            $table->integer('estimated_days_min')->default(1);
            $table->integer('estimated_days_max')->default(3);

            // الحد الأدنى للشحن المجاني
            $table->decimal('free_shipping_threshold', 12, 2)->nullable();

            // إعدادات إضافية
            $table->boolean('cod_enabled')->default(true);       // الدفع عند الاستلام في هذه المنطقة
            $table->decimal('cod_extra_fee', 12, 2)->default(0); // رسوم إضافية للـ COD
            $table->text('notes')->nullable();                   // ملاحظات للعميل

            // الحالة
            $table->boolean('is_active')->default(true);

            $table->timestamps();

            // Foreign Keys
            $table->foreign('store_id')->references('id')->on('matjari_stores')->cascadeOnDelete();
            $table->foreign('governorate_id')->references('id')->on('matjari_governorates')->cascadeOnDelete();

            // Unique: متجر + محافظة فريد
            $table->unique(['store_id', 'governorate_id']);
            $table->index(['store_id', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('matjari_store_shipping_zones');
    }
};
