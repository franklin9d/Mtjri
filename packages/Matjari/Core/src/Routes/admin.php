<?php

use Illuminate\Support\Facades\Route;
use Matjari\Core\Http\Controllers\Admin\DashboardController;
use Matjari\Core\Http\Controllers\Admin\StoresController;
use Matjari\Core\Http\Controllers\Admin\MerchantsController;
use Matjari\Core\Http\Controllers\Admin\PlansController;
use Matjari\Core\Http\Controllers\Admin\PaymentProofsController;
use Matjari\Core\Http\Controllers\Admin\ReportsController;
use Matjari\Core\Http\Controllers\Admin\AuditLogsController;
use Matjari\Core\Http\Controllers\Admin\GovernoratesController;
use Matjari\Core\Http\Controllers\Admin\SettingsController;

/*
|--------------------------------------------------------------------------
| Matjari Admin Routes - مسارات لوحة تحكم المنصة (الأدمن العام)
|--------------------------------------------------------------------------
| الوصول: /admin/matjari/...
| الصلاحيات: Super Admin / Platform Admin فقط
*/

Route::group([
    'prefix'     => 'admin/matjari',
    'as'         => 'matjari.admin.',
    'middleware' => ['web', 'admin'], // admin middleware من Bagisto
], function () {

    // لوحة المعلومات
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');
    Route::get('/dashboard/stats', [DashboardController::class, 'stats'])->name('dashboard.stats');

    // المتاجر
    Route::get('/stores', [StoresController::class, 'index'])->name('stores.index');
    Route::get('/stores/pending', [StoresController::class, 'pending'])->name('stores.pending');
    Route::get('/stores/{store}', [StoresController::class, 'show'])->name('stores.show');
    Route::post('/stores/{store}/approve', [StoresController::class, 'approve'])->name('stores.approve');
    Route::post('/stores/{store}/reject', [StoresController::class, 'reject'])->name('stores.reject');
    Route::post('/stores/{store}/suspend', [StoresController::class, 'suspend'])->name('stores.suspend');
    Route::post('/stores/{store}/activate', [StoresController::class, 'activate'])->name('stores.activate');
    Route::post('/stores/{store}/verify', [StoresController::class, 'verify'])->name('stores.verify');
    Route::delete('/stores/{store}', [StoresController::class, 'destroy'])->name('stores.destroy');
    Route::get('/stores/{store}/login-as', [StoresController::class, 'loginAs'])->name('stores.login_as');

    // التجار (المستخدمون)
    Route::get('/merchants', [MerchantsController::class, 'index'])->name('merchants.index');
    Route::get('/merchants/{merchant}', [MerchantsController::class, 'show'])->name('merchants.show');
    Route::post('/merchants/{merchant}/block', [MerchantsController::class, 'block'])->name('merchants.block');
    Route::post('/merchants/{merchant}/unblock', [MerchantsController::class, 'unblock'])->name('merchants.unblock');

    // الباقات
    Route::get('/plans', [PlansController::class, 'index'])->name('plans.index');
    Route::get('/plans/create', [PlansController::class, 'create'])->name('plans.create');
    Route::post('/plans', [PlansController::class, 'store'])->name('plans.store');
    Route::get('/plans/{plan}/edit', [PlansController::class, 'edit'])->name('plans.edit');
    Route::put('/plans/{plan}', [PlansController::class, 'update'])->name('plans.update');
    Route::delete('/plans/{plan}', [PlansController::class, 'destroy'])->name('plans.destroy');

    // إثباتات الدفع (مراجعة)
    Route::get('/payment-proofs', [PaymentProofsController::class, 'index'])->name('payment_proofs.index');
    Route::get('/payment-proofs/{proof}', [PaymentProofsController::class, 'show'])->name('payment_proofs.show');
    Route::post('/payment-proofs/{proof}/approve', [PaymentProofsController::class, 'approve'])->name('payment_proofs.approve');
    Route::post('/payment-proofs/{proof}/reject', [PaymentProofsController::class, 'reject'])->name('payment_proofs.reject');

    // البلاغات
    Route::get('/reports', [ReportsController::class, 'index'])->name('reports.index');
    Route::get('/reports/{report}', [ReportsController::class, 'show'])->name('reports.show');
    Route::post('/reports/{report}/resolve', [ReportsController::class, 'resolve'])->name('reports.resolve');
    Route::post('/reports/{report}/dismiss', [ReportsController::class, 'dismiss'])->name('reports.dismiss');

    // سجلات التدقيق
    Route::get('/audit-logs', [AuditLogsController::class, 'index'])->name('audit_logs.index');
    Route::get('/audit-logs/{log}', [AuditLogsController::class, 'show'])->name('audit_logs.show');

    // المحافظات
    Route::get('/governorates', [GovernoratesController::class, 'index'])->name('governorates.index');
    Route::put('/governorates/{governorate}', [GovernoratesController::class, 'update'])->name('governorates.update');

    // إعدادات المنصة
    Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
    Route::put('/settings', [SettingsController::class, 'update'])->name('settings.update');
});
