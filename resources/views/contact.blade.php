@extends('layouts.app')
@section('title', 'Kontak - Makan Yuk! Restoran Horas')

@section('content')

<div class="bg-gradient-to-r from-blue-700 to-blue-800 py-16">
    <div class="max-w-4xl mx-auto px-4 text-center text-white">
        <h1 class="text-5xl font-black mb-4">
            Hubungi <span class="text-yellow-400">Kami</span>
        </h1>
        <p class="text-blue-200 text-lg">
            Ada pertanyaan atau saran? Kami siap membantu Anda!
        </p>
    </div>
</div>

<div class="max-w-6xl mx-auto px-4 py-16">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">

        <!-- Contact Info -->
        <div>
            <h2 class="text-3xl font-black text-gray-900 mb-8">
                Info <span class="text-blue-600">Kontak</span>
            </h2>

            <div class="space-y-5 mb-10">
                @foreach([
                    ['icon' => 'fa-location-dot', 'color' => 'blue', 'title' => 'Alamat', 'value' => 'Jl. Restoran Horas No. 123, Jakarta Selatan 12345'],
                    ['icon' => 'fa-phone', 'color' => 'green', 'title' => 'Telepon', 'value' => '+62 812-3456-7890'],
                    ['icon' => 'fa-envelope', 'color' => 'purple', 'title' => 'Email', 'value' => 'info@horas.com'],
                    ['icon' => 'fa-clock', 'color' => 'orange', 'title' => 'Jam Buka', 'value' => 'Senin - Minggu, 08.00 - 22.00 WIB'],
                ] as $info)
                <div class="flex items-start gap-4 p-5 bg-white rounded-2xl shadow-sm border border-gray-100
                            hover:shadow-lg hover:border-blue-200 transition-all group">
                    <div class="w-12 h-12 bg-{{ $info['color'] }}-100 rounded-2xl flex items-center
                                justify-center flex-shrink-0 group-hover:bg-{{ $info['color'] }}-600
                                transition-colors">
                        <i class="fas {{ $info['icon'] }} text-{{ $info['color'] }}-600 group-hover:text-white transition-colors"></i>
                    </div>
                    <div>
                        <p class="font-bold text-gray-900 mb-1">{{ $info['title'] }}</p>
                        <p class="text-gray-600 text-sm">{{ $info['value'] }}</p>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Social Media -->
            <div class="bg-gradient-to-br from-blue-600 to-blue-800 rounded-3xl p-6 text-white">
                <h3 class="font-black text-lg mb-4">Follow Kami 📱</h3>
                <div class="flex gap-3">
                    <a href="#" class="flex-1 flex items-center justify-center gap-2 bg-white/20
                                       hover:bg-white/30 rounded-xl py-3 transition-all text-sm font-semibold">
                        <i class="fab fa-instagram"></i> Instagram
                    </a>
                    <a href="#" class="flex-1 flex items-center justify-center gap-2 bg-white/20
                                       hover:bg-white/30 rounded-xl py-3 transition-all text-sm font-semibold">
                        <i class="fab fa-facebook-f"></i> Facebook
                    </a>
                    <a href="https://wa.me/6281234567890" class="flex-1 flex items-center justify-center gap-2
                                       bg-green-600/80 hover:bg-green-600 rounded-xl py-3 transition-all text-sm font-semibold">
                        <i class="fab fa-whatsapp"></i> WhatsApp
                    </a>
                </div>
            </div>
        </div>

        <!-- Contact Form -->
        <div>
            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-8">
                <h2 class="text-2xl font-black text-gray-900 mb-6 flex items-center gap-2">
                    <i class="fas fa-paper-plane text-blue-600"></i>
                    Kirim Pesan
                </h2>

                @if(session('success'))
                <div class="bg-green-50 border border-green-200 rounded-2xl p-4 mb-6 flex items-center gap-3">
                    <i class="fas fa-circle-check text-green-500 text-xl"></i>
                    <p class="text-green-700 font-medium">{{ session('success') }}</p>
                </div>
                @endif

                <form action="{{ route('contact.send') }}" method="POST" class="space-y-5">
                    @csrf
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">
                                <i class="fas fa-user text-blue-600 mr-1"></i> Nama *
                            </label>
                            <input type="text" name="name" value="{{ old('name') }}"
                                   placeholder="Nama lengkap"
                                   class="w-full px-4 py-3.5 border-2 border-gray-200 rounded-xl focus:outline-none
                                          focus:border-blue-500 focus:ring-4 focus:ring-blue-100 transition-all
                                          bg-gray-50 focus:bg-white @error('name') border-red-400 @enderror">
                            @error('name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">
                                <i class="fas fa-envelope text-blue-600 mr-1"></i> Email *
                            </label>
                            <input type="email" name="email" value="{{ old('email') }}"
                                   placeholder="email@contoh.com"
                                   class="w-full px-4 py-3.5 border-2 border-gray-200 rounded-xl focus:outline-none
                                          focus:border-blue-500 focus:ring-4 focus:ring-blue-100 transition-all
                                          bg-gray-50 focus:bg-white @error('email') border-red-400 @enderror">
                            @error('email')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">
                            <i class="fas fa-tag text-blue-600 mr-1"></i> Subjek *
                        </label>
                        <input type="text" name="subject" value="{{ old('subject') }}"
                               placeholder="Topik pesan..."
                               class="w-full px-4 py-3.5 border-2 border-gray-200 rounded-xl focus:outline-none
                                      focus:border-blue-500 focus:ring-4 focus:ring-blue-100 transition-all
                                      bg-gray-50 focus:bg-white @error('subject') border-red-400 @enderror">
                        @error('subject')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">
                            <i class="fas fa-comment text-blue-600 mr-1"></i> Pesan *
                        </label>
                        <textarea name="message" rows="5"
                                  placeholder="Tulis pesan Anda di sini..."
                                  class="w-full px-4 py-3.5 border-2 border-gray-200 rounded-xl focus:outline-none
                                         focus:border-blue-500 focus:ring-4 focus:ring-blue-100 transition-all
                                         bg-gray-50 focus:bg-white resize-none @error('message') border-red-400 @enderror">{{ old('message') }}</textarea>
                        @error('message')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>

                    <button type="submit"
                            class="w-full flex items-center justify-center gap-3 bg-gradient-to-r
                                   from-blue-600 to-blue-700 text-white py-4 rounded-2xl font-bold
                                   text-lg hover:from-blue-700 hover:to-blue-800 transition-all
                                   shadow-lg shadow-blue-200 hover:-translate-y-0.5 group">
                        <i class="fas fa-paper-plane group-hover:translate-x-1 transition-transform"></i>
                        Kirim Pesan
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection