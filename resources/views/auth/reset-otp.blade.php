@extends('layouts.auth')

@section('title', 'Verifikasi OTP Reset - Makan Yuk')

@section('content')
<div x-data="otpTimer()">
    <div class="text-center mb-8">
        <div class="w-20 h-20 bg-blue-100 rounded-3xl flex items-center justify-center mx-auto mb-4">
            <i class="fas fa-shield-halved text-blue-600 text-3xl"></i>
        </div>
        <h2 class="text-3xl font-bold text-gray-800">Verifikasi OTP 🔐</h2>
        <p class="text-gray-500 mt-2 text-sm">Kode OTP dikirim ke:</p>
        <p class="text-blue-600 font-bold">{{ $email }}</p>
    </div>

    @if(session('success'))
    <div class="bg-green-50 border-l-4 border-green-500 rounded-xl p-4 mb-6 flex items-center gap-3">
        <i class="fas fa-circle-check text-green-500"></i>
        <p class="text-green-700 text-sm">{{ session('success') }}</p>
    </div>
    @endif

    <form action="{{ route('password.reset.verify') }}" method="POST">
        @csrf

        <div class="mb-6">
            <label class="block text-sm font-semibold text-gray-700 mb-4 text-center">
                Masukkan Kode OTP Reset Password
            </label>
            <div class="flex gap-3 justify-center">
                @for($i = 1; $i <= 6; $i++)
                <input type="text"
                       maxlength="1"
                       class="otp-box w-12 h-14 text-center text-2xl font-bold border-2 border-gray-200
                              rounded-xl focus:outline-none focus:border-blue-500 focus:ring-4
                              focus:ring-blue-100 transition-all bg-gray-50 focus:bg-white text-gray-800"
                       oninput="moveToNextReset(this, {{ $i }})"
                       onkeydown="moveToPrevReset(event, this, {{ $i }})">
                @endfor
            </div>
            <input type="hidden" name="otp" id="otp-hidden-reset">

            @error('otp')
                <p class="text-red-500 text-xs mt-3 text-center flex items-center justify-center gap-1">
                    <i class="fas fa-circle-exclamation"></i> {{ $message }}
                </p>
            @enderror
        </div>

        <div class="text-center mb-6">
            <div x-show="timeLeft > 0" class="flex items-center justify-center gap-2 text-sm text-gray-600">
                <i class="fas fa-clock text-blue-500"></i>
                <span>Berlaku selama</span>
                <span class="font-bold text-blue-600 text-lg" x-text="formatTime(timeLeft)"></span>
            </div>
        </div>

        <button type="submit"
                class="w-full bg-gradient-to-r from-blue-600 to-blue-700 text-white py-4 rounded-xl
                       font-bold text-lg hover:from-blue-700 hover:to-blue-800 transition-all
                       shadow-lg hover:-translate-y-0.5 flex items-center justify-center gap-2">
            <i class="fas fa-check-circle"></i> Verifikasi OTP
        </button>
    </form>

    <p class="text-center text-gray-500 text-sm mt-6">
        <a href="{{ route('password.forgot') }}"
           class="text-blue-600 hover:underline font-medium flex items-center justify-center gap-1">
            <i class="fas fa-arrow-left text-xs"></i> Kirim Ulang OTP
        </a>
    </p>
</div>

@push('scripts')
<script>
function moveToNextReset(input, index) {
    const inputs = document.querySelectorAll('.otp-box');
    if (input.value.length === 1 && index < 6) inputs[index].focus();
    let otp = '';
    inputs.forEach(i => otp += i.value);
    document.getElementById('otp-hidden-reset').value = otp;
}
function moveToPrevReset(event, input, index) {
    if (event.key === 'Backspace' && input.value === '' && index > 1) {
        document.querySelectorAll('.otp-box')[index - 2].focus();
    }
}
document.addEventListener('alpine:init', () => {
    Alpine.data('otpTimer', () => ({
        timeLeft: 600,
        init() {
            setInterval(() => { if (this.timeLeft > 0) this.timeLeft--; }, 1000);
        },
        formatTime(s) {
            return `${Math.floor(s/60).toString().padStart(2,'0')}:${(s%60).toString().padStart(2,'0')}`;
        }
    }));
});
</script>
@endpush
@endsection