{{-- ============================================
    متجري | Matjari - Header المتجر
    ============================================ --}}

<header class="matjari-navbar">
    <div class="container mx-auto px-4">
        <div class="flex items-center justify-between gap-4">

            {{-- شعار المتجر / اسمه --}}
            <div class="flex items-center gap-3">
                <a href="{{ isset($store) ? route('matjari.shop.home', $store->slug) : url('/') }}"
                   class="flex items-center gap-2 navbar-brand">
                    @if(isset($store) && $store->logo)
                        <img src="{{ $store->logo_url }}" alt="{{ $store->name }}" class="h-10 w-auto">
                    @else
                        <i class="fas fa-store text-2xl text-matjari-700"></i>
                    @endif
                    <span class="text-xl font-bold text-matjari-700">
                        {{ $store->name ?? config('app.name') }}
                    </span>
                </a>
            </div>

            {{-- شريط البحث (للديسكتوب) --}}
            <div class="hidden md:flex flex-1 max-w-xl mx-4">
                <form action="{{ isset($store) ? route('matjari.shop.search', $store->slug) : '#' }}"
                      method="GET"
                      class="w-full">
                    <div class="relative">
                        <input type="search"
                               name="q"
                               placeholder="{{ trans('matjari::shop.search_products') }}"
                               class="w-full px-4 py-2 pr-10 border border-gray-300 rounded-lg focus:outline-none focus:border-matjari-700 focus:ring-2 focus:ring-matjari-100"
                               value="{{ request('q') }}">
                        <button type="submit"
                                class="absolute left-2 top-1/2 -translate-y-1/2 text-gray-400 hover:text-matjari-700">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </form>
            </div>

            {{-- أيقونات الجانب --}}
            <div class="flex items-center gap-2 md:gap-4">

                {{-- زر البحث للموبايل --}}
                <button class="md:hidden text-gray-700 hover:text-matjari-700 p-2"
                        onclick="document.getElementById('mobile-search').classList.toggle('hidden')">
                    <i class="fas fa-search text-xl"></i>
                </button>

                {{-- السلة --}}
                <a href="{{ isset($store) ? route('matjari.shop.cart', $store->slug) : '#' }}"
                   class="relative text-gray-700 hover:text-matjari-700 p-2">
                    <i class="fas fa-shopping-cart text-xl"></i>
                    @if(isset($cartCount) && $cartCount > 0)
                        <span class="absolute -top-1 -right-1 bg-matjari-700 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center font-bold">
                            {{ $cartCount }}
                        </span>
                    @endif
                </a>

                {{-- زر واتساب (إذا متاح) --}}
                @if(isset($store) && $store->whatsapp_enabled && $store->whatsapp_number)
                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $store->whatsapp_number) }}"
                       target="_blank"
                       class="hidden md:inline-flex items-center gap-1 text-sm bg-green-500 hover:bg-green-600 text-white px-3 py-2 rounded-lg font-semibold transition">
                        <i class="fab fa-whatsapp"></i>
                        <span>واتساب</span>
                    </a>
                @endif

                {{-- حساب العميل --}}
                @auth('customer')
                    <div class="relative group">
                        <button class="text-gray-700 hover:text-matjari-700 p-2">
                            <i class="fas fa-user text-xl"></i>
                        </button>
                        <div class="absolute left-0 mt-2 w-48 bg-white rounded-lg shadow-lg border border-gray-200 hidden group-hover:block z-50">
                            <a href="{{ route('shop.customers.account.profile.index') }}" class="block px-4 py-2 hover:bg-gray-50">
                                <i class="fas fa-user-circle ml-2"></i>
                                {{ trans('matjari::app.my_account') }}
                            </a>
                            <a href="{{ route('shop.customers.account.orders.index') }}" class="block px-4 py-2 hover:bg-gray-50">
                                <i class="fas fa-box ml-2"></i>
                                {{ trans('matjari::app.orders') }}
                            </a>
                            <hr class="my-1">
                            <a href="{{ route('shop.customer.session.destroy') }}" class="block px-4 py-2 hover:bg-gray-50 text-red-600">
                                <i class="fas fa-sign-out-alt ml-2"></i>
                                {{ trans('matjari::app.logout') }}
                            </a>
                        </div>
                    </div>
                @else
                    <a href="{{ route('shop.customer.session.create') }}"
                       class="hidden md:inline-flex text-gray-700 hover:text-matjari-700 px-3 py-2 font-semibold">
                        {{ trans('matjari::app.login') }}
                    </a>
                @endauth

                {{-- زر القائمة للموبايل --}}
                <button class="md:hidden text-gray-700 hover:text-matjari-700 p-2"
                        onclick="document.getElementById('mobile-menu').classList.toggle('hidden')">
                    <i class="fas fa-bars text-xl"></i>
                </button>
            </div>
        </div>

        {{-- البحث في الموبايل (مخفي افتراضياً) --}}
        <div id="mobile-search" class="hidden md:hidden mt-3">
            <form action="{{ isset($store) ? route('matjari.shop.search', $store->slug) : '#' }}" method="GET">
                <div class="relative">
                    <input type="search"
                           name="q"
                           placeholder="{{ trans('matjari::shop.search_products') }}"
                           class="w-full px-4 py-2 pr-10 border border-gray-300 rounded-lg focus:outline-none focus:border-matjari-700">
                    <button type="submit" class="absolute left-2 top-1/2 -translate-y-1/2 text-gray-400">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
            </form>
        </div>

        {{-- قائمة الموبايل --}}
        <nav id="mobile-menu" class="hidden md:hidden mt-3 pb-3 border-t border-gray-200 pt-3">
            <ul class="space-y-2">
                <li>
                    <a href="{{ isset($store) ? route('matjari.shop.home', $store->slug) : '/' }}"
                       class="block px-3 py-2 rounded hover:bg-gray-100">
                        <i class="fas fa-home ml-2"></i>
                        {{ trans('matjari::app.home') }}
                    </a>
                </li>
                <li>
                    <a href="{{ isset($store) ? route('matjari.shop.products', $store->slug) : '#' }}"
                       class="block px-3 py-2 rounded hover:bg-gray-100">
                        <i class="fas fa-th-large ml-2"></i>
                        {{ trans('matjari::app.products') }}
                    </a>
                </li>
                <li>
                    <a href="{{ isset($store) ? route('matjari.shop.categories', $store->slug) : '#' }}"
                       class="block px-3 py-2 rounded hover:bg-gray-100">
                        <i class="fas fa-list ml-2"></i>
                        {{ trans('matjari::app.categories') }}
                    </a>
                </li>
                @guest('customer')
                <li>
                    <a href="{{ route('shop.customer.session.create') }}"
                       class="block px-3 py-2 rounded hover:bg-gray-100">
                        <i class="fas fa-sign-in-alt ml-2"></i>
                        {{ trans('matjari::app.login') }}
                    </a>
                </li>
                @endguest
            </ul>
        </nav>

        {{-- شريط التنقل الثانوي (للديسكتوب) --}}
        <nav class="hidden md:block mt-3 pt-3 border-t border-gray-100">
            <ul class="flex items-center gap-6">
                <li>
                    <a href="{{ isset($store) ? route('matjari.shop.home', $store->slug) : '/' }}"
                       class="text-gray-700 hover:text-matjari-700 font-semibold text-sm">
                        {{ trans('matjari::app.home') }}
                    </a>
                </li>
                <li>
                    <a href="{{ isset($store) ? route('matjari.shop.products', $store->slug) : '#' }}"
                       class="text-gray-700 hover:text-matjari-700 font-semibold text-sm">
                        {{ trans('matjari::app.products') }}
                    </a>
                </li>
                <li>
                    <a href="{{ isset($store) ? route('matjari.shop.categories', $store->slug) : '#' }}"
                       class="text-gray-700 hover:text-matjari-700 font-semibold text-sm">
                        {{ trans('matjari::app.categories') }}
                    </a>
                </li>
                <li>
                    <a href="{{ isset($store) ? route('matjari.shop.about', $store->slug) : '#' }}"
                       class="text-gray-700 hover:text-matjari-700 font-semibold text-sm">
                        {{ trans('matjari::app.about') }}
                    </a>
                </li>
                <li>
                    <a href="{{ isset($store) ? route('matjari.shop.contact', $store->slug) : '#' }}"
                       class="text-gray-700 hover:text-matjari-700 font-semibold text-sm">
                        {{ trans('matjari::app.contact') }}
                    </a>
                </li>
            </ul>
        </nav>
    </div>
</header>
