@extends('layouts.admin')
@section('title', 'Kelola Kategori')
@section('page-title', 'Kelola Kategori')

@section('content')

<div class="flex justify-between items-center mb-6">
    <div>
        <h2 class="text-xl font-black text-gray-900">Daftar Kategori</h2>
        <p class="text-gray-500 text-sm">{{ $categories->count() }} kategori tersedia</p>
    </div>
    <button onclick="openModal('addModal')"
            class="flex items-center gap-2 bg-gradient-to-r from-blue-600 to-blue-700 text-white
                   px-6 py-3 rounded-xl font-bold hover:from-blue-700 hover:to-blue-800 transition-all
                   shadow-lg shadow-blue-200">
        <i class="fas fa-plus"></i> Tambah Kategori
    </button>
</div>

<!-- Categories Grid -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
    @foreach($categories as $category)
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 hover:shadow-lg transition-all group">
        <div class="flex items-center gap-4 mb-4">
            <div class="w-16 h-16 bg-blue-50 group-hover:bg-blue-100 rounded-2xl flex items-center
                        justify-center text-3xl transition-colors">
                {{ $category->icon ?? '🍽️' }}
            </div>
            <div class="flex-1 min-w-0">
                <h3 class="font-black text-gray-900 text-lg">{{ $category->name }}</h3>
                <p class="text-gray-400 text-sm truncate">{{ $category->description ?? 'Tidak ada deskripsi' }}</p>
            </div>
        </div>

        <div class="flex items-center justify-between mb-4">
            <div class="flex items-center gap-2">
                <span class="text-xs px-2.5 py-1 rounded-lg font-semibold
                             {{ $category->is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                    {{ $category->is_active ? '✅ Aktif' : '❌ Nonaktif' }}
                </span>
                <span class="text-xs bg-blue-100 text-blue-700 px-2.5 py-1 rounded-lg font-semibold">
                    {{ $category->menus_count }} Menu
                </span>
            </div>
            <span class="text-xs text-gray-400">Urutan: {{ $category->order }}</span>
        </div>

        <div class="flex gap-2 pt-4 border-t border-gray-100">
            <button onclick="openEditModal({{ $category->id }}, '{{ addslashes($category->name) }}',
                            '{{ addslashes($category->description) }}', '{{ $category->icon }}',
                            {{ $category->order }}, {{ $category->is_active ? 'true' : 'false' }})"
                    class="flex-1 flex items-center justify-center gap-1.5 bg-blue-50 text-blue-700
                           py-2.5 rounded-xl text-sm font-semibold hover:bg-blue-600 hover:text-white transition-all">
                <i class="fas fa-pen text-xs"></i> Edit
            </button>
            <button onclick="deleteCategory({{ $category->id }}, '{{ addslashes($category->name) }}',
                            {{ $category->menus_count }})"
                    class="flex-1 flex items-center justify-center gap-1.5 bg-red-50 text-red-600
                           py-2.5 rounded-xl text-sm font-semibold hover:bg-red-600 hover:text-white transition-all">
                <i class="fas fa-trash text-xs"></i> Hapus
            </button>
        </div>
    </div>
    @endforeach
</div>

<!-- ADD MODAL -->
<div id="addModal" class="fixed inset-0 z-50 hidden flex items-center justify-center p-4">
    <div class="absolute inset-0 bg-black/50 backdrop-blur-sm" onclick="closeModal('addModal')"></div>
    <div class="relative bg-white rounded-3xl shadow-2xl w-full max-w-md z-10 overflow-hidden">
        <div class="bg-gradient-to-r from-blue-600 to-blue-700 p-6 text-white">
            <h3 class="text-xl font-black">Tambah Kategori Baru</h3>
        </div>
        <form action="{{ route('admin.categories.store') }}" method="POST" class="p-6 space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Nama Kategori *</label>
                <input type="text" name="name" required placeholder="Contoh: Makanan Berat"
                       class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:outline-none
                              focus:border-blue-500 focus:ring-4 focus:ring-blue-100 transition-all bg-gray-50 focus:bg-white">
            </div>
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Icon (Emoji)</label>
                <input type="text" name="icon" placeholder="🍽️" maxlength="10"
                       class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:outline-none
                              focus:border-blue-500 focus:ring-4 focus:ring-blue-100 transition-all bg-gray-50 focus:bg-white text-2xl">
            </div>
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Deskripsi</label>
                <textarea name="description" rows="2" placeholder="Deskripsi singkat kategori..."
                          class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:outline-none
                                 focus:border-blue-500 focus:ring-4 focus:ring-blue-100 transition-all
                                 bg-gray-50 focus:bg-white resize-none"></textarea>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Urutan</label>
                    <input type="number" name="order" value="0" min="0"
                           class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:outline-none
                                  focus:border-blue-500 bg-gray-50 focus:bg-white transition-all">
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Status</label>
                    <label class="flex items-center gap-2 mt-3 cursor-pointer">
                        <input type="checkbox" name="is_active" checked
                               class="w-5 h-5 rounded text-blue-600">
                        <span class="text-sm text-gray-700 font-medium">Aktif</span>
                    </label>
                </div>
            </div>
            <div class="flex gap-3 pt-4 border-t border-gray-100">
                <button type="button" onclick="closeModal('addModal')"
                        class="flex-1 py-3 border-2 border-gray-200 text-gray-600 rounded-xl font-semibold hover:bg-gray-50">
                    Batal
                </button>
                <button type="submit"
                        class="flex-1 py-3 bg-blue-600 text-white rounded-xl font-bold hover:bg-blue-700 transition-all">
                    <i class="fas fa-save mr-1"></i> Simpan
                </button>
            </div>
        </form>
    </div>
</div>

<!-- EDIT MODAL -->
<div id="editModal" class="fixed inset-0 z-50 hidden flex items-center justify-center p-4">
    <div class="absolute inset-0 bg-black/50 backdrop-blur-sm" onclick="closeModal('editModal')"></div>
    <div class="relative bg-white rounded-3xl shadow-2xl w-full max-w-md z-10 overflow-hidden">
        <div class="bg-gradient-to-r from-blue-600 to-blue-700 p-6 text-white">
            <h3 class="text-xl font-black">Edit Kategori</h3>
        </div>
        <form id="editForm" method="POST" class="p-6 space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Nama Kategori *</label>
                <input type="text" name="name" id="editName" required
                       class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:outline-none
                              focus:border-blue-500 focus:ring-4 focus:ring-blue-100 transition-all bg-gray-50 focus:bg-white">
            </div>
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Icon (Emoji)</label>
                <input type="text" name="icon" id="editIcon" maxlength="10"
                       class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:outline-none
                              focus:border-blue-500 bg-gray-50 focus:bg-white transition-all text-2xl">
            </div>
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Deskripsi</label>
                <textarea name="description" id="editDescription" rows="2"
                          class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:outline-none
                                 focus:border-blue-500 bg-gray-50 focus:bg-white transition-all resize-none"></textarea>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Urutan</label>
                    <input type="number" name="order" id="editOrder" min="0"
                           class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:outline-none
                                  focus:border-blue-500 bg-gray-50 focus:bg-white transition-all">
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Status</label>
                    <label class="flex items-center gap-2 mt-3 cursor-pointer">
                        <input type="checkbox" name="is_active" id="editActive"
                               class="w-5 h-5 rounded text-blue-600">
                        <span class="text-sm text-gray-700 font-medium">Aktif</span>
                    </label>
                </div>
            </div>
            <div class="flex gap-3 pt-4 border-t border-gray-100">
                <button type="button" onclick="closeModal('editModal')"
                        class="flex-1 py-3 border-2 border-gray-200 text-gray-600 rounded-xl font-semibold hover:bg-gray-50">
                    Batal
                </button>
                <button type="submit"
                        class="flex-1 py-3 bg-blue-600 text-white rounded-xl font-bold hover:bg-blue-700 transition-all">
                    <i class="fas fa-save mr-1"></i> Simpan
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function openModal(id) {
    document.getElementById(id).classList.remove('hidden');
    document.body.style.overflow = 'hidden';
}
function closeModal(id) {
    document.getElementById(id).classList.add('hidden');
    document.body.style.overflow = '';
}
function openEditModal(id, name, desc, icon, order, isActive) {
    document.getElementById('editForm').action = `/admin/categories/${id}`;
    document.getElementById('editName').value = name;
    document.getElementById('editDescription').value = desc;
    document.getElementById('editIcon').value = icon;
    document.getElementById('editOrder').value = order;
    document.getElementById('editActive').checked = isActive;
    openModal('editModal');
}
async function deleteCategory(id, name, menuCount) {
    if (menuCount > 0) {
        showToast(`Kategori "${name}" memiliki ${menuCount} menu, tidak bisa dihapus!`, 'error');
        return;
    }
    if (!confirm(`Hapus kategori "${name}"?`)) return;
    try {
        const response = await fetch(`/admin/categories/${id}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Content-Type': 'application/json'
            }
        });
        const data = await response.json();
        if (data.success) {
            showToast(data.message, 'success');
            setTimeout(() => location.reload(), 800);
        } else {
            showToast(data.message, 'error');
        }
    } catch(e) {
        showToast('Terjadi kesalahan!', 'error');
    }
}
</script>
@endpush
@endsection