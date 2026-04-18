@extends('layouts.app')
@section('title', 'Detail Pesanan - ' . $order->order_number)

@section('content')
<div class="bg-gradient-to-r from-blue-700 to-blue-800 py-12">
    <div class="max-w-5xl mx-auto px-4">
        <h1 class="text-3xl font-black text-white flex items-center gap-3">
            <i class="fas fa-receipt text-yellow-400"></i>
            Detail Pesanan
        </h1>
        <p class="text-blue-200 mt-1">{{ $order->order_number }}</p>
    </div>
</div>

<div class="max-w-5xl mx-auto px-4 py-10">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

        <!-- Order Info -->
        <div class="lg:col-span-2 space-y-6">

            <!-- Status Card -->
            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-6">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-xl font-black text-gray-900">Status Pesanan</h2>
                    @php
                    $statusColors = [
                        'pending' => 'bg-yellow-100 text-yellow-700',
                        'confirmed' => 'bg-blue-100 text-blue-700',
                        'preparing' => 'bg-orange-100 text-orange-700',
                        'ready' => 'bg-green-100 text-green-700',
                        'on_delivery' => 'bg-purple-100 text-purple-700',
                        'completed' => 'bg-green-100 text-green-700',
                        'cancelled' => 'bg-red-100 text-red-700',
                    ];
                    $statusLabels = [
                        'pending' => '⏳ Menunggu Konfirmasi',
                        'confirmed' => '✅ Pesanan Dikonfirmasi',
                        'preparing' => '👨‍🍳 Sedang Dimasak',
                        'ready' => '🔔 Siap Diambil/Dikirim',
                        'on_delivery' => '🛵 Sedang Dikirim',
                        'completed' => '🎉 Pesanan Selesai',
                        'cancelled' => '❌ Pesanan Dibatalkan',
                    ];
                    @endphp
                    <span class="px-4 py-2 rounded-xl text-sm font-bold
                                 {{ $statusColors[$order->status] ?? 'bg-gray-100 text-gray-700' }}">
                        {{ $statusLabels[$order->status] ?? $order->status }}
                    </span>
                </div>

                <!-- Order Tracking Steps -->
                @if($order->status !== 'cancelled')
                @php
                $steps = [
                    ['key' => 'pending', 'label' => 'Menunggu', 'icon' => 'fa-clock', 'emoji' => '⏳'],
                    ['key' => 'confirmed', 'label' => 'Dikonfirmasi', 'icon' => 'fa-check', 'emoji' => '✅'],
                    ['key' => 'preparing', 'label' => 'Dimasak', 'icon' => 'fa-fire', 'emoji' => '👨‍🍳'],
                ];
                if ($order->order_type === 'delivery') {
                    $steps[] = ['key' => 'on_delivery', 'label' => 'Dikirim', 'icon' => 'fa-motorcycle', 'emoji' => '🛵'];
                } else {
                    $steps[] = ['key' => 'ready', 'label' => 'Siap', 'icon' => 'fa-bell', 'emoji' => '🔔'];
                }
                $steps[] = ['key' => 'completed', 'label' => 'Selesai', 'icon' => 'fa-star', 'emoji' => '🎉'];
                $allStatuses = array_column($steps, 'key');
                $currentIdx = array_search($order->status, $allStatuses);
                @endphp

                <div class="flex items-center">
                    @foreach($steps as $idx => $step)
                    <div class="flex-1 flex flex-col items-center">
                        <div class="flex items-center w-full">
                            @if($idx > 0)
                            <div class="h-1 flex-1 {{ $idx <= $currentIdx ? 'bg-blue-600' : 'bg-gray-200' }} transition-all"></div>
                            @endif
                            <div class="w-10 h-10 rounded-full flex items-center justify-center flex-shrink-0 font-bold text-sm
                                        {{ $idx < $currentIdx ? 'bg-blue-600 text-white' :
                                           ($idx === $currentIdx ? 'bg-blue-600 text-white ring-4 ring-blue-100' : 'bg-gray-200 text-gray-400') }}">
                                @if($idx < $currentIdx)
                                <i class="fas fa-check text-xs"></i>
                                @elseif($idx === $currentIdx)
                                {{ $step['emoji'] }}
                                @else
                                {{ $idx + 1 }}
                                @endif
                            </div>
                            @if($idx < count($steps)-1)
                            <div class="h-1 flex-1 {{ $idx < $currentIdx ? 'bg-blue-600' : 'bg-gray-200' }} transition-all"></div>
                            @endif
                        </div>
                        <p class="text-xs mt-2 font-semibold text-center
                                  {{ $idx <= $currentIdx ? 'text-blue-700' : 'text-gray-400' }}">
                            {{ $step['label'] }}
                        </p>
                    </div>
                    @endforeach
                </div>
                @else
                <div class="bg-red-50 border border-red-200 rounded-2xl p-4 text-center">
                    <p class="text-red-600 font-semibold">❌ Pesanan ini telah dibatalkan</p>
                    @if($order->completed_at)
                    <p class="text-red-400 text-xs mt-1">{{ $order->completed_at->format('d M Y, H:i') }}</p>
                    @endif
                </div>
                @endif
            </div>

            <!-- Order Items -->
            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-6">
                <h2 class="text-xl font-black text-gray-900 mb-5">Item Pesanan</h2>
                <div class="space-y-3">
                    @foreach($order->orderItems as $item)
                    <div class="flex items-center gap-4 p-4 bg-gray-50 rounded-2xl hover:bg-blue-50 transition-colors">
                        <div class="w-16 h-16 rounded-xl overflow-hidden flex-shrink-0">
                            <img src="{{ $item->menu ? $item->menu->getImageUrl() : asset('assets/images/default-menu.jpg') }}"
                                 alt="{{ $item->menu_name }}"
                                 class="w-full h-full object-cover">
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="font-bold text-gray-900">{{ $item->menu_name }}</p>
                            <p class="text-gray-500 text-sm">
                                {{ $item->quantity }}x @ Rp {{ number_format($item->price, 0, ',', '.') }}
                            </p>
                            @if($item->notes)
                            <p class="text-yellow-600 text-xs flex items-center gap-1 mt-0.5">
                                <i class="fas fa-note-sticky"></i> {{ $item->notes }}
                            </p>
                            @endif
                        </div>
                        <p class="font-black text-blue-700 flex-shrink-0">
                            Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                        </p>
                    </div>
                    @endforeach
                </div>

                <!-- Review Section -->
                @if($order->status === 'completed')
                <div class="mt-6 pt-6 border-t border-gray-100">
                    <h3 class="font-bold text-gray-900 mb-4 flex items-center gap-2">
                        <i class="fas fa-star text-yellow-500"></i>
                        Beri Rating & Review
                    </h3>
                    @foreach($order->orderItems as $item)
                    <div class="bg-gray-50 rounded-2xl p-4 mb-3" id="review-{{ $item->menu_id }}">
                        <div class="flex items-center gap-3 mb-3">
                            <div class="w-10 h-10 rounded-xl overflow-hidden">
                                <img src="{{ $item->menu ? $item->menu->getImageUrl() : asset('assets/images/default-menu.jpg') }}"
                                     class="w-full h-full object-cover">
                            </div>
                            <p class="font-semibold text-gray-800 text-sm">{{ $item->menu_name }}</p>
                        </div>

                        <!-- Star Rating -->
                        <div class="flex items-center gap-1 mb-3" id="stars-{{ $item->menu_id }}">
                            @for($i = 1; $i <= 5; $i++)
                            <button type="button"
                                    onclick="setRating({{ $item->menu_id }}, {{ $i }})"
                                    class="star-btn text-3xl text-gray-300 hover:text-yellow-400
                                           transition-colors cursor-pointer"
                                    data-menu="{{ $item->menu_id }}"
                                    data-rating="{{ $i }}">
                                ★
                            </button>
                            @endfor
                            <input type="hidden" id="rating-{{ $item->menu_id }}" value="0">
                        </div>

                        <textarea id="reviewText-{{ $item->menu_id }}" rows="2"
                                  placeholder="Tulis review kamu... (opsional)"
                                  class="w-full px-3 py-2 border-2 border-gray-200 rounded-xl text-sm
                                         focus:outline-none focus:border-blue-500 bg-white resize-none mb-3"></textarea>

                        <button onclick="submitReview('{{ $order->order_number }}', {{ $item->menu_id }})"
                                class="flex items-center gap-2 bg-blue-600 text-white px-5 py-2.5
                                       rounded-xl text-sm font-bold hover:bg-blue-700 transition-all">
                            <i class="fas fa-paper-plane text-xs"></i>
                            Kirim Review
                        </button>
                    </div>
                    @endforeach
                </div>
                @endif
            </div>
        </div>

        <!-- Order Summary -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-6 sticky top-24 space-y-6">

                <!-- Order Meta -->
                <div>
                    <h3 class="font-black text-gray-900 text-lg mb-4">Info Pesanan</h3>
                    <div class="space-y-3">
                        @foreach([
                            ['icon' => 'fa-hashtag', 'label' => 'No. Pesanan', 'value' => $order->order_number, 'color' => 'blue'],
                            ['icon' => 'fa-user', 'label' => 'Pemesan', 'value' => $order->customer_name, 'color' => 'blue'],
                            ['icon' => 'fa-phone', 'label' => 'No. HP', 'value' => $order->customer_phone, 'color' => 'blue'],
                            ['icon' => 'fa-calendar', 'label' => 'Tanggal', 'value' => $order->created_at->format('d M Y, H:i'), 'color' => 'blue'],
                        ] as $info)
                        <div class="flex items-start gap-3 p-3 bg-gray-50 rounded-xl">
                            <i class="fas {{ $info['icon'] }} text-blue-500 mt-0.5 w-4"></i>
                            <div>
                                <p class="text-xs text-gray-400">{{ $info['label'] }}</p>
                                <p class="text-sm font-semibold text-gray-800">{{ $info['value'] }}</p>
                            </div>
                        </div>
                        @endforeach

                        <!-- Order Type -->
                        <div class="flex items-start gap-3 p-3 bg-gray-50 rounded-xl">
                            <span class="text-lg">
                                {{ $order->order_type === 'dine_in' ? '🪑' : ($order->order_type === 'delivery' ? '🛵' : '🛍️') }}
                            </span>
                            <div>
                                <p class="text-xs text-gray-400">Jenis Pesanan</p>
                                <p class="text-sm font-semibold text-gray-800">
                                    {{ $order->order_type === 'dine_in' ? 'Dine-In' : ($order->order_type === 'delivery' ? 'Delivery' : 'Takeaway') }}
                                </p>
                                @if($order->table)
                                <p class="text-xs text-blue-600">Meja {{ $order->table->table_number }}</p>
                                @endif
                                @if($order->delivery_address)
                                <p class="text-xs text-gray-500 mt-1">{{ $order->delivery_address }}</p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Payment Summary -->
                <div class="border-t border-gray-100 pt-5">
                    <h3 class="font-black text-gray-900 mb-4">Rincian Bayar</h3>
                    <div class="space-y-3">
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Subtotal</span>
                            <span class="font-semibold">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600 flex items-center gap-1">
                                <i class="fas fa-percent text-xs text-orange-500"></i> PPN (11%)
                            </span>
                            <span class="font-semibold text-orange-600">
                                + Rp {{ number_format($order->tax, 0, ',', '.') }}
                            </span>
                        </div>
                        @if($order->delivery_fee > 0)
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Ongkir</span>
                            <span class="font-semibold text-green-600">
                                + Rp {{ number_format($order->delivery_fee, 0, ',', '.') }}
                            </span>
                        </div>
                        @endif
                        <div class="flex justify-between pt-3 border-t-2 border-blue-100">
                            <span class="font-black text-gray-900">TOTAL</span>
                            <span class="text-2xl font-black text-blue-700">
                                Rp {{ number_format($order->total, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>

                    <!-- Payment Status -->
                    <div class="mt-4 p-3 rounded-xl {{ $order->payment_status === 'paid' ? 'bg-green-50 border border-green-200' : 'bg-red-50 border border-red-200' }}">
                        <p class="text-sm font-bold {{ $order->payment_status === 'paid' ? 'text-green-700' : 'text-red-700' }}">
                            {{ $order->payment_status === 'paid' ? '✅ Pembayaran Lunas' : '❌ Belum Dibayar' }}
                        </p>
                        @if($order->payment && $order->payment->paid_at)
                        <p class="text-xs text-gray-500 mt-1">{{ $order->payment->paid_at->format('d M Y, H:i') }}</p>
                        @endif
                    </div>
                </div>

                <!-- Actions -->
                <div class="space-y-3 border-t border-gray-100 pt-5">
                    @if($order->payment_status === 'unpaid' && $order->status === 'pending')
                    <a href="{{ route('payment.index', $order->order_number) }}"
                       class="w-full flex items-center justify-center gap-2 bg-green-600 text-white
                              py-3.5 rounded-xl font-bold hover:bg-green-700 transition-all shadow-lg">
                        <i class="fas fa-credit-card"></i> Bayar Sekarang
                    </a>
                    @endif

                    @if(in_array($order->status, ['pending', 'confirmed']))
                    <button onclick="cancelOrder('{{ $order->order_number }}')"
                            class="w-full flex items-center justify-center gap-2 border-2 border-red-300
                                   text-red-600 py-3.5 rounded-xl font-semibold hover:bg-red-50 transition-all">
                        <i class="fas fa-times"></i> Batalkan Pesanan
                    </button>
                    @endif

                    <a href="{{ route('user.orders') }}"
                       class="w-full flex items-center justify-center gap-2 border-2 border-gray-200
                              text-gray-600 py-3.5 rounded-xl font-semibold hover:bg-gray-50 transition-all">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function setRating(menuId, rating) {
    document.getElementById('rating-' + menuId).value = rating;
    document.querySelectorAll(`[data-menu="${menuId}"]`).forEach((btn, idx) => {
        btn.classList.toggle('text-yellow-400', idx < rating);
        btn.classList.toggle('text-gray-300', idx >= rating);
    });
}

async function submitReview(orderNumber, menuId) {
    const rating = document.getElementById('rating-' + menuId).value;
    const review = document.getElementById('reviewText-' + menuId).value;

    if (rating === '0') {
        showToast('Pilih rating bintang dulu!', 'warning');
        return;
    }

    try {
        const response = await fetch(`/orders/${orderNumber}/review`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({ menu_id: menuId, rating: parseInt(rating), review })
        });

        const data = await response.json();
        if (data.success) {
            showToast(data.message, 'success');
            const reviewBox = document.getElementById('review-' + menuId);
            reviewBox.innerHTML = `
                <div class="flex items-center gap-2 text-green-600">
                    <i class="fas fa-circle-check text-xl"></i>
                    <p class="font-semibold">Review berhasil dikirim! Terima kasih 😊</p>
                </div>`;
        } else {
            showToast(data.message, 'error');
        }
    } catch(e) {
        showToast('Gagal mengirim review!', 'error');
    }
}

async function cancelOrder(orderNumber) {
    if (!confirm('Yakin batalkan pesanan ini?')) return;
    try {
        const response = await fetch(`/orders/${orderNumber}/cancel`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        });
        const data = await response.json();
        if (data.success) {
            showToast(data.message, 'success');
            setTimeout(() => location.reload(), 1000);
        } else {
            showToast(data.message, 'error');
        }
    } catch(e) {
        showToast('Gagal membatalkan!', 'error');
    }
}
</script>
@endpush
@endsection