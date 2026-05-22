<?php

use Illuminate\Support\Facades\Route;
use Matjari\Core\Http\Controllers\Merchant\AuthController;
use Matjari\Core\Http\Controllers\Merchant\DashboardController;
use Matjari\Core\Http\Controllers\Merchant\StoreSettingsController;
use Matjari\Core\Http\Controllers\Merchant\ProductsController;
use Matjari\Core\Http\Controllers\Merchant\OrdersController;
use Matjari\Core\Http\Controllers\Merchant\CategoriesController;
use Matjari\Core\Http\Controllers\Merchant\CustomersController;
use Matjari\Core\Http\Controllers\Merchant\ShippingController;
use Matjari\Core\Http\Controllers\Merchant\PaymentMethodsController;
use Matjari\Core\Http\Controllers\Merchant\StaffController;
use Matjari\Core\Http\Controllers\Merchant\ThemeController;
use Matjari\Core\Http\Controllers\Merchant\ReportsController;

/*
|--------------------------------------------------------------------------
| Matjari Merchant Routes - مسارات لوحة تحكم التاجر
|--------------------------------------------------------------------------
| الوصول: /merchant/...
*/

Route::group([
    'prefix' => 'merchant',
    'as'     => 'matjari.merchant.',
    'middleware' => ['web'],
], function () {

    // المصادقة
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->name('password.email');

    // المسارات المحمية
    Route::group(['middleware' => ['auth', 'matjari.merchant-owns-store']], function () {

        // لوحة المعلومات
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');
        Route::get('/dashboard/widgets', [DashboardController::class, 'widgets'])->name('dashboard.widgets');

        // إعدادات المتجر
        Route::get('/store/settings', [StoreSettingsController::class, 'index'])->name('store.settings');
        Route::put('/store/settings', [StoreSettingsController::class, 'update'])->name('store.settings.update');
        Route::post('/store/logo', [StoreSettingsController::class, 'uploadLogo'])->name('store.logo');
        Route::post('/store/cover', [StoreSettingsController::class, 'uploadCover'])->name('store.cover');

        // المنتجات
        Route::resource('products', ProductsController::class)->names('products');
        Route::post('/products/{product}/toggle-status', [ProductsController::class, 'toggleStatus'])->name('products.toggle_status');
        Route::post('/products/bulk-action', [ProductsController::class, 'bulkAction'])->name('products.bulk_action');
        Route::post('/products/{product}/duplicate', [ProductsController::class, 'duplicate'])->name('products.duplicate');

        // الفئات
        Route::resource('categories', CategoriesController::class)->names('categories');

        // الطلبات
        Route::get('/orders', [OrdersController::class, 'index'])->name('orders.index');
        Route::get('/orders/{order}', [OrdersController::class, 'show'])->name('orders.show');
        Route::post('/orders/{order}/confirm', [OrdersController::class, 'confirm'])->name('orders.confirm');
        Route::post('/orders/{order}/ship', [OrdersController::class, 'ship'])->name('orders.ship');
        Route::post('/orders/{order}/deliver', [OrdersController::class, 'deliver'])->name('orders.deliver');
        Route::post('/orders/{order}/cancel', [OrdersController::class, 'cancel'])->name('orders.cancel');
        Route::post('/orders/{order}/notify-whatsapp', [OrdersController::class, 'notifyWhatsapp'])->name('orders.notify_whatsapp');
        Route::put('/orders/{order}/status', [OrdersController::class, 'updateStatus'])->name('orders.update_status');

        // العملاء
        Route::get('/customers', [CustomersController::class, 'index'])->name('customers.index');
        Route::get('/customers/{customer}', [CustomersController::class, 'show'])->name('customers.show');

        // الشحن (مناطق وأسعار)
        Route::get('/shipping', [ShippingController::class, 'index'])->name('shipping.index');
        Route::put('/shipping', [ShippingController::class, 'update'])->name('shipping.update');
        Route::post('/shipping/zones', [ShippingController::class, 'storeZone'])->name('shipping.zones.store');
        Route::put('/shipping/zones/{zone}', [ShippingController::class, 'updateZone'])->name('shipping.zones.update');
        Route::delete('/shipping/zones/{zone}', [ShippingController::class, 'deleteZone'])->name('shipping.zones.destroy');

        // طرق الدفع
        Route::get('/payment-methods', [PaymentMethodsController::class, 'index'])->name('payment_methods.index');
        Route::put('/payment-methods/{method}', [PaymentMethodsController::class, 'update'])->name('payment_methods.update');
        Route::post('/payment-methods/{method}/toggle', [PaymentMethodsController::class, 'toggle'])->name('payment_methods.toggle');

        // الموظفون
        Route::resource('staff', StaffController::class)->names('staff');

        // القالب والتصميم
        Route::get('/theme', [ThemeController::class, 'index'])->name('theme.index');
        Route::put('/theme', [ThemeController::class, 'update'])->name('theme.update');
        Route::get('/theme/templates', [ThemeController::class, 'templates'])->name('theme.templates');

        // التقارير والإحصائيات
        Route::get('/reports', [ReportsController::class, 'index'])->name('reports.index');
        Route::get('/reports/sales', [ReportsController::class, 'sales'])->name('reports.sales');
        Route::get('/reports/products', [ReportsController::class, 'products'])->name('reports.products');
        Route::get('/reports/customers', [ReportsController::class, 'customers'])->name('reports.customers');
    });
});
