<?php

return [

    /*
    |--------------------------------------------------------------------------
    | إعدادات منصة متجري | Matjari Platform Settings
    |--------------------------------------------------------------------------
    */

    'platform_name' => env('MATJARI_PLATFORM_NAME', 'متجري'),
    'platform_name_en' => env('MATJARI_PLATFORM_NAME_EN', 'Matjari'),
    'platform_tagline' => env('MATJARI_TAGLINE', 'متجرك الإلكتروني خلال دقائق'),
    'default_locale' => env('MATJARI_DEFAULT_LOCALE', 'ar'),
    'default_timezone' => env('MATJARI_DEFAULT_TIMEZONE', 'Asia/Baghdad'),
    'default_currency' => env('MATJARI_DEFAULT_CURRENCY', 'IQD'),
    'currency_symbol' => env('MATJARI_CURRENCY_SYMBOL', 'د.ع'),

    /*
    |--------------------------------------------------------------------------
    | حدود الباقات | Plan Limits
    |--------------------------------------------------------------------------
    */
    'plans' => [
        'free' => [
            'max_products' => 20,
            'max_orders_per_month' => 50,
            'max_staff' => 1,
            'transaction_fee_percent' => 0,
        ],
        'pro' => [
            'max_products' => 500,
            'max_orders_per_month' => 1000,
            'max_staff' => 3,
            'transaction_fee_percent' => 0,
        ],
        'business' => [
            'max_products' => -1, // unlimited
            'max_orders_per_month' => -1,
            'max_staff' => 10,
            'transaction_fee_percent' => 0,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | طرق الدفع العراقية | Iraqi Payment Methods
    |--------------------------------------------------------------------------
    */
    'payment_methods' => [
        'cod' => [
            'enabled' => true,
            'label_ar' => 'الدفع عند الاستلام',
            'label_en' => 'Cash on Delivery',
            'icon' => 'fa-money-bill-wave',
        ],
        'zaincash' => [
            'enabled' => true,
            'label_ar' => 'زين كاش',
            'label_en' => 'ZainCash',
            'icon' => 'fa-mobile-alt',
            'manual' => true, // يدوي - يتطلب إثبات
        ],
        'qi' => [
            'enabled' => true,
            'label_ar' => 'كي كارد',
            'label_en' => 'Qi Card',
            'icon' => 'fa-credit-card',
            'manual' => true,
        ],
        'bank_transfer' => [
            'enabled' => true,
            'label_ar' => 'تحويل بنكي',
            'label_en' => 'Bank Transfer',
            'icon' => 'fa-university',
            'manual' => true,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | إعدادات WhatsApp
    |--------------------------------------------------------------------------
    */
    'whatsapp' => [
        'enabled' => env('MATJARI_WHATSAPP_ENABLED', true),
        'country_code' => env('MATJARI_WHATSAPP_COUNTRY_CODE', '964'),
        'wa_base_url' => 'https://wa.me/',
    ],

    /*
    |--------------------------------------------------------------------------
    | قوالب المتاجر | Store Templates
    |--------------------------------------------------------------------------
    */
    'templates' => [
        'classic' => [
            'name_ar' => 'كلاسيكي',
            'name_en' => 'Classic',
            'preview' => '/themes/matjari/previews/classic.jpg',
        ],
        'modern' => [
            'name_ar' => 'عصري',
            'name_en' => 'Modern',
            'preview' => '/themes/matjari/previews/modern.jpg',
        ],
        'minimal' => [
            'name_ar' => 'بسيط',
            'name_en' => 'Minimal',
            'preview' => '/themes/matjari/previews/minimal.jpg',
        ],
        'luxury' => [
            'name_ar' => 'فاخر',
            'name_en' => 'Luxury',
            'preview' => '/themes/matjari/previews/luxury.jpg',
        ],
        'fashion' => [
            'name_ar' => 'أزياء',
            'name_en' => 'Fashion',
            'preview' => '/themes/matjari/previews/fashion.jpg',
        ],
        'food' => [
            'name_ar' => 'مأكولات',
            'name_en' => 'Food',
            'preview' => '/themes/matjari/previews/food.jpg',
        ],
        'gifts' => [
            'name_ar' => 'هدايا',
            'name_en' => 'Gifts',
            'preview' => '/themes/matjari/previews/gifts.jpg',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | الألوان الافتراضية | Default Colors
    |--------------------------------------------------------------------------
    */
    'colors' => [
        'primary' => '#047857',  // emerald-700
        'secondary' => '#d4a574', // gold
        'dark' => '#0f172a',     // slate-900
        'light' => '#f8fafc',    // slate-50
    ],

    /*
    |--------------------------------------------------------------------------
    | حدود الرفع | Upload Limits
    |--------------------------------------------------------------------------
    */
    'uploads' => [
        'max_logo_size_kb' => 2048,
        'max_cover_size_kb' => 5120,
        'max_product_image_kb' => 3072,
        'max_payment_proof_kb' => 5120,
        'allowed_image_types' => ['jpg', 'jpeg', 'png', 'webp'],
    ],

    /*
    |--------------------------------------------------------------------------
    | حل المتجر | Store Resolution
    |--------------------------------------------------------------------------
    */
    'store_resolution' => [
        // ترتيب البحث: subdomain ثم custom domain ثم path
        'methods' => ['subdomain', 'domain', 'path'],
        'main_domain' => env('MATJARI_MAIN_DOMAIN', 'matjari.iq'),
        'path_prefix' => 's', // /s/{slug}
    ],
];
