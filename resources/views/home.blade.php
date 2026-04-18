@extends('layouts.app')

@section('title', 'Makan Yuk! - Restoran Horas | Pesan Makanan Online')

@section('content')

<!-- ========================
     HERO SECTION
     ======================== -->
<section class="relative min-h-screen bg-gradient-to-br from-blue-900 via-blue-800 to-blue-700 overflow-hidden flex items-center">

    <!-- Background Decorations -->
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <div class="absolute top-20 right-20 w-96 h-96 bg-blue-500/20 rounded-full blur-3xl animate-pulse"></div>
        <div class="absolute bottom-20 left-20 w-80 h-80 bg-blue-300/10 rounded-full blur-3xl animate-pulse" style="animation-delay:1s"></div>
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[600px] h-[600px] bg-blue-600/10 rounded-full blur-3xl"></div>
    </div>

    <!-- Floating Food Icons -->
    <div class="absolute top-20 left-10 text-5xl opacity-20 animate-bounce" style="animation-duration:3s">🍜</div>
    <div class="absolute top-40 right-10 text-4xl opacity-20 animate-bounce" style="animation-duration:4s;animation-delay:1s">🍕</div>
    <div class="absolute bottom-40 left-20 text-5xl opacity-20 animate-bounce" style="animation-duration:3.5s;animation-delay:0.5s">🍔</div>
    <div class="absolute bottom-20 right-20 text-4xl opacity-20 animate-bounce" style="animation-duration:2.5s;animation-delay:1.5s">🥤</div>
    <div class="absolute top-60 left-1/3 text-3xl opacity-15 animate-bounce" style="animation-duration:4s;animation-delay:2s">🍰</div>

    <div class="max-w-7xl mx-auto px-4 py-20 relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">

            <!-- Left Content -->
            <div class="text-white animate-fade-in">
                <div class="inline-flex items-center gap-2 bg-white/15 backdrop-blur-sm border border-white/20
                            rounded-full px-5 py-2.5 text-sm font-medium mb-6">
                    <span class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></span>
                    🍽️ Restoran Horas Buka Sekarang!
                </div>

                <h1 class="text-5xl lg:text-7xl font-black leading-tight mb-6">
                    <span class="text-white">Pesan</span>
                    <span class="block text-transparent bg-clip-text bg-gradient-to-r from-yellow-400 to-orange-400">
                        Makanan
                    </span>
                    <span class="text-white">Favoritmu!</span>
                </h1>

                <p class="text-blue-200 text-lg leading-relaxed mb-8 max-w-lg">
                    Nikmati pengalaman memesan makanan yang mudah & cepat di
                    <strong class="text-yellow-400">Restoran Horas</strong>.
                    Dine-In, Delivery, atau Takeaway — semua bisa!
                </p>

                <!-- Features Pills -->
                <div class="flex flex-wrap gap-3 mb-10">
                    <span class="flex items-center gap-2 bg-white/15 backdrop-blur-sm rounded-full px-4 py-2 text-sm">
                        <i class="fas fa-bolt text-yellow-400"></i> Pesan Cepat
                    </span>
                    <span class="flex items-center gap-2 bg-white/15 backdrop-blur-sm rounded-full px-4 py-2 text-sm">
                        <i class="fas fa-shield text-green-400"></i> Bayar Aman
                    </span>
                    <span class="flex items-center gap-2 bg-white/15 backdrop-blur-sm rounded-full px-4 py-2 text-sm">
                        <i class="fas fa-star text-yellow-400"></i> Dijamin Enak
                    </span>
                </div>

                <!-- CTA Buttons -->
                <div class="flex flex-wrap gap-4">
                    <a href="{{ route('menu.index') }}"
                       class="group inline-flex items-center gap-3 bg-yellow-400 text-blue-900 px-8 py-4 rounded-2xl
                              font-bold text-lg hover:bg-yellow-300 transition-all shadow-2xl shadow-yellow-500/30
                              hover:shadow-yellow-500/50 hover:-translate-y-1">
                        <i class="fas fa-utensils group-hover:rotate-12 transition-transform"></i>
                        Lihat Menu
                        <i class="fas fa-arrow-right group-hover:translate-x-1 transition-transform"></i>
                    </a>
                    @guest
                    <a href="{{ route('register') }}"
                       class="inline-flex items-center gap-2 border-2 border-white/50 text-white px-8 py-4
                              rounded-2xl font-bold text-lg hover:bg-white hover:text-blue-700 transition-all">
                        <i class="fas fa-user-plus"></i>
                        Daftar Gratis
                    </a>
                    @else
                    <a href="{{ route('user.dashboard') }}"
                       class="inline-flex items-center gap-2 border-2 border-white/50 text-white px-8 py-4
                              rounded-2xl font-bold text-lg hover:bg-white hover:text-blue-700 transition-all">
                        <i class="fas fa-tachometer-alt"></i>
                        Dashboard Saya
                    </a>
                    @endguest
                </div>

                <!-- Stats -->
                <div class="grid grid-cols-3 gap-6 mt-12 pt-8 border-t border-white/20">
                    <div class="text-center">
                        <p class="text-3xl font-black text-yellow-400">500+</p>
                        <p class="text-blue-200 text-xs mt-1">Menu Tersedia</p>
                    </div>
                    <div class="text-center border-x border-white/20">
                        <p class="text-3xl font-black text-yellow-400">10K+</p>
                        <p class="text-blue-200 text-xs mt-1">Pesanan Selesai</p>
                    </div>
                    <div class="text-center">
                        <p class="text-3xl font-black text-yellow-400">4.9⭐</p>
                        <p class="text-blue-200 text-xs mt-1">Rating Pelanggan</p>
                    </div>
                </div>
            </div>

            <!-- Right Content - Order Type Cards -->
            <div class="grid grid-cols-1 gap-5 animate-slide-up">

                <!-- Dine In Card -->
                <div class="group bg-white/10 backdrop-blur-sm border border-white/20 rounded-3xl p-6
                            hover:bg-white/20 transition-all cursor-pointer hover:-translate-y-1">
                    <div class="flex items-center gap-5">
                        <div class="w-16 h-16 bg-blue-500/30 rounded-2xl flex items-center justify-center
                                    group-hover:scale-110 transition-transform">
                            <span class="text-3xl">🪑</span>
                        </div>
                        <div class="flex-1">
                            <h3 class="text-white font-bold text-xl">Makan di Tempat</h3>
                            <p class="text-blue-200 text-sm mt-1">
                                Scan QR Code di meja, pesan langsung dari HP kamu
                            </p>
                        </div>
                        <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center
                                    group-hover:bg-yellow-400 group-hover:text-blue-900 transition-all">
                            <i class="fas fa-arrow-right text-white group-hover:text-blue-900"></i>
                        </div>
                    </div>
                    <div class="flex items-center gap-3 mt-4 pt-4 border-t border-white/10">
                        <span class="bg-green-500/20 text-green-300 text-xs px-3 py-1 rounded-full">
                            <i class="fas fa-check mr-1"></i>Tanpa Antri
                        </span>
                        <span class="bg-blue-500/20 text-blue-200 text-xs px-3 py-1 rounded-full">
                            <i class="fas fa-qrcode mr-1"></i>QR Code
                        </span>
                    </div>
                </div>

                <!-- Delivery Card -->
                <div class="group bg-white/10 backdrop-blur-sm border border-white/20 rounded-3xl p-6
                            hover:bg-white/20 transition-all cursor-pointer hover:-translate-y-1">
                    <div class="flex items-center gap-5">
                        <div class="w-16 h-16 bg-green-500/30 rounded-2xl flex items-center justify-center
                                    group-hover:scale-110 transition-transform">
                            <span class="text-3xl">🛵</span>
                        </div>
                        <div class="flex-1">
                            <h3 class="text-white font-bold text-xl">Delivery ke Rumah</h3>
                            <p class="text-blue-200 text-sm mt-1">
                                Pesan dari rumah, makanan diantar langsung ke pintumu
                            </p>
                        </div>
                        <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center
                                    group-hover:bg-yellow-400 group-hover:text-blue-900 transition-all">
                            <i class="fas fa-arrow-right text-white group-hover:text-blue-900"></i>
                        </div>
                    </div>
                    <div class="flex items-center gap-3 mt-4 pt-4 border-t border-white/10">
                        <span class="bg-yellow-500/20 text-yellow-300 text-xs px-3 py-1 rounded-full">
                            <i class="fas fa-motorcycle mr-1"></i>Ongkir Rp 15.000
                        </span>
                        <span class="bg-blue-500/20 text-blue-200 text-xs px-3 py-1 rounded-full">
                            <i class="fas fa-clock mr-1"></i>30-60 Menit
                        </span>
                    </div>
                </div>

                <!-- Takeaway Card -->
                <div class="group bg-white/10 backdrop-blur-sm border border-white/20 rounded-3xl p-6
                            hover:bg-white/20 transition-all cursor-pointer hover:-translate-y-1">
                    <div class="flex items-center gap-5">
                        <div class="w-16 h-16 bg-yellow-500/30 rounded-2xl flex items-center justify-center
                                    group-hover:scale-110 transition-transform">
                            <span class="text-3xl">🛍️</span>
                        </div>
                        <div class="flex-1">
                            <h3 class="text-white font-bold text-xl">Takeaway / Bungkus</h3>
                            <p class="text-blue-200 text-sm mt-1">
                                Pesan dulu, langsung ambil ke restoran tanpa nunggu
                            </p>
                        </div>
                        <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center
                                    group-hover:bg-yellow-400 group-hover:text-blue-900 transition-all">
                            <i class="fas fa-arrow-right text-white group-hover:text-blue-900"></i>
                        </div>
                    </div>
                    <div class="flex items-center gap-3 mt-4 pt-4 border-t border-white/10">
                        <span class="bg-green-500/20 text-green-300 text-xs px-3 py-1 rounded-full">
                            <i class="fas fa-check mr-1"></i>Gratis Ongkir
                        </span>
                        <span class="bg-blue-500/20 text-blue-200 text-xs px-3 py-1 rounded-full">
                            <i class="fas fa-bag-shopping mr-1"></i>Siap Diambil
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Wave Bottom -->
    <div class="absolute bottom-0 left-0 right-0">
        <svg viewBox="0 0 1440 80" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M0 80L1440 80L1440 40C1200 80 960 0 720 40C480 80 240 0 0 40L0 80Z" fill="#f9fafb"/>
        </svg>
    </div>
</section>

<!-- ========================
     CATEGORIES SECTION
     ======================== -->
<section class="py-20 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4">

        <!-- Title -->
        <div class="text-center mb-12">
            <span class="inline-block bg-blue-100 text-blue-700 text-sm font-semibold px-4 py-2 rounded-full mb-4">
                <i class="fas fa-list mr-2"></i>Kategori Menu
            </span>
            <h2 class="text-4xl font-black text-gray-900 mb-4">
                Temukan <span class="text-blue-600">Menu Favoritmu</span>
            </h2>
            <p class="text-gray-500 max-w-xl mx-auto">
                Kami menyajikan berbagai pilihan menu dari makanan berat hingga minuman segar
            </p>
        </div>

        <!-- Categories Grid -->
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4">
            @foreach($categories as $category)
            <a href="{{ route('menu.index', ['category' => $category->slug]) }}"
               class="group bg-white rounded-2xl p-6 text-center shadow-sm hover:shadow-xl
                      hover:-translate-y-2 transition-all border border-gray-100 hover:border-blue-200">
                <div class="w-16 h-16 bg-blue-50 group-hover:bg-blue-100 rounded-2xl flex items-center
                            justify-center mx-auto mb-4 text-3xl transition-all group-hover:scale-110">
                    {{ $category->icon ?? '🍽️' }}
                </div>
                <h3 class="font-bold text-gray-800 text-sm group-hover:text-blue-700 transition-colors">
                    {{ $category->name }}
                </h3>
                <p class="text-xs text-gray-400 mt-1">
                    {{ $category->menus()->where('is_available', true)->count() }} Menu
                </p>
            </a>
            @endforeach
        </div>
    </div>
</section>

<!-- ========================
     RECOMMENDED SECTION
     ======================== -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4">

        <div class="flex justify-between items-end mb-12">
            <div>
                <span class="inline-block bg-yellow-100 text-yellow-700 text-sm font-semibold px-4 py-2 rounded-full mb-4">
                    <i class="fas fa-star mr-2"></i>Menu Rekomendasi
                </span>
                <h2 class="text-4xl font-black text-gray-900">
                    Chef's <span class="text-blue-600">Recommendation</span>
                </h2>
            </div>
            <a href="{{ route('menu.index') }}"
               class="hidden lg:flex items-center gap-2 text-blue-600 font-semibold hover:text-blue-800 transition-colors group">
                Lihat Semua
                <i class="fas fa-arrow-right group-hover:translate-x-1 transition-transform"></i>
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($recommended as $menu)
            <div class="menu-card bg-white rounded-3xl shadow-md hover:shadow-2xl border border-gray-100
                        overflow-hidden group">
                <!-- Image -->
                <div class="relative overflow-hidden h-48">
                    <img src="{{ $menu->getImageUrl() }}"
                         alt="{{ $menu->name }}"
                         class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">

                    <!-- Badges -->
                    <div class="absolute top-3 left-3 flex flex-col gap-2">
                        @if($menu->is_recommended)
                        <span class="bg-yellow-400 text-yellow-900 text-xs font-bold px-2.5 py-1 rounded-full">
                            ⭐ Rekomendasi
                        </span>
                        @endif
                        <span class="bg-{{ $menu->type === 'food' ? 'blue' : 'green' }}-600 text-white text-xs px-2.5 py-1 rounded-full font-medium">
                            {{ $menu->type === 'food' ? '🍽️ Makanan' : '🥤 Minuman' }}
                        </span>
                    </div>

                    <!-- Quick Add Button -->
                    @auth
                    <button onclick="quickAdd({{ $menu->id }}, '{{ $menu->name }}')"
                            class="absolute bottom-3 right-3 w-10 h-10 bg-blue-600 text-white rounded-xl
                                   flex items-center justify-center shadow-lg opacity-0 group-hover:opacity-100
                                   transition-all hover:bg-blue-700 hover:scale-110 transform translate-y-2
                                   group-hover:translate-y-0">
                        <i class="fas fa-plus"></i>
                    </button>
                    @endauth
                </div>

                <!-- Content -->
                <div class="p-5">
                    <h3 class="font-bold text-gray-900 text-lg mb-1 line-clamp-1">{{ $menu->name }}</h3>
                    <p class="text-gray-500 text-sm mb-3 line-clamp-2">{{ $menu->description }}</p>

                    <!-- Rating -->
                    <div class="flex items-center gap-1 mb-4">
                        @for($i = 1; $i <= 5; $i++)
                            <i class="fas fa-star text-xs {{ $i <= $menu->rating ? 'text-yellow-400' : 'text-gray-200' }}"></i>
                        @endfor
                        <span class="text-xs text-gray-500 ml-1">({{ $menu->total_reviews }})</span>
                    </div>

                    <!-- Price & Add to Cart -->
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-2xl font-black text-blue-700">
                                Rp {{ number_format($menu->price, 0, ',', '.') }}
                            </p>
                            <p class="text-xs text-gray-400">{{ $menu->total_sold }}x dipesan</p>
                        </div>
                        @auth
                        <button onclick="quickAdd({{ $menu->id }}, '{{ $menu->name }}')"
                                class="flex items-center gap-2 bg-blue-600 text-white px-4 py-2.5 rounded-xl
                                       font-semibold text-sm hover:bg-blue-700 transition-all hover:-translate-y-0.5
                                       shadow-md shadow-blue-200 hover:shadow-lg">
                            <i class="fas fa-cart-plus"></i>
                            Pesan
                        </button>
                        @else
                        <a href="{{ route('login') }}"
                           class="flex items-center gap-2 bg-blue-600 text-white px-4 py-2.5 rounded-xl
                                  font-semibold text-sm hover:bg-blue-700 transition-all">
                            <i class="fas fa-cart-plus"></i>
                            Pesan
                        </a>
                        @endauth
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- ========================
     POPULAR SECTION
     ======================== -->
<section class="py-20 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4">
        <div class="text-center mb-12">
            <span class="inline-block bg-red-100 text-red-700 text-sm font-semibold px-4 py-2 rounded-full mb-4">
                <i class="fas fa-fire mr-2"></i>Terlaris
            </span>
            <h2 class="text-4xl font-black text-gray-900">
                Menu <span class="text-blue-600">Paling Populer</span>
            </h2>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
            @foreach($popularMenus->take(6) as $index => $menu)
            <div class="group bg-white rounded-2xl p-4 flex items-center gap-4 shadow-sm
                        hover:shadow-xl hover:-translate-y-1 transition-all border border-gray-100">

                <!-- Rank -->
                <div class="w-10 h-10 rounded-xl flex items-center justify-center font-black text-lg flex-shrink-0
                            {{ $index < 3 ? 'bg-yellow-100 text-yellow-700' : 'bg-gray-100 text-gray-600' }}">
                    {{ $index + 1 }}
                </div>

                <!-- Image -->
                <div class="w-20 h-20 rounded-2xl overflow-hidden flex-shrink-0">
                    <img src="{{ $menu->getImageUrl() }}" alt="{{ $menu->name }}"
                         class="w-full h-full object-cover group-hover:scale-110 transition-transform">
                </div>

                <!-- Info -->
                <div class="flex-1 min-w-0">
                    <h3 class="font-bold text-gray-900 truncate">{{ $menu->name }}</h3>
                    <p class="text-xs text-gray-500 mb-2">
                        <i class="fas fa-fire text-orange-400 mr-1"></i>
                        {{ number_format($menu->total_sold) }}x terjual
                    </p>
                    <div class="flex items-center gap-1">
                        @for($i = 1; $i <= 5; $i++)
                            <i class="fas fa-star text-xs {{ $i <= $menu->rating ? 'text-yellow-400' : 'text-gray-200' }}"></i>
                        @endfor
                    </div>
                </div>

                <!-- Price & Action -->
                <div class="text-right flex-shrink-0">
                    <p class="font-black text-blue-700 text-lg">
                        Rp {{ number_format($menu->price, 0, ',', '.') }}
                    </p>
                    @auth
                    <button onclick="quickAdd({{ $menu->id }}, '{{ $menu->name }}')"
                            class="mt-2 bg-blue-600 text-white text-xs px-3 py-1.5 rounded-lg
                                   hover:bg-blue-700 transition-colors font-semibold">
                        + Pesan
                    </button>
                    @else
                    <a href="{{ route('login') }}"
                       class="mt-2 block bg-blue-600 text-white text-xs px-3 py-1.5 rounded-lg
                              hover:bg-blue-700 transition-colors font-semibold text-center">
                        + Pesan
                    </a>
                    @endauth
                </div>
            </div>
            @endforeach
        </div>

        <div class="text-center mt-8">
            <a href="{{ route('menu.index') }}"
               class="inline-flex items-center gap-2 bg-blue-600 text-white px-8 py-4 rounded-2xl
                      font-bold hover:bg-blue-700 transition-all shadow-lg shadow-blue-200 hover:-translate-y-0.5">
                <i class="fas fa-utensils"></i>
                Lihat Semua Menu
                <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </div>
</section>

<!-- ========================
     HOW IT WORKS
     ======================== -->
<section class="py-20 bg-gradient-to-br from-blue-700 to-blue-900">
    <div class="max-w-7xl mx-auto px-4">
        <div class="text-center mb-16">
            <span class="inline-block bg-white/20 text-white text-sm font-semibold px-4 py-2 rounded-full mb-4">
                Cara Pesan
            </span>
            <h2 class="text-4xl font-black text-white">
                Mudah dalam <span class="text-yellow-400">4 Langkah</span>
            </h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            @foreach([
                ['icon' => 'fa-user-plus', 'step' => '01', 'title' => 'Daftar/Login', 'desc' => 'Buat akun gratis atau login ke akun kamu'],
                ['icon' => 'fa-utensils', 'step' => '02', 'title' => 'Pilih Menu', 'desc' => 'Browse dan pilih makanan favoritmu'],
                ['icon' => 'fa-credit-card', 'step' => '03', 'title' => 'Bayar', 'desc' => 'Bayar dengan berbagai metode pembayaran'],
                ['icon' => 'fa-check-circle', 'step' => '04', 'title' => 'Nikmati!', 'desc' => 'Pesanan disiapkan dan siap dinikmati'],
            ] as $i => $step)
            <div class="text-center group relative">
                <!-- Connector Line -->
                @if($i < 3)
                <div class="hidden md:block absolute top-10 left-1/2 w-full h-0.5 bg-white/20 z-0"></div>
                @endif

                <div class="relative z-10">
                    <div class="w-20 h-20 bg-white/20 rounded-3xl flex items-center justify-center mx-auto mb-5
                                group-hover:bg-yellow-400 group-hover:scale-110 transition-all border-2 border-white/30">
                        <i class="fas {{ $step['icon'] }} text-white text-2xl group-hover:text-blue-900 transition-colors"></i>
                    </div>
                    <span class="text-5xl font-black text-white/10 absolute top-0 left-1/2 -translate-x-1/2 -translate-y-2 select-none">
                        {{ $step['step'] }}
                    </span>
                    <h3 class="text-white font-bold text-xl mb-2">{{ $step['title'] }}</h3>
                    <p class="text-blue-200 text-sm">{{ $step['desc'] }}</p>
                </div>
            </div>
            @endforeach
        </div>

        <div class="text-center mt-12">
            @guest
            <a href="{{ route('register') }}"
               class="inline-flex items-center gap-2 bg-yellow-400 text-blue-900 px-8 py-4 rounded-2xl
                      font-bold text-lg hover:bg-yellow-300 transition-all shadow-lg hover:-translate-y-1">
                <i class="fas fa-rocket"></i>
                Mulai Pesan Sekarang
            </a>
            @else
            <a href="{{ route('menu.index') }}"
               class="inline-flex items-center gap-2 bg-yellow-400 text-blue-900 px-8 py-4 rounded-2xl
                      font-bold text-lg hover:bg-yellow-300 transition-all shadow-lg hover:-translate-y-1">
                <i class="fas fa-utensils"></i>
                Pesan Sekarang
            </a>
            @endguest
        </div>
    </div>
</section>

<!-- ========================
     PAYMENT METHODS
     ======================== -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 text-center">
        <h2 class="text-2xl font-bold text-gray-700 mb-8">
            Berbagai Metode Pembayaran Tersedia
        </h2>
        <div class="flex flex-wrap justify-center gap-4">
            @foreach(['💳 Kartu Kredit', '🏦 Transfer Bank', '📱 GoPay', '📲 QRIS', '🏧 BCA', '🏧 BNI', '🏧 BRI', '🏧 Mandiri'] as $method)
            <div class="bg-gray-50 border-2 border-gray-200 hover:border-blue-400 rounded-2xl px-6 py-4
                        font-semibold text-gray-600 hover:text-blue-700 transition-all hover:-translate-y-1 text-sm">
                {{ $method }}
            </div>
            @endforeach
        </div>
        <p class="text-gray-400 text-sm mt-6 flex items-center justify-center gap-2">
            <i class="fas fa-shield-halved text-blue-500"></i>
            Pembayaran 100% Aman dengan enkripsi SSL & Powered by
            <strong class="text-blue-600">Midtrans</strong>
        </p>
    </div>
</section>

@push('scripts')
<script>
async function quickAdd(menuId, menuName) {
    @auth
    try {
        const response = await fetch('{{ route("cart.add") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({ menu_id: menuId, quantity: 1 })
        });

        const data = await response.json();

        if (data.success) {
            showToast(data.message, 'success');
            // Update cart badge
            const badges = document.querySelectorAll('.cart-badge-count');
            badges.forEach(b => b.textContent = data.cart_count);
        } else {
            showToast(data.message, 'error');
        }
    } catch(e) {
        showToast('Gagal menambahkan ke keranjang!', 'error');
    }
    @else
    window.location.href = '{{ route("login") }}';
    @endauth
}
</script>
@endpush

@endsection