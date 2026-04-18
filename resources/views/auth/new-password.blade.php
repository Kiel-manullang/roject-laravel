@extends('layouts.auth')

@section('title', 'Password Baru - Makan Yuk')

@section('content')
<div x-data="{ showPass: false, showConfirm: false }">
    <div class="text-center mb-8">
        <div class="w-20 h-20 bg-green-100 rounded-3xl flex items-center justify-center mx-auto mb-4">
            <i class="fas fa-lock-open text-green-600 text-3xl"></i>
        </div>
        <h2 class="text-3xl font-bold text-gray-800">Buat Password Baru 🔒</h2>
        <p class="text-gray-500 mt-2 text-sm">Pastikan password baru kamu kuat dan mudah diingat.</p>
    </div>

    @if($errors->any())
    <div class="bg-red-50 border-l-4 border-red-500 rounded-xl p-4 mb-6">
        @foreach($errors->all() as $error)
            <p class="text-red-700 text-sm flex items-center gap-1">
                <i class="fas fa-circle-xmark"></i> {{ $error }}
            </p>
        @endforeach
    </div>
    @endif

    <form action="{{ route('password.new.post') }}" method="POST" class="space-y-5">
        @csrf

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">
                <i class="fas fa-lock text-blue-600 mr-1"></i> Password Baru
            </label>
            <div class="relative">
                <input :type="showPass ? 'text' : 'password'"
                       name="password"
                       placeholder="Minimal 8 karakter"
                       class="w-full px-4 py-4 pl-12 pr-12 border-2 border-gray-200 rounded-xl
                              focus:outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-100
                              transition-all bg-gray-50 focus:bg-white text-gray-700
                              @error('password') border-red-400 @enderror">
                <i class="fas fa-lock absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                <button type="button" @click="showPass = !showPass"
                        class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-blue-600">
                    <i :class="showPass ? 'fas fa-eye-slash' : 'fas fa-eye'"></i>
                </button>
            </div>
            @error('password')
                <p class="text-red-500 text-xs mt-1 flex items-center gap-1">
                    <i class="fas fa-circle-exclamation"></i> {{ $message }}
                </p>
            @enderror
        </div>

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">
                <i class="fas fa-shield text-blue-600 mr-1"></i> Konfirmasi Password Baru
            </label>
            <div class="relative">
                <input :type="showConfirm ? 'text' : 'password'"
                       name="password_confirmation"
                       placeholder="Ulangi password baru"
                       class="w-full px-4 py-4 pl-12 pr-12 border-2 border-gray-200 rounded-xl
                              focus:outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-100
                              transition-all bg-gray-50 focus:bg-white text-gray-700">
                <i class="fas fa-shield absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                <button type="button" @click="showConfirm = !showConfirm"
                        class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-blue-600">
                    <i :class="showConfirm ? 'fas fa-eye-slash' : 'fas fa-eye'"></i>
                </button>
            </div>
        </div>

        <!-- Tips -->
        <div class="bg-blue-50 rounded-xl p-4 border border-blue-100">
            <p class="text-xs font-semibold text-blue-700 mb-2">
                <i class="fas fa-lightbulb mr-1"></i> Tips Password Kuat:
            </p>
            <ul class="text-xs text-blue-600 space-y-1">
                <li class="flex items-center gap-1"><i class="fas fa-check text-green-500"></i> Minimal 8 karakter</li>
                <li class="flex items-center gap-1"><i class="fas fa-check text-green-500"></i> Kombinasi huruf besar & kecil</li>
                <li class="flex items-center gap-1"><i class="fas fa-check text-green-500"></i> Mengandung angka</li>
                <li class="flex items-center gap-1"><i class="fas fa-check text-green-500"></i> Mengandung karakter khusus (@, #, !)</li>
            </ul>
        </div>

        <button type="submit"
                class="w-full bg-gradient-to-r from-green-600 to-green-700 text-white py-4 rounded-xl
                       font-bold text-lg hover:from-green-700 hover:to-green-800 transition-all
                       shadow-lg shadow-green-200 hover:shadow-xl hover:-translate-y-0.5
                       flex items-center justify-center gap-2">
            <i class="fas fa-check-circle"></i> Simpan Password Baru
        </button>
    </form>
</div>
@endsection