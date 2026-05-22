<?php

use Illuminate\Support\Facades\Route;
use Matjari\Core\Http\Controllers\Api\StoresApiController;
use Matjari\Core\Http\Controllers\Api\WhatsAppApiController;
use Matjari\Core\Http\Controllers\Api\GovernoratesApiController;
use Matjari\Core\Http\Controllers\Api\ShippingApiController;

/*
|--------------------------------------------------------------------------
| Matjari API Routes
|--------------------------------------------------------------------------
| الوصول: /api/matjari/...
*/

Route::group([
    'prefix'     => 'api/matjari',
    'middleware' => ['api'],
    'as'         => 'matjari.api.',
], function () {

    // المتاجر العامة
    Route::get('/stores', [StoresApiController::class, 'index'])->name('stores.index');
    Route::get('/stores/{slug}', [StoresApiController::class, 'show'])->name('stores.show');
    Route::get('/stores/{slug}/products', [StoresApiController::class, 'products'])->name('stores.products');

    // المحافظات
    Route::get('/governorates', [GovernoratesApiController::class, 'index'])->name('governorates.index');

    // حساب الشحن
    Route::post('/shipping/calculate', [ShippingApiController::class, 'calculate'])->name('shipping.calculate');

    // توليد رابط WhatsApp
    Route::post('/whatsapp/generate-link', [WhatsAppApiController::class, 'generateLink'])->name('whatsapp.generate');
    Route::post('/whatsapp/order-message', [WhatsAppApiController::class, 'orderMessage'])->name('whatsapp.order');
});
