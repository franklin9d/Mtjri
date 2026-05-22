<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * متجري | Matjari - إضافة الحقول الخاصة بالعراق للطلبات
 */
return new class extends Migration {
    public function up(): void
    {
        // إضافة حقول للطلبات
        if (Schema::hasTable('orders')) {
            Schema::table('orders', function (Blueprint $table) {
                if (!Schema::hasColumn('orders', 'matjari_governorate')) {
                    $table->string('matjari_governorate')->nullable();
                }
                if (!Schema::hasColumn('orders', 'matjari_city')) {
                    $table->string('matjari_city')->nullable();
                }
                if (!Schema::hasColumn('orders', 'matjari_nearest_landmark')) {
                    $table->string('matjari_nearest_landmark')->nullable();
                }
                if (!Schema::hasColumn('orders', 'matjari_whatsapp')) {
                    $table->string('matjari_whatsapp')->nullable();
                }
                if (!Schema::hasColumn('orders', 'matjari_payment_status')) {
                    $table->enum('matjari_payment_status', [
                        'unpaid',
                        'pending_review',
                        'paid',
                        'rejected',
                        'refunded'
                    ])->default('unpaid');
                }
                if (!Schema::hasColumn('orders', 'matjari_shipping_status')) {
                    $table->enum('matjari_shipping_status', [
                        'preparing',
                        'ready_to_ship',
                        'handed_to_courier',
                        'in_transit',
                        'out_for_delivery',
                        'delivered',
                        'failed',
                        'returned'
                    ])->default('preparing');
                }
                if (!Schema::hasColumn('orders', 'matjari_courier_name')) {
                    $table->string('matjari_courier_name')->nullable();
                }
                if (!Schema::hasColumn('orders', 'matjari_courier_phone')) {
                    $table->string('matjari_courier_phone')->nullable();
                }
                if (!Schema::hasColumn('orders', 'matjari_tracking_number')) {
                    $table->string('matjari_tracking_number')->nullable();
                }
                if (!Schema::hasColumn('orders', 'matjari_internal_notes')) {
                    $table->text('matjari_internal_notes')->nullable();
                }
                if (!Schema::hasColumn('orders', 'matjari_customer_notes')) {
                    $table->text('matjari_customer_notes')->nullable();
                }
                if (!Schema::hasColumn('orders', 'matjari_via_whatsapp')) {
                    $table->boolean('matjari_via_whatsapp')->default(false);
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('orders')) {
            Schema::table('orders', function (Blueprint $table) {
                $columns = [
                    'matjari_governorate', 'matjari_city', 'matjari_nearest_landmark',
                    'matjari_whatsapp', 'matjari_payment_status', 'matjari_shipping_status',
                    'matjari_courier_name', 'matjari_courier_phone', 'matjari_tracking_number',
                    'matjari_internal_notes', 'matjari_customer_notes', 'matjari_via_whatsapp'
                ];
                foreach ($columns as $col) {
                    if (Schema::hasColumn('orders', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }
    }
};
