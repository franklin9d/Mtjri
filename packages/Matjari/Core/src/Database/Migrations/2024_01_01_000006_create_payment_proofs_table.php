<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * متجري | Matjari - إيصالات الدفع المرفوعة من العملاء
 */
return new class extends Migration {
    public function up(): void
    {
        Schema::create('matjari_payment_proofs', function (Blueprint $table) {
            $table->id();

            // ربط بالطلب
            $table->unsignedBigInteger('order_id');
            $table->unsignedBigInteger('store_id');
            $table->unsignedBigInteger('customer_id')->nullable();

            // طريقة الدفع المستخدمة
            $table->string('payment_method');           // zaincash, qi, bank_transfer
            $table->decimal('amount', 12, 2);
            $table->string('currency', 3)->default('IQD');

            // الإيصال
            $table->string('image_path');                       // مسار الصورة
            $table->string('transaction_reference')->nullable(); // رقم العملية
            $table->date('transfer_date')->nullable();          // تاريخ التحويل
            $table->time('transfer_time')->nullable();          // وقت التحويل

            // ملاحظات
            $table->text('customer_note')->nullable();          // ملاحظة العميل

            // حالة المراجعة
            $table->enum('status', [
                'pending',      // بانتظار المراجعة
                'approved',     // تم القبول
                'rejected'      // مرفوض
            ])->default('pending')->index();

            // مراجعة الأدمن / التاجر
            $table->unsignedBigInteger('reviewed_by')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->text('admin_note')->nullable();

            $table->timestamps();

            // Foreign Keys
            $table->foreign('store_id')->references('id')->on('matjari_stores')->cascadeOnDelete();

            $table->index(['order_id', 'status']);
            $table->index(['store_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('matjari_payment_proofs');
    }
};
