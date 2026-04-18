@extends('layouts.app')

@section('title', 'Checkout - Makan Yuk!')

@section('content')

<!-- Header -->
<div class="bg-gradient-to-r from-blue-700 to-blue-800 py-12">
    <div class="max-w-7xl mx-auto px-4">
        <h1 class="text-3xl font-black text-white flex items-center gap-3">
            <i class="fas fa-bag-shopping text-yellow-400"></i>
            Checkout
        </h1>
        <!-- Breadcrumb -->
        <div class="flex items-center gap-2 mt-3 text-sm">
            <a href="{{ route('cart.index') }}" class="text-blue-300 hover:text-white transition-colors">
                <i class="fas fa-shopping-cart mr-1"></i>Keranjang
            </a>
            <i class="fas fa-chevron-right text-white/40 text-xs"></i>
            <span class="text-yellow-400 font-semibold">
                <i class="fas fa-bag-shopping mr-1"></i>Checkout
            </span>
            <i class="fas fa-chevron-right text-white/40 text-xs"></i>
            <span class="text-white/50">
                <i class="fas fa-credit-card mr-1"></i>Pembayaran
            </span>
        </div>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 py-10"
     x-data="{
        orderType: 'dine_in',
        subtotalBase: {{ (float)$subtotal }},
        taxAmount: {{ (float)$tax }},
        deliveryFeeAmount: {{ (float)$deliveryFee }},
        get totalWithoutDelivery() {
            return this.subtotalBase + this.taxAmount;
        },
        get finalTotal() {
            return this.subtotalBase + this.taxAmount + (this.orderType === 'delivery' ? this.deliveryFeeAmount : 0);
        },
        formatRp(n) {
            return 'Rp ' + new Intl.NumberFormat('id-ID').format(Math.round(n));
        }
     }">

    <form action="{{ route('checkout.process') }}" method="POST">
        @csrf

        <!-- Error Messages -->
        @if($errors->any())
        <div class="bg-red-50 border-l-4 border-red-500 rounded-2xl p-5 mb-6">
            <div class="flex items-start gap-3">
                <i class="fas fa-circle-xmark text-red-500 text-xl mt-0.5"></i>
                <div>
                    <p class="font-bold text-red-700 mb-1">Ada kesalahan pada form:</p>
                    @foreach($errors->all() as $error)
                    <p class="text-red-600 text-sm">• {{ $error }}</p>
                    @endforeach
                </div>
            </div>
        </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            <!-- LEFT: Form -->
            <div class="lg:col-span-2 space-y-6">

                <!-- STEP 1: Jenis Pesanan -->
                <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-6">
                    <h2 class="text-xl font-black text-gray-900 mb-6 flex items-center gap-3">
                        <span class="w-8 h-8 bg-blue-600 text-white rounded-xl flex items-center
                                     justify-center text-sm font-black">1</span>
                        Pilih Jenis Pesanan
                    </h2>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">

                        <!-- Dine In -->
                        <label class="cursor-pointer group">
                            <input type="radio" name="order_type" value="dine_in"
                                   x-model="orderType" class="sr-only">
                            <div :class="orderType === 'dine_in'
                                    ? 'border-blue-600 bg-blue-50 shadow-lg shadow-blue-100'
                                    : 'border-gray-200 hover:border-blue-300 hover:bg-gray-50'"
                                 class="border-2 rounded-2xl p-5 transition-all">
                                <div class="text-center">
                                    <div class="w-14 h-14 mx-auto mb-3 rounded-2xl flex items-center
                                                justify-center text-3xl"
                                         :class="orderType === 'dine_in' ? 'bg-blue-600' : 'bg-blue-100'">
                                        🪑
                                    </div>
                                    <h3 class="font-bold text-gray-900">Dine-In</h3>
                                    <p class="text-gray-500 text-xs mt-1">Makan di restoran</p>
                                    <span class="inline-block mt-2 bg-green-100 text-green-700
                                                 text-xs px-2 py-0.5 rounded-full font-semibold">
                                        Gratis Ongkir
                                    </span>
                                </div>
                            </div>
                        </label>

                        <!-- Delivery -->
                        <label class="cursor-pointer group">
                            <input type="radio" name="order_type" value="delivery"
                                   x-model="orderType" class="sr-only">
                            <div :class="orderType === 'delivery'
                                    ? 'border-blue-600 bg-blue-50 shadow-lg shadow-blue-100'
                                    : 'border-gray-200 hover:border-blue-300 hover:bg-gray-50'"
                                 class="border-2 rounded-2xl p-5 transition-all">
                                <div class="text-center">
                                    <div class="w-14 h-14 mx-auto mb-3 rounded-2xl flex items-center
                                                justify-center text-3xl"
                                         :class="orderType === 'delivery' ? 'bg-blue-600' : 'bg-green-100'">
                                        🛵
                                    </div>
                                    <h3 class="font-bold text-gray-900">Delivery</h3>
                                    <p class="text-gray-500 text-xs mt-1">Diantar ke rumah</p>
                                    <span class="inline-block mt-2 bg-orange-100 text-orange-700
                                                 text-xs px-2 py-0.5 rounded-full font-semibold">
                                        +Rp {{ number_format($deliveryFee, 0, ',', '.') }}
                                    </span>
                                </div>
                            </div>
                        </label>

                        <!-- Takeaway -->
                        <label class="cursor-pointer group">
                            <input type="radio" name="order_type" value="takeaway"
                                   x-model="orderType" class="sr-only">
                            <div :class="orderType === 'takeaway'
                                    ? 'border-blue-600 bg-blue-50 shadow-lg shadow-blue-100'
                                    : 'border-gray-200 hover:border-blue-300 hover:bg-gray-50'"
                                 class="border-2 rounded-2xl p-5 transition-all">
                                <div class="text-center">
                                    <div class="w-14 h-14 mx-auto mb-3 rounded-2xl flex items-center
                                                justify-center text-3xl"
                                         :class="orderType === 'takeaway' ? 'bg-blue-600' : 'bg-yellow-100'">
                                        🛍️
                                    </div>
                                    <h3 class="font-bold text-gray-900">Takeaway</h3>
                                    <p class="text-gray-500 text-xs mt-1">Ambil sendiri</p>
                                    <span class="inline-block mt-2 bg-green-100 text-green-700
                                                 text-xs px-2 py-0.5 rounded-full font-semibold">
                                        Gratis Ongkir
                                    </span>
                                </div>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- STEP 2: Info Pemesan -->
                <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-6">
                    <h2 class="text-xl font-black text-gray-900 mb-6 flex items-center gap-3">
                        <span class="w-8 h-8 bg-blue-600 text-white rounded-xl flex items-center
                                     justify-center text-sm font-black">2</span>
                        Informasi Pemesan
                    </h2>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <!-- Nama -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                <i class="fas fa-user text-blue-600 mr-1"></i>
                                Nama Pemesan <span class="text-red-500">*</span>
                            </label>
                            <input type="text"
                                   name="customer_name"
                                   value="{{ old('customer_name', auth()->user()->name) }}"
                                   placeholder="Nama lengkap"
                                   class="w-full px-4 py-3.5 border-2 border-gray-200 rounded-xl
                                          focus:outline-none focus:border-blue-500 focus:ring-4
                                          focus:ring-blue-100 transition-all bg-gray-50 focus:bg-white
                                          @error('customer_name') border-red-400 bg-red-50 @enderror">
                            @error('customer_name')
                            <p class="text-red-500 text-xs mt-1.5 flex items-center gap-1">
                                <i class="fas fa-circle-exclamation"></i> {{ $message }}
                            </p>
                            @enderror
                        </div>

                        <!-- No HP -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                <i class="fas fa-phone text-blue-600 mr-1"></i>
                                Nomor HP <span class="text-red-500">*</span>
                            </label>
                            <input type="text"
                                   name="customer_phone"
                                   value="{{ old('customer_phone', auth()->user()->phone) }}"
                                   placeholder="08123456789"
                                   class="w-full px-4 py-3.5 border-2 border-gray-200 rounded-xl
                                          focus:outline-none focus:border-blue-500 focus:ring-4
                                          focus:ring-blue-100 transition-all bg-gray-50 focus:bg-white
                                          @error('customer_phone') border-red-400 bg-red-50 @enderror">
                            @error('customer_phone')
                            <p class="text-red-500 text-xs mt-1.5 flex items-center gap-1">
                                <i class="fas fa-circle-exclamation"></i> {{ $message }}
                            </p>
                            @enderror
                        </div>
                    </div>

                    <!-- Pilih Meja - Dine In -->
                    <div x-show="orderType === 'dine_in'"
                         x-transition:enter="transition ease-out duration-300"
                         x-transition:enter-start="opacity-0 translate-y-2"
                         x-transition:enter-end="opacity-100 translate-y-0"
                         class="mt-5">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-chair text-blue-600 mr-1"></i>
                            Pilih Nomor Meja <span class="text-red-500">*</span>
                        </label>
                        @if($tables->isEmpty())
                        <div class="bg-red-50 border border-red-200 rounded-xl p-4 text-sm text-red-700">
                            <i class="fas fa-triangle-exclamation mr-2"></i>
                            Tidak ada meja tersedia saat ini. Pilih tipe pesanan lain.
                        </div>
                        @else
                        <select name="table_id"
                                class="w-full px-4 py-3.5 border-2 border-gray-200 rounded-xl
                                       focus:outline-none focus:border-blue-500 focus:ring-4
                                       focus:ring-blue-100 transition-all bg-gray-50 focus:bg-white
                                       @error('table_id') border-red-400 @enderror">
                            <option value="">-- Pilih Meja yang Tersedia --</option>
                            @foreach($tables as $table)
                            <option value="{{ $table->id }}"
                                    {{ old('table_id') == $table->id ? 'selected' : '' }}>
                                🪑 Meja {{ $table->table_number }}
                                — Kapasitas {{ $table->capacity }} orang
                                {{ $table->notes ? '(' . $table->notes . ')' : '' }}
                            </option>
                            @endforeach
                        </select>
                        @error('table_id')
                        <p class="text-red-500 text-xs mt-1.5 flex items-center gap-1">
                            <i class="fas fa-circle-exclamation"></i> {{ $message }}
                        </p>
                        @enderror
                        @endif
                    </div>

                    <!-- Alamat Delivery -->
                    <div x-show="orderType === 'delivery'"
                         x-transition:enter="transition ease-out duration-300"
                         x-transition:enter-start="opacity-0 translate-y-2"
                         x-transition:enter-end="opacity-100 translate-y-0"
                         class="mt-5">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-location-dot text-blue-600 mr-1"></i>
                            Alamat Pengiriman <span class="text-red-500">*</span>
                        </label>
                        <textarea name="delivery_address"
                                  rows="3"
                                  placeholder="Masukkan alamat lengkap (jalan, nomor rumah, RT/RW, kelurahan, kecamatan, kota)..."
                                  class="w-full px-4 py-3.5 border-2 border-gray-200 rounded-xl
                                         focus:outline-none focus:border-blue-500 focus:ring-4
                                         focus:ring-blue-100 transition-all bg-gray-50 focus:bg-white
                                         resize-none @error('delivery_address') border-red-400 @enderror">{{ old('delivery_address', auth()->user()->address) }}</textarea>
                        @error('delivery_address')
                        <p class="text-red-500 text-xs mt-1.5 flex items-center gap-1">
                            <i class="fas fa-circle-exclamation"></i> {{ $message }}
                        </p>
                        @enderror

                        <!-- Delivery Fee Notice -->
                        <div class="mt-2 bg-orange-50 border border-orange-200 rounded-xl p-3 flex items-center gap-2">
                            <i class="fas fa-motorcycle text-orange-500"></i>
                            <p class="text-orange-700 text-xs font-medium">
                                Ongkos kirim: <strong>Rp {{ number_format($deliveryFee, 0, ',', '.') }}</strong>
                                akan ditambahkan ke total
                            </p>
                        </div>
                    </div>

                    <!-- Takeaway Notice -->
                    <div x-show="orderType === 'takeaway'"
                         x-transition:enter="transition ease-out duration-300"
                         x-transition:enter-start="opacity-0 translate-y-2"
                         x-transition:enter-end="opacity-100 translate-y-0"
                         class="mt-5">
                        <div class="bg-blue-50 border border-blue-200 rounded-xl p-4 flex items-start gap-3">
                            <i class="fas fa-info-circle text-blue-500 mt-0.5"></i>
                            <div class="text-sm text-blue-700">
                                <p class="font-semibold mb-1">Info Takeaway:</p>
                                <p>Pesanan akan disiapkan setelah pembayaran berhasil.
                                   Silakan datang ke restoran untuk mengambil pesanan Anda.
                                   Estimasi waktu: <strong>15-30 menit</strong>.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Catatan -->
                    <div class="mt-5">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-note-sticky text-blue-600 mr-1"></i>
                            Catatan untuk Restoran
                            <span class="text-gray-400 font-normal">(opsional)</span>
                        </label>
                        <textarea name="notes"
                                  rows="2"
                                  placeholder="Contoh: tidak pedas, extra sambal, alergi kacang, dll..."
                                  class="w-full px-4 py-3.5 border-2 border-gray-200 rounded-xl
                                         focus:outline-none focus:border-blue-500 focus:ring-4
                                         focus:ring-blue-100 transition-all bg-gray-50 focus:bg-white
                                         resize-none">{{ old('notes') }}</textarea>
                    </div>
                </div>

                <!-- STEP 3: Item Pesanan -->
                <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-6">
                    <h2 class="text-xl font-black text-gray-900 mb-5 flex items-center gap-3">
                        <span class="w-8 h-8 bg-blue-600 text-white rounded-xl flex items-center
                                     justify-center text-sm font-black">3</span>
                        Item Pesanan
                        <span class="ml-auto text-sm font-medium text-gray-400">
                            {{ $carts->count() }} item
                        </span>
                    </h2>

                    <div class="space-y-3">
                        @foreach($carts as $cart)
                        <div class="flex items-center gap-4 p-4 bg-gray-50 rounded-2xl
                                    hover:bg-blue-50 transition-colors">
                            <!-- Image -->
                            <div class="w-16 h-16 rounded-xl overflow-hidden flex-shrink-0 shadow-sm">
                                <img src="{{ $cart->menu ? $cart->menu->getImageUrl() : asset('assets/images/default-menu.jpg') }}"
                                     alt="{{ $cart->menu ? $cart->menu->name : 'Menu' }}"
                                     class="w-full h-full object-cover">
                            </div>

                            <!-- Info -->
                            <div class="flex-1 min-w-0">
                                <p class="font-bold text-gray-900 truncate">
                                    {{ $cart->menu ? $cart->menu->name : 'Menu tidak tersedia' }}
                                </p>
                                <p class="text-blue-600 text-sm font-semibold">
                                    {{ $cart->quantity }}x ×
                                    Rp {{ number_format($cart->price, 0, ',', '.') }}
                                </p>
                                @if($cart->notes)
                                <p class="text-yellow-600 text-xs flex items-center gap-1 mt-0.5">
                                    <i class="fas fa-note-sticky"></i>
                                    {{ $cart->notes }}
                                </p>
                                @endif
                            </div>

                            <!-- Subtotal -->
                            <p class="font-black text-blue-700 text-lg flex-shrink-0">
                                Rp {{ number_format($cart->price * $cart->quantity, 0, ',', '.') }}
                            </p>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- RIGHT: Summary -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-6 sticky top-24">

                    <h2 class="text-xl font-black text-gray-900 mb-6 flex items-center gap-2">
                        <i class="fas fa-calculator text-blue-600"></i>
                        Total Pembayaran
                    </h2>

                    <!-- Price Breakdown -->
                    <div class="space-y-4">
                        <!-- Subtotal -->
                        <div class="flex justify-between items-center text-sm">
                            <span class="text-gray-600">
                                Subtotal ({{ $carts->count() }} item)
                            </span>
                            <span class="font-semibold text-gray-900">
                                Rp {{ number_format($subtotal, 0, ',', '.') }}
                            </span>
                        </div>

                        <!-- Tax -->
                        <div class="flex justify-between items-center text-sm">
                            <span class="text-gray-600 flex items-center gap-1">
                                <i class="fas fa-percent text-xs text-orange-500"></i>
                                PPN ({{ $taxRate }}%)
                            </span>
                            <span class="font-semibold text-orange-600">
                                + Rp {{ number_format($tax, 0, ',', '.') }}
                            </span>
                        </div>

                        <!-- Delivery Fee - Dynamic -->
                        <div class="flex justify-between items-center text-sm"
                             x-show="orderType === 'delivery'"
                             x-transition>
                            <span class="text-gray-600 flex items-center gap-1">
                                <i class="fas fa-motorcycle text-xs text-green-500"></i>
                                Ongkos Kirim
                            </span>
                            <span class="font-semibold text-green-600">
                                + Rp {{ number_format($deliveryFee, 0, ',', '.') }}
                            </span>
                        </div>

                        <div class="flex justify-between items-center text-sm"
                             x-show="orderType !== 'delivery'"
                             x-transition>
                            <span class="text-gray-600 flex items-center gap-1">
                                <i class="fas fa-motorcycle text-xs text-green-500"></i>
                                Ongkos Kirim
                            </span>
                            <span class="font-semibold text-green-600 flex items-center gap-1">
                                <i class="fas fa-check text-xs"></i> GRATIS
                            </span>
                        </div>
                    </div>

                    <!-- Divider -->
                    <div class="border-t-2 border-blue-100 my-5"></div>

                    <!-- TOTAL -->
                    <div class="flex justify-between items-center mb-2">
                        <span class="font-black text-gray-900 text-lg">TOTAL</span>
                        <div class="text-right">
                            <p class="text-3xl font-black text-blue-700"
                               x-text="formatRp(finalTotal)">
                                Rp {{ number_format($total, 0, ',', '.') }}
                            </p>
                        </div>
                    </div>
                    <p class="text-xs text-gray-400 text-right mb-5">
                        Sudah termasuk PPN {{ $taxRate }}%
                    </p>

                    <!-- Tax Info Box -->
                    <div class="bg-orange-50 border border-orange-200 rounded-2xl p-4 mb-5">
                        <div class="flex items-start gap-2 text-xs text-orange-700">
                            <i class="fas fa-circle-info mt-0.5 flex-shrink-0"></i>
                            <p>
                                Pajak <strong>{{ $taxRate }}%</strong> sebesar
                                <strong>Rp {{ number_format($tax, 0, ',', '.') }}</strong>
                                diterapkan sesuai peraturan perpajakan Indonesia.
                            </p>
                        </div>
                    </div>

                    <!-- Payment Method Info -->
                    <div class="bg-blue-50 border border-blue-100 rounded-2xl p-4 mb-5">
                        <p class="text-xs font-bold text-blue-700 mb-2 flex items-center gap-1">
                            <i class="fas fa-shield-halved text-blue-600"></i>
                            Pembayaran Aman via Midtrans
                        </p>
                        <div class="flex flex-wrap gap-1.5">
                            @foreach(['QRIS', 'GoPay', 'BCA', 'BNI', 'BRI', 'Mandiri', 'Kartu Kredit'] as $method)
                            <span class="text-xs bg-white border border-blue-200 text-blue-600
                                         px-2 py-0.5 rounded-lg font-medium">
                                {{ $method }}
                            </span>
                            @endforeach
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit"
                            class="w-full flex items-center justify-center gap-3 bg-gradient-to-r
                                   from-blue-600 to-blue-700 text-white py-4 rounded-2xl font-bold
                                   text-lg hover:from-blue-700 hover:to-blue-800 transition-all
                                   shadow-lg shadow-blue-200 hover:shadow-xl hover:-translate-y-0.5
                                   group">
                        <i class="fas fa-lock text-sm group-hover:scale-110 transition-transform"></i>
                        Buat Pesanan
                        <i class="fas fa-arrow-right group-hover:translate-x-1 transition-transform"></i>
                    </button>

                    <!-- Back Button -->
                    <a href="{{ route('cart.index') }}"
                       class="w-full flex items-center justify-center gap-2 mt-3 py-3.5 rounded-2xl
                              border-2 border-gray-200 text-gray-600 font-semibold
                              hover:border-blue-300 hover:text-blue-600 hover:bg-blue-50
                              transition-all text-sm">
                        <i class="fas fa-arrow-left text-xs"></i>
                        Kembali ke Keranjang
                    </a>
                </div>
            </div>
        </div>
    </form>
</div>

@endsection