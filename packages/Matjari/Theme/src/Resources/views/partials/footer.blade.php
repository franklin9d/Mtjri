{{-- ============================================
    متجري | Matjari - Footer المتجر
    ============================================ --}}

<footer class="bg-gray-900 text-gray-300 mt-16">
    <div class="container mx-auto px-4 py-12">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">

            {{-- العمود 1: عن المتجر --}}
            <div>
                <h3 class="text-white text-lg font-bold mb-4">
                    @if(isset($store) && $store->logo)
                        <img src="{{ $store->logo_url }}" alt="{{ $store->name }}" class="h-10 mb-2">
                    @endif
                    {{ $store->name ?? config('app.name') }}
                </h3>
                <p class="text-gray-400 text-sm leading-relaxed">
                    {{ $store->description ?? trans('matjari::landing.footer.about_desc') }}
                </p>

                {{-- مواقع التواصل --}}
                @if(isset($store))
                <div class="mt-4 flex items-center gap-3">
                    @if($store->whatsapp_number)
                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $store->whatsapp_number) }}"
                           target="_blank"
                           class="w-10 h-10 bg-green-500 hover:bg-green-600 rounded-full flex items-center justify-center text-white transition">
                            <i class="fab fa-whatsapp"></i>
                        </a>
                    @endif
                    @if($store->instagram_url)
                        <a href="{{ $store->instagram_url }}"
                           target="_blank"
                           class="w-10 h-10 bg-pink-600 hover:bg-pink-700 rounded-full flex items-center justify-center text-white transition">
                            <i class="fab fa-instagram"></i>
                        </a>
                    @endif
                    @if($store->facebook_url)
                        <a href="{{ $store->facebook_url }}"
                           target="_blank"
                           class="w-10 h-10 bg-blue-600 hover:bg-blue-700 rounded-full flex items-center justify-center text-white transition">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                    @endif
                    @if($store->tiktok_url)
                        <a href="{{ $store->tiktok_url }}"
                           target="_blank"
                           class="w-10 h-10 bg-black hover:bg-gray-800 rounded-full flex items-center justify-center text-white transition">
                            <i class="fab fa-tiktok"></i>
                        </a>
                    @endif
                </div>
                @endif
            </div>

            {{-- العمود 2: روابط سريعة --}}
            <div>
                <h4 class="text-white font-bold mb-4">{{ trans('matjari::landing.footer.quick_links') }}</h4>
                <ul class="space-y-2 text-sm">
                    <li>
                        <a href="{{ isset($store) ? route('matjari.shop.home', $store->slug) : '/' }}"
                           class="hover:text-matjari-100 transition">
                            {{ trans('matjari::app.home') }}
                        </a>
                    </li>
                    <li>
                        <a href="{{ isset($store) ? route('matjari.shop.products', $store->slug) : '#' }}"
                           class="hover:text-matjari-100 transition">
                            {{ trans('matjari::app.products') }}
                        </a>
                    </li>
                    <li>
                        <a href="{{ isset($store) ? route('matjari.shop.categories', $store->slug) : '#' }}"
                           class="hover:text-matjari-100 transition">
                            {{ trans('matjari::app.categories') }}
                        </a>
                    </li>
                    <li>
                        <a href="{{ isset($store) ? route('matjari.shop.about', $store->slug) : '#' }}"
                           class="hover:text-matjari-100 transition">
                            {{ trans('matjari::app.about') }}
                        </a>
                    </li>
                    <li>
                        <a href="{{ isset($store) ? route('matjari.shop.contact', $store->slug) : '#' }}"
                           class="hover:text-matjari-100 transition">
                            {{ trans('matjari::app.contact') }}
                        </a>
                    </li>
                </ul>
            </div>

            {{-- العمود 3: خدمة العملاء --}}
            <div>
                <h4 class="text-white font-bold mb-4">{{ trans('matjari::shop.customer_service') }}</h4>
                <ul class="space-y-2 text-sm">
                    <li>
                        <a href="#" class="hover:text-matjari-100 transition">
                            <i class="fas fa-shipping-fast ml-2"></i>
                            {{ trans('matjari::app.return_policy') }}
                        </a>
                    </li>
                    <li>
                        <a href="#" class="hover:text-matjari-100 transition">
                            <i class="fas fa-undo ml-2"></i>
                            {{ trans('matjari::merchant.return_policy') }}
                        </a>
                    </li>
                    <li>
                        <a href="#" class="hover:text-matjari-100 transition">
                            <i class="fas fa-shield-alt ml-2"></i>
                            {{ trans('matjari::app.privacy_policy') }}
                        </a>
                    </li>
                    <li>
                        <a href="#" class="hover:text-matjari-100 transition">
                            <i class="fas fa-file-contract ml-2"></i>
                            {{ trans('matjari::app.terms_of_service') }}
                        </a>
                    </li>
                    <li>
                        <a href="#" class="hover:text-matjari-100 transition">
                            <i class="fas fa-question-circle ml-2"></i>
                            {{ trans('matjari::app.faq') }}
                        </a>
                    </li>
                </ul>
            </div>

            {{-- العمود 4: معلومات التواصل --}}
            <div>
                <h4 class="text-white font-bold mb-4">{{ trans('matjari::shop.contact_info') }}</h4>
                <ul class="space-y-3 text-sm">
                    @if(isset($store))
                        @if($store->phone)
                        <li class="flex items-start gap-2">
                            <i class="fas fa-phone mt-1 text-matjari-500"></i>
                            <span class="numbers">{{ $store->phone }}</span>
                        </li>
                        @endif
                        @if($store->whatsapp_number)
                        <li class="flex items-start gap-2">
                            <i class="fab fa-whatsapp mt-1 text-green-500"></i>
                            <span class="numbers">{{ $store->whatsapp_number }}</span>
                        </li>
                        @endif
                        @if($store->email)
                        <li class="flex items-start gap-2">
                            <i class="fas fa-envelope mt-1 text-matjari-500"></i>
                            <a href="mailto:{{ $store->email }}" class="hover:text-matjari-100">{{ $store->email }}</a>
                        </li>
                        @endif
                        @if($store->address)
                        <li class="flex items-start gap-2">
                            <i class="fas fa-map-marker-alt mt-1 text-matjari-500"></i>
                            <span>{{ $store->address }}</span>
                        </li>
                        @endif
                    @endif
                </ul>

                {{-- طرق الدفع المقبولة --}}
                <div class="mt-6">
                    <h5 class="text-white text-sm font-bold mb-2">طرق الدفع المقبولة</h5>
                    <div class="flex items-center gap-2 flex-wrap">
                        <span class="bg-gray-800 px-2 py-1 rounded text-xs">💵 نقداً عند الاستلام</span>
                        <span class="bg-gray-800 px-2 py-1 rounded text-xs">📱 زين كاش</span>
                        <span class="bg-gray-800 px-2 py-1 rounded text-xs">💳 Qi</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- شريط الحقوق --}}
        <div class="border-t border-gray-800 mt-12 pt-6 flex flex-col md:flex-row items-center justify-between gap-3">
            <p class="text-sm text-gray-400">
                © {{ date('Y') }} {{ $store->name ?? config('app.name') }} - {{ trans('matjari::shop.all_rights_reserved') }}
            </p>
            <p class="text-sm text-gray-500">
                {{ trans('matjari::shop.powered_by_matjari', ['platform' => config('app.name', 'متجري')]) }}
                <span class="text-matjari-500 font-bold">متجري</span>
            </p>
        </div>
    </div>
</footer>
