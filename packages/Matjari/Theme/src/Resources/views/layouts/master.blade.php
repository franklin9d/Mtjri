<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5">

    {{-- العنوان --}}
    <title>@yield('page_title', $store->name ?? config('app.name', 'متجري'))</title>

    {{-- وصف ميتا --}}
    <meta name="description" content="@yield('meta_description', $store->description ?? trans('matjari::app.description'))">
    <meta name="keywords" content="@yield('meta_keywords', 'متجر إلكتروني, العراق, تسوق, ' . ($store->name ?? ''))">

    {{-- Open Graph --}}
    <meta property="og:type" content="website">
    <meta property="og:title" content="@yield('page_title', $store->name ?? config('app.name'))">
    <meta property="og:description" content="@yield('meta_description', $store->description ?? '')">
    <meta property="og:image" content="@yield('og_image', $store->logo_url ?? asset('themes/matjari/images/og-default.png'))">
    <meta property="og:locale" content="ar_IQ">

    {{-- Favicon --}}
    <link rel="icon" type="image/png" href="{{ $store->favicon_url ?? asset('themes/matjari/images/favicon.png') }}">

    {{-- TailwindCSS من CDN (يمكن استبداله بنسخة محلية للإنتاج) --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        'arabic': ['Cairo', 'Tajawal', 'sans-serif']
                    },
                    colors: {
                        'matjari': {
                            50: '#ecfdf5',
                            100: '#d1fae5',
                            500: '#10b981',
                            600: '#059669',
                            700: '#047857',
                            800: '#065f46',
                            900: '#064e3b',
                        },
                        'gold': {
                            DEFAULT: '#d4a574',
                            dark: '#b8895d',
                            light: '#f5e6d3',
                        }
                    }
                }
            }
        }
    </script>

    {{-- Font Awesome للأيقونات --}}
    <link href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.4.0/css/all.min.css" rel="stylesheet">

    {{-- ستايل متجري RTL --}}
    <link rel="stylesheet" href="{{ asset('themes/matjari/css/matjari-rtl.css') }}">

    {{-- ألوان المتجر المخصصة --}}
    @if(isset($store) && $store)
    <style>
        :root {
            --store-primary: {{ $store->primary_color ?? '#047857' }};
            --store-secondary: {{ $store->secondary_color ?? '#d4a574' }};
        }
        .store-primary { background-color: var(--store-primary); }
        .store-primary-text { color: var(--store-primary); }
        .btn-store-primary {
            background-color: var(--store-primary);
            color: white;
        }
        .btn-store-primary:hover { opacity: 0.9; }
    </style>
    @endif

    {{-- مزيد من الستايلات الخاصة بالصفحة --}}
    @stack('styles')

    {{-- CSRF Token --}}
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body class="font-arabic bg-gray-50 antialiased">

    {{-- ============= Header ============= --}}
    @include('matjari::partials.header')

    {{-- ============= Main Content ============= --}}
    <main class="min-h-screen">
        @yield('content')
    </main>

    {{-- ============= Footer ============= --}}
    @include('matjari::partials.footer')

    {{-- ============= زر واتساب العائم ============= --}}
    @if(isset($store) && $store && $store->whatsapp_enabled && $store->whatsapp_number)
        @php
            $whatsappNumber = preg_replace('/[^0-9]/', '', $store->whatsapp_number);
            // إذا الرقم يبدأ بـ 07 العراقي، نضيف 964
            if (strlen($whatsappNumber) === 11 && substr($whatsappNumber, 0, 2) === '07') {
                $whatsappNumber = '964' . substr($whatsappNumber, 1);
            }
        @endphp
        <a href="https://wa.me/{{ $whatsappNumber }}"
           target="_blank"
           rel="noopener noreferrer"
           class="whatsapp-float"
           title="{{ trans('matjari::whatsapp.contact_via_whatsapp') }}"
           aria-label="{{ trans('matjari::whatsapp.contact_via_whatsapp') }}">
            <i class="fab fa-whatsapp"></i>
        </a>
    @endif

    {{-- ============= JavaScript ============= --}}
    <script>
        // إعدادات عامة لـ Matjari
        window.Matjari = {
            csrfToken: '{{ csrf_token() }}',
            locale: '{{ app()->getLocale() }}',
            currency: 'IQD',
            currencySymbol: 'د.ع',
            routes: {
                addToCart: '{{ route('shop.cart.add', '') }}'.replace('//', '/'),
                cartCount: '{{ url('cart/count') }}',
            }
        };
    </script>

    @stack('scripts')

    {{-- Flash Messages --}}
    @if(session('success') || session('error') || session('warning') || session('info'))
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                @if(session('success'))
                    alert(@json(session('success')));
                @endif
                @if(session('error'))
                    alert(@json(session('error')));
                @endif
            });
        </script>
    @endif
</body>
</html>
