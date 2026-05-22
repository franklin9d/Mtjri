<?php

namespace Matjari\Core\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Route;
use Matjari\Core\Http\Middleware\ResolveStoreMiddleware;
use Matjari\Core\Http\Middleware\EnsureMerchantOwnsStore;

/**
 * متجري | Matjari - Service Provider الرئيسي للحزمة
 */
class MatjariCoreServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        // ====== تسجيل Routes ======
        $this->loadRoutesFrom(__DIR__ . '/../Routes/web.php');
        $this->loadRoutesFrom(__DIR__ . '/../Routes/admin.php');
        $this->loadRoutesFrom(__DIR__ . '/../Routes/merchant.php');
        $this->loadRoutesFrom(__DIR__ . '/../Routes/shop.php');
        $this->loadRoutesFrom(__DIR__ . '/../Routes/api.php');

        // ====== تسجيل Migrations ======
        $this->loadMigrationsFrom(__DIR__ . '/../Database/Migrations');

        // ====== تسجيل Views ======
        $this->loadViewsFrom(__DIR__ . '/../Resources/views', 'matjari');

        // ====== تسجيل Translations ======
        $this->loadTranslationsFrom(__DIR__ . '/../Resources/lang', 'matjari');

        // ====== نشر assets للـ public ======
        $this->publishes([
            __DIR__ . '/../../../Theme/src/Resources/assets' => public_path('themes/matjari'),
        ], 'matjari-assets');

        $this->publishes([
            __DIR__ . '/../Config/matjari.php' => config_path('matjari.php'),
        ], 'matjari-config');

        // ====== تسجيل Middleware ======
        $router = $this->app['router'];
        $router->aliasMiddleware('matjari.resolve-store', ResolveStoreMiddleware::class);
        $router->aliasMiddleware('matjari.merchant-owns-store', EnsureMerchantOwnsStore::class);

        // ====== تعيين الإعدادات الإقليمية ======
        $this->setLocaleSettings();
    }

    public function register(): void
    {
        // دمج إعدادات Config
        $this->mergeConfigFrom(__DIR__ . '/../Config/matjari.php', 'matjari');

        // تسجيل الخدمات في الحاوية
        $this->app->singleton('matjari.audit', function ($app) {
            return new \Matjari\Core\Services\AuditService();
        });

        $this->app->singleton('matjari.whatsapp', function ($app) {
            return new \Matjari\Core\Services\WhatsAppService();
        });
    }

    /**
     * تعيين إعدادات اللغة والمنطقة الزمنية
     */
    private function setLocaleSettings(): void
    {
        // المنطقة الزمنية
        if (config('matjari.default_timezone')) {
            date_default_timezone_set(config('matjari.default_timezone'));
        }

        // اللغة الافتراضية
        if (request()->is('admin*') || request()->is('merchant*')) {
            app()->setLocale('ar');
        }
    }
}
