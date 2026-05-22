@extends('matjari::layouts.master')

@section('title', 'متجري | متجرك الإلكتروني خلال دقائق')

@section('content')
<!-- Hero Section -->
<section class="bg-gradient-to-br from-emerald-700 to-emerald-900 text-white py-20">
    <div class="container mx-auto px-4 text-center">
        <h1 class="text-5xl md:text-6xl font-bold mb-6">
            متجري | <span class="text-yellow-400">Matjari</span>
        </h1>
        <p class="text-2xl mb-8 opacity-95">متجرك الإلكتروني خلال دقائق</p>
        <p class="text-lg mb-10 max-w-2xl mx-auto opacity-90">
            منصة عراقية متكاملة لإنشاء متجرك الإلكتروني بكل سهولة، مع دعم الدفع عند الاستلام،
            زين كاش، كي كارد، التحويل البنكي، والطلب عبر واتساب.
        </p>
        <div class="flex flex-wrap justify-center gap-4">
            <a href="{{ route('matjari.merchant.register') }}" class="bg-yellow-500 hover:bg-yellow-600 text-emerald-900 px-8 py-4 rounded-lg font-bold text-lg transition">
                <i class="fas fa-rocket ml-2"></i> ابدأ متجرك مجاناً
            </a>
            <a href="{{ route('matjari.stores.index') }}" class="bg-white/10 hover:bg-white/20 border-2 border-white px-8 py-4 rounded-lg font-bold text-lg transition">
                <i class="fas fa-store ml-2"></i> تصفح المتاجر
            </a>
        </div>
    </div>
</section>

<!-- Stats -->
<section class="py-12 bg-white">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6 text-center">
            <div>
                <div class="text-4xl font-bold text-emerald-700">{{ $stats['total_stores'] ?? 0 }}+</div>
                <div class="text-gray-600 mt-2">متجر نشط</div>
            </div>
            <div>
                <div class="text-4xl font-bold text-emerald-700">{{ $stats['total_products'] ?? 0 }}+</div>
                <div class="text-gray-600 mt-2">منتج</div>
            </div>
            <div>
                <div class="text-4xl font-bold text-emerald-700">{{ $stats['total_orders'] ?? 0 }}+</div>
                <div class="text-gray-600 mt-2">طلب</div>
            </div>
            <div>
                <div class="text-4xl font-bold text-emerald-700">{{ $stats['governorates'] }}</div>
                <div class="text-gray-600 mt-2">محافظة عراقية</div>
            </div>
        </div>
    </div>
</section>

<!-- Features -->
<section class="py-16 bg-gray-50">
    <div class="container mx-auto px-4">
        <h2 class="text-4xl font-bold text-center mb-12">لماذا متجري؟</h2>
        <div class="grid md:grid-cols-3 gap-8">
            <div class="bg-white rounded-xl p-6 shadow-md text-center hover:shadow-xl transition">
                <i class="fas fa-bolt text-5xl text-yellow-500 mb-4"></i>
                <h3 class="text-xl font-bold mb-2">إنشاء سريع</h3>
                <p class="text-gray-600">أنشئ متجرك خلال دقائق بدون الحاجة لخبرة تقنية</p>
            </div>
            <div class="bg-white rounded-xl p-6 shadow-md text-center hover:shadow-xl transition">
                <i class="fab fa-whatsapp text-5xl text-green-500 mb-4"></i>
                <h3 class="text-xl font-bold mb-2">طلب عبر واتساب</h3>
                <p class="text-gray-600">عملاؤك يطلبون مباشرة عبر واتساب بدون تسجيل</p>
            </div>
            <div class="bg-white rounded-xl p-6 shadow-md text-center hover:shadow-xl transition">
                <i class="fas fa-money-bill-wave text-5xl text-emerald-600 mb-4"></i>
                <h3 class="text-xl font-bold mb-2">طرق دفع عراقية</h3>
                <p class="text-gray-600">دفع عند الاستلام، زين كاش، كي كارد، تحويل بنكي</p>
            </div>
            <div class="bg-white rounded-xl p-6 shadow-md text-center hover:shadow-xl transition">
                <i class="fas fa-truck text-5xl text-blue-500 mb-4"></i>
                <h3 class="text-xl font-bold mb-2">شحن لكل المحافظات</h3>
                <p class="text-gray-600">تحكم بأسعار الشحن لكل محافظة على حدة</p>
            </div>
            <div class="bg-white rounded-xl p-6 shadow-md text-center hover:shadow-xl transition">
                <i class="fas fa-palette text-5xl text-purple-500 mb-4"></i>
                <h3 class="text-xl font-bold mb-2">7 قوالب جاهزة</h3>
                <p class="text-gray-600">اختر القالب الذي يناسب متجرك وغيّر الألوان</p>
            </div>
            <div class="bg-white rounded-xl p-6 shadow-md text-center hover:shadow-xl transition">
                <i class="fas fa-mobile-alt text-5xl text-pink-500 mb-4"></i>
                <h3 class="text-xl font-bold mb-2">متجاوب مع الموبايل</h3>
                <p class="text-gray-600">متجرك يعمل بسلاسة على جميع الأجهزة</p>
            </div>
        </div>
    </div>
</section>

<!-- Featured Stores -->
@if(isset($featuredStores) && $featuredStores->count())
<section class="py-16 bg-white">
    <div class="container mx-auto px-4">
        <h2 class="text-4xl font-bold text-center mb-12">متاجر مميزة</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
            @foreach($featuredStores as $store)
            <a href="{{ url('/s/' . $store->slug) }}" class="bg-gray-50 rounded-xl p-6 text-center hover:shadow-lg transition">
                @if($store->logo)
                    <img src="{{ $store->logo_url }}" alt="{{ $store->name }}" class="w-20 h-20 mx-auto rounded-full object-cover mb-3">
                @else
                    <div class="w-20 h-20 mx-auto rounded-full bg-emerald-100 flex items-center justify-center mb-3">
                        <i class="fas fa-store text-2xl text-emerald-700"></i>
                    </div>
                @endif
                <h3 class="font-bold">{{ $store->name }}</h3>
                @if($store->is_verified)
                    <span class="inline-block mt-2 text-blue-500 text-sm"><i class="fas fa-check-circle"></i> موثّق</span>
                @endif
            </a>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- Pricing -->
@if(isset($plans) && $plans->count())
<section class="py-16 bg-gray-50" id="pricing">
    <div class="container mx-auto px-4">
        <h2 class="text-4xl font-bold text-center mb-4">اختر الباقة المناسبة</h2>
        <p class="text-center text-gray-600 mb-12">ابدأ مجاناً وقم بالترقية وقتما تشاء</p>
        <div class="grid md:grid-cols-3 gap-8 max-w-5xl mx-auto">
            @foreach($plans as $plan)
            <div class="bg-white rounded-2xl p-8 shadow-md {{ $plan->slug === 'pro' ? 'ring-4 ring-emerald-500 transform scale-105' : '' }}">
                @if($plan->slug === 'pro')
                    <div class="text-center mb-4">
                        <span class="bg-emerald-500 text-white px-4 py-1 rounded-full text-sm font-bold">الأكثر شعبية</span>
                    </div>
                @endif
                <h3 class="text-2xl font-bold text-center">{{ $plan->name }}</h3>
                <div class="text-center my-6">
                    <span class="text-5xl font-bold">{{ number_format($plan->price) }}</span>
                    <span class="text-gray-600">د.ع/{{ $plan->period === 'monthly' ? 'شهر' : 'سنة' }}</span>
                </div>
                <ul class="space-y-3 mb-8">
                    <li><i class="fas fa-check text-emerald-500 ml-2"></i> {{ $plan->max_products == -1 ? 'منتجات غير محدودة' : $plan->max_products . ' منتج' }}</li>
                    <li><i class="fas fa-check text-emerald-500 ml-2"></i> {{ $plan->max_orders_per_month == -1 ? 'طلبات غير محدودة' : $plan->max_orders_per_month . ' طلب شهرياً' }}</li>
                    <li><i class="fas fa-check text-emerald-500 ml-2"></i> {{ $plan->max_staff }} موظفين</li>
                </ul>
                <a href="{{ route('matjari.merchant.register') }}?plan={{ $plan->id }}" class="block text-center bg-emerald-600 hover:bg-emerald-700 text-white py-3 rounded-lg font-bold">
                    اختر الباقة
                </a>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- CTA -->
<section class="py-20 bg-emerald-700 text-white">
    <div class="container mx-auto px-4 text-center">
        <h2 class="text-4xl font-bold mb-6">جاهز لإطلاق متجرك؟</h2>
        <p class="text-xl mb-8 opacity-90">انضم لمئات التجار العراقيين الذين يثقون بمتجري</p>
        <a href="{{ route('matjari.merchant.register') }}" class="inline-block bg-yellow-500 hover:bg-yellow-600 text-emerald-900 px-10 py-4 rounded-lg font-bold text-xl">
            ابدأ الآن مجاناً <i class="fas fa-arrow-left mr-2"></i>
        </a>
    </div>
</section>
@endsection
