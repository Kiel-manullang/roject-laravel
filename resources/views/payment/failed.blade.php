@extends('layouts.app')
@section('title', 'Pembayaran Gagal - Makan Yuk!')
@section('content')
<div class="min-h-screen flex items-center justify-center py-20 px-4">
    <div class="text-center max-w-md">
        <div class="w-32 h-32 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-8">
            <i class="fas fa-circle-xmark text-6xl text-red-500"></i>
        </div>
        <h1 class="text-4xl font-black text-gray-900 mb-4">Pembayaran Gagal 😔</h1>
        <p class="text-gray-500 mb-8">Jangan khawatir! Pesananmu tersimpan, coba bayar lagi.</p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('user.orders') }}"
               class="inline-flex items-center justify-center gap-2 bg-blue-600 text-white px-8 py-4
                      rounded-2xl font-bold hover:bg-blue-700 transition-all shadow-lg">
                <i class="fas fa-receipt"></i>
                Lihat Pesanan
            </a>
            <a href="{{ route('menu.index') }}"
               class="inline-flex items-center justify-center gap-2 border-2 border-gray-200 text-gray-700
                      px-8 py-4 rounded-2xl font-bold hover:border-blue-300 hover:text-blue-600 transition-all">
                <i class="fas fa-home"></i>
                Ke Beranda
            </a>
        </div>
    </div>
</div>
@endsection