@extends('layouts.app')
@section('title', 'Pembayaran Berhasil! - Makan Yuk!')
@section('content')
<div class="min-h-screen flex items-center justify-center py-20 px-4">
    <div class="text-center max-w-md">
        <div class="w-32 h-32 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-8 animate-bounce">
            <i class="fas fa-circle-check text-6xl text-green-500"></i>
        </div>
        <h1 class="text-4xl font-black text-gray-900 mb-4">Pembayaran Berhasil! 🎉</h1>
        <p class="text-gray-500 mb-2">Nomor Pesanan:</p>
        <p class="text-2xl font-black text-blue-700 mb-6">{{ $orderNumber }}</p>
        <p class="text-gray-500 mb-8">Terima kasih! Pesanan kamu sedang diproses oleh dapur kami.</p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('user.orders') }}"
               class="inline-flex items-center justify-center gap-2 bg-blue-600 text-white px-8 py-4
                      rounded-2xl font-bold hover:bg-blue-700 transition-all shadow-lg">
                <i class="fas fa-receipt"></i>
                Lihat Pesanan Saya
            </a>
            <a href="{{ route('menu.index') }}"
               class="inline-flex items-center justify-center gap-2 border-2 border-gray-200 text-gray-700
                      px-8 py-4 rounded-2xl font-bold hover:border-blue-300 hover:text-blue-600 transition-all">
                <i class="fas fa-utensils"></i>
                Pesan Lagi
            </a>
        </div>
    </div>
</div>
@endsection