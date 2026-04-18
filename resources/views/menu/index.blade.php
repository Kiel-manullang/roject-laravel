@extends('layouts.app')

@section('title', 'Menu - Makan Yuk! Restoran Horas')

@section('content')

<!-- Page Header -->
<div class="bg-gradient-to-r from-blue-700 via-blue-600 to-blue-800 py-16">
    <div class="max-w-7xl mx-auto px-4">
        <div class="text-center text-white">
            <h1 class="text-4xl lg:text-5xl font-black mb-4">
                Menu <span class="text-yellow-400">Restoran Horas</span>
            </h1>
            <p class="text-blue-200 text-lg max-w-xl mx-auto">
                Temukan makanan & minuman favoritmu dari menu pilihan chef terbaik kami
            </p>
        </div>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 py-10" x-data="menuPage()">

    <div class="flex flex-col lg:flex-row gap-8">

        <!-- SIDEBAR FILTER -->
        <aside class="w-full lg:w-72 flex-shrink-0">
            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-6 sticky top-24">

                <!-- Search -->
                <div class="mb-6">
                    <label class="block text-sm font-bold text-gray-700 mb-3">
                        <i class="fas fa-search text-blue-600 mr-2"></i>Cari Menu
                    </label>
                    <form action="{{ route('menu.index') }}" method="GET" id="searchForm">
                        <div class="relative">
                            <input type="text"
                                   name="search"
                                   value="{{ request('search') }}"
                                   placeholder="Nama menu..."
                                   class="w-full pl-10 pr-4 py-3 border-2 border-gray-200 rounded-xl
                                          focus:outline-none focus:border-blue-500 focus:ring-4
                                          focus:ring-blue-100 transition-all text-sm bg-gray-50 focus:bg-white">
                            <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                        </div>
                        <input type="hidden" name="category" value="{{ request('category') }}">
                        <input type="hidden" name="type" value="{{ request('type') }}">
                        <input type="hidden" name="sort" value="{{ request('sort') }}">
                    </form>
                </div>

                <!-- Kategori -->
                <div class="mb-6">
                    <label class="block text-sm font-bold text-gray-700 mb-3">
                        <i class="fas fa-list text-blue-600 mr-2"></i>Kategori
                    </label>
                    <div class="space-y-2">
                        <a href="{{ route('menu.index', array_merge(request()->except('category', 'page'), ['category' => ''])) }}"
                           class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all text-sm font-medium
                                  {{ !request('category') ? 'bg-blue-600 text-white shadow-lg shadow-blue-200' : 'hover:bg-gray-50 text-gray-700' }}">
                            <span class="text-lg">🍽️</span>
                            <span>Semua Menu</span>
                            <span class="ml-auto text-xs {{ !request('category') ? 'bg-blue-500 text-white' : 'bg-gray-100 text-gray-500' }} px-2 py-0.5 rounded-full">
                                {{ $menus->total() }}
                            </span>
                        </a>

                        @foreach($categories as $cat)
                        <a href="{{ route('menu.index', array_merge(request()->except('category', 'page'), ['category' => $cat->slug])) }}"
                           class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all text-sm font-medium
                                  {{ request('category') === $cat->slug ? 'bg-blue-600 text-white shadow-lg shadow-blue-200' : 'hover:bg-gray-50 text-gray-700' }}">
                            <span class="text-lg">{{ $cat->icon ?? '🍽️' }}</span>
                            <span>{{ $cat->name }}</span>
                            <span class="ml-auto text-xs {{ request('category') === $cat->slug ? 'bg-blue-500 text-white' : 'bg-gray-100 text-gray-500' }} px-2 py-0.5 rounded-full">
                                {{ $cat->menus()->where('is_available', true)->count() }}
                            </span>
                        </a>
                        @endforeach
                    </div>
                </div>

                <!-- Tipe Menu -->
                <div class="mb-6">
                    <label class="block text-sm font-bold text-gray-700 mb-3">
                        <i class="fas fa-filter text-blue-600 mr-2"></i>Tipe Menu
                    </label>
                    <div class="grid grid-cols-3 gap-2">
                        <a href="{{ route('menu.index', array_merge(request()->except('type', 'page'), ['type' => ''])) }}"
                           class="text-center py-2 px-3 rounded-xl text-xs font-semibold transition-all
                                  {{ !request('type') ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                            Semua
                        </a>
                        <a href="{{ route('menu.index', array_merge(request()->except('type', 'page'), ['type' => 'food'])) }}"
                           class="text-center py-2 px-3 rounded-xl text-xs font-semibold transition-all
                                  {{ request('type') === 'food' ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                            🍽️ Makan
                        </a>
                        <a href="{{ route('menu.index', array_merge(request()->except('type', 'page'), ['type' => 'drink'])) }}"
                           class="text-center py-2 px-3 rounded-xl text-xs font-semibold transition-all
                                  {{ request('type') === 'drink' ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                            🥤 Minum
                        </a>
                    </div>
                </div>

                <!-- Sort -->
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-3">
                        <i class="fas fa-sort text-blue-600 mr-2"></i>Urutkan
                    </label>
                    <div class="space-y-2">
                        @foreach([
                            ['value' => '', 'label' => '✨ Default'],
                            ['value' => 'popular', 'label' => '🔥 Terpopuler'],
                            ['value' => 'rating', 'label' => '⭐ Rating Tertinggi'],
                            ['value' => 'price_low', 'label' => '💰 Harga Terendah'],
                            ['value' => 'price_high', 'label' => '💎 Harga Tertinggi'],
                        ] as $sort)
                        <a href="{{ route('menu.index', array_merge(request()->except('sort', 'page'), ['sort' => $sort['value']])) }}"
                           class="flex items-center gap-2 px-3 py-2 rounded-xl text-sm transition-all
                                  {{ request('sort') === $sort['value'] ? 'bg-blue-50 text-blue-700 font-semibold' : 'text-gray-600 hover:bg-gray-50' }}">
                            {{ $sort['label'] }}
                            @if(request('sort') === $sort['value'])
                            <i class="fas fa-check ml-auto text-blue-600 text-xs"></i>
                            @endif
                        </a>
                        @endforeach
                    </div>
                </div>

                <!-- Reset Filter -->
                @if(request()->hasAny(['search', 'category', 'type', 'sort']))
                <div class="mt-6 pt-6 border-t border-gray-100">
                    <a href="{{ route('menu.index') }}"
                       class="w-full flex items-center justify-center gap-2 bg-red-50 text-red-600
                              py-2.5 rounded-xl font-semibold text-sm hover:bg-red-100 transition-colors">
                        <i class="fas fa-rotate-left"></i>
                        Reset Filter
                    </a>
                </div>
                @endif
            </div>
        </aside>

        <!-- MAIN CONTENT -->
        <div class="flex-1">

            <!-- Result Info & View Toggle -->
            <div class="flex items-center justify-between mb-6">
                <p class="text-gray-600 text-sm">
                    Menampilkan <strong class="text-blue-700">{{ $menus->total() }}</strong> menu
                    @if(request('search'))
                        untuk "<strong>{{ request('search') }}</strong>"
                    @endif
                </p>

                <!-- View Mode -->
                <div class="flex items-center gap-2 bg-gray-100 rounded-xl p-1">
                    <button @click="viewMode = 'grid'"
                            :class="viewMode === 'grid' ? 'bg-white shadow text-blue-600' : 'text-gray-500'"
                            class="p-2 rounded-lg transition-all">
                        <i class="fas fa-grid-2 text-sm"></i>
                    </button>
                    <button @click="viewMode = 'list'"
                            :class="viewMode === 'list' ? 'bg-white shadow text-blue-600' : 'text-gray-500'"
                            class="p-2 rounded-lg transition-all">
                        <i class="fas fa-list text-sm"></i>
                    </button>
                </div>
            </div>

            <!-- GRID VIEW -->
            <div x-show="viewMode === 'grid'"
                 class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-6">
                @forelse($menus as $menu)
                <div class="menu-card bg-white rounded-3xl shadow-sm hover:shadow-2xl border border-gray-100
                            overflow-hidden group transition-all">
                    <!-- Image -->
                    <div class="relative overflow-hidden h-52">
                        <img src="{{ $menu->getImageUrl() }}"
                             alt="{{ $menu->name }}"
                             class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">

                        <div class="absolute top-3 left-3 flex flex-col gap-1.5">
                            @if($menu->is_recommended)
                            <span class="bg-yellow-400 text-yellow-900 text-xs font-bold px-2.5 py-1 rounded-full shadow">
                                ⭐ Rekomendasi
                            </span>
                            @endif
                            @if(!$menu->is_available)
                            <span class="bg-red-500 text-white text-xs font-bold px-2.5 py-1 rounded-full">
                                Habis
                            </span>
                            @endif
                        </div>

                        <div class="absolute top-3 right-3">
                            <span class="bg-blue-600/90 text-white text-xs px-2.5 py-1 rounded-full font-medium">
                                {{ $menu->category->icon ?? '' }} {{ $menu->category->name }}
                            </span>
                        </div>

                        @auth
                        <button onclick="quickAdd({{ $menu->id }}, '{{ addslashes($menu->name) }}')"
                                class="absolute bottom-3 right-3 w-11 h-11 bg-blue-600 text-white rounded-2xl
                                       flex items-center justify-center shadow-lg
                                       opacity-0 group-hover:opacity-100 transition-all
                                       translate-y-2 group-hover:translate-y-0 hover:bg-blue-700 hover:scale-110">
                            <i class="fas fa-cart-plus"></i>
                        </button>
                        @endauth
                    </div>

                    <!-- Body -->
                    <div class="p-5">
                        <a href="{{ route('menu.show', $menu->slug) }}">
                            <h3 class="font-bold text-gray-900 text-lg mb-1 hover:text-blue-700 transition-colors line-clamp-1">
                                {{ $menu->name }}
                            </h3>
                        </a>
                        <p class="text-gray-500 text-sm mb-3 line-clamp-2">{{ $menu->description }}</p>

                        <!-- Rating & Sold -->
                        <div class="flex items-center justify-between mb-4">
                            <div class="flex items-center gap-1">
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="fas fa-star text-xs {{ $i <= round($menu->rating) ? 'text-yellow-400' : 'text-gray-200' }}"></i>
                                @endfor
                                <span class="text-xs text-gray-500 ml-1">{{ number_format($menu->rating, 1) }} ({{ $menu->total_reviews }})</span>
                            </div>
                            <span class="text-xs text-gray-400">
                                <i class="fas fa-fire text-orange-400"></i> {{ number_format($menu->total_sold) }}x
                            </span>
                        </div>

                        <!-- Price & Action -->
                        <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                            <div>
                                <p class="text-2xl font-black text-blue-700">
                                    Rp {{ number_format($menu->price, 0, ',', '.') }}
                                </p>
                            </div>

                            @if($menu->is_available)
                                @auth
                                <button onclick="openQuantityModal({{ $menu->id }}, '{{ addslashes($menu->name) }}', {{ $menu->price }})"
                                        class="flex items-center gap-2 bg-gradient-to-r from-blue-600 to-blue-700
                                               text-white px-4 py-2.5 rounded-xl font-semibold text-sm
                                               hover:from-blue-700 hover:to-blue-800 transition-all
                                               shadow-md shadow-blue-200 hover:shadow-lg hover:-translate-y-0.5">
                                    <i class="fas fa-cart-plus"></i> Pesan
                                </button>
                                @else
                                <a href="{{ route('login') }}"
                                   class="flex items-center gap-2 bg-blue-600 text-white px-4 py-2.5
                                          rounded-xl font-semibold text-sm hover:bg-blue-700 transition-all">
                                    <i class="fas fa-sign-in-alt"></i> Login
                                </a>
                                @endauth
                            @else
                                <span class="bg-gray-100 text-gray-500 px-4 py-2.5 rounded-xl text-sm font-semibold">
                                    Habis
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-span-full text-center py-20">
                    <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-utensils text-3xl text-gray-400"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-700 mb-2">Menu Tidak Ditemukan</h3>
                    <p class="text-gray-400 mb-6">Coba ubah filter atau kata kunci pencarian</p>
                    <a href="{{ route('menu.index') }}"
                       class="inline-flex items-center gap-2 bg-blue-600 text-white px-6 py-3 rounded-xl font-semibold hover:bg-blue-700">
                        <i class="fas fa-rotate-left"></i> Reset Filter
                    </a>
                </div>
                @endforelse
            </div>

            <!-- LIST VIEW -->
            <div x-show="viewMode === 'list'" class="space-y-4">
                @foreach($menus as $menu)
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden
                            flex items-center gap-5 p-4 hover:shadow-lg transition-all group">
                    <div class="w-28 h-28 rounded-2xl overflow-hidden flex-shrink-0">
                        <img src="{{ $menu->getImageUrl() }}" alt="{{ $menu->name }}"
                             class="w-full h-full object-cover group-hover:scale-110 transition-transform">
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="flex items-start gap-2 mb-1">
                            <a href="{{ route('menu.show', $menu->slug) }}">
                                <h3 class="font-bold text-gray-900 text-lg hover:text-blue-700 transition-colors">
                                    {{ $menu->name }}
                                </h3>
                            </a>
                            @if($menu->is_recommended)
                            <span class="bg-yellow-100 text-yellow-700 text-xs font-bold px-2 py-0.5 rounded-full flex-shrink-0">⭐</span>
                            @endif
                        </div>
                        <p class="text-gray-500 text-sm mb-2 line-clamp-1">{{ $menu->description }}</p>
                        <div class="flex items-center gap-3 text-xs text-gray-400">
                            <span class="flex items-center gap-1">
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="fas fa-star {{ $i <= round($menu->rating) ? 'text-yellow-400' : 'text-gray-200' }}"></i>
                                @endfor
                                {{ number_format($menu->rating, 1) }}
                            </span>
                            <span><i class="fas fa-fire text-orange-400"></i> {{ number_format($menu->total_sold) }}x terjual</span>
                            <span class="bg-blue-100 text-blue-700 px-2 py-0.5 rounded-full">{{ $menu->category->name }}</span>
                        </div>
                    </div>
                    <div class="text-right flex-shrink-0">
                        <p class="text-2xl font-black text-blue-700 mb-2">
                            Rp {{ number_format($menu->price, 0, ',', '.') }}
                        </p>
                        @if($menu->is_available)
                            @auth
                            <button onclick="openQuantityModal({{ $menu->id }}, '{{ addslashes($menu->name) }}', {{ $menu->price }})"
                                    class="bg-blue-600 text-white px-5 py-2.5 rounded-xl font-semibold text-sm hover:bg-blue-700 transition-all">
                                <i class="fas fa-cart-plus mr-1"></i> Pesan
                            </button>
                            @else
                            <a href="{{ route('login') }}"
                               class="bg-blue-600 text-white px-5 py-2.5 rounded-xl font-semibold text-sm hover:bg-blue-700 transition-all inline-block">
                                Login dulu
                            </a>
                            @endauth
                        @else
                        <span class="bg-gray-100 text-gray-500 px-5 py-2.5 rounded-xl text-sm font-semibold">Habis</span>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Pagination -->
            @if($menus->hasPages())
            <div class="mt-10 flex justify-center">
                <div class="flex items-center gap-2">
                    {{-- Previous --}}
                    @if($menus->onFirstPage())
                        <span class="w-10 h-10 flex items-center justify-center rounded-xl bg-gray-100 text-gray-400 cursor-not-allowed">
                            <i class="fas fa-chevron-left text-sm"></i>
                        </span>
                    @else
                        <a href="{{ $menus->previousPageUrl() }}"
                           class="w-10 h-10 flex items-center justify-center rounded-xl bg-white border border-gray-200 text-gray-600 hover:bg-blue-50 hover:border-blue-300 hover:text-blue-600 transition-all shadow-sm">
                            <i class="fas fa-chevron-left text-sm"></i>
                        </a>
                    @endif

                    {{-- Pages --}}
                    @foreach($menus->getUrlRange(1, $menus->lastPage()) as $page => $url)
                        @if($page == $menus->currentPage())
                            <span class="w-10 h-10 flex items-center justify-center rounded-xl bg-blue-600 text-white font-bold shadow-lg shadow-blue-200">
                                {{ $page }}
                            </span>
                        @else
                            <a href="{{ $url }}"
                               class="w-10 h-10 flex items-center justify-center rounded-xl bg-white border border-gray-200 text-gray-600 hover:bg-blue-50 hover:border-blue-300 hover:text-blue-600 transition-all shadow-sm">
                                {{ $page }}
                            </a>
                        @endif
                    @endforeach

                    {{-- Next --}}
                    @if($menus->hasMorePages())
                        <a href="{{ $menus->nextPageUrl() }}"
                           class="w-10 h-10 flex items-center justify-center rounded-xl bg-white border border-gray-200 text-gray-600 hover:bg-blue-50 hover:border-blue-300 hover:text-blue-600 transition-all shadow-sm">
                            <i class="fas fa-chevron-right text-sm"></i>
                        </a>
                    @else
                        <span class="w-10 h-10 flex items-center justify-center rounded-xl bg-gray-100 text-gray-400 cursor-not-allowed">
                            <i class="fas fa-chevron-right text-sm"></i>
                        </span>
                    @endif
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

<!-- ADD TO CART MODAL -->
@auth
<div id="quantityModal"
     class="fixed inset-0 z-50 flex items-end sm:items-center justify-center p-4 hidden"
     x-data="quantityModal()">

    <!-- Backdrop -->
    <div class="absolute inset-0 bg-black/50 backdrop-blur-sm" onclick="closeQuantityModal()"></div>

    <!-- Modal -->
    <div class="relative bg-white rounded-3xl shadow-2xl w-full max-w-md overflow-hidden z-10
                transform transition-all">

        <!-- Header -->
        <div class="bg-gradient-to-r from-blue-600 to-blue-700 p-6">
            <div class="flex items-center justify-between text-white">
                <div>
                    <p class="text-blue-200 text-xs mb-1">Tambah ke Keranjang</p>
                    <h3 class="font-bold text-xl" id="modalMenuName">Menu Name</h3>
                    <p class="text-yellow-400 font-black text-2xl mt-1" id="modalMenuPrice">Rp 0</p>
                </div>
                <button onclick="closeQuantityModal()"
                        class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center hover:bg-white/30 transition-colors">
                    <i class="fas fa-xmark"></i>
                </button>
            </div>
        </div>

        <div class="p-6 space-y-5">
            <!-- Quantity Selector -->
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-3">Jumlah Porsi</label>
                <div class="flex items-center gap-4">
                    <button onclick="changeQty(-1)"
                            class="w-12 h-12 bg-gray-100 rounded-xl flex items-center justify-center
                                   hover:bg-blue-100 hover:text-blue-700 transition-all text-xl font-bold">
                        −
                    </button>
                    <div class="flex-1 text-center">
                        <span id="qtyDisplay"
                              class="text-4xl font-black text-blue-700">1</span>
                        <p class="text-gray-400 text-xs mt-1">porsi</p>
                    </div>
                    <button onclick="changeQty(1)"
                            class="w-12 h-12 bg-gray-100 rounded-xl flex items-center justify-center
                                   hover:bg-blue-100 hover:text-blue-700 transition-all text-xl font-bold">
                        +
                    </button>
                </div>
                <input type="hidden" id="modalQty" value="1">
                <input type="hidden" id="modalMenuId" value="">
            </div>

            <!-- Notes -->
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">
                    Catatan Khusus <span class="text-gray-400 font-normal">(opsional)</span>
                </label>
                <textarea id="modalNotes"
                          placeholder="Contoh: tidak pedas, tambah nasi, dll..."
                          rows="3"
                          class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:outline-none
                                 focus:border-blue-500 focus:ring-4 focus:ring-blue-100 transition-all
                                 text-sm resize-none bg-gray-50 focus:bg-white"></textarea>
            </div>

            <!-- Subtotal -->
            <div class="bg-blue-50 rounded-2xl p-4 flex items-center justify-between">
                <span class="text-gray-600 font-medium">Total Harga:</span>
                <span id="modalSubtotal" class="text-2xl font-black text-blue-700">Rp 0</span>
            </div>

            <!-- Action Buttons -->
            <div class="grid grid-cols-2 gap-3">
                <button onclick="closeQuantityModal()"
                        class="py-3.5 rounded-xl border-2 border-gray-200 text-gray-600 font-semibold
                               hover:border-gray-300 hover:bg-gray-50 transition-all">
                    Batal
                </button>
                <button onclick="addToCart()"
                        id="addToCartBtn"
                        class="py-3.5 rounded-xl bg-gradient-to-r from-blue-600 to-blue-700 text-white
                               font-bold hover:from-blue-700 hover:to-blue-800 transition-all
                               shadow-lg shadow-blue-200 flex items-center justify-center gap-2">
                    <i class="fas fa-cart-plus"></i>
                    Tambah ke Keranjang
                </button>
            </div>
        </div>
    </div>
</div>
@endauth

@push('scripts')
<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('menuPage', () => ({
        viewMode: 'grid',
    }));

    Alpine.data('quantityModal', () => ({}));
});

let currentPrice = 0;
let currentQty = 1;

function openQuantityModal(menuId, menuName, price) {
    currentPrice = price;
    currentQty = 1;

    document.getElementById('modalMenuId').value = menuId;
    document.getElementById('modalMenuName').textContent = menuName;
    document.getElementById('modalMenuPrice').textContent = 'Rp ' + formatNum(price);
    document.getElementById('qtyDisplay').textContent = 1;
    document.getElementById('modalQty').value = 1;
    document.getElementById('modalSubtotal').textContent = 'Rp ' + formatNum(price);
    document.getElementById('modalNotes').value = '';
    document.getElementById('quantityModal').classList.remove('hidden');
    document.body.style.overflow = 'hidden';
}

function closeQuantityModal() {
    document.getElementById('quantityModal').classList.add('hidden');
    document.body.style.overflow = '';
}

function changeQty(delta) {
    currentQty = Math.max(1, Math.min(20, currentQty + delta));
    document.getElementById('qtyDisplay').textContent = currentQty;
    document.getElementById('modalQty').value = currentQty;
    document.getElementById('modalSubtotal').textContent = 'Rp ' + formatNum(currentPrice * currentQty);
}

function formatNum(n) {
    return new Intl.NumberFormat('id-ID').format(n);
}

async function addToCart() {
    const btn = document.getElementById('addToCartBtn');
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Menambahkan...';

    try {
        const response = await fetch('{{ route("cart.add") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({
                menu_id: document.getElementById('modalMenuId').value,
                quantity: parseInt(document.getElementById('modalQty').value),
                notes: document.getElementById('modalNotes').value,
            })
        });

        const data = await response.json();

        if (data.success) {
            closeQuantityModal();
            showToast(data.message, 'success');

            // Update all cart badges
            document.querySelectorAll('[data-cart-count]').forEach(el => {
                el.textContent = data.cart_count;
                if (data.cart_count > 0) el.classList.remove('hidden');
            });
        } else {
            showToast(data.message, 'error');
        }
    } catch(e) {
        showToast('Gagal menambahkan ke keranjang!', 'error');
    } finally {
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-cart-plus"></i> Tambah ke Keranjang';
    }
}

async function quickAdd(menuId, menuName) {
    try {
        const response = await fetch('{{ route("cart.add") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({ menu_id: menuId, quantity: 1 })
        });
        const data = await response.json();
        if (data.success) {
            showToast(menuName + ' ditambahkan!', 'success');
        } else {
            showToast(data.message, 'error');
        }
    } catch(e) {
        showToast('Gagal!', 'error');
    }
}
</script>
@endpush
@endsection