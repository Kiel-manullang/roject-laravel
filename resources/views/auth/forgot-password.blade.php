@extends('layouts.auth')

@section('title', 'Lupa Password - Makan Yuk')

@section('content')
<div>
    <!-- Header -->
    <div class="text-center mb-8">
        <div class="w-20 h-20 bg-yellow-100 rounded-3xl flex items-center justify-center mx-auto mb-4">
            <i class="fas fa-key text-yellow-600 text-3xl"></i>
        </div>
        <h2 class="text-3xl font-bold text-gray-800">Lupa Password? 🔑</h2>
        <p class="text-gray-500 mt-2 text-sm">
            Masukkan email kamu dan kami akan mengirimkan kode OTP untuk reset password.
        </p>
    </div>

    @if($errors->any())
    <div class="bg-red-50 border-l-4 border-red-500 rounded-xl p-4 mb-6">
        @foreach($errors->all() as $error)
            <p class="text-red-700 text-sm flex items-center gap-1">
                <i class="fas fa-circle-xmark text-red-500"></i> {{ $error }}
            </p>
        @endforeach
    </div>
    @endif

    <form action="{{ route('password.forgot.post') }}" method="POST" class="space-y-5">
        @csrf

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">
                <i class="fas fa-envelope text-blue-600 mr-1"></i> Alamat Email Terdaftar
            </label>
            <div class="relative">
                <input type="email"
                       name="email"
                       value="{{ old('email') }}"
                       placeholder="contoh@email.com"
                       class="w-full px-4 py-4 pl-12 border-2 border-gray-200 rounded-xl
                              focus:outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-100
                              transition-all bg-gray-50 focus:bg-white text-gray-700
                              @error('email') border-red-400 @enderror">
                <i class="fas fa-envelope absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
            </div>
            @error('email')
                <p class="text-red-500 text-xs mt-1.5 flex items-center gap-1">
                    <i class="fas fa-circle-exclamation"></i> {{ $message }}
                </p>
            @enderror
        </div>

        <button type="submit"
                class="w-full bg-gradient-to-r from-blue-600 to-blue-700 text-white py-4 rounded-xl
                       font-bold text-lg hover:from-blue-700 hover:to-blue-800 transition-all
                       shadow-lg shadow-blue-200 hover:shadow-xl hover:-translate-y-0.5
                       flex items-center justify-center gap-2 group">
            <i class="fas fa-paper-plane group-hover:translate-x-1 transition-transform"></i>
            Kirim Kode OTP
        </button>
    </form>

    <p class="text-center text-gray-500 text-sm mt-6">
        <a href="{{ route('login') }}"
           class="text-blue-600 hover:underline font-medium flex items-center justify-center gap-1">
            <i class="fas fa-arrow-left text-xs"></i> Kembali ke Login
        </a>
    </p>
</div>
@endsection