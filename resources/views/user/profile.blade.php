@extends('layouts.app')
@section('title', 'Profil Saya - Makan Yuk!')

@section('content')

<div class="bg-gradient-to-r from-blue-700 to-blue-800 py-12">
    <div class="max-w-7xl mx-auto px-4">
        <h1 class="text-3xl font-black text-white flex items-center gap-3">
            <i class="fas fa-user-circle text-yellow-400"></i>
            Profil & Pengaturan
        </h1>
    </div>
</div>

<div class="max-w-5xl mx-auto px-4 py-10" x-data="{ activeTab: 'profile' }">

    <!-- Tabs -->
    <div class="flex gap-2 mb-8 bg-white rounded-2xl p-2 shadow-sm border border-gray-100">
        <button @click="activeTab = 'profile'"
                :class="activeTab === 'profile'
                    ? 'bg-blue-600 text-white shadow-lg shadow-blue-200'
                    : 'text-gray-600 hover:bg-gray-50'"
                class="flex-1 flex items-center justify-center gap-2 py-3 rounded-xl
                       font-semibold text-sm transition-all">
            <i class="fas fa-user"></i>
            <span class="hidden sm:block">Edit Profil</span>
        </button>
        <button @click="activeTab = 'password'"
                :class="activeTab === 'password'
                    ? 'bg-blue-600 text-white shadow-lg shadow-blue-200'
                    : 'text-gray-600 hover:bg-gray-50'"
                class="flex-1 flex items-center justify-center gap-2 py-3 rounded-xl
                       font-semibold text-sm transition-all">
            <i class="fas fa-lock"></i>
            <span class="hidden sm:block">Ubah Password</span>
        </button>
    </div>

    <!-- TAB: Edit Profile -->
    <div x-show="activeTab === 'profile'" x-transition>
        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="bg-gradient-to-r from-blue-600 to-blue-700 p-6 text-white">
                <h2 class="text-xl font-black">Informasi Pribadi</h2>
                <p class="text-blue-200 text-sm mt-1">Update data diri kamu</p>
            </div>

            <form action="{{ route('user.profile.update') }}" method="POST"
                  enctype="multipart/form-data" class="p-8">
                @csrf

                <!-- Avatar Upload -->
                <div class="flex items-center gap-6 mb-8 pb-8 border-b border-gray-100">
                    <div class="relative">
                        <div id="avatarPreview"
                             class="w-24 h-24 rounded-3xl bg-blue-600 flex items-center justify-center
                                    text-white text-4xl font-black shadow-xl overflow-hidden">
                            @if(auth()->user()->avatar && auth()->user()->avatar !== 'default-avatar.png')
                                <img src="{{ auth()->user()->getAvatarUrl() }}"
                                     class="w-full h-full object-cover" id="avatarImg">
                            @else
                                <span id="avatarInitial">
                                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                </span>
                            @endif
                        </div>
                        <label for="avatar"
                               class="absolute -bottom-2 -right-2 w-9 h-9 bg-blue-600 text-white
                                      rounded-xl flex items-center justify-center cursor-pointer
                                      hover:bg-blue-700 transition-all shadow-lg">
                            <i class="fas fa-camera text-sm"></i>
                        </label>
                        <input type="file" id="avatar" name="avatar"
                               accept="image/*" class="hidden"
                               onchange="previewAvatar(this)">
                    </div>
                    <div>
                        <h3 class="font-bold text-gray-900 text-xl">{{ auth()->user()->name }}</h3>
                        <p class="text-gray-500 text-sm">{{ auth()->user()->email }}</p>
                        <p class="text-xs text-gray-400 mt-2">
                            <i class="fas fa-info-circle text-blue-500 mr-1"></i>
                            JPG/PNG, max 2MB
                        </p>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <!-- Name -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-user text-blue-600 mr-1"></i> Nama Lengkap *
                        </label>
                        <input type="text" name="name"
                               value="{{ old('name', auth()->user()->name) }}"
                               class="w-full px-4 py-3.5 border-2 border-gray-200 rounded-xl
                                      focus:outline-none focus:border-blue-500 focus:ring-4
                                      focus:ring-blue-100 transition-all bg-gray-50 focus:bg-white
                                      @error('name') border-red-400 @enderror">
                        @error('name')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Phone -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-phone text-blue-600 mr-1"></i> Nomor HP *
                        </label>
                        <input type="text" name="phone"
                               value="{{ old('phone', auth()->user()->phone) }}"
                               class="w-full px-4 py-3.5 border-2 border-gray-200 rounded-xl
                                      focus:outline-none focus:border-blue-500 focus:ring-4
                                      focus:ring-blue-100 transition-all bg-gray-50 focus:bg-white
                                      @error('phone') border-red-400 @enderror">
                        @error('phone')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Email (Read Only) -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-envelope text-blue-600 mr-1"></i> Email
                        </label>
                        <div class="w-full px-4 py-3.5 border-2 border-gray-100 rounded-xl
                                    bg-gray-100 text-gray-500 flex items-center gap-2">
                            <span>{{ auth()->user()->email }}</span>
                            <span class="ml-auto text-xs bg-green-100 text-green-700 px-2 py-0.5 rounded-full">
                                Terverifikasi
                            </span>
                        </div>
                        <p class="text-xs text-gray-400 mt-1">
                            <i class="fas fa-lock mr-1"></i>Email tidak dapat diubah
                        </p>
                    </div>

                    <!-- Address -->
                    <div class="sm:col-span-2">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-location-dot text-blue-600 mr-1"></i>
                            Alamat <span class="text-gray-400 font-normal">(opsional)</span>
                        </label>
                        <textarea name="address" rows="3"
                                  placeholder="Alamat lengkap kamu..."
                                  class="w-full px-4 py-3.5 border-2 border-gray-200 rounded-xl
                                         focus:outline-none focus:border-blue-500 focus:ring-4
                                         focus:ring-blue-100 transition-all bg-gray-50 focus:bg-white
                                         resize-none">{{ old('address', auth()->user()->address) }}</textarea>
                    </div>
                </div>

                @if(session('success'))
                <div class="mt-6 bg-green-50 border border-green-200 rounded-2xl p-4
                            flex items-center gap-3">
                    <i class="fas fa-circle-check text-green-500 text-lg"></i>
                    <p class="text-green-700 font-medium">{{ session('success') }}</p>
                </div>
                @endif

                <div class="flex justify-end gap-4 mt-8 pt-6 border-t border-gray-100">
                    <a href="{{ route('user.dashboard') }}"
                       class="px-6 py-3 border-2 border-gray-200 text-gray-600 rounded-xl
                              font-semibold hover:border-gray-300 hover:bg-gray-50 transition-all">
                        Batal
                    </a>
                    <button type="submit"
                            class="flex items-center gap-2 px-8 py-3 bg-gradient-to-r from-blue-600
                                   to-blue-700 text-white rounded-xl font-bold hover:from-blue-700
                                   hover:to-blue-800 transition-all shadow-lg shadow-blue-200">
                        <i class="fas fa-save"></i>
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- TAB: Change Password -->
    <div x-show="activeTab === 'password'" x-transition
         x-data="{ showCurrent: false, showNew: false, showConfirm: false }">
        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="bg-gradient-to-r from-blue-600 to-blue-700 p-6 text-white">
                <h2 class="text-xl font-black">Ubah Password</h2>
                <p class="text-blue-200 text-sm mt-1">Pastikan password baru kamu aman</p>
            </div>

            <form action="{{ route('user.password.change') }}" method="POST" class="p-8">
                @csrf

                <div class="space-y-6 max-w-md">
                    <!-- Current Password -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-lock text-blue-600 mr-1"></i> Password Saat Ini *
                        </label>
                        <div class="relative">
                            <input :type="showCurrent ? 'text' : 'password'"
                                   name="current_password"
                                   placeholder="Masukkan password saat ini"
                                   class="w-full px-4 py-3.5 pl-12 pr-12 border-2 border-gray-200
                                          rounded-xl focus:outline-none focus:border-blue-500
                                          focus:ring-4 focus:ring-blue-100 transition-all
                                          bg-gray-50 focus:bg-white
                                          @error('current_password') border-red-400 @enderror">
                            <i class="fas fa-lock absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                            <button type="button" @click="showCurrent = !showCurrent"
                                    class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-blue-600">
                                <i :class="showCurrent ? 'fas fa-eye-slash' : 'fas fa-eye'"></i>
                            </button>
                        </div>
                        @error('current_password')
                            <p class="text-red-500 text-xs mt-1 flex items-center gap-1">
                                <i class="fas fa-circle-exclamation"></i> {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- New Password -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-key text-blue-600 mr-1"></i> Password Baru *
                        </label>
                        <div class="relative">
                            <input :type="showNew ? 'text' : 'password'"
                                   name="password"
                                   placeholder="Minimal 8 karakter"
                                   class="w-full px-4 py-3.5 pl-12 pr-12 border-2 border-gray-200
                                          rounded-xl focus:outline-none focus:border-blue-500
                                          focus:ring-4 focus:ring-blue-100 transition-all
                                          bg-gray-50 focus:bg-white
                                          @error('password') border-red-400 @enderror">
                            <i class="fas fa-key absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                            <button type="button" @click="showNew = !showNew"
                                    class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-blue-600">
                                <i :class="showNew ? 'fas fa-eye-slash' : 'fas fa-eye'"></i>
                            </button>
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
                            <i class="fas fa-shield text-blue-600 mr-1"></i> Konfirmasi Password Baru *
                        </label>
                        <div class="relative">
                            <input :type="showConfirm ? 'text' : 'password'"
                                   name="password_confirmation"
                                   placeholder="Ulangi password baru"
                                   class="w-full px-4 py-3.5 pl-12 pr-12 border-2 border-gray-200
                                          rounded-xl focus:outline-none focus:border-blue-500
                                          focus:ring-4 focus:ring-blue-100 transition-all
                                          bg-gray-50 focus:bg-white">
                            <i class="fas fa-shield absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                            <button type="button" @click="showConfirm = !showConfirm"
                                    class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-blue-600">
                                <i :class="showConfirm ? 'fas fa-eye-slash' : 'fas fa-eye'"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Tips -->
                    <div class="bg-blue-50 rounded-2xl p-4 border border-blue-100">
                        <p class="text-xs font-bold text-blue-700 mb-2">
                            <i class="fas fa-shield-halved mr-1"></i> Tips Password Aman:
                        </p>
                        <ul class="text-xs text-blue-600 space-y-1">
                            <li><i class="fas fa-check text-green-500 mr-1"></i>Minimal 8 karakter</li>
                            <li><i class="fas fa-check text-green-500 mr-1"></i>Kombinasi huruf & angka</li>
                            <li><i class="fas fa-check text-green-500 mr-1"></i>Jangan gunakan info pribadi</li>
                        </ul>
                    </div>

                    @if(session('success'))
                    <div class="bg-green-50 border border-green-200 rounded-2xl p-4 flex items-center gap-3">
                        <i class="fas fa-circle-check text-green-500"></i>
                        <p class="text-green-700 font-medium">{{ session('success') }}</p>
                    </div>
                    @endif

                    <button type="submit"
                            class="w-full flex items-center justify-center gap-2 bg-gradient-to-r
                                   from-blue-600 to-blue-700 text-white py-4 rounded-xl font-bold
                                   hover:from-blue-700 hover:to-blue-800 transition-all shadow-lg
                                   shadow-blue-200 hover:-translate-y-0.5">
                        <i class="fas fa-lock"></i>
                        Ubah Password Sekarang
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
function previewAvatar(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const preview = document.getElementById('avatarPreview');
            preview.innerHTML = `<img src="${e.target.result}" class="w-full h-full object-cover">`;
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endpush
@endsection