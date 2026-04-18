@extends('layouts.app')

@section('title', 'Keranjang - Makan Yuk!')

@section('content')

<div class="bg-gradient-to-r from-blue-700 to-blue-800 py-12">
    <div class="max-w-7xl mx-auto px-4">
        <h1 class="text-3xl font-black text-white flex items-center gap-3">
            <i class="fas fa-shopping-cart text-yellow-400"></i>
            Keranjang Belanja
        </h1>
        <p class="text-blue-200 mt-2">
            {{ $carts->count() }} item dalam keranjang
        </p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 py-10" x-data="cartPage()">

    @if($carts->isEmpty())
    <!-- Empty Cart -->
    <div class="text-center py-24">
        <div class="w-32 h-32 bg-blue-50 rounded-full flex items-center justify-center mx-auto mb-6">
            <i class="fas fa-cart-shopping text-5xl text-blue-300"></i>
        </div>
        <h2 class="text-2xl font-bold text-gray-700 mb-3">Keranjang Kosong!</h2>
        <p class="text-gray-400 mb-8">Yuk tambahkan menu favoritmu ke keranjang</p>
        <a href="{{ route('menu.index') }}"
           class="inline-flex items-center gap-2 bg-blue-600 text-white px-8 py-4 rounded-2xl
                  font-bold hover:bg-blue-700 transition-all shadow-lg hover:-translate-y-0.5">
            <i class="fas fa-utensils"></i>
            Lihat Menu Sekarang
        </a>
    </div>

    @else
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

        <!-- Cart Items -->
        <div class="lg:col-span-2 space-y-4" id="cartItemsContainer">
            @foreach($carts as $cart)
            <div class="cart-item bg-white rounded-2xl shadow-sm border border-gray-100 p-5
                        hover:shadow-md transition-all" id="cart-item-{{ $cart->id }}">
                <div class="flex gap-4">
                    <!-- Image -->
                    <div class="w-24 h-24 rounded-2xl overflow-hidden flex-shrink-0">
                        <img src="{{ $cart->menu->getImageUrl() }}"
                             alt="{{ $cart->menu->name }}"
                             class="w-full h-full object-cover">
                    </div>

                    <!-- Info -->
                    <div class="flex-1 min-w-0">
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                <h3 class="font-bold text-gray-900 text-lg">{{ $cart->menu->name }}</h3>
                                <p class="text-blue-600 font-semibold text-sm">
                                    Rp {{ number_format($cart->price, 0, ',', '.') }} / porsi
                                </p>
                                @if($cart->notes)
                                <p class="text-gray-400 text-xs mt-1 flex items-center gap-1">
                                    <i class="fas fa-note-sticky text-yellow-500"></i>
                                    {{ $cart->notes }}
                                </p>
                                @endif
                            </div>

                            <!-- Delete Button -->
                            <button onclick="removeItem({{ $cart->id }})"
                                    class="w-9 h-9 flex items-center justify-center bg-red-50 text-red-500
                                           rounded-xl hover:bg-red-100 hover:text-red-700 transition-all flex-shrink-0">
                                <i class="fas fa-trash-alt text-sm"></i>
                            </button>
                        </div>

                        <!-- Quantity & Subtotal -->
                        <div class="flex items-center justify-between mt-4">
                            <!-- Qty Control -->
                            <div class="flex items-center gap-2 bg-gray-50 rounded-xl p-1">
                                <button onclick="updateQty({{ $cart->id }}, {{ $cart->quantity - 1 }}, {{ $cart->price }})"
                                        class="w-9 h-9 bg-white rounded-lg flex items-center justify-center
                                               font-bold text-gray-700 shadow-sm hover:bg-blue-50
                                               hover:text-blue-700 transition-all disabled:opacity-50"
                                        {{ $cart->quantity <= 1 ? 'disabled' : '' }}>
                                    −
                                </button>
                                <span id="qty-{{ $cart->id }}"
                                      class="w-10 text-center font-black text-lg text-blue-700">
                                    {{ $cart->quantity }}
                                </span>
                                <button onclick="updateQty({{ $cart->id }}, {{ $cart->quantity + 1 }}, {{ $cart->price }})"
                                        class="w-9 h-9 bg-white rounded-lg flex items-center justify-center
                                               font-bold text-gray-700 shadow-sm hover:bg-blue-50
                                               hover:text-blue-700 transition-all">
                                    +
                                </button>
                            </div>

                            <!-- Item Subtotal -->
                            <div class="text-right">
                                <p class="text-xs text-gray-400">Subtotal</p>
                                <p id="subtotal-{{ $cart->id }}"
                                   class="text-xl font-black text-blue-700">
                                    Rp {{ number_format($cart->price * $cart->quantity, 0, ',', '.') }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach

            <!-- Clear Cart -->
            <div class="flex justify-end">
                <button onclick="clearCart()"
                        class="flex items-center gap-2 text-red-500 hover:text-red-700 text-sm font-semibold
                               hover:bg-red-50 px-4 py-2 rounded-xl transition-all">
                    <i class="fas fa-trash"></i>
                    Kosongkan Keranjang
                </button>
            </div>
        </div>

        <!-- Order Summary -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-6 sticky top-24">
                <h2 class="text-xl font-black text-gray-900 mb-6 flex items-center gap-2">
                    <i class="fas fa-receipt text-blue-600"></i>
                    Ringkasan Pesanan
                </h2>

                <div class="space-y-4 mb-6">
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600">Subtotal ({{ $carts->count() }} item)</span>
                        <span id="summarySubtotal" class="font-semibold text-gray-900">
                            Rp {{ number_format($subtotal, 0, ',', '.') }}
                        </span>
                    </div>

                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600 flex items-center gap-1">
                            <i class="fas fa-percent text-orange-500 text-xs"></i>
                            Pajak ({{ $taxRate }}%)
                        </span>
                        <span id="summaryTax" class="font-semibold text-orange-600">
                            Rp {{ number_format($tax, 0, ',', '.') }}
                        </span>
                    </div>

                    <div class="flex justify-between text-xs text-gray-400 bg-blue-50 rounded-xl p-3">
                        <span class="flex items-center gap-1">
                            <i class="fas fa-motorcycle text-blue-500"></i>
                            Ongkos kirim (jika delivery)
                        </span>
                        <span>Rp {{ number_format($deliveryFee, 0, ',', '.') }}</span>
                    </div>
                </div>

                <div class="border-t border-gray-100 pt-4 mb-6">
                    <div class="flex justify-between">
                        <span class="font-bold text-gray-900 text-lg">Total (tanpa ongkir)</span>
                        <div class="text-right">
                            <p id="summaryTotal" class="text-2xl font-black text-blue-700">
                                Rp {{ number_format($total, 0, ',', '.') }}
                            </p>
                            <p class="text-xs text-gray-400">Sudah termasuk pajak {{ $taxRate }}%</p>
                        </div>
                    </div>
                </div>

                <!-- Tax Info -->
                <div class="bg-orange-50 border border-orange-200 rounded-2xl p-4 mb-6">
                    <div class="flex items-start gap-3">
                        <i class="fas fa-info-circle text-orange-500 mt-0.5"></i>
                        <div class="text-xs text-orange-700">
                            <p class="font-semibold mb-1">Info Pajak</p>
                            <p>Harga sudah termasuk PPN {{ $taxRate }}% sesuai peraturan pemerintah.</p>
                        </div>
                    </div>
                </div>

                <!-- Checkout Button -->
                <a href="{{ route('checkout') }}"
                   class="w-full flex items-center justify-center gap-3 bg-gradient-to-r from-blue-600 to-blue-700
                          text-white py-4 rounded-2xl font-bold text-lg hover:from-blue-700 hover:to-blue-800
                          transition-all shadow-lg shadow-blue-200 hover:shadow-xl hover:-translate-y-0.5">
                    <i class="fas fa-credit-card"></i>
                    Lanjut ke Checkout
                    <i class="fas fa-arrow-right"></i>
                </a>

                <!-- Continue Shopping -->
                <a href="{{ route('menu.index') }}"
                   class="w-full flex items-center justify-center gap-2 mt-3 py-3 rounded-2xl
                          border-2 border-gray-200 text-gray-600 font-semibold hover:border-blue-300
                          hover:text-blue-600 hover:bg-blue-50 transition-all text-sm">
                    <i class="fas fa-arrow-left"></i>
                    Tambah Menu Lagi
                </a>
            </div>
        </div>
    </div>
    @endif
</div>

@push('scripts')
<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('cartPage', () => ({}));
});

async function updateQty(cartId, newQty, price) {
    if (newQty < 1 || newQty > 20) return;

    try {
        const response = await fetch('{{ route("cart.update") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({ cart_id: cartId, quantity: newQty })
        });

        const data = await response.json();
        if (data.success) {
            document.getElementById('qty-' + cartId).textContent = newQty;
            document.getElementById('subtotal-' + cartId).textContent = data.item_subtotal;
            document.getElementById('summarySubtotal').textContent = data.subtotal;
            document.getElementById('summaryTax').textContent = data.tax;
            document.getElementById('summaryTotal').textContent = data.total;

            // Update button states
            const item = document.getElementById('cart-item-' + cartId);
            const decreaseBtn = item.querySelector('button:first-child');
            if (decreaseBtn) decreaseBtn.disabled = newQty <= 1;

            showToast(data.message, 'success');
        }
    } catch(e) {
        showToast('Gagal update keranjang!', 'error');
    }
}

async function removeItem(cartId) {
    if (!confirm('Hapus item ini dari keranjang?')) return;

    try {
        const response = await fetch('{{ route("cart.remove") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({ cart_id: cartId })
        });

        const data = await response.json();
        if (data.success) {
            const item = document.getElementById('cart-item-' + cartId);
            item.style.animation = 'slideOutRight 0.3s ease forwards';
            setTimeout(() => {
                item.remove();
                if (document.querySelectorAll('.cart-item').length === 0) {
                    location.reload();
                }
            }, 300);

            document.getElementById('summarySubtotal').textContent = data.subtotal;
            document.getElementById('summaryTax').textContent = data.tax;
            document.getElementById('summaryTotal').textContent = data.total;
            showToast(data.message, 'success');
        }
    } catch(e) {
        showToast('Gagal menghapus item!', 'error');
    }
}

async function clearCart() {
    if (!confirm('Kosongkan semua keranjang?')) return;

    try {
        const response = await fetch('{{ route("cart.clear") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        });
        const data = await response.json();
        if (data.success) {
            showToast(data.message, 'success');
            setTimeout(() => location.reload(), 500);
        }
    } catch(e) {
        showToast('Gagal!', 'error');
    }
}
</script>
@endpush
@endsection