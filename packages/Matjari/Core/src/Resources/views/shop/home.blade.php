@extends('matjari::layouts.master')

@section('title', $store->name)

@section('head')
<style>
    :root {
        --primary: {{ $store->primary_color ?? '#047857' }};
        --secondary: {{ $store->secondary_color ?? '#d4a574' }};
    }
</style>
@endsection

@section('content')
<header class="bg-white shadow sticky top-0 z-50">
    <div class="container mx-auto px-4 py-4 flex justify-between items-center">
        <a href="{{ url('/s/' . $store->slug) }}" class="flex items-center gap-3">
            @if($store->logo)
                <img src="{{ $store->logo_url }}" class="w-12 h-12 rounded-full object-cover">
            @endif
            <span class="font-bold text-xl">{{ $store->name }}</span>
            @if($store->is_verified)<i class="fas fa-check-circle text-blue-500"></i>@endif
        </a>
        <nav class="hidden md:flex gap-6">
            <a href="{{ url('/s/' . $store->slug . '/products') }}" class="hover:text-emerald-700">المنتجات</a>
            <a href="{{ url('/s/' . $store->slug . '/about') }}" class="hover:text-emerald-700">عن المتجر</a>
            <a href="{{ url('/s/' . $store->slug . '/contact') }}" class="hover:text-emerald-700">اتصل بنا</a>
            <a href="{{ url('/s/' . $store->slug . '/track') }}" class="hover:text-emerald-700">تتبع طلبي</a>
        </nav>
        <a href="{{ url('/s/' . $store->slug . '/cart') }}" class="bg-emerald-600 text-white px-4 py-2 rounded-lg">
            <i class="fas fa-shopping-cart"></i> السلة
        </a>
    </div>
</header>

<!-- Cover -->
@if($store->cover_image)
<div class="h-64 md:h-96 bg-cover bg-center" style="background-image: url('{{ $store->cover_url ?? '' }}')"></div>
@else
<div class="h-48 md:h-64 bg-gradient-to-l from-emerald-700 to-emerald-500 flex items-center justify-center">
    <h1 class="text-white text-4xl md:text-5xl font-bold">{{ $store->name }}</h1>
</div>
@endif

<!-- Products -->
<section class="py-12">
    <div class="container mx-auto px-4">
        <h2 class="text-3xl font-bold mb-8">منتجاتنا</h2>
        @if(isset($products) && count($products))
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            @foreach($products as $product)
            <div class="bg-white rounded-xl shadow hover:shadow-xl transition overflow-hidden">
                <div class="aspect-square bg-gray-200"></div>
                <div class="p-4">
                    <h3 class="font-bold mb-2">{{ $product->name }}</h3>
                    <div class="text-emerald-700 font-bold text-lg">{{ number_format($product->price ?? 0) }} د.ع</div>
                    <a href="{{ url('/s/' . $store->slug . '/p/' . ($product->url_key ?? '')) }}" class="block mt-3 text-center bg-emerald-600 text-white py-2 rounded-lg hover:bg-emerald-700">عرض</a>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="text-center py-20 text-gray-500">
            <i class="fas fa-box-open text-6xl mb-4"></i>
            <p>لا توجد منتجات متاحة حالياً</p>
        </div>
        @endif
    </div>
</section>

<!-- WhatsApp Float Button -->
@if($store->whatsapp_number)
<a href="https://wa.me/{{ ltrim(preg_replace('/[^0-9]/', '', $store->whatsapp_number), '0') }}" target="_blank"
   class="fixed bottom-6 left-6 bg-green-500 hover:bg-green-600 text-white w-16 h-16 rounded-full flex items-center justify-center shadow-2xl text-3xl z-50">
    <i class="fab fa-whatsapp"></i>
</a>
@endif
@endsection
