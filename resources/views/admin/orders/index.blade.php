@extends('layouts.admin')
@section('title', 'Kelola Pesanan')
@section('page-title', 'Kelola Pesanan')

@section('content')

<!-- Filter Tabs -->
<div class="flex gap-2 mb-6 overflow-x-auto pb-1">
    @php
    $tabs = [
        'all' => ['label' => 'Semua', 'count' => $statusCounts['all'], 'color' => 'gray'],
        'pending' => ['label' => '⏳ Pending', 'count' => $statusCounts['pending'], 'color' => 'yellow'],
        'confirmed' => ['label' => '✅ Konfirmasi', 'count' => $statusCounts['confirmed'], 'color' => 'blue'],
        'preparing' => ['label' => '👨‍🍳 Masak', 'count' => $statusCounts['preparing'], 'color' => 'orange'],
        'ready' => ['label' => '🔔 Siap', 'count' => $statusCounts['ready'], 'color' => 'green'],
        'on_delivery' => ['label' => '🛵 Kirim', 'count' => $statusCounts['on_delivery'], 'color' => 'purple'],
        'completed' => ['label' => '🎉 Selesai', 'count' => $statusCounts['completed'], 'color' => 'green'],
        'cancelled' => ['label' => '❌ Batal', 'count' => $statusCounts['cancelled'], 'color' => 'red'],
    ];
    @endphp

    @foreach($tabs as $value => $tab)
    <a href="{{ route('admin.orders', array_merge(request()->except('status','page'), ['status' => $value])) }}"
       class="flex-shrink-0 flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-semibold
              transition-all whitespace-nowrap
              {{ request('status', 'all') === $value
                  ? 'bg-blue-600 text-white shadow-lg'
                  : 'bg-white text-gray-600 border border-gray-200 hover:border-blue-300' }}">
        {{ $tab['label'] }}
        <span class="px-2 py-0.5 rounded-full text-xs font-black
                     {{ request('status', 'all') === $value ? 'bg-white/20 text-white' : 'bg-gray-100 text-gray-600' }}">
            {{ $tab['count'] }}
        </span>
    </a>
    @endforeach
</div>

<!-- Search & Filter -->
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4 mb-6">
    <form method="GET" class="flex flex-wrap gap-3">
        <input type="hidden" name="status" value="{{ request('status') }}">

        <div class="flex-1 min-w-48 relative">
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Cari nomor order / nama customer..."
                   class="w-full pl-10 pr-4 py-2.5 border-2 border-gray-200 rounded-xl text-sm
                          focus:outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-100
                          bg-gray-50 focus:bg-white transition-all">
            <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
        </div>

        <select name="order_type"
                class="px-4 py-2.5 border-2 border-gray-200 rounded-xl text-sm focus:outline-none
                       focus:border-blue-500 bg-gray-50 text-gray-700 transition-all">
            <option value="all">Semua Tipe</option>
            <option value="dine_in" {{ request('order_type') === 'dine_in' ? 'selected' : '' }}>🪑 Dine-In</option>
            <option value="delivery" {{ request('order_type') === 'delivery' ? 'selected' : '' }}>🛵 Delivery</option>
            <option value="takeaway" {{ request('order_type') === 'takeaway' ? 'selected' : '' }}>🛍️ Takeaway</option>
        </select>

        <input type="date" name="date" value="{{ request('date') }}"
               class="px-4 py-2.5 border-2 border-gray-200 rounded-xl text-sm focus:outline-none
                      focus:border-blue-500 bg-gray-50 text-gray-700 transition-all">

        <button type="submit"
                class="px-5 py-2.5 bg-blue-600 text-white rounded-xl text-sm font-semibold
                       hover:bg-blue-700 transition-all flex items-center gap-2">
            <i class="fas fa-filter text-xs"></i> Filter
        </button>

        @if(request()->hasAny(['search', 'order_type', 'date']))
        <a href="{{ route('admin.orders', ['status' => request('status')]) }}"
           class="px-5 py-2.5 border-2 border-gray-200 text-gray-600 rounded-xl text-sm
                  font-semibold hover:bg-gray-50 transition-all flex items-center gap-2">
            <i class="fas fa-rotate-left text-xs"></i> Reset
        </a>
        @endif
    </form>
</div>

<!-- Orders Table -->
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="bg-gray-50 border-b border-gray-100">
                    <th class="text-left px-5 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Order</th>
                    <th class="text-left px-5 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Customer</th>
                    <th class="text-left px-5 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Tipe</th>
                    <th class="text-left px-5 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Total</th>
                    <th class="text-left px-5 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="text-left px-5 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Bayar</th>
                    <th class="text-left px-5 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Waktu</th>
                    <th class="text-left px-5 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($orders as $order)
                <tr class="hover:bg-gray-50 transition-colors group">
                    <td class="px-5 py-4">
                        <p class="font-bold text-gray-900 text-sm">{{ $order->order_number }}</p>
                        <p class="text-gray-400 text-xs">{{ $order->orderItems->count() }} item</p>
                    </td>
                    <td class="px-5 py-4">
                        <p class="font-semibold text-gray-800 text-sm">{{ $order->customer_name }}</p>
                        <p class="text-gray-400 text-xs">{{ $order->customer_phone }}</p>
                    </td>
                    <td class="px-5 py-4">
                        <span class="flex items-center gap-1.5 text-sm font-medium">
                            {{ $order->order_type === 'dine_in' ? '🪑 Dine-In' :
                               ($order->order_type === 'delivery' ? '🛵 Delivery' : '🛍️ Takeaway') }}
                        </span>
                        @if($order->table)
                        <span class="text-xs text-blue-600">Meja {{ $order->table->table_number }}</span>
                        @endif
                    </td>
                    <td class="px-5 py-4">
                        <p class="font-black text-blue-700">
                            Rp {{ number_format($order->total, 0, ',', '.') }}
                        </p>
                        <p class="text-xs text-orange-500">PPN: Rp {{ number_format($order->tax, 0, ',', '.') }}</p>
                    </td>
                    <td class="px-5 py-4">
                        @php
                        $sColors = [
                            'pending' => 'bg-yellow-100 text-yellow-700',
                            'confirmed' => 'bg-blue-100 text-blue-700',
                            'preparing' => 'bg-orange-100 text-orange-700',
                            'ready' => 'bg-green-100 text-green-700',
                            'on_delivery' => 'bg-purple-100 text-purple-700',
                            'completed' => 'bg-green-100 text-green-700',
                            'cancelled' => 'bg-red-100 text-red-700',
                        ];
                        $sLabels = [
                            'pending' => 'Pending', 'confirmed' => 'Konfirmasi',
                            'preparing' => 'Masak', 'ready' => 'Siap',
                            'on_delivery' => 'Dikirim', 'completed' => 'Selesai',
                            'cancelled' => 'Dibatalkan'
                        ];
                        @endphp
                        <span class="px-3 py-1.5 rounded-xl text-xs font-bold
                                     {{ $sColors[$order->status] ?? 'bg-gray-100 text-gray-700' }}">
                            {{ $sLabels[$order->status] ?? $order->status }}
                        </span>
                    </td>
                    <td class="px-5 py-4">
                        <span class="px-3 py-1.5 rounded-xl text-xs font-bold
                                     {{ $order->payment_status === 'paid'
                                         ? 'bg-green-100 text-green-700'
                                         : 'bg-red-100 text-red-700' }}">
                            {{ $order->payment_status === 'paid' ? '✅ Lunas' : '❌ Belum' }}
                        </span>
                    </td>
                    <td class="px-5 py-4 text-xs text-gray-400">
                        {{ $order->created_at->format('d/m/Y') }}<br>
                        {{ $order->created_at->format('H:i') }}
                    </td>
                    <td class="px-5 py-4">
                        <div class="flex items-center gap-2">
                            <a href="{{ route('admin.orders.show', $order->id) }}"
                               class="w-9 h-9 bg-blue-50 text-blue-700 rounded-xl flex items-center
                                      justify-center hover:bg-blue-600 hover:text-white transition-all">
                                <i class="fas fa-eye text-sm"></i>
                            </a>

                            @if(!in_array($order->status, ['completed', 'cancelled']))
                            <div class="relative" x-data="{ open: false }">
                                <button @click="open = !open"
                                        class="w-9 h-9 bg-green-50 text-green-700 rounded-xl flex items-center
                                               justify-center hover:bg-green-600 hover:text-white transition-all">
                                    <i class="fas fa-pen text-sm"></i>
                                </button>

                                <div x-show="open" @click.away="open = false"
                                     class="absolute right-0 mt-2 w-44 bg-white rounded-2xl shadow-xl
                                            border border-gray-100 overflow-hidden z-20">
                                    @foreach([
                                        ['value' => 'confirmed', 'label' => '✅ Konfirmasi'],
                                        ['value' => 'preparing', 'label' => '👨‍🍳 Mulai Masak'],
                                        ['value' => 'ready', 'label' => '🔔 Siap Diambil'],
                                        ['value' => 'on_delivery', 'label' => '🛵 Dikirim'],
                                        ['value' => 'completed', 'label' => '🎉 Selesai'],
                                        ['value' => 'cancelled', 'label' => '❌ Batalkan'],
                                    ] as $statusOpt)
                                    <button onclick="updateStatus({{ $order->id }}, '{{ $statusOpt['value'] }}')"
                                            class="w-full text-left px-4 py-3 text-sm hover:bg-blue-50
                                                   hover:text-blue-700 transition-colors font-medium">
                                        {{ $statusOpt['label'] }}
                                    </button>
                                    @endforeach
                                </div>
                            </div>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center py-16">
                        <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-3">
                            <i class="fas fa-receipt text-2xl text-gray-300"></i>
                        </div>
                        <p class="text-gray-500 font-medium">Belum ada pesanan</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    @if($orders->hasPages())
    <div class="px-5 py-4 border-t border-gray-100 flex items-center justify-between">
        <p class="text-sm text-gray-500">
            Menampilkan {{ $orders->firstItem() }}-{{ $orders->lastItem() }} dari {{ $orders->total() }} pesanan
        </p>
        <div class="flex gap-2">
            @if(!$orders->onFirstPage())
            <a href="{{ $orders->previousPageUrl() }}"
               class="w-9 h-9 flex items-center justify-center rounded-xl bg-gray-100 text-gray-600
                      hover:bg-blue-50 hover:text-blue-600 transition-all">
                <i class="fas fa-chevron-left text-sm"></i>
            </a>
            @endif
            @foreach($orders->getUrlRange(1, $orders->lastPage()) as $page => $url)
            @if($page == $orders->currentPage())
            <span class="w-9 h-9 flex items-center justify-center rounded-xl bg-blue-600 text-white font-bold text-sm">
                {{ $page }}
            </span>
            @else
            <a href="{{ $url }}"
               class="w-9 h-9 flex items-center justify-center rounded-xl bg-gray-100 text-gray-600
                      hover:bg-blue-50 hover:text-blue-600 transition-all text-sm">
                {{ $page }}
            </a>
            @endif
            @endforeach
            @if($orders->hasMorePages())
            <a href="{{ $orders->nextPageUrl() }}"
               class="w-9 h-9 flex items-center justify-center rounded-xl bg-gray-100 text-gray-600
                      hover:bg-blue-50 hover:text-blue-600 transition-all">
                <i class="fas fa-chevron-right text-sm"></i>
            </a>
            @endif
        </div>
    </div>
    @endif
</div>

@push('scripts')
<script>
async function updateStatus(orderId, status) {
    if (!confirm('Update status pesanan?')) return;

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
            setTimeout(() => location.reload(), 800);
        } else {
            showToast(data.message || 'Gagal update status!', 'error');
        }
    } catch(e) {
        showToast('Terjadi kesalahan!', 'error');
    }
}
</script>
@endpush
@endsection