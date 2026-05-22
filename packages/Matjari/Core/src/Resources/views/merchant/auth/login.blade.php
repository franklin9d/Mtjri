@extends('matjari::layouts.master')

@section('title', 'دخول التاجر | متجري')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-emerald-50 to-emerald-100 px-4">
    <div class="max-w-md w-full bg-white rounded-2xl shadow-xl p-8">
        <div class="text-center mb-8">
            <i class="fas fa-store text-5xl text-emerald-700 mb-3"></i>
            <h1 class="text-3xl font-bold">دخول التاجر</h1>
            <p class="text-gray-600 mt-2">ادخل للوحة تحكم متجرك</p>
        </div>

        @if($errors->any())
            <div class="bg-red-50 text-red-700 p-3 rounded mb-4">
                @foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('matjari.merchant.login.submit') }}">
            @csrf
            <div class="mb-4">
                <label class="block mb-2 font-semibold">البريد الإلكتروني</label>
                <input type="email" name="email" required class="w-full border rounded-lg p-3 focus:border-emerald-500 focus:outline-none" value="{{ old('email') }}">
            </div>
            <div class="mb-4">
                <label class="block mb-2 font-semibold">كلمة المرور</label>
                <input type="password" name="password" required class="w-full border rounded-lg p-3 focus:border-emerald-500 focus:outline-none">
            </div>
            <div class="flex items-center justify-between mb-6">
                <label class="flex items-center gap-2">
                    <input type="checkbox" name="remember"> تذكرني
                </label>
                <a href="{{ route('matjari.merchant.password.request') }}" class="text-emerald-700 hover:underline">نسيت كلمة المرور؟</a>
            </div>
            <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white py-3 rounded-lg font-bold transition">
                دخول
            </button>
        </form>

        <p class="text-center mt-6 text-gray-600">
            ليس لديك متجر؟ 
            <a href="{{ route('matjari.merchant.register') }}" class="text-emerald-700 font-bold hover:underline">أنشئ متجرك الآن</a>
        </p>
    </div>
</div>
@endsection
