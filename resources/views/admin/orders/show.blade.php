@extends('layouts.admin')
@section('title', 'Detail Pesanan - ' . $order->order_number)
@section('page-title', 'Detail Pesanan')

@section('content')

<div class="flex items-center gap-4 mb-6">
    <a href="{{ route('admin.orders') }}"
       class="w-10 h-10 bg-white border border-gray-200 rounded-xl flex items-center justify-center
              text-gray-600 hover:bg-blue-50 hover:border-blue-300 hover:text-blue-600 transition-all">
        <i class="fas fa-arrow-left text-sm"></i>
    </a>
    <div>
        <h2 class="text-xl font-black text-gray-900">{{ $order->order_number }}</h2>
        <p class="text-gray-500 text-sm">{{ $order->created_at->format('d M Y, H:i') }}</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    <!-- Left: Order Details -->
    <div class="lg:col-span-2 space-y-6">

        <!-- Status Update Card -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-black text-gray-900">Update Status Pesanan</h3>
                @php
                $statusColors = [
                    'pending'     => 'bg-yellow-100 text-yellow-700 border-yellow-200',
                    'confirmed'   => 'bg-blue-100 text-blue-700 border-blue-200',
                    'preparing'   => 'bg-orange-100 text-orange-700 border-orange-200',
                    'ready'       => 'bg-green-100 text-green-700 border-green-200',
                    'on_delivery' => 'bg-purple-100 text-purple-700 border-purple-200',
                    'completed'   => 'bg-green-100 text-green-700 border-green-200',
                    'cancelled'   => 'bg-red-100 text-red-700 border-red-200',
                ];
                $statusLabels = [
                    'pending'     => '⏳ Menunggu',
                    'confirmed'   => '✅ Dikonfirmasi',
                    'preparing'   => '👨‍🍳 Dimasak',
                    'ready'       => '🔔 Siap',
                    'on_delivery' => '🛵 Dikirim',
                    'completed'   => '🎉 Selesai',
                    'cancelled'   => '❌ Dibatalkan',
                ];
                @endphp
                <span class="px-4 py-2 rounded-xl text-sm font-bold border
                             {{ $statusColors[$order->status] ?? 'bg-gray-100 text-gray-700 border-gray-200' }}">
                    {{ $statusLabels[$order->status] ?? $order->status }}
                </span>
            </div>

            @if(!in_array($order->status, ['completed', 'cancelled']))
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                @php
                $nextStatuses = [
                    ['value' => 'confirmed',   'label' => 'Konfirmasi',   'icon' => 'fa-check',        'color' => 'blue'],
                    ['value' => 'preparing',   'label' => 'Mulai Masak',  'icon' => 'fa-fire',         'color' => 'orange'],
                    ['value' => 'ready',       'label' => 'Siap Ambil',   'icon' => 'fa-bell',         'color' => 'green'],
                    ['value' => 'on_delivery', 'label' => 'Kirim',        'icon' => 'fa-motorcycle',   'color' => 'purple'],
                    ['value' => 'completed',   'label' => 'Selesai',      'icon' => 'fa-star',         'color' => 'green'],
                    ['value' => 'cancelled',   'label' => 'Batalkan',     'icon' => 'fa-times',        'color' => 'red'],
                ];
                @endphp
                @foreach($nextStatuses as $s)
                @if($s['value'] !== $order->status)
                <button onclick="updateOrderStatus({{ $order->id }}, '{{ $s['value'] }}')"
                        class="flex items-center justify-center gap-2 py-3 px-4 rounded-xl text-sm
                               font-semibold transition-all border-2
                               {{ $s['color'] === 'red'
                                   ? 'border-red-200 bg-red-50 text-red-700 hover:bg-red-600 hover:text-white hover:border-red-600'
                                   : 'border-' . $s['color'] . '-200 bg-' . $s['color'] . '-50 text-' . $s['color'] . '-700 hover:bg-' . $s['color'] . '-600 hover:text-white hover:border-' . $s['color'] . '-600' }}">
                    <i class="fas {{ $s['icon'] }} text-xs"></i>
                    {{ $s['label'] }}
                </button>
                @endif
                @endforeach
            </div>
            @else
            <div class="bg-gray-50 rounded-xl p-4 text-center text-gray-500">
                <i class="fas fa-lock mr-2"></i>
                Pesanan sudah {{ $order->status === 'completed' ? 'selesai' : 'dibatalkan' }}, status tidak dapat diubah
            </div>
            @endif
        </div>

        <!-- Order Items -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <h3 class="text-lg font-black text-gray-900 mb-5 flex items-center gap-2">
                <i class="fas fa-utensils text-blue-600"></i>
                Item Pesanan ({{ $order->orderItems->count() }} item)
            </h3>
            <div class="space-y-3">
                @foreach($order->orderItems as $item)
                <div class="flex items-center gap-4 p-4 bg-gray-50 rounded-2xl">
                    <div class="w-16 h-16 rounded-xl overflow-hidden flex-shrink-0 shadow-sm">
                        <img src="{{ $item->menu ? $item->menu->getImageUrl() : asset('assets/images/default-menu.jpg') }}"
                             alt="{{ $item->menu_name }}"
                             class="w-full h-full object-cover">
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="font-bold text-gray-900">{{ $item->menu_name }}</p>
                        <p class="text-gray-500 text-sm">
                            {{ $item->quantity }} porsi × Rp {{ number_format($item->price, 0, ',', '.') }}
                        </p>
                        @if($item->notes)
                        <p class="text-yellow-600 text-xs mt-1 flex items-center gap-1">
                            <i class="fas fa-note-sticky"></i> {{ $item->notes }}
                        </p>
                        @endif
                    </div>
                    <div class="text-right flex-shrink-0">
                        <p class="text-xl font-black text-blue-700">
                            Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                        </p>
                    </div>
                </div>
                @endforeach
            </div>

            @if($order->notes)
            <div class="mt-4 p-4 bg-yellow-50 border border-yellow-200 rounded-xl">
                <p class="text-sm font-bold text-yellow-700 mb-1">
                    <i class="fas fa-note-sticky mr-1"></i> Catatan dari Customer:
                </p>
                <p class="text-yellow-800 text-sm">{{ $order->notes }}</p>
            </div>
            @endif
        </div>

        <!-- Payment Info -->
        @if($order->payment)
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <h3 class="text-lg font-black text-gray-900 mb-5 flex items-center gap-2">
                <i class="fas fa-credit-card text-blue-600"></i>
                Info Pembayaran
            </h3>
            <div class="grid grid-cols-2 gap-4">
                @foreach([
                    ['label' => 'ID Transaksi', 'value' => $order->payment->transaction_id],
                    ['label' => 'Metode', 'value' => strtoupper(str_replace('_', ' ', $order->payment->payment_method))],
                    ['label' => 'Status', 'value' => strtoupper($order->payment->status)],
                    ['label' => 'Jumlah', 'value' => 'Rp ' . number_format($order->payment->amount, 0, ',', '.')],
                ] as $info)
                <div class="p-3 bg-gray-50 rounded-xl">
                    <p class="text-xs text-gray-400 mb-1">{{ $info['label'] }}</p>
                    <p class="font-bold text-gray-800 text-sm">{{ $info['value'] }}</p>
                </div>
                @endforeach
            </div>
            @if($order->payment->paid_at)
            <div class="mt-3 p-3 bg-green-50 border border-green-200 rounded-xl">
                <p class="text-green-700 text-sm font-semibold flex items-center gap-2">
                    <i class="fas fa-check-circle"></i>
                    Dibayar pada: {{ $order->payment->paid_at->format('d M Y, H:i') }}
                </p>
            </div>
            @endif
        </div>
        @endif
    </div>

    <!-- Right: Summary -->
    <div class="space-y-6">

        <!-- Customer Info -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <h3 class="text-lg font-black text-gray-900 mb-4 flex items-center gap-2">
                <i class="fas fa-user text-blue-600"></i>
                Info Customer
            </h3>
            <div class="space-y-3">
                @foreach([
                    ['icon' => 'fa-user', 'label' => 'Nama', 'value' => $order->customer_name],
                    ['icon' => 'fa-phone', 'label' => 'No HP', 'value' => $order->customer_phone],
                    ['icon' => 'fa-envelope', 'label' => 'Email', 'value' => $order->user->email],
                ] as $info)
                <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-xl">
                    <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center flex-shrink-0">
                        <i class="fas {{ $info['icon'] }} text-blue-600 text-xs"></i>
                    </div>
                    <div>
                        <p class="text-xs text-gray-400">{{ $info['label'] }}</p>
                        <p class="text-sm font-semibold text-gray-800">{{ $info['value'] }}</p>
                    </div>
                </div>
                @endforeach

                <!-- Order Type -->
                <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-xl">
                    <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center flex-shrink-0 text-sm">
                        {{ $order->order_type === 'dine_in' ? '🪑' : ($order->order_type === 'delivery' ? '🛵' : '🛍️') }}
                    </div>
                    <div>
                        <p class="text-xs text-gray-400">Jenis Pesanan</p>
                        <p class="text-sm font-semibold text-gray-800">
                            {{ $order->order_type === 'dine_in' ? 'Dine-In' : ($order->order_type === 'delivery' ? 'Delivery' : 'Takeaway') }}
                        </p>
                        @if($order->table)
                        <p class="text-xs text-blue-600">Meja {{ $order->table->table_number }} (Kapasitas {{ $order->table->capacity }})</p>
                        @endif
                        @if($order->delivery_address)
                        <p class="text-xs text-gray-500 mt-1 leading-relaxed">{{ $order->delivery_address }}</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Price Summary -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <h3 class="text-lg font-black text-gray-900 mb-4 flex items-center gap-2">
                <i class="fas fa-calculator text-blue-600"></i>
                Rincian Harga
            </h3>
            <div class="space-y-3">
                <div class="flex justify-between text-sm">
                    <span class="text-gray-600">Subtotal</span>
                    <span class="font-semibold">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-gray-600 flex items-center gap-1">
                        <i class="fas fa-percent text-xs text-orange-500"></i> PPN 11%
                    </span>
                    <span class="font-semibold text-orange-600">+ Rp {{ number_format($order->tax, 0, ',', '.') }}</span>
                </div>
                @if($order->delivery_fee > 0)
                <div class="flex justify-between text-sm">
                    <span class="text-gray-600">Ongkir</span>
                    <span class="font-semibold text-green-600">+ Rp {{ number_format($order->delivery_fee, 0, ',', '.') }}</span>
                </div>
                @endif
                <div class="flex justify-between pt-3 border-t-2 border-blue-100">
                    <span class="font-black text-gray-900 text-lg">TOTAL</span>
                    <span class="text-2xl font-black text-blue-700">
                        Rp {{ number_format($order->total, 0, ',', '.') }}
                    </span>
                </div>
            </div>

            <!-- Payment Status Badge -->
            <div class="mt-4 p-3 rounded-xl text-center
                        {{ $order->payment_status === 'paid'
                            ? 'bg-green-50 border border-green-200'
                            : 'bg-red-50 border border-red-200' }}">
                <p class="font-bold text-sm
                          {{ $order->payment_status === 'paid' ? 'text-green-700' : 'text-red-700' }}">
                    {{ $order->payment_status === 'paid' ? '✅ Sudah Dibayar' : '❌ Belum Dibayar' }}
                </p>
            </div>
        </div>

        <!-- Print Button -->
        <button onclick="window.print()"
                class="w-full flex items-center justify-center gap-2 bg-gray-800 text-white
                       py-3.5 rounded-xl font-semibold hover:bg-gray-900 transition-all">
            <i class="fas fa-print"></i> Cetak Struk
        </button>
    </div>
</div>

@push('scripts')
<script>
async function updateOrderStatus(orderId, status) {
    const labels = {
        confirmed: 'Konfirmasi', preparing: 'Mulai Masak', ready: 'Siap Ambil',
        on_delivery: 'Kirim', completed: 'Selesai', cancelled: 'Batalkan'
    };
    if (!confirm(`Update status ke "${labels[status]}"?`)) return;

    try {
        const response = await fetch(`/admin/orders/${orderId}/status`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({ status })
        });
        const data = await response.json();
        if (data.success) {
            showToast(data.message, 'success');
            setTimeout(() => location.reload(), 1000);
        } else {
            showToast(data.message || 'Gagal!', 'error');
        }
    } catch(e) {
        showToast('Terjadi kesalahan!', 'error');
    }
}
</script>
@endpush
@endsection