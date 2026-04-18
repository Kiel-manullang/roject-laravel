@extends('layouts.auth')

@section('title', 'Masuk - Makan Yuk')

@section('content')
<div x-data="{ showPassword: false }">

    <!-- Header -->
    <div class="text-center mb-8">
        <h2 class="text-3xl font-bold text-gray-800">Selamat Datang! 👋</h2>
        <p class="text-gray-500 mt-2">Masuk ke akun Makan Yuk Anda</p>
    </div>

    <!-- Alert Errors -->
    @if($errors->any())
    <div class="bg-red-50 border-l-4 border-red-500 rounded-xl p-4 mb-6 flex items-start gap-3">
        <i class="fas fa-circle-xmark text-red-500 mt-0.5"></i>
        <div>
            @foreach($errors->all() as $error)
                <p class="text-red-700 text-sm">{{ $error }}</p>
            @endforeach
        </div>
    </div>
    @endif

    @if(session('success'))
    <div class="bg-green-50 border-l-4 border-green-500 rounded-xl p-4 mb-6 flex items-center gap-3">
        <i class="fas fa-circle-check text-green-500"></i>
        <p class="text-green-700 text-sm">{{ session('success') }}</p>
    </div>
    @endif

    @if(session('warning'))
    <div class="bg-yellow-50 border-l-4 border-yellow-500 rounded-xl p-4 mb-6 flex items-center gap-3">
        <i class="fas fa-triangle-exclamation text-yellow-500"></i>
        <p class="text-yellow-700 text-sm">{{ session('warning') }}</p>
    </div>
    @endif

    <!-- Form -->
    <form action="{{ route('login.post') }}" method="POST" class="space-y-5">
        @csrf

        <!-- Email -->
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">
                <i class="fas fa-envelope text-blue-600 mr-1"></i> Alamat Email
            </label>
            <div class="relative">
                <input type="email"
                       name="email"
                       value="{{ old('email') }}"
                       placeholder="contoh@email.com"
                       class="w-full px-4 py-3.5 pl-12 border-2 border-gray-200 rounded-xl
                              focus:outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-100
                              transition-all text-gray-700 bg-gray-50 focus:bg-white
                              @error('email') border-red-400 @enderror">
                <i class="fas fa-envelope absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
            </div>
            @error('email')
                <p class="text-red-500 text-xs mt-1.5 flex items-center gap-1">
                    <i class="fas fa-circle-exclamation"></i> {{ $message }}
                </p>
            @enderror
        </div>

        <!-- Password -->
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">
                <i class="fas fa-lock text-blue-600 mr-1"></i> Password
            </label>
            <div class="relative">
                <input :type="showPassword ? 'text' : 'password'"
                       name="password"
                       placeholder="Masukkan password"
                       class="w-full px-4 py-3.5 pl-12 pr-12 border-2 border-gray-200 rounded-xl
                              focus:outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-100
                              transition-all text-gray-700 bg-gray-50 focus:bg-white
                              @error('password') border-red-400 @enderror">
                <i class="fas fa-lock absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                <button type="button"
                        @click="showPassword = !showPassword"
                        class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-blue-600 transition-colors">
                    <i :class="showPassword ? 'fas fa-eye-slash' : 'fas fa-eye'"></i>
                </button>
            </div>
            @error('password')
                <p class="text-red-500 text-xs mt-1.5 flex items-center gap-1">
                    <i class="fas fa-circle-exclamation"></i> {{ $message }}
                </p>
            @enderror
        </div>

        <!-- Remember & Forgot -->
        <div class="flex items-center justify-between">
            <label class="flex items-center gap-2 cursor-pointer">
                <input type="checkbox" name="remember"
                       class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                <span class="text-sm text-gray-600">Ingat saya</span>
            </label>
            <a href="{{ route('password.forgot') }}"
               class="text-sm text-blue-600 hover:text-blue-800 font-medium hover:underline transition-colors">
                Lupa password?
            </a>
        </div>

        <!-- Submit Button -->
        <button type="submit"
                class="w-full bg-gradient-to-r from-blue-600 to-blue-700 text-white py-4 rounded-xl
                       font-bold text-lg hover:from-blue-700 hover:to-blue-800 transition-all
                       shadow-lg shadow-blue-200 hover:shadow-xl hover:-translate-y-0.5
                       flex items-center justify-center gap-2 group">
            <i class="fas fa-sign-in-alt group-hover:translate-x-1 transition-transform"></i>
            Masuk Sekarang
        </button>
    </form>

    <!-- Divider -->
    <div class="flex items-center gap-4 my-6">
        <div class="flex-1 h-px bg-gray-200"></div>
        <span class="text-gray-400 text-sm">atau</span>
        <div class="flex-1 h-px bg-gray-200"></div>
    </div>

    <!-- Demo Accounts -->
    <div class="bg-blue-50 rounded-xl p-4 mb-6 border border-blue-100">
        <p class="text-xs font-semibold text-blue-700 mb-3 flex items-center gap-1">
            <i class="fas fa-info-circle"></i> Akun Demo Tersedia:
        </p>
        <div class="space-y-2">
            <button type="button"
                    onclick="fillLogin('admin@horas.com','admin123')"
                    class="w-full text-left px-3 py-2 bg-white rounded-lg border border-blue-200
                           hover:bg-blue-50 transition-colors text-xs flex items-center gap-2 group">
                <span class="w-6 h-6 bg-blue-600 rounded-md flex items-center justify-center text-white text-xs">A</span>
                <div>
                    <span class="font-semibold text-gray-700">Admin:</span>
                    <span class="text-gray-500"> admin@horas.com / admin123</span>
                </div>
                <i class="fas fa-arrow-right ml-auto text-blue-400 group-hover:translate-x-1 transition-transform"></i>
            </button>
            <button type="button"
                    onclick="fillLogin('user@gmail.com','user123')"
                    class="w-full text-left px-3 py-2 bg-white rounded-lg border border-blue-200
                           hover:bg-blue-50 transition-colors text-xs flex items-center gap-2 group">
                <span class="w-6 h-6 bg-green-600 rounded-md flex items-center justify-center text-white text-xs">U</span>
                <div>
                    <span class="font-semibold text-gray-700">User:</span>
                    <span class="text-gray-500"> user@gmail.com / user123</span>
                </div>
                <i class="fas fa-arrow-right ml-auto text-green-400 group-hover:translate-x-1 transition-transform"></i>
            </button>
        </div>
    </div>

    <!-- Register Link -->
    <p class="text-center text-gray-600 text-sm">
        Belum punya akun?
        <a href="{{ route('register') }}"
           class="text-blue-600 font-bold hover:text-blue-800 hover:underline transition-colors">
            Daftar Sekarang →
        </a>
    </p>
</div>

@push('scripts')
<script>
function fillLogin(email, password) {
    document.querySelector('input[name="email"]').value = email;
    document.querySelector('input[name="password"]').value = password;
}
</script>
@endpush
@endsection