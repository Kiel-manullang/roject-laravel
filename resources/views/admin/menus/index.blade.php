@extends('layouts.admin')
@section('title', 'Kelola Menu')
@section('page-title', 'Kelola Menu')

@section('content')

<!-- Header Actions -->
<div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 mb-6">
    <div>
        <h2 class="text-xl font-black text-gray-900">Daftar Menu</h2>
        <p class="text-gray-500 text-sm">Total {{ $menus->total() }} menu tersedia</p>
    </div>
    <a href="{{ route('admin.menus.create') }}"
       class="flex items-center gap-2 bg-gradient-to-r from-blue-600 to-blue-700 text-white
              px-6 py-3 rounded-xl font-bold hover:from-blue-700 hover:to-blue-800 transition-all
              shadow-lg shadow-blue-200 hover:-translate-y-0.5">
        <i class="fas fa-plus"></i>
        Tambah Menu Baru
    </a>
</div>

<!-- Filter -->
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4 mb-6">
    <form method="GET" class="flex flex-wrap gap-3">
        <div class="flex-1 min-w-48 relative">
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Cari nama menu..."
                   class="w-full pl-10 pr-4 py-2.5 border-2 border-gray-200 rounded-xl text-sm
                          focus:outline-none focus:border-blue-500 bg-gray-50 focus:bg-white transition-all">
            <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
        </div>
        <select name="category_id"
                class="px-4 py-2.5 border-2 border-gray-200 rounded-xl text-sm focus:outline-none
                       focus:border-blue-500 bg-gray-50 text-gray-700">
            <option value="">Semua Kategori</option>
            @foreach($categories as $cat)
            <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>
                {{ $cat->icon }} {{ $cat->name }}
            </option>
            @endforeach
        </select>
        <select name="type"
                class="px-4 py-2.5 border-2 border-gray-200 rounded-xl text-sm focus:outline-none
                       focus:border-blue-500 bg-gray-50 text-gray-700">
            <option value="">Semua Tipe</option>
            <option value="food" {{ request('type') === 'food' ? 'selected' : '' }}>🍽️ Makanan</option>
            <option value="drink" {{ request('type') === 'drink' ? 'selected' : '' }}>🥤 Minuman</option>
        </select>
        <button type="submit"
                class="px-5 py-2.5 bg-blue-600 text-white rounded-xl text-sm font-semibold
                       hover:bg-blue-700 transition-all flex items-center gap-2">
            <i class="fas fa-filter text-xs"></i> Filter
        </button>
        @if(request()->hasAny(['search','category_id','type']))
        <a href="{{ route('admin.menus') }}"
           class="px-5 py-2.5 border-2 border-gray-200 text-gray-600 rounded-xl text-sm
                  font-semibold hover:bg-gray-50 transition-all">
            <i class="fas fa-rotate-left text-xs"></i> Reset
        </a>
        @endif
    </form>
</div>

<!-- Menus Grid -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">
    @forelse($menus as $menu)
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden
                hover:shadow-lg transition-all group">
        <!-- Image -->
        <div class="relative h-44 overflow-hidden">
            <img src="{{ $menu->getImageUrl() }}" alt="{{ $menu->name }}"
                 class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
            <div class="absolute top-3 left-3 flex flex-col gap-1.5">
                <span class="bg-white/90 text-gray-700 text-xs px-2 py-1 rounded-lg font-semibold shadow-sm">
                    {{ $menu->category->icon ?? '' }} {{ $menu->category->name }}
                </span>
                @if($menu->is_recommended)
                <span class="bg-yellow-400 text-yellow-900 text-xs px-2 py-1 rounded-lg font-bold">
                    ⭐ Rekomendasi
                </span>
                @endif
            </div>
            <div class="absolute top-3 right-3">
                <span class="text-xs px-2 py-1 rounded-lg font-bold shadow-sm
                             {{ $menu->is_available ? 'bg-green-500 text-white' : 'bg-red-500 text-white' }}">
                    {{ $menu->is_available ? '✅ Tersedia' : '❌ Habis' }}
                </span>
            </div>
        </div>

        <!-- Body -->
        <div class="p-4">
            <h3 class="font-bold text-gray-900 truncate mb-1">{{ $menu->name }}</h3>
            <p class="text-gray-400 text-xs mb-3 line-clamp-2">{{ $menu->description }}</p>

            <div class="flex items-center justify-between mb-3">
                <div>
                    <p class="text-xl font-black text-blue-700">
                        Rp {{ number_format($menu->price, 0, ',', '.') }}
                    </p>
                    <div class="flex items-center gap-1 mt-0.5">
                        @for($i = 1; $i <= 5; $i++)
                            <i class="fas fa-star text-xs {{ $i <= round($menu->rating) ? 'text-yellow-400' : 'text-gray-200' }}"></i>
                        @endfor
                        <span class="text-xs text-gray-400 ml-1">({{ $menu->total_reviews }})</span>
                    </div>
                </div>
                <div class="text-right">
                    <span class="text-xs bg-orange-100 text-orange-700 px-2 py-1 rounded-lg font-semibold">
                        🔥 {{ number_format($menu->total_sold) }}x
                    </span>
                </div>
            </div>

            <!-- Actions -->
            <div class="flex gap-2 pt-3 border-t border-gray-100">
                <a href="{{ route('admin.menus.edit', $menu->id) }}"
                   class="flex-1 flex items-center justify-center gap-1.5 bg-blue-50 text-blue-700
                          py-2.5 rounded-xl text-sm font-semibold hover:bg-blue-600 hover:text-white
                          transition-all">
                    <i class="fas fa-pen text-xs"></i> Edit
                </a>
                <button onclick="deleteMenu({{ $menu->id }}, '{{ addslashes($menu->name) }}')"
                        class="flex-1 flex items-center justify-center gap-1.5 bg-red-50 text-red-600
                               py-2.5 rounded-xl text-sm font-semibold hover:bg-red-600 hover:text-white
                               transition-all">
                    <i class="fas fa-trash text-xs"></i> Hapus
                </button>
            </div>
        </div>
    </div>
    @empty
    <div class="col-span-full text-center py-20">
        <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
            <i class="fas fa-utensils text-3xl text-gray-300"></i>
        </div>
        <p class="text-gray-500 font-medium mb-4">Belum ada menu</p>
        <a href="{{ route('admin.menus.create') }}"
           class="inline-flex items-center gap-2 bg-blue-600 text-white px-6 py-3 rounded-xl
                  font-bold hover:bg-blue-700 transition-all">
            <i class="fas fa-plus"></i> Tambah Menu Pertama
        </a>
    </div>
    @endforelse
</div>

<!-- Pagination -->
@if($menus->hasPages())
<div class="mt-8 flex justify-center gap-2">
    @if(!$menus->onFirstPage())
    <a href="{{ $menus->previousPageUrl() }}"
       class="w-10 h-10 flex items-center justify-center rounded-xl bg-white border border-gray-200
              text-gray-600 hover:bg-blue-50 hover:border-blue-300 hover:text-blue-600 transition-all">
        <i class="fas fa-chevron-left text-sm"></i>
    </a>
    @endif
    @foreach($menus->getUrlRange(1, $menus->lastPage()) as $page => $url)
    @if($page == $menus->currentPage())
    <span class="w-10 h-10 flex items-center justify-center rounded-xl bg-blue-600 text-white font-bold">{{ $page }}</span>
    @else
    <a href="{{ $url }}"
       class="w-10 h-10 flex items-center justify-center rounded-xl bg-white border border-gray-200
              text-gray-600 hover:bg-blue-50 hover:border-blue-300 hover:text-blue-600 transition-all">
        {{ $page }}
    </a>
    @endif
    @endforeach
    @if($menus->hasMorePages())
    <a href="{{ $menus->nextPageUrl() }}"
       class="w-10 h-10 flex items-center justify-center rounded-xl bg-white border border-gray-200
              text-gray-600 hover:bg-blue-50 hover:border-blue-300 hover:text-blue-600 transition-all">
        <i class="fas fa-chevron-right text-sm"></i>
    </a>
    @endif
</div>
@endif

@push('scripts')
<script>
async function deleteMenu(id, name) {
    if (!confirm(`Hapus menu "${name}"? Data tidak bisa dikembalikan!`)) return;
    try {
        const response = await fetch(`/admin/menus/${id}`, {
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