@extends('layouts.auth')

@section('title', 'Daftar - Makan Yuk')

@section('content')
<div x-data="{ showPass: false, showConfirm: false, strength: 0, password: '' }">

    <!-- Header -->
    <div class="text-center mb-8">
        <h2 class="text-3xl font-bold text-gray-800">Buat Akun Baru 🎉</h2>
        <p class="text-gray-500 mt-2">Daftar dan mulai pesan makanan favorit kamu!</p>
    </div>

    <!-- Errors -->
    @if($errors->any())
    <div class="bg-red-50 border-l-4 border-red-500 rounded-xl p-4 mb-6">
        @foreach($errors->all() as $error)
            <p class="text-red-700 text-sm flex items-center gap-1">
                <i class="fas fa-circle-xmark text-red-500"></i> {{ $error }}
            </p>
        @endforeach
    </div>
    @endif

    <form action="{{ route('register.post') }}" method="POST" class="space-y-4">
        @csrf

        <!-- Name -->
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">
                <i class="fas fa-user text-blue-600 mr-1"></i> Nama Lengkap
            </label>
            <div class="relative">
                <input type="text"
                       name="name"
                       value="{{ old('name') }}"
                       placeholder="John Doe"
                       class="w-full px-4 py-3.5 pl-12 border-2 border-gray-200 rounded-xl
                              focus:outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-100
                              transition-all bg-gray-50 focus:bg-white text-gray-700
                              @error('name') border-red-400 @enderror">
                <i class="fas fa-user absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
            </div>
            @error('name')
                <p class="text-red-500 text-xs mt-1 flex items-center gap-1">
                    <i class="fas fa-circle-exclamation"></i> {{ $message }}
                </p>
            @enderror
        </div>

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
                              transition-all bg-gray-50 focus:bg-white text-gray-700
                              @error('email') border-red-400 @enderror">
                <i class="fas fa-envelope absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
            </div>
            @error('email')
                <p class="text-red-500 text-xs mt-1 flex items-center gap-1">
                    <i class="fas fa-circle-exclamation"></i> {{ $message }}
                </p>
            @enderror
        </div>

        <!-- Phone -->
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">
                <i class="fas fa-phone text-blue-600 mr-1"></i> Nomor HP
            </label>
            <div class="relative">
                <input type="text"
                       name="phone"
                       value="{{ old('phone') }}"
                       placeholder="08123456789"
                       class="w-full px-4 py-3.5 pl-12 border-2 border-gray-200 rounded-xl
                              focus:outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-100
                              transition-all bg-gray-50 focus:bg-white text-gray-700
                              @error('phone') border-red-400 @enderror">
                <i class="fas fa-phone absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
            </div>
            @error('phone')
                <p class="text-red-500 text-xs mt-1 flex items-center gap-1">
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
                <input :type="showPass ? 'text' : 'password'"
                       name="password"
                       x-model="password"
                       @input="checkStrength()"
                       placeholder="Minimal 8 karakter"
                       class="w-full px-4 py-3.5 pl-12 pr-12 border-2 border-gray-200 rounded-xl
                              focus:outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-100
                              transition-all bg-gray-50 focus:bg-white text-gray-700
                              @error('password') border-red-400 @enderror">
                <i class="fas fa-lock absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                <button type="button" @click="showPass = !showPass"
                        class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-blue-600">
                    <i :class="showPass ? 'fas fa-eye-slash' : 'fas fa-eye'"></i>
                </button>
            </div>

            <!-- Password Strength -->
            <div class="mt-2" x-show="password.length > 0">
                <div class="flex gap-1 mb-1">
                    <div class="h-1.5 flex-1 rounded-full transition-all"
                         :class="strength >= 1 ? 'bg-red-400' : 'bg-gray-200'"></div>
                    <div class="h-1.5 flex-1 rounded-full transition-all"
                         :class="strength >= 2 ? 'bg-yellow-400' : 'bg-gray-200'"></div>
                    <div class="h-1.5 flex-1 rounded-full transition-all"
                         :class="strength >= 3 ? 'bg-blue-400' : 'bg-gray-200'"></div>
                    <div class="h-1.5 flex-1 rounded-full transition-all"
                         :class="strength >= 4 ? 'bg-green-400' : 'bg-gray-200'"></div>
                </div>
                <p class="text-xs"
                   :class="{
                       'text-red-500': strength === 1,
                       'text-yellow-600': strength === 2,
                       'text-blue-600': strength === 3,
                       'text-green-600': strength === 4
                   }"
                   x-text="['', 'Lemah', 'Cukup', 'Kuat', 'Sangat Kuat'][strength]">
                </p>
            </div>

            @error('password')
                <p class="text-red-500 text-xs mt-1 flex items-center gap-1">
                    <i class="fas fa-circle-exclamation"></i> {{ $message }}
                </p>
            @enderror
        </div>

        <!-- Confirm Password -->
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">
                <i class="fas fa-shield text-blue-600 mr-1"></i> Konfirmasi Password
            </label>
            <div class="relative">
                <input :type="showConfirm ? 'text' : 'password'"
                       name="password_confirmation"
                       placeholder="Ulangi password"
                       class="w-full px-4 py-3.5 pl-12 pr-12 border-2 border-gray-200 rounded-xl
                              focus:outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-100
                              transition-all bg-gray-50 focus:bg-white text-gray-700">
                <i class="fas fa-shield absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                <button type="button" @click="showConfirm = !showConfirm"
                        class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-blue-600">
                    <i :class="showConfirm ? 'fas fa-eye-slash' : 'fas fa-eye'"></i>
                </button>
            </div>
        </div>

        <!-- Terms -->
        <div class="flex items-start gap-3">
            <input type="checkbox" id="terms" required
                   class="w-4 h-4 mt-0.5 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
            <label for="terms" class="text-sm text-gray-600">
                Saya setuju dengan
                <a href="#" class="text-blue-600 font-semibold hover:underline">Syarat & Ketentuan</a>
                dan
                <a href="#" class="text-blue-600 font-semibold hover:underline">Kebijakan Privasi</a>
                Makan Yuk
            </label>
        </div>

        <!-- Submit -->
        <button type="submit"
                class="w-full bg-gradient-to-r from-blue-600 to-blue-700 text-white py-4 rounded-xl
                       font-bold text-lg hover:from-blue-700 hover:to-blue-800 transition-all
                       shadow-lg shadow-blue-200 hover:shadow-xl hover:-translate-y-0.5
                       flex items-center justify-center gap-2 group mt-2">
            <i class="fas fa-user-plus group-hover:scale-110 transition-transform"></i>
            Buat Akun Sekarang
        </button>
    </form>

    <!-- Login Link -->
    <p class="text-center text-gray-600 text-sm mt-6">
        Sudah punya akun?
        <a href="{{ route('login') }}"
           class="text-blue-600 font-bold hover:text-blue-800 hover:underline transition-colors">
            Masuk Sekarang →
        </a>
    </p>
</div>

@push('scripts')
<script>
function checkStrength() {
    // This is handled by Alpine.js
}
document.addEventListener('alpine:init', () => {
    Alpine.data('registerForm', () => ({
        checkStrength() {
            let score = 0;
            if (this.password.length >= 8) score++;
            if (/[A-Z]/.test(this.password)) score++;
            if (/[0-9]/.test(this.password)) score++;
            if (/[^A-Za-z0-9]/.test(this.password)) score++;
            this.strength = score;
        }
    }));
});
</script>
@endpush
@endsection