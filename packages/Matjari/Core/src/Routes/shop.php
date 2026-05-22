<?php

use Illuminate\Support\Facades\Route;
use Matjari\Core\Http\Controllers\Shop\StoreController;
use Matjari\Core\Http\Controllers\Shop\ProductController;
use Matjari\Core\Http\Controllers\Shop\CategoryController;
use Matjari\Core\Http\Controllers\Shop\CartController;
use Matjari\Core\Http\Controllers\Shop\CheckoutController;
use Matjari\Core\Http\Controllers\Shop\WhatsAppController;
use Matjari\Core\Http\Controllers\Shop\PaymentProofController;

/*
|--------------------------------------------------------------------------
| Matjari Shop Routes - مسارات واجهة المتجر للزبائن
|--------------------------------------------------------------------------
| الوصول عبر:
|   - subdomain: store-slug.matjari.iq
|   - custom domain: example.com
|   - path: /s/{slug}
*/

Route::group([
    'middleware' => ['web', 'matjari.resolve-store'],
    'as'         => 'matjari.shop.',
], function () {

    // =====================
    // مسار /s/{slug}/...
    // =====================
    Route::prefix('s/{store_slug}')->group(function () {

        Route::get('/', [StoreController::class, 'home'])->name('home');
        Route::get('/about', [StoreController::class, 'about'])->name('about');
        Route::get('/contact', [StoreController::class, 'contact'])->name('contact');

        // المنتجات
        Route::get('/products', [ProductController::class, 'index'])->name('products.index');
        Route::get('/p/{product_slug}', [ProductController::class, 'show'])->name('product.show');

        // الفئات
        Route::get('/c/{category_slug}', [CategoryController::class, 'show'])->name('category.show');

        // البحث
        Route::get('/search', [ProductController::class, 'search'])->name('search');

        // السلة
        Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
        Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
        Route::put('/cart/{item}', [CartController::class, 'update'])->name('cart.update');
        Route::delete('/cart/{item}', [CartController::class, 'remove'])->name('cart.remove');
        Route::delete('/cart', [CartController::class, 'clear'])->name('cart.clear');

        // الدفع - Checkout
        Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
        Route::post('/checkout/place-order', [CheckoutController::class, 'placeOrder'])->name('checkout.place');
        Route::get('/checkout/success/{order}', [CheckoutController::class, 'success'])->name('checkout.success');

        // WhatsApp Checkout - الطلب عبر واتساب
        Route::get('/checkout/whatsapp', [WhatsAppController::class, 'checkout'])->name('checkout.whatsapp');
        Route::post('/checkout/whatsapp/generate', [WhatsAppController::class, 'generateLink'])->name('checkout.whatsapp.generate');

        // رفع إثبات الدفع
        Route::get('/orders/{order}/payment-proof', [PaymentProofController::class, 'show'])->name('payment_proof.show');
        Route::post('/orders/{order}/payment-proof', [PaymentProofController::class, 'upload'])->name('payment_proof.upload');

        // تتبع الطلب
        Route::get('/track', [StoreController::class, 'trackForm'])->name('track.form');
        Route::post('/track', [StoreController::class, 'track'])->name('track');
        Route::get('/track/{order_id}/{phone}', [StoreController::class, 'trackOrder'])->name('track.order');

        // تسجيل عملاء المتجر
        Route::get('/customer/login', [StoreController::class, 'loginForm'])->name('customer.login');
        Route::post('/customer/login', [StoreController::class, 'login'])->name('customer.login.submit');
        Route::get('/customer/register', [StoreController::class, 'registerForm'])->name('customer.register');
        Route::post('/customer/register', [StoreController::class, 'register'])->name('customer.register.submit');
    });

});
