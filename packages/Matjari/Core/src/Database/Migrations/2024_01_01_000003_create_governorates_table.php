<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * متجري | Matjari - المحافظات العراقية
 */
return new class extends Migration {
    public function up(): void
    {
        Schema::create('matjari_governorates', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();                   // baghdad, basra ...
            $table->string('name_ar');                          // الاسم بالعربي
            $table->string('name_en');                          // الاسم بالإنجليزي
            $table->string('name_ku')->nullable();              // الاسم بالكردي (للمحافظات الكردية)

            // الدولة
            $table->string('country_code', 2)->default('IQ');

            // الإحداثيات (اختياري)
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();

            // الإقليم (وسط، جنوب، شمال، إقليم كردستان)
            $table->enum('region', ['center', 'south', 'north', 'kurdistan'])->nullable();

            // الحالة
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);

            $table->timestamps();

            $table->index(['country_code', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('matjari_governorates');
    }
};
