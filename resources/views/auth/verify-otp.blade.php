@extends('layouts.auth')

@section('title', 'Verifikasi OTP - Makan Yuk')

@section('content')
<div x-data="otpVerify()" x-init="startTimer()">

    <!-- Header -->
    <div class="text-center mb-8">
        <div class="w-20 h-20 bg-blue-100 rounded-3xl flex items-center justify-center mx-auto mb-4">
            <i class="fas fa-envelope-open-text text-blue-600 text-3xl"></i>
        </div>
        <h2 class="text-3xl font-bold text-gray-800">Cek Email Kamu! 📧</h2>
        <p class="text-gray-500 mt-2 text-sm">
            Kode OTP 6 digit telah dikirim ke:
        </p>
        <p class="text-blue-600 font-bold mt-1">{{ $email }}</p>
    </div>

    <!-- Success/Error Messages -->
    @if(session('success'))
    <div class="bg-green-50 border-l-4 border-green-500 rounded-xl p-4 mb-6 flex items-center gap-3">
        <i class="fas fa-circle-check text-green-500"></i>
        <p class="text-green-700 text-sm">{{ session('success') }}</p>
    </div>
    @endif

    <!-- OTP Form -->
    <form action="{{ route('otp.verify.post') }}" method="POST">
        @csrf

        <!-- OTP Input Boxes -->
        <div class="mb-6">
            <label class="block text-sm font-semibold text-gray-700 mb-4 text-center">
                Masukkan Kode OTP
            </label>

            <!-- 6 Digit OTP Boxes -->
            <div class="flex gap-3 justify-center" id="otp-inputs">
                @for($i = 1; $i <= 6; $i++)
                <input type="text"
                       maxlength="1"
                       class="otp-box w-12 h-14 text-center text-2xl font-bold border-2 border-gray-200
                              rounded-xl focus:outline-none focus:border-blue-500 focus:ring-4
                              focus:ring-blue-100 transition-all bg-gray-50 focus:bg-white text-gray-800
                              @error('otp') border-red-400 @enderror"
                       oninput="moveToNext(this, {{ $i }})"
                       onkeydown="moveToPrev(event, this, {{ $i }})">
                @endfor
            </div>

            <!-- Hidden OTP Input -->
            <input type="hidden" name="otp" id="otp-hidden">

            @error('otp')
                <p class="text-red-500 text-xs mt-3 text-center flex items-center justify-center gap-1">
                    <i class="fas fa-circle-exclamation"></i> {{ $message }}
                </p>
            @enderror
        </div>

        <!-- Timer -->
        <div class="text-center mb-6">
            <div x-show="timeLeft > 0" class="flex items-center justify-center gap-2 text-sm text-gray-600">
                <i class="fas fa-clock text-blue-500"></i>
                <span>Kode kedaluwarsa dalam</span>
                <span class="font-bold text-blue-600 text-lg" x-text="formatTime(timeLeft)"></span>
            </div>
            <div x-show="timeLeft === 0" class="flex items-center justify-center gap-2 text-sm text-red-600">
                <i class="fas fa-triangle-exclamation"></i>
                <span>Kode OTP sudah kedaluwarsa!</span>
            </div>
        </div>

        <!-- Submit -->
        <button type="submit"
                id="verifyBtn"
                class="w-full bg-gradient-to-r from-blue-600 to-blue-700 text-white py-4 rounded-xl
                       font-bold text-lg hover:from-blue-700 hover:to-blue-800 transition-all
                       shadow-lg shadow-blue-200 hover:shadow-xl hover:-translate-y-0.5
                       flex items-center justify-center gap-2">
            <i class="fas fa-shield-check"></i>
            Verifikasi Sekarang
        </button>
    </form>

    <!-- Resend OTP -->
    <div class="text-center mt-6">
        <p class="text-gray-500 text-sm mb-3">Tidak menerima kode?</p>
        <button type="button"
                @click="resendOtp()"
                :disabled="timeLeft > 0 || loading"
                :class="timeLeft > 0 ? 'opacity-50 cursor-not-allowed' : 'hover:bg-blue-50 hover:border-blue-400 hover:text-blue-700 cursor-pointer'"
                class="border-2 border-gray-300 text-gray-600 px-6 py-3 rounded-xl font-semibold
                       text-sm transition-all flex items-center gap-2 mx-auto">
            <i class="fas fa-refresh" :class="loading ? 'animate-spin' : ''"></i>
            <span x-text="loading ? 'Mengirim...' : 'Kirim Ulang OTP'"></span>
        </button>
    </div>

    <!-- Progress Bar -->
    <div class="mt-6">
        <div class="w-full bg-gray-100 rounded-full h-2">
            <div class="bg-blue-600 h-2 rounded-full transition-all duration-1000"
                 :style="'width: ' + (timeLeft/600*100) + '%'"
                 :class="timeLeft < 60 ? 'bg-red-500' : 'bg-blue-600'">
            </div>
        </div>
        <p class="text-center text-xs text-gray-400 mt-2">Kode berlaku 10 menit</p>
    </div>

    <!-- Back to Login -->
    <p class="text-center text-gray-500 text-sm mt-6">
        <a href="{{ route('login') }}"
           class="text-blue-600 hover:underline font-medium flex items-center justify-center gap-1">
            <i class="fas fa-arrow-left text-xs"></i> Kembali ke Login
        </a>
    </p>
</div>

@push('scripts')
<script>
// OTP Input Navigation
function moveToNext(input, index) {
    const inputs = document.querySelectorAll('.otp-box');
    const value = input.value;

    if (value.length === 1 && index < 6) {
        inputs[index].focus();
    }

    // Combine all values
    let otp = '';
    inputs.forEach(i => otp += i.value);
    document.getElementById('otp-hidden').value = otp;
}

function moveToPrev(event, input, index) {
    if (event.key === 'Backspace' && input.value === '' && index > 1) {
        const inputs = document.querySelectorAll('.otp-box');
        inputs[index - 2].focus();
    }
}

// Paste support
document.querySelectorAll('.otp-box').forEach((input, i) => {
    input.addEventListener('paste', function(e) {
        e.preventDefault();
        const paste = e.clipboardData.getData('text').trim();
        const digits = paste.replace(/\D/g, '').split('');
        const inputs = document.querySelectorAll('.otp-box');

        digits.forEach((digit, j) => {
            if (inputs[j]) inputs[j].value = digit;
        });

        let otp = '';
        inputs.forEach(inp => otp += inp.value);
        document.getElementById('otp-hidden').value = otp;

        if (digits.length >= 6) inputs[5].focus();
    });
});

// Alpine.js Component
document.addEventListener('alpine:init', () => {
    Alpine.data('otpVerify', () => ({
        timeLeft: 600,
        loading: false,
        timer: null,

        startTimer() {
            this.timer = setInterval(() => {
                if (this.timeLeft > 0) {
                    this.timeLeft--;
                } else {
                    clearInterval(this.timer);
                }
            }, 1000);
        },

        formatTime(seconds) {
            const m = Math.floor(seconds / 60).toString().padStart(2, '0');
            const s = (seconds % 60).toString().padStart(2, '0');
            return `${m}:${s}`;
        },

        async resendOtp() {
            if (this.timeLeft > 0 || this.loading) return;

            this.loading = true;
            try {
                const response = await fetch('{{ route("otp.resend") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    }
                });

                const data = await response.json();

                if (data.success) {
                    this.timeLeft = 600;
                    this.startTimer();
                    showToast(data.message, 'success');

                    // Clear OTP inputs
                    document.querySelectorAll('.otp-box').forEach(i => i.value = '');
                    document.getElementById('otp-hidden').value = '';
                    document.querySelectorAll('.otp-box')[0].focus();
                } else {
                    showToast(data.message, 'error');
                }
            } catch (e) {
                showToast('Gagal mengirim OTP. Coba lagi!', 'error');
            } finally {
                this.loading = false;
            }
        }
    }));
});
</script>
@endpush
@endsection