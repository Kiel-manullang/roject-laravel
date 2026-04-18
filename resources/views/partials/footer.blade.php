<footer class="bg-gradient-to-b from-gray-900 to-gray-950 text-white">
    <!-- Main Footer -->
    <div class="max-w-7xl mx-auto px-4 py-16">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10">

            <!-- Brand Section -->
            <div class="lg:col-span-1">
                <div class="flex items-center gap-3 mb-6">
                    <div class="w-14 h-14 bg-blue-600 rounded-2xl flex items-center justify-center shadow-lg">
                        <span class="text-3xl">🍽️</span>
                    </div>
                    <div>
                        <h3 class="text-2xl font-bold">
                            <span class="text-yellow-400">Makan</span> Yuk!
                        </h3>
                        <p class="text-blue-300 text-sm">Restoran Horas</p>
                    </div>
                </div>
                <p class="text-gray-400 text-sm leading-relaxed mb-6">
                    Menyajikan cita rasa terbaik dengan bahan-bahan segar pilihan.
                    Nikmati pengalaman kuliner yang tak terlupakan bersama orang tersayang.
                </p>
                <!-- Social Media -->
                <div class="flex gap-3">
                    <a href="#" class="w-10 h-10 bg-blue-600 rounded-xl flex items-center justify-center hover:bg-blue-500 transition-all hover:-translate-y-1 shadow-lg">
                        <i class="fab fa-facebook-f text-sm"></i>
                    </a>
                    <a href="#" class="w-10 h-10 bg-gradient-to-br from-pink-500 to-purple-600 rounded-xl flex items-center justify-center hover:opacity-90 transition-all hover:-translate-y-1 shadow-lg">
                        <i class="fab fa-instagram text-sm"></i>
                    </a>
                    <a href="https://wa.me/6281234567890" class="w-10 h-10 bg-green-600 rounded-xl flex items-center justify-center hover:bg-green-500 transition-all hover:-translate-y-1 shadow-lg">
                        <i class="fab fa-whatsapp text-sm"></i>
                    </a>
                    <a href="#" class="w-10 h-10 bg-red-600 rounded-xl flex items-center justify-center hover:bg-red-500 transition-all hover:-translate-y-1 shadow-lg">
                        <i class="fab fa-youtube text-sm"></i>
                    </a>
                </div>
            </div>

            <!-- Quick Links -->
            <div>
                <h4 class="text-white font-semibold text-lg mb-6 flex items-center gap-2">
                    <span class="w-8 h-1 bg-yellow-400 rounded"></span>
                    Navigasi
                </h4>
                <ul class="space-y-3">
                    <li>
                        <a href="{{ route('home') }}" class="text-gray-400 hover:text-yellow-400 transition-colors flex items-center gap-2 group">
                            <i class="fas fa-chevron-right text-xs text-blue-500 group-hover:translate-x-1 transition-transform"></i>
                            Beranda
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('menu.index') }}" class="text-gray-400 hover:text-yellow-400 transition-colors flex items-center gap-2 group">
                            <i class="fas fa-chevron-right text-xs text-blue-500 group-hover:translate-x-1 transition-transform"></i>
                            Menu Kami
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('about') }}" class="text-gray-400 hover:text-yellow-400 transition-colors flex items-center gap-2 group">
                            <i class="fas fa-chevron-right text-xs text-blue-500 group-hover:translate-x-1 transition-transform"></i>
                            Tentang Kami
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('contact') }}" class="text-gray-400 hover:text-yellow-400 transition-colors flex items-center gap-2 group">
                            <i class="fas fa-chevron-right text-xs text-blue-500 group-hover:translate-x-1 transition-transform"></i>
                            Kontak
                        </a>
                    </li>
                    @guest
                    <li>
                        <a href="{{ route('login') }}" class="text-gray-400 hover:text-yellow-400 transition-colors flex items-center gap-2 group">
                            <i class="fas fa-chevron-right text-xs text-blue-500 group-hover:translate-x-1 transition-transform"></i>
                            Login
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('register') }}" class="text-gray-400 hover:text-yellow-400 transition-colors flex items-center gap-2 group">
                            <i class="fas fa-chevron-right text-xs text-blue-500 group-hover:translate-x-1 transition-transform"></i>
                            Daftar
                        </a>
                    </li>
                    @endguest
                </ul>
            </div>

            <!-- Order Types -->
            <div>
                <h4 class="text-white font-semibold text-lg mb-6 flex items-center gap-2">
                    <span class="w-8 h-1 bg-yellow-400 rounded"></span>
                    Cara Pesan
                </h4>
                <ul class="space-y-4">
                    <li class="flex items-start gap-3">
                        <div class="w-10 h-10 bg-blue-600/30 rounded-xl flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-chair text-blue-400"></i>
                        </div>
                        <div>
                            <p class="text-white font-medium text-sm">Makan di Tempat</p>
                            <p class="text-gray-500 text-xs">Scan QR Code di meja</p>
                        </div>
                    </li>
                    <li class="flex items-start gap-3">
                        <div class="w-10 h-10 bg-green-600/30 rounded-xl flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-motorcycle text-green-400"></i>
                        </div>
                        <div>
                            <p class="text-white font-medium text-sm">Delivery</p>
                            <p class="text-gray-500 text-xs">Diantar ke rumah kamu</p>
                        </div>
                    </li>
                    <li class="flex items-start gap-3">
                        <div class="w-10 h-10 bg-yellow-600/30 rounded-xl flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-bag-shopping text-yellow-400"></i>
                        </div>
                        <div>
                            <p class="text-white font-medium text-sm">Take Away</p>
                            <p class="text-gray-500 text-xs">Pesan & ambil sendiri</p>
                        </div>
                    </li>
                </ul>
            </div>

            <!-- Contact Info -->
            <div>
                <h4 class="text-white font-semibold text-lg mb-6 flex items-center gap-2">
                    <span class="w-8 h-1 bg-yellow-400 rounded"></span>
                    Hubungi Kami
                </h4>
                <ul class="space-y-4">
                    <li class="flex items-start gap-3">
                        <div class="w-10 h-10 bg-blue-600/20 rounded-xl flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-location-dot text-blue-400"></i>
                        </div>
                        <p class="text-gray-400 text-sm">Jl. Restoran Horas No. 123, Jakarta Selatan</p>
                    </li>
                    <li class="flex items-start gap-3">
                        <div class="w-10 h-10 bg-blue-600/20 rounded-xl flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-phone text-blue-400"></i>
                        </div>
                        <div>
                            <a href="tel:+6281234567890" class="text-gray-400 hover:text-yellow-400 text-sm transition-colors">
                                +62 812-3456-7890
                            </a>
                        </div>
                    </li>
                    <li class="flex items-start gap-3">
                        <div class="w-10 h-10 bg-blue-600/20 rounded-xl flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-envelope text-blue-400"></i>
                        </div>
                        <a href="mailto:info@horas.com" class="text-gray-400 hover:text-yellow-400 text-sm transition-colors">
                            info@horas.com
                        </a>
                    </li>
                    <li class="flex items-start gap-3">
                        <div class="w-10 h-10 bg-blue-600/20 rounded-xl flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-clock text-blue-400"></i>
                        </div>
                        <div class="text-gray-400 text-sm">
                            <p>Senin - Minggu</p>
                            <p class="text-white font-medium">08.00 - 22.00 WIB</p>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Payment Methods -->
    <div class="border-t border-gray-800">
        <div class="max-w-7xl mx-auto px-4 py-6">
            <div class="flex flex-col md:flex-row justify-between items-center gap-4">
                <div class="flex items-center gap-2 flex-wrap justify-center">
                    <span class="text-gray-500 text-sm mr-2">Metode Pembayaran:</span>
                    <span class="bg-white/10 text-gray-300 px-3 py-1 rounded-lg text-xs font-medium">QRIS</span>
                    <span class="bg-white/10 text-gray-300 px-3 py-1 rounded-lg text-xs font-medium">GoPay</span>
                    <span class="bg-white/10 text-gray-300 px-3 py-1 rounded-lg text-xs font-medium">BCA</span>
                    <span class="bg-white/10 text-gray-300 px-3 py-1 rounded-lg text-xs font-medium">BNI</span>
                    <span class="bg-white/10 text-gray-300 px-3 py-1 rounded-lg text-xs font-medium">BRI</span>
                    <span class="bg-white/10 text-gray-300 px-3 py-1 rounded-lg text-xs font-medium">Mandiri</span>
                    <span class="bg-blue-600/50 text-blue-300 px-3 py-1 rounded-lg text-xs font-medium">Midtrans</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Copyright -->
    <div class="border-t border-gray-800 bg-gray-950">
        <div class="max-w-7xl mx-auto px-4 py-5">
            <div class="flex flex-col md:flex-row justify-between items-center gap-3 text-center">
                <p class="text-gray-500 text-sm">
                    &copy; {{ date('Y') }} <span class="text-blue-400 font-semibold">Makan Yuk! - Restoran Horas</span>. All Rights Reserved.
                </p>
                <div class="flex items-center gap-4 text-gray-500 text-sm">
                    <a href="#" class="hover:text-yellow-400 transition-colors">Kebijakan Privasi</a>
                    <span>•</span>
                    <a href="#" class="hover:text-yellow-400 transition-colors">Syarat & Ketentuan</a>
                </div>
            </div>
        </div>
    </div>
</footer>