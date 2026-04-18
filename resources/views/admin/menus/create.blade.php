@extends('layouts.admin')
@section('title', 'Tambah Menu Baru')
@section('page-title', 'Tambah Menu')

@section('content')

<div class="max-w-3xl mx-auto">
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="bg-gradient-to-r from-blue-600 to-blue-700 p-6 text-white">
            <h2 class="text-xl font-black flex items-center gap-2">
                <i class="fas fa-plus-circle"></i> Tambah Menu Baru
            </h2>
            <p class="text-blue-200 text-sm mt-1">Lengkapi informasi menu di bawah ini</p>
        </div>

        <form action="{{ route('admin.menus.store') }}" method="POST"
              enctype="multipart/form-data" class="p-8">
            @csrf

            <!-- Image Upload -->
            <div class="mb-8">
                <label class="block text-sm font-bold text-gray-700 mb-3">
                    <i class="fas fa-image text-blue-600 mr-1"></i> Foto Menu
                </label>
                <div class="border-2 border-dashed border-gray-300 rounded-2xl p-8 text-center
                            hover:border-blue-400 transition-colors cursor-pointer relative
                            hover:bg-blue-50 group" onclick="document.getElementById('imageInput').click()">
                    <div id="imagePreviewContainer" class="hidden mb-4">
                        <img id="imagePreview" src="" alt=""
                             class="max-h-48 mx-auto rounded-xl object-cover shadow-lg">
                    </div>
                    <div id="uploadPlaceholder">
                        <div class="w-16 h-16 bg-blue-100 rounded-2xl flex items-center justify-center
                                    mx-auto mb-3 group-hover:bg-blue-200 transition-colors">
                            <i class="fas fa-cloud-upload-alt text-blue-600 text-2xl"></i>
                        </div>
                        <p class="text-gray-600 font-semibold mb-1">Klik untuk upload foto</p>
                        <p class="text-gray-400 text-sm">JPG, PNG, WebP • Max 2MB</p>
                    </div>
                    <input type="file" id="imageInput" name="image" accept="image/*"
                           class="hidden" onchange="previewImage(this)">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <!-- Name -->
                <div class="sm:col-span-2">
                    <label class="block text-sm font-bold text-gray-700 mb-2">
                        <i class="fas fa-utensils text-blue-600 mr-1"></i> Nama Menu *
                    </label>
                    <input type="text" name="name" value="{{ old('name') }}"
                           placeholder="Contoh: Nasi Goreng Spesial"
                           class="w-full px-4 py-3.5 border-2 border-gray-200 rounded-xl focus:outline-none
                                  focus:border-blue-500 focus:ring-4 focus:ring-blue-100 transition-all
                                  bg-gray-50 focus:bg-white @error('name') border-red-400 @enderror">
                    @error('name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <!-- Category -->
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">
                        <i class="fas fa-list text-blue-600 mr-1"></i> Kategori *
                    </label>
                    <select name="category_id"
                            class="w-full px-4 py-3.5 border-2 border-gray-200 rounded-xl focus:outline-none
                                   focus:border-blue-500 focus:ring-4 focus:ring-blue-100 transition-all
                                   bg-gray-50 focus:bg-white @error('category_id') border-red-400 @enderror">
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->icon }} {{ $cat->name }}
                        </option>
                        @endforeach
                    </select>
                    @error('category_id')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <!-- Type -->
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">
                        <i class="fas fa-tag text-blue-600 mr-1"></i> Tipe Menu *
                    </label>
                    <select name="type"
                            class="w-full px-4 py-3.5 border-2 border-gray-200 rounded-xl focus:outline-none
                                   focus:border-blue-500 focus:ring-4 focus:ring-blue-100 transition-all
                                   bg-gray-50 focus:bg-white">
                        <option value="food" {{ old('type') === 'food' ? 'selected' : '' }}>🍽️ Makanan</option>
                        <option value="drink" {{ old('type') === 'drink' ? 'selected' : '' }}>🥤 Minuman</option>
                    </select>
                </div>

                <!-- Price -->
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">
                        <i class="fas fa-money-bill text-blue-600 mr-1"></i> Harga (Rp) *
                    </label>
                    <div class="relative">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 font-semibold text-sm">Rp</span>
                        <input type="number" name="price" value="{{ old('price') }}"
                               placeholder="25000" min="0"
                               class="w-full pl-12 pr-4 py-3.5 border-2 border-gray-200 rounded-xl
                                      focus:outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-100
                                      transition-all bg-gray-50 focus:bg-white
                                      @error('price') border-red-400 @enderror">
                    </div>
                    @error('price')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <!-- Stock -->
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">
                        <i class="fas fa-box text-blue-600 mr-1"></i> Stok *
                    </label>
                    <input type="number" name="stock" value="{{ old('stock', 999) }}"
                           placeholder="999" min="0"
                           class="w-full px-4 py-3.5 border-2 border-gray-200 rounded-xl focus:outline-none
                                  focus:border-blue-500 focus:ring-4 focus:ring-blue-100 transition-all
                                  bg-gray-50 focus:bg-white">
                </div>

                <!-- Description -->
                <div class="sm:col-span-2">
                    <label class="block text-sm font-bold text-gray-700 mb-2">
                        <i class="fas fa-align-left text-blue-600 mr-1"></i> Deskripsi
                    </label>
                    <textarea name="description" rows="3"
                              placeholder="Deskripsi singkat menu..."
                              class="w-full px-4 py-3.5 border-2 border-gray-200 rounded-xl focus:outline-none
                                     focus:border-blue-500 focus:ring-4 focus:ring-blue-100 transition-all
                                     bg-gray-50 focus:bg-white resize-none">{{ old('description') }}</textarea>
                </div>

                <!-- Toggles -->
                <div class="sm:col-span-2">
                    <label class="block text-sm font-bold text-gray-700 mb-3">Pengaturan Menu</label>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <!-- Available Toggle -->
                        <label class="flex items-center justify-between p-4 bg-gray-50 rounded-xl
                                      border-2 border-gray-200 hover:border-blue-300 cursor-pointer
                                      transition-all group" x-data="{ checked: true }">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 bg-green-100 rounded-xl flex items-center
                                            justify-center group-hover:bg-green-200 transition-colors">
                                    <i class="fas fa-check-circle text-green-600"></i>
                                </div>
                                <div>
                                    <p class="font-semibold text-gray-800 text-sm">Menu Tersedia</p>
                                    <p class="text-gray-400 text-xs">Tampilkan di halaman menu</p>
                                </div>
                            </div>
                            <div @click="checked = !checked"
                                 :class="checked ? 'bg-green-500' : 'bg-gray-300'"
                                 class="w-12 h-6 rounded-full transition-all relative cursor-pointer">
                                <div :class="checked ? 'translate-x-6' : 'translate-x-1'"
                                     class="w-4 h-4 bg-white rounded-full absolute top-1 transition-all shadow-sm">
                                </div>
                                <input type="checkbox" name="is_available" class="hidden"
                                       :checked="checked" x-effect="$el.checked = checked">
                            </div>
                        </label>

                        <!-- Recommended Toggle -->
                        <label class="flex items-center justify-between p-4 bg-gray-50 rounded-xl
                                      border-2 border-gray-200 hover:border-blue-300 cursor-pointer
                                      transition-all group" x-data="{ checked: false }">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 bg-yellow-100 rounded-xl flex items-center
                                            justify-center group-hover:bg-yellow-200 transition-colors">
                                    <i class="fas fa-star text-yellow-500"></i>
                                </div>
                                <div>
                                    <p class="font-semibold text-gray-800 text-sm">Rekomendasi</p>
                                    <p class="text-gray-400 text-xs">Tampilkan di halaman utama</p>
                                </div>
                            </div>
                            <div @click="checked = !checked"
                                 :class="checked ? 'bg-yellow-400' : 'bg-gray-300'"
                                 class="w-12 h-6 rounded-full transition-all relative cursor-pointer">
                                <div :class="checked ? 'translate-x-6' : 'translate-x-1'"
                                     class="w-4 h-4 bg-white rounded-full absolute top-1 transition-all shadow-sm">
                                </div>
                                <input type="checkbox" name="is_recommended" class="hidden"
                                       :checked="checked" x-effect="$el.checked = checked">
                            </div>
                        </label>
                    </div>
                </div>
            </div>

            <!-- Submit -->
            <div class="flex justify-end gap-4 mt-8 pt-6 border-t border-gray-100">
                <a href="{{ route('admin.menus') }}"
                   class="px-6 py-3 border-2 border-gray-200 text-gray-600 rounded-xl font-semibold
                          hover:border-gray-300 hover:bg-gray-50 transition-all flex items-center gap-2">
                    <i class="fas fa-arrow-left text-xs"></i> Batal
                </a>
                <button type="submit"
                        class="px-8 py-3 bg-gradient-to-r from-blue-600 to-blue-700 text-white
                               rounded-xl font-bold hover:from-blue-700 hover:to-blue-800 transition-all
                               shadow-lg shadow-blue-200 flex items-center gap-2">
                    <i class="fas fa-save"></i> Simpan Menu
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function previewImage(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('imagePreview').src = e.target.result;
            document.getElementById('imagePreviewContainer').classList.remove('hidden');
            document.getElementById('uploadPlaceholder').classList.add('hidden');
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endpush
@endsection