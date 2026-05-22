<?php

use Illuminate\Support\Facades\Route;
use Matjari\Core\Http\Controllers\LandingController;

/*
|--------------------------------------------------------------------------
| Matjari Web Routes
|--------------------------------------------------------------------------
| الصفحات العامة للمنصة (Landing page, تسجيل التاجر، عنّا، الباقات)
*/

Route::group(['middleware' => ['web'], 'as' => 'matjari.'], function () {

    // الصفحة الرئيسية للمنصة (matjari.iq)
    Route::get('/', [LandingController::class, 'index'])->name('landing');
    Route::get('/about', [LandingController::class, 'about'])->name('about');
    Route::get('/pricing', [LandingController::class, 'pricing'])->name('pricing');
    Route::get('/features', [LandingController::class, 'features'])->name('features');
    Route::get('/contact', [LandingController::class, 'contact'])->name('contact');
    Route::post('/contact', [LandingController::class, 'submitContact'])->name('contact.submit');

    // تسجيل تاجر جديد
    Route::get('/register-merchant', [LandingController::class, 'registerForm'])->name('merchant.register');
    Route::post('/register-merchant', [LandingController::class, 'registerSubmit'])->name('merchant.register.submit');

    // معرض المتاجر
    Route::get('/stores', [LandingController::class, 'storesIndex'])->name('stores.index');
});
