<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * متجري | Matjari - إعدادات key-value لكل متجر
 * مرنة لتخزين أي إعدادات إضافية
 */
return new class extends Migration {
    public function up(): void
    {
        Schema::create('matjari_store_settings', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('store_id');

            $table->string('key');
            $table->longText('value')->nullable();
            $table->string('type')->default('string');          // string, integer, boolean, json, file

            $table->timestamps();

            $table->foreign('store_id')->references('id')->on('matjari_stores')->cascadeOnDelete();
            $table->unique(['store_id', 'key']);
            $table->index('key');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('matjari_store_settings');
    }
};
