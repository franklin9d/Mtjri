<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * متجري | Matjari - طرق الدفع لكل متجر
 * COD, ZainCash, Qi, Bank Transfer ...
 */
return new class extends Migration {
    public function up(): void
    {
        Schema::create('matjari_store_payment_methods', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('store_id');

            // المعرف والنوع
            $table->enum('method', [
                'cod',              // الدفع عند الاستلام
                'zaincash',         // زين كاش (يدوي)
                'qi',               // Qi Card (يدوي)
                'bank_transfer',    // تحويل مصرفي
                'online',           // دفع إلكتروني (مستقبلي)
            ])->index();

            // التسمية المخصصة (يعدلها التاجر)
            $table->string('label')->nullable();

            // البيانات (JSON لكل طريقة بيانات مختلفة)
            $table->json('details')->nullable();
            // أمثلة:
            // COD: { "extra_fee": 2000 }
            // ZainCash: { "wallet_number": "07XXXXXXXXX", "wallet_name": "..." }
            // Qi: { "card_number": "...", "name": "..." }
            // BankTransfer: { "bank_name": "...", "account_number": "...", "iban": "...", "name": "..." }

            // تعليمات الدفع للعميل
            $table->text('instructions')->nullable();

            // الحدود
            $table->decimal('min_amount', 12, 2)->nullable();
            $table->decimal('max_amount', 12, 2)->nullable();

            // رسوم إضافية
            $table->decimal('extra_fee', 12, 2)->default(0);
            $table->enum('extra_fee_type', ['fixed', 'percentage'])->default('fixed');

            // الحالة
            $table->boolean('is_active')->default(true);
            $table->boolean('requires_proof')->default(false);   // يتطلب رفع إيصال؟
            $table->integer('sort_order')->default(0);

            $table->timestamps();

            $table->foreign('store_id')->references('id')->on('matjari_stores')->cascadeOnDelete();
            $table->unique(['store_id', 'method']);
            $table->index(['store_id', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('matjari_store_payment_methods');
    }
};
