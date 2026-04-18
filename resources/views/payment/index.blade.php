@extends('layouts.app')

@section('title', 'Pembayaran - Makan Yuk!')

@section('content')

<!-- Header -->
<div class="bg-gradient-to-r from-blue-700 to-blue-800 py-12">
    <div class="max-w-7xl mx-auto px-4">
        <h1 class="text-3xl font-black text-white flex items-center gap-3">
            <i class="fas fa-credit-card text-yellow-400"></i>
            Pembayaran
        </h1>
        <div class="flex items-center gap-2 mt-3 text-sm">
            <span class="text-white/60">Keranjang</span>
            <i class="fas fa-chevron-right text-white/40 text-xs"></i>
            <span class="text-white/60">Checkout</span>
            <i class="fas fa-chevron-right text-white/40 text-xs"></i>
            <span class="text-yellow-400 font-semibold">Pembayaran</span>
        </div>
    </div>
</div>

<div class="max-w-6xl mx-auto px-4 py-10" x-data="paymentPage()">

    <div class="grid grid-cols-1 lg:grid-cols-5 gap-8">

        <!-- LEFT: Payment Methods -->
        <div class="lg:col-span-3">

            <!-- Order Summary Card -->
            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden mb-6">
                <div class="bg-gradient-to-r from-blue-600 to-blue-700 p-6 text-white">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-blue-200 text-sm mb-1">Nomor Pesanan</p>
                            <h2 class="text-2xl font-black tracking-wider">{{ $order->order_number }}</h2>
                        </div>
                        <div class="w-16 h-16 bg-white/20 rounded-2xl flex items-center justify-center">
                            <i class="fas fa-receipt text-3xl"></i>
                        </div>
                    </div>
                </div>
                <div class="p-6">
                    <div class="flex items-center justify-between">
                        <span class="text-gray-600 font-medium">Total Pembayaran:</span>
                        <span class="text-3xl font-black text-blue-700">
                            Rp {{ number_format($order->total, 0, ',', '.') }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Payment Method Selection -->
            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-xl font-black text-gray-900 mb-6 flex items-center gap-2">
                    <i class="fas fa-wallet text-blue-600"></i>
                    Pilih Metode Pembayaran
                </h3>

                <div class="space-y-4">

                    <!-- Midtrans (Digital Payment) -->
                    <label class="relative cursor-pointer group">
                        <input type="radio" name="payment_method" value="midtrans"
                               x-model="selectedMethod" class="sr-only">
                        <div :class="selectedMethod === 'midtrans'
                                ? 'border-blue-600 bg-blue-50 shadow-lg shadow-blue-100'
                                : 'border-gray-200 hover:border-blue-300 hover:bg-gray-50'"
                             class="border-2 rounded-2xl p-5 transition-all">

                            <div class="flex items-start gap-4">
                                <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-blue-700
                                            rounded-xl flex items-center justify-center flex-shrink-0 shadow-md">
                                    <i class="fas fa-credit-card text-white text-xl"></i>
                                </div>
                                <div class="flex-1">
                                    <h4 class="font-bold text-gray-900 text-lg mb-1">
                                        💳 Pembayaran Digital (Midtrans)
                                    </h4>
                                    <p class="text-gray-500 text-sm mb-3">
                                        Bayar dengan berbagai metode digital yang aman
                                    </p>
                                    <!-- Payment Options -->
                                    <div class="flex flex-wrap gap-2">
                                        @foreach(['QRIS', 'GoPay', 'ShopeePay', 'BCA VA', 'BNI VA', 'BRI VA', 'Mandiri VA', 'Kartu Kredit'] as $pm)
                                        <span class="text-xs bg-white border border-blue-200 text-blue-700
                                                     px-2.5 py-1 rounded-lg font-semibold">
                                            {{ $pm }}
                                        </span>
                                        @endforeach
                                    </div>
                                </div>
                                <div class="flex-shrink-0">
                                    <div :class="selectedMethod === 'midtrans'
                                            ? 'bg-blue-600 border-blue-600'
                                            : 'bg-white border-gray-300'"
                                         class="w-6 h-6 rounded-full border-2 flex items-center justify-center transition-all">
                                        <div x-show="selectedMethod === 'midtrans'"
                                             class="w-3 h-3 bg-white rounded-full"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </label>

                    <!-- Transfer Manual -->
                    <label class="relative cursor-pointer group">
                        <input type="radio" name="payment_method" value="bank_transfer"
                               x-model="selectedMethod" class="sr-only">
                        <div :class="selectedMethod === 'bank_transfer'
                                ? 'border-green-600 bg-green-50 shadow-lg shadow-green-100'
                                : 'border-gray-200 hover:border-green-300 hover:bg-gray-50'"
                             class="border-2 rounded-2xl p-5 transition-all">

                            <div class="flex items-start gap-4">
                                <div class="w-12 h-12 bg-gradient-to-br from-green-500 to-green-700
                                            rounded-xl flex items-center justify-center flex-shrink-0 shadow-md">
                                    <i class="fas fa-university text-white text-xl"></i>
                                </div>
                                <div class="flex-1">
                                    <h4 class="font-bold text-gray-900 text-lg mb-1">
                                        🏦 Transfer Bank Manual
                                    </h4>
                                    <p class="text-gray-500 text-sm mb-2">
                                        Transfer ke rekening restoran, upload bukti transfer
                                    </p>
                                    <div x-show="selectedMethod === 'bank_transfer'"
                                         x-transition
                                         class="bg-white rounded-xl p-4 border border-green-200 mt-3">
                                        <p class="text-sm font-bold text-gray-700 mb-2">
                                            Transfer ke salah satu rekening:
                                        </p>
                                        @foreach([
                                            ['bank' => 'BCA', 'no' => '1234567890', 'name' => 'Restoran Horas'],
                                            ['bank' => 'Mandiri', 'no' => '0987654321', 'name' => 'Restoran Horas'],
                                            ['bank' => 'BNI', 'no' => '5556667778', 'name' => 'Restoran Horas'],
                                        ] as $bank)
                                        <div class="flex items-center justify-between p-2 bg-gray-50 rounded-lg mb-2">
                                            <div>
                                                <p class="font-bold text-sm text-blue-700">{{ $bank['bank'] }}</p>
                                                <p class="text-xs text-gray-500">{{ $bank['name'] }}</p>
                                            </div>
                                            <button type="button"
                                                    onclick="copyText('{{ $bank['no'] }}')"
                                                    class="text-xs bg-blue-600 text-white px-3 py-1.5 rounded-lg
                                                           hover:bg-blue-700 transition-all font-semibold">
                                                {{ $bank['no'] }} <i class="fas fa-copy ml-1"></i>
                                            </button>
                                        </div>
                                        @endforeach
                                    </div>
                                </div>
                                <div class="flex-shrink-0">
                                    <div :class="selectedMethod === 'bank_transfer'
                                            ? 'bg-green-600 border-green-600'
                                            : 'bg-white border-gray-300'"
                                         class="w-6 h-6 rounded-full border-2 flex items-center justify-center transition-all">
                                        <div x-show="selectedMethod === 'bank_transfer'"
                                             class="w-3 h-3 bg-white rounded-full"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </label>

                    <!-- Cash (Dine-In & Takeaway Only) -->
                    @if(in_array($order->order_type, ['dine_in', 'takeaway']))
                    <label class="relative cursor-pointer group">
                        <input type="radio" name="payment_method" value="cash"
                               x-model="selectedMethod" class="sr-only">
                        <div :class="selectedMethod === 'cash'
                                ? 'border-yellow-600 bg-yellow-50 shadow-lg shadow-yellow-100'
                                : 'border-gray-200 hover:border-yellow-300 hover:bg-gray-50'"
                             class="border-2 rounded-2xl p-5 transition-all">

                            <div class="flex items-start gap-4">
                                <div class="w-12 h-12 bg-gradient-to-br from-yellow-500 to-yellow-700
                                            rounded-xl flex items-center justify-center flex-shrink-0 shadow-md">
                                    <i class="fas fa-money-bill-wave text-white text-xl"></i>
                                </div>
                                <div class="flex-1">
                                    <h4 class="font-bold text-gray-900 text-lg mb-1">
                                        💵 Bayar Tunai (Cash)
                                    </h4>
                                    <p class="text-gray-500 text-sm">
                                        @if($order->order_type === 'dine_in')
                                        Bayar langsung di kasir setelah makan
                                        @else
                                        Bayar saat mengambil pesanan di restoran
                                        @endif
                                    </p>
                                    <div x-show="selectedMethod === 'cash'"
                                         x-transition
                                         class="bg-yellow-100 border border-yellow-300 rounded-xl p-3 mt-3">
                                        <p class="text-yellow-800 text-xs font-semibold flex items-center gap-2">
                                            <i class="fas fa-info-circle"></i>
                                            Pesanan akan dikonfirmasi setelah pembayaran cash diterima
                                        </p>
                                    </div>
                                </div>
                                <div class="flex-shrink-0">
                                    <div :class="selectedMethod === 'cash'
                                            ? 'bg-yellow-600 border-yellow-600'
                                            : 'bg-white border-gray-300'"
                                         class="w-6 h-6 rounded-full border-2 flex items-center justify-center transition-all">
                                        <div x-show="selectedMethod === 'cash'"
                                             class="w-3 h-3 bg-white rounded-full"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </label>
                    @endif

                </div>

                <!-- Upload Bukti Transfer (Show if bank_transfer selected) -->
                <div x-show="selectedMethod === 'bank_transfer'"
                     x-transition
                     class="mt-6 pt-6 border-t border-gray-100">
                    <h4 class="font-bold text-gray-900 mb-3 flex items-center gap-2">
                        <i class="fas fa-upload text-green-600"></i>
                        Upload Bukti Transfer
                    </h4>
                    <input type="file" id="proofInput" accept="image/*"
                           class="hidden" onchange="previewProof(this)">
                    <div onclick="document.getElementById('proofInput').click()"
                         class="border-2 border-dashed border-gray-300 rounded-2xl p-8 text-center
                                cursor-pointer hover:border-green-400 hover:bg-green-50 transition-all">
                        <div id="proofPreview" class="hidden mb-4">
                            <img id="proofImg" src="" class="max-h-48 mx-auto rounded-xl shadow-lg">
                        </div>
                        <div id="uploadPlaceholder">
                            <i class="fas fa-cloud-upload-alt text-4xl text-gray-400 mb-3"></i>
                            <p class="text-gray-600 font-semibold">Klik untuk upload bukti transfer</p>
                            <p class="text-gray-400 text-sm mt-1">JPG, PNG • Max 2MB</p>
                        </div>
                    </div>
                </div>

                <!-- Payment Button -->
                <div class="mt-8">
                    <button type="button"
                            @click="processPayment()"
                            :disabled="!selectedMethod"
                            :class="selectedMethod
                                ? 'bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 shadow-xl hover:-translate-y-1 cursor-pointer'
                                : 'bg-gray-300 cursor-not-allowed'"
                            class="w-full py-5 rounded-2xl text-white font-black text-lg
                                   transition-all flex items-center justify-center gap-3 group">
                        <i class="fas fa-lock group-hover:scale-110 transition-transform"></i>
                        <span x-text="getButtonText()">Pilih Metode Pembayaran</span>
                        <i class="fas fa-arrow-right group-hover:translate-x-1 transition-transform"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- RIGHT: Order Details -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-6 sticky top-24">

                <h3 class="font-black text-gray-900 text-lg mb-5 flex items-center gap-2">
                    <i class="fas fa-utensils text-blue-600"></i>
                    Detail Pesanan
                </h3>

                <!-- Order Items -->
                <div class="space-y-3 mb-5 max-h-64 overflow-y-auto">
                    @foreach($order->orderItems as $item)
                    <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-xl">
                        <div class="w-12 h-12 rounded-lg overflow-hidden flex-shrink-0">
                            <img src="{{ $item->menu ? $item->menu->getImageUrl() : asset('assets/images/default-menu.jpg') }}"
                                 class="w-full h-full object-cover">
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="font-semibold text-gray-900 text-sm truncate">{{ $item->menu_name }}</p>
                            <p class="text-gray-500 text-xs">
                                {{ $item->quantity }}x @ Rp {{ number_format($item->price, 0, ',', '.') }}
                            </p>
                        </div>
                        <p class="font-bold text-blue-700 text-sm flex-shrink-0">
                            Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                        </p>
                    </div>
                    @endforeach
                </div>

                <!-- Price Summary -->
                <div class="border-t border-gray-100 pt-4 space-y-3">
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600">Subtotal</span>
                        <span class="font-semibold">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600">PPN 11%</span>
                        <span class="font-semibold text-orange-600">Rp {{ number_format($order->tax, 0, ',', '.') }}</span>
                    </div>
                    @if($order->delivery_fee > 0)
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600">Ongkir</span>
                        <span class="font-semibold text-green-600">Rp {{ number_format($order->delivery_fee, 0, ',', '.') }}</span>
                    </div>
                    @endif
                    <div class="flex justify-between pt-3 border-t-2 border-blue-100">
                        <span class="font-black text-gray-900">TOTAL</span>
                        <span class="text-2xl font-black text-blue-700">
                            Rp {{ number_format($order->total, 0, ',', '.') }}
                        </span>
                    </div>
                </div>

                <!-- Security Badge -->
                <div class="mt-5 bg-green-50 border border-green-200 rounded-xl p-3 flex items-center gap-2">
                    <i class="fas fa-shield-halved text-green-600 text-lg"></i>
                    <p class="text-green-700 text-xs font-semibold">
                        Pembayaran 100% Aman & Terenkripsi
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<!-- Midtrans Snap.js -->
<script src="{{ $isProduction ? 'https://app.midtrans.com/snap/snap.js' : 'https://app.sandbox.midtrans.com/snap/snap.js' }}"
        data-client-key="{{ $midtransClientKey }}"></script>

<script>
function paymentPage() {
    return {
        selectedMethod: '',
        
        getButtonText() {
            const texts = {
                'midtrans': 'Lanjut Bayar Digital',
                'bank_transfer': 'Upload & Konfirmasi Transfer',
                'cash': 'Konfirmasi Bayar Cash',
            };
            return texts[this.selectedMethod] || 'Pilih Metode Pembayaran';
        },
        
        async processPayment() {
            if (!this.selectedMethod) {
                showToast('Pilih metode pembayaran dulu!', 'warning');
                return;
            }
            
            if (this.selectedMethod === 'midtrans') {
                await this.payWithMidtrans();
            } else if (this.selectedMethod === 'bank_transfer') {
                await this.payWithTransfer();
            } else if (this.selectedMethod === 'cash') {
                await this.payWithCash();
            }
        },
        
        async payWithMidtrans() {
            showToast('Memproses pembayaran...', 'info');
            
            try {
                const response = await fetch('{{ route("payment.create") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({ order_number: '{{ $order->order_number }}' })
                });
                
                const data = await response.json();
                
                if (data.success) {
                    window.snap.pay(data.snap_token, {
                        onSuccess: (result) => {
                            showToast('Pembayaran berhasil! 🎉', 'success');
                            setTimeout(() => {
                                window.location.href = '{{ route("payment.success") }}?order_id={{ $order->order_number }}';
                            }, 1500);
                        },
                        onPending: (result) => {
                            showToast('Menunggu pembayaran...', 'info');
                            setTimeout(() => {
                                window.location.href = '{{ route("order.detail", $order->order_number) }}';
                            }, 1500);
                        },
                        onError: (result) => {
                            showToast('Pembayaran gagal! Coba lagi.', 'error');
                        },
                        onClose: () => {
                            showToast('Pembayaran dibatalkan.', 'warning');
                        }
                    });
                } else {
                    showToast(data.message || 'Gagal memulai pembayaran!', 'error');
                }
            } catch(e) {
                showToast('Terjadi kesalahan!', 'error');
            }
        },
        
        async payWithTransfer() {
            const fileInput = document.getElementById('proofInput');
            
            if (!fileInput.files || !fileInput.files[0]) {
                showToast('Upload bukti transfer dulu!', 'warning');
                return;
            }
            
            const formData = new FormData();
            formData.append('order_number', '{{ $order->order_number }}');
            formData.append('payment_method', 'bank_transfer');
            formData.append('proof_image', fileInput.files[0]);
            
            try {
                const response = await fetch('{{ route("payment.manual") }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: formData
                });
                
                const data = await response.json();
                
                if (data.success) {
                    showToast(data.message, 'success');
                    setTimeout(() => {
                        window.location.href = data.redirect;
                    }, 1500);
                } else {
                    showToast(data.message, 'error');
                }
            } catch(e) {
                showToast('Terjadi kesalahan!', 'error');
            }
        },
        
        async payWithCash() {
            if (!confirm('Konfirmasi pembayaran CASH di kasir?')) return;
            
            try {
                const response = await fetch('{{ route("payment.manual") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({
                        order_number: '{{ $order->order_number }}',
                        payment_method: 'cash'
                    })
                });
                
                const data = await response.json();
                
                if (data.success) {
                    showToast(data.message, 'success');
                    setTimeout(() => {
                        window.location.href = data.redirect;
                    }, 1500);
                } else {
                    showToast(data.message, 'error');
                }
            } catch(e) {
                showToast('Terjadi kesalahan!', 'error');
            }
        }
    };
}

function previewProof(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('proofImg').src = e.target.result;
            document.getElementById('proofPreview').classList.remove('hidden');
            document.getElementById('uploadPlaceholder').classList.add('hidden');
        };
        reader.readAsDataURL(input.files[0]);
    }
}

function copyText(text) {
    navigator.clipboard.writeText(text);
    showToast('Nomor rekening berhasil dicopy! 📋', 'success');
}
</script>
@endpush
@endsection