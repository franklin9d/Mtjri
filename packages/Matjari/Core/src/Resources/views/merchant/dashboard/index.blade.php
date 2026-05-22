@extends('matjari::layouts.master')
@section('title', 'لوحة التحكم | ' . $store->name)
@section('content')
<div class="min-h-screen flex">
    <!-- Sidebar -->
    <aside class="w-64 bg-emerald-900 text-white p-4 hidden md:block">
        <div class="text-center mb-8">
            <h2 class="font-bold text-xl">{{ $store->name }}</h2>
            <p class="text-sm opacity-75">{{ $store->plan->name ?? 'مجانية' }}</p>
        </div>
        <nav class="space-y-2">
            <a href="{{ route('matjari.merchant.dashboard') }}" class="block py-2 px-4 rounded hover:bg-emerald-800"><i class="fas fa-tachometer-alt ml-2"></i> لوحة المعلومات</a>
            <a href="{{ route('matjari.merchant.products.index') }}" class="block py-2 px-4 rounded hover:bg-emerald-800"><i class="fas fa-box ml-2"></i> المنتجات</a>
            <a href="{{ route('matjari.merchant.orders.index') }}" class="block py-2 px-4 rounded hover:bg-emerald-800"><i class="fas fa-shopping-bag ml-2"></i> الطلبات</a>
            <a href="{{ route('matjari.merchant.customers.index') }}" class="block py-2 px-4 rounded hover:bg-emerald-800"><i class="fas fa-users ml-2"></i> العملاء</a>
            <a href="{{ route('matjari.merchant.shipping.index') }}" class="block py-2 px-4 rounded hover:bg-emerald-800"><i class="fas fa-truck ml-2"></i> الشحن</a>
            <a href="{{ route('matjari.merchant.payment_methods.index') }}" class="block py-2 px-4 rounded hover:bg-emerald-800"><i class="fas fa-credit-card ml-2"></i> طرق الدفع</a>
            <a href="{{ route('matjari.merchant.theme.index') }}" class="block py-2 px-4 rounded hover:bg-emerald-800"><i class="fas fa-palette ml-2"></i> التصميم</a>
            <a href="{{ route('matjari.merchant.store.settings') }}" class="block py-2 px-4 rounded hover:bg-emerald-800"><i class="fas fa-cog ml-2"></i> الإعدادات</a>
            <form method="POST" action="{{ route('matjari.merchant.logout') }}" class="pt-4 border-t border-emerald-800 mt-4">
                @csrf
                <button class="w-full text-right py-2 px-4 rounded hover:bg-red-700"><i class="fas fa-sign-out-alt ml-2"></i> تسجيل خروج</button>
            </form>
        </nav>
    </aside>

    <!-- Main -->
    <main class="flex-1 p-6">
        <h1 class="text-3xl font-bold mb-6">مرحباً، {{ $store->name }}</h1>

        <div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-8">
            <div class="bg-white p-4 rounded-xl shadow">
                <div class="text-gray-600 text-sm">طلبات اليوم</div>
                <div class="text-3xl font-bold text-emerald-700">{{ $stats['orders_today'] }}</div>
            </div>
            <div class="bg-white p-4 rounded-xl shadow">
                <div class="text-gray-600 text-sm">إجمالي الطلبات</div>
                <div class="text-3xl font-bold">{{ $stats['orders_total'] }}</div>
            </div>
            <div class="bg-white p-4 rounded-xl shadow">
                <div class="text-gray-600 text-sm">إيرادات الشهر</div>
                <div class="text-3xl font-bold text-yellow-600">{{ number_format($stats['revenue_month']) }} د.ع</div>
            </div>
            <div class="bg-white p-4 rounded-xl shadow">
                <div class="text-gray-600 text-sm">المنتجات</div>
                <div class="text-3xl font-bold">{{ $stats['products_total'] }}</div>
            </div>
            <div class="bg-white p-4 rounded-xl shadow">
                <div class="text-gray-600 text-sm">العملاء</div>
                <div class="text-3xl font-bold">{{ $stats['customers_total'] }}</div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow p-6">
            <h2 class="text-xl font-bold mb-4">آخر الطلبات</h2>
            @if($recentOrders->count())
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr><th class="text-right p-2">رقم</th><th class="text-right p-2">العميل</th><th class="text-right p-2">المبلغ</th><th class="text-right p-2">الحالة</th><th class="text-right p-2">التاريخ</th></tr>
                </thead>
                <tbody>
                    @foreach($recentOrders as $order)
                    <tr class="border-b">
                        <td class="p-2">#{{ $order->id }}</td>
                        <td class="p-2">{{ $order->customer_name ?? '—' }}</td>
                        <td class="p-2">{{ number_format($order->grand_total ?? 0) }} د.ع</td>
                        <td class="p-2"><span class="bg-gray-100 px-2 py-1 rounded text-sm">{{ $order->status }}</span></td>
                        <td class="p-2">{{ $order->created_at }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @else
            <p class="text-gray-500 text-center py-8">لا توجد طلبات بعد</p>
            @endif
        </div>
    </main>
</div>
@endsection
