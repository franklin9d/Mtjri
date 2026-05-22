<?php

namespace Matjari\Core\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Matjari\Core\Models\Store;

/**
 * Middleware لتحديد المتجر الحالي بناءً على:
 * 1. النطاق الفرعي (subdomain): {slug}.matjari.iq
 * 2. النطاق المخصص (custom domain): store.com
 * 3. المسار (path): /s/{slug}
 */
class ResolveStoreMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $store = null;
        $methods = config('matjari.store_resolution.methods', ['subdomain', 'domain', 'path']);
        $mainDomain = config('matjari.store_resolution.main_domain', 'matjari.iq');

        foreach ($methods as $method) {
            if ($store) break;

            switch ($method) {
                case 'subdomain':
                    $host = $request->getHost();
                    if (str_ends_with($host, '.' . $mainDomain)) {
                        $slug = str_replace('.' . $mainDomain, '', $host);
                        if ($slug && $slug !== 'www' && $slug !== 'admin') {
                            $store = Store::where('slug', $slug)
                                ->where('status', 'active')
                                ->first();
                        }
                    }
                    break;

                case 'domain':
                    $host = $request->getHost();
                    $store = Store::where('domain', $host)
                        ->where('status', 'active')
                        ->first();
                    break;

                case 'path':
                    $prefix = config('matjari.store_resolution.path_prefix', 's');
                    if ($request->is($prefix . '/*')) {
                        $slug = $request->segment(2);
                        if ($slug) {
                            $store = Store::where('slug', $slug)
                                ->where('status', 'active')
                                ->first();
                        }
                    }
                    break;
            }
        }

        if (!$store) {
            // إذا لم يتم العثور على متجر - إظهار الصفحة الرئيسية أو 404
            // نسمح بالمرور وندع routes ترجع 404 لمسارات المتجر
            return $next($request);
        }

        // مشاركة المتجر الحالي في جميع الـ views
        app()->instance('matjari.current_store', $store);
        view()->share('currentStore', $store);

        // إضافته للـ request
        $request->merge(['_matjari_store' => $store]);

        return $next($request);
    }
}
