<header class="sticky top-0 z-50" x-data="{ mobileOpen: false, userOpen: false }">
    <!-- Top Bar -->
    <div class="bg-blue-900 text-white text-sm py-2">
        <div class="max-w-7xl mx-auto px-4 flex justify-between items-center">
            <div class="flex items-center gap-4">
                <span class="flex items-center gap-1">
                    <i class="fas fa-phone text-yellow-400"></i>
                    +62 812-3456-7890
                </span>
                <span class="flex items-center gap-1">
                    <i class="fas fa-clock text-yellow-400"></i>
                    Buka: 08.00 - 22.00 WIB
                </span>
            </div>
            <div class="flex items-center gap-3">
                <a href="#" class="hover:text-yellow-400 transition-colors">
                    <i class="fab fa-instagram"></i>
                </a>
                <a href="#" class="hover:text-yellow-400 transition-colors">
                    <i class="fab fa-facebook"></i>
                </a>
                <a href="https://wa.me/6281234567890" class="hover:text-yellow-400 transition-colors">
                    <i class="fab fa-whatsapp"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- Main Navbar -->
    <div class="bg-gradient-to-r from-blue-700 via-blue-600 to-blue-700 shadow-xl">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between items-center h-20">

                <!-- Logo -->
                <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                    <div class="w-12 h-12 bg-white rounded-xl flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform">
                        <span class="text-2xl">🍽️</span>
                    </div>
                    <div>
                        <h1 class="text-white font-bold text-xl leading-tight">
                            <span class="text-yellow-400">Makan</span> Yuk!
                        </h1>
                        <p class="text-blue-200 text-xs">Restoran Horas</p>
                    </div>
                </a>

                <!-- Desktop Navigation -->
                <nav class="hidden lg:flex items-center gap-1">
                    <a href="{{ route('home') }}"
                       class="nav-link px-4 py-2 text-white font-medium rounded-lg hover:bg-white/20 transition-all
                              {{ request()->routeIs('home') ? 'bg-white/20' : '' }}">
                        <i class="fas fa-home mr-1"></i> Beranda
                    </a>
                    <a href="{{ route('menu.index') }}"
                       class="nav-link px-4 py-2 text-white font-medium rounded-lg hover:bg-white/20 transition-all
                              {{ request()->routeIs('menu*') ? 'bg-white/20' : '' }}">
                        <i class="fas fa-utensils mr-1"></i> Menu
                    </a>
                    <a href="{{ route('about') }}"
                       class="nav-link px-4 py-2 text-white font-medium rounded-lg hover:bg-white/20 transition-all
                              {{ request()->routeIs('about') ? 'bg-white/20' : '' }}">
                        <i class="fas fa-store mr-1"></i> Tentang Kami
                    </a>
                    <a href="{{ route('contact') }}"
                       class="nav-link px-4 py-2 text-white font-medium rounded-lg hover:bg-white/20 transition-all
                              {{ request()->routeIs('contact') ? 'bg-white/20' : '' }}">
                        <i class="fas fa-envelope mr-1"></i> Kontak
                    </a>
                </nav>

                <!-- Right Actions -->
                <div class="flex items-center gap-3">

                    @auth
                        <!-- Cart Button -->
                        <a href="{{ route('cart.index') }}"
                           class="relative p-3 bg-white/20 rounded-xl text-white hover:bg-white/30 transition-all group">
                            <i class="fas fa-shopping-cart text-lg"></i>
                            @php
                                $cartCount = auth()->user()->carts()->count();
                            @endphp
                            @if($cartCount > 0)
                            <span class="absolute -top-2 -right-2 bg-red-500 text-white text-xs w-5 h-5 rounded-full flex items-center justify-center font-bold animate-bounce">
                                {{ $cartCount }}
                            </span>
                            @endif
                        </a>

                        <!-- User Dropdown -->
                        <div class="relative" @click.away="userOpen = false">
                            <button @click="userOpen = !userOpen"
                                    class="flex items-center gap-2 bg-white/20 rounded-xl px-3 py-2 text-white hover:bg-white/30 transition-all">
                                <div class="w-8 h-8 bg-yellow-400 rounded-lg flex items-center justify-center font-bold text-blue-900 text-sm">
                                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                </div>
                                <span class="hidden md:block text-sm font-medium max-w-[100px] truncate">
                                    {{ auth()->user()->name }}
                                </span>
                                <i class="fas fa-chevron-down text-xs transition-transform" :class="userOpen ? 'rotate-180' : ''"></i>
                            </button>

                            <!-- Dropdown Menu -->
                            <div x-show="userOpen"
                                 x-transition:enter="transition ease-out duration-200"
                                 x-transition:enter-start="opacity-0 scale-95 translate-y-2"
                                 x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                                 x-transition:leave="transition ease-in duration-150"
                                 x-transition:leave-start="opacity-100 scale-100"
                                 x-transition:leave-end="opacity-0 scale-95"
                                 class="absolute right-0 mt-3 w-56 bg-white rounded-2xl shadow-2xl border border-gray-100 overflow-hidden">

                                <div class="p-4 bg-gradient-to-r from-blue-600 to-blue-700 text-white">
                                    <p class="font-semibold">{{ auth()->user()->name }}</p>
                                    <p class="text-blue-200 text-xs">{{ auth()->user()->email }}</p>
                                </div>

                                <div class="p-2">
                                    @if(auth()->user()->isAdmin())
                                    <a href="{{ route('admin.dashboard') }}"
                                       class="flex items-center gap-3 px-4 py-3 hover:bg-blue-50 rounded-xl transition-colors text-gray-700">
                                        <i class="fas fa-tachometer-alt text-blue-600 w-5"></i>
                                        <span>Dashboard Admin</span>
                                    </a>
                                    @endif

                                    <a href="{{ route('user.dashboard') }}"
                                       class="flex items-center gap-3 px-4 py-3 hover:bg-blue-50 rounded-xl transition-colors text-gray-700">
                                        <i class="fas fa-user text-blue-600 w-5"></i>
                                        <span>Dashboard Saya</span>
                                    </a>
                                    <a href="{{ route('user.orders') }}"
                                       class="flex items-center gap-3 px-4 py-3 hover:bg-blue-50 rounded-xl transition-colors text-gray-700">
                                        <i class="fas fa-receipt text-blue-600 w-5"></i>
                                        <span>Pesanan Saya</span>
                                    </a>
                                    <a href="{{ route('user.profile') }}"
                                       class="flex items-center gap-3 px-4 py-3 hover:bg-blue-50 rounded-xl transition-colors text-gray-700">
                                        <i class="fas fa-gear text-blue-600 w-5"></i>
                                        <span>Pengaturan</span>
                                    </a>

                                    <div class="border-t border-gray-100 mt-2 pt-2">
                                        <form action="{{ route('logout') }}" method="POST">
                                            @csrf
                                            <button type="submit"
                                                    class="w-full flex items-center gap-3 px-4 py-3 hover:bg-red-50 rounded-xl transition-colors text-red-600">
                                                <i class="fas fa-right-from-bracket w-5"></i>
                                                <span>Keluar</span>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>

                    @else
                        <!-- Guest Buttons -->
                        <a href="{{ route('login') }}"
                           class="hidden md:flex items-center gap-2 px-4 py-2 border-2 border-white/50 text-white rounded-xl hover:bg-white/20 transition-all font-medium">
                            <i class="fas fa-sign-in-alt"></i>
                            Masuk
                        </a>
                        <a href="{{ route('register') }}"
                           class="flex items-center gap-2 px-4 py-2 bg-yellow-400 text-blue-900 rounded-xl hover:bg-yellow-300 transition-all font-bold shadow-lg hover:shadow-xl hover:-translate-y-0.5">
                            <i class="fas fa-user-plus"></i>
                            Daftar
                        </a>
                    @endauth

                    <!-- Mobile Toggle -->
                    <button @click="mobileOpen = !mobileOpen"
                            class="lg:hidden p-2 text-white hover:bg-white/20 rounded-xl transition-all">
                        <i class="fas text-xl" :class="mobileOpen ? 'fa-xmark' : 'fa-bars'"></i>
                    </button>
                </div>
            </div>

            <!-- Mobile Menu -->
            <div x-show="mobileOpen"
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 -translate-y-4"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 class="lg:hidden pb-4">
                <div class="flex flex-col gap-1">
                    <a href="{{ route('home') }}" class="px-4 py-3 text-white hover:bg-white/20 rounded-xl transition-all">
                        <i class="fas fa-home mr-2"></i> Beranda
                    </a>
                    <a href="{{ route('menu.index') }}" class="px-4 py-3 text-white hover:bg-white/20 rounded-xl transition-all">
                        <i class="fas fa-utensils mr-2"></i> Menu
                    </a>
                    <a href="{{ route('about') }}" class="px-4 py-3 text-white hover:bg-white/20 rounded-xl transition-all">
                        <i class="fas fa-store mr-2"></i> Tentang Kami
                    </a>
                    <a href="{{ route('contact') }}" class="px-4 py-3 text-white hover:bg-white/20 rounded-xl transition-all">
                        <i class="fas fa-envelope mr-2"></i> Kontak
                    </a>
                    @guest
                    <div class="flex gap-2 mt-2 px-4">
                        <a href="{{ route('login') }}" class="flex-1 text-center py-2 border border-white/50 text-white rounded-xl hover:bg-white/20">Masuk</a>
                        <a href="{{ route('register') }}" class="flex-1 text-center py-2 bg-yellow-400 text-blue-900 rounded-xl font-bold hover:bg-yellow-300">Daftar</a>
                    </div>
                    @endguest
                </div>
            </div>
        </div>
    </div>
</header>