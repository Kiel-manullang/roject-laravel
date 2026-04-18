@extends('layouts.app')
@section('title', 'Tentang Kami - Makan Yuk! Restoran Horas')

@section('content')

<!-- Hero -->
<div class="bg-gradient-to-r from-blue-700 via-blue-600 to-blue-800 py-20">
    <div class="max-w-4xl mx-auto px-4 text-center text-white">
        <span class="inline-block bg-white/20 text-sm font-semibold px-4 py-2 rounded-full mb-6">
            🍽️ Tentang Kami
        </span>
        <h1 class="text-5xl font-black mb-6">
            Restoran <span class="text-yellow-400">Horas</span>
        </h1>
        <p class="text-blue-200 text-lg max-w-2xl mx-auto leading-relaxed">
            Menyajikan cita rasa autentik Indonesia dengan sentuhan modern,
            menggunakan bahan-bahan segar pilihan setiap hari.
        </p>
    </div>
</div>

<div class="max-w-6xl mx-auto px-4 py-16">

    <!-- Story Section -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center mb-20">
        <div>
            <span class="inline-block bg-blue-100 text-blue-700 text-sm font-semibold
                         px-4 py-2 rounded-full mb-4">
                <i class="fas fa-book-open mr-2"></i>Cerita Kami
            </span>
            <h2 class="text-4xl font-black text-gray-900 mb-6">
                Dari Dapur Keluarga <br>
                <span class="text-blue-600">ke Meja Anda</span>
            </h2>
            <div class="space-y-4 text-gray-600 leading-relaxed">
                <p>
                    Restoran Horas berdiri dengan semangat sederhana: menyajikan makanan lezat
                    yang mengingatkan Anda pada masakan rumahan. Dimulai dari dapur kecil keluarga,
                    kini kami hadir lebih modern dengan layanan digital.
                </p>
                <p>
                    Kami percaya bahwa makanan yang baik bukan hanya soal rasa, tapi juga
                    pengalaman. Itulah mengapa kami menghadirkan sistem pemesanan digital
                    <strong class="text-blue-700">Makan Yuk!</strong> agar Anda bisa memesan
                    dengan mudah dan nyaman.
                </p>
                <p>
                    Setiap menu yang kami sajikan dimasak dengan bahan-bahan segar pilihan,
                    tanpa MSG berlebihan, dan dengan penuh kasih sayang dari tim chef kami
                    yang berpengalaman.
                </p>
            </div>
        </div>
        <div class="relative">
            <div class="bg-gradient-to-br from-blue-100 to-blue-200 rounded-3xl p-8 text-center shadow-xl">
                <div class="text-8xl mb-6">🍽️</div>
                <div class="grid grid-cols-2 gap-4">
                    @foreach([
                        ['value' => '10+', 'label' => 'Tahun Pengalaman'],
                        ['value' => '50+', 'label' => 'Menu Pilihan'],
                        ['value' => '10K+', 'label' => 'Pelanggan Puas'],
                        ['value' => '4.9⭐', 'label' => 'Rating Rata-rata'],
                    ] as $stat)
                    <div class="bg-white rounded-2xl p-4 shadow-sm">
                        <p class="text-3xl font-black text-blue-700">{{ $stat['value'] }}</p>
                        <p class="text-gray-500 text-xs mt-1">{{ $stat['label'] }}</p>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- Values -->
    <div class="mb-20">
        <div class="text-center mb-12">
            <h2 class="text-4xl font-black text-gray-900 mb-4">
                Nilai-nilai <span class="text-blue-600">Kami</span>
            </h2>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach([
                ['emoji' => '🌿', 'title' => 'Bahan Segar', 'desc' => 'Kami menggunakan bahan-bahan segar yang dipilih setiap hari dari supplier terpercaya.'],
                ['emoji' => '💝', 'title' => 'Dimasak dengan Cinta', 'desc' => 'Setiap hidangan dimasak dengan penuh perhatian dan dedikasi oleh tim chef berpengalaman.'],
                ['emoji' => '⚡', 'title' => 'Pelayanan Cepat', 'desc' => 'Dengan sistem digital Makan Yuk!, pesanan Anda diproses lebih cepat dan akurat.'],
            ] as $value)
            <div class="bg-white rounded-3xl p-8 shadow-sm border border-gray-100 text-center
                        hover:shadow-xl hover:-translate-y-2 transition-all group">
                <div class="w-20 h-20 bg-blue-50 group-hover:bg-blue-100 rounded-3xl flex items-center
                            justify-center mx-auto mb-5 text-4xl transition-colors">
                    {{ $value['emoji'] }}
                </div>
                <h3 class="text-xl font-black text-gray-900 mb-3">{{ $value['title'] }}</h3>
                <p class="text-gray-500 leading-relaxed text-sm">{{ $value['desc'] }}</p>
            </div>
            @endforeach
        </div>
    </div>

    <!-- Team -->
    <div class="bg-gradient-to-r from-blue-700 to-blue-800 rounded-3xl p-10 text-white text-center">
        <h2 class="text-3xl font-black mb-4">Siap Melayani Anda 😊</h2>
        <p class="text-blue-200 mb-8 max-w-xl mx-auto">
            Tim kami siap memberikan pengalaman makan terbaik untuk Anda.
            Senin - Minggu, 08.00 - 22.00 WIB
        </p>
        <a href="{{ route('menu.index') }}"
           class="inline-flex items-center gap-2 bg-yellow-400 text-blue-900 px-8 py-4 rounded-2xl
                  font-bold text-lg hover:bg-yellow-300 transition-all shadow-xl hover:-translate-y-1">
            <i class="fas fa-utensils"></i>
            Pesan Sekarang
        </a>
    </div>
</div>
@endsection