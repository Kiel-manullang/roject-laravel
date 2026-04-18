@extends('layouts.app')
@section('title', 'Pesanan Saya - Makan Yuk!')

@section('content')

<div class="bg-gradient-to-r from-blue-700 to-blue-800 py-12">
    <div class="max-w-7xl mx-auto px-4">
        <h1 class="text-3xl font-black text-white flex items-center gap-3">
            <i class="fas fa-receipt text-yellow-400"></i>
            Pesanan Saya
        </h1>
        <p class="text-blue-200 mt-2">Riwayat dan status semua pesanan kamu</p>
    </div>
</div>

<div class="max-w-5xl mx-auto px-4 py-10">

    <!-- Filter Status -->
    <div class="flex gap-2 mb-8 overflow-x-auto pb-2">
        @php
        $filters = [
            'all'         => ['label' => 'Semua', 'icon' => 'fa-list'],
            'pending'     => ['label' => 'Menunggu', 'icon' => 'fa-clock'],
            'preparing'   => ['label' => 'Dimasak', 'icon' => 'fa-fire'],
            'ready'       => ['label' => 'Siap', 'icon' => 'fa-bell'],
            'completed'   => ['label' => 'Selesai', 'icon' => 'fa-check'],
            'cancelled'   => ['label' => 'Dibatalkan', 'icon' => 'fa-times'],
        ];
        @endphp

        @foreach($filters as $value => $filter)
        <a href="{{ route('user.orders', ['status' => $value]) }}"
           class="flex-shrink-0 flex items-center gap-2 px-5 py-2.5 rounded-xl font-semibold text-sm
                  transition-all {{ request('status', 'all') === $value
                      ? 'bg-blue-600 text-white shadow-lg shadow-blue-200'
                      : 'bg-white text-gray-600 border border-gray-200 hover:border-blue-300 hover:text-blue-600' }}">
            <i class="fas {{ $filter['icon'] }} text-xs"></i>
            {{ $filter['label'] }}
        </a>
        @endforeach
    </div>

    <!-- Orders List -->
    @if($orders->isEmpty())
    <div class="text-center py-24">
        <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
            <i class="fas fa-receipt text-4xl text-gray-300"></i>
        </div>
        <h3 class="text-xl font-bold text-gray-700 mb-2">Belum Ada Pesanan</h3>
        <p class="text-gray-400 mb-6">Ayo pesan makanan favoritmu sekarang!</p>
        <a href="{{ route('menu.index') }}"
           class="inline-flex items-center gap-2 bg-blue-600 text-white px-8 py-4 rounded-2xl
                  font-bold hover:bg-blue-700 transition-all shadow-lg">
            <i class="fas fa-utensils"></i> Lihat Menu
        </a>
    </div>
    @else
    <div class="space-y-4">
        @foreach($orders as $order)
        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden
                    hover:shadow-lg transition-all">
            <!-- Order Header -->
            <div class="p-5 border-b border-gray-50">
                <div class="flex items-center justify-between flex-wrap gap-3">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 rounded-2xl flex items-center justify-center text-xl
                                    {{ $order->order_type === 'dine_in' ? 'bg-blue-50' :
                                       ($order->order_type === 'delivery' ? 'bg-green-50' : 'bg-yellow-50') }}">
                            {{ $order->order_type === 'dine_in' ? '🪑' :
                               ($order->order_type === 'delivery' ? '🛵' : '🛍️') }}
                        </div>
                        <div>
                            <p class="font-black text-gray-900">{{ $order->order_number }}</p>
                            <p class="text-gray-400 text-xs">
                                {{ $order->created_at->format('d M Y, H:i') }}
                            </p>
                        </div>
                    </div>

                    <div class="flex items-center gap-2">
                        @php
                        $statusConfig = [
                            'pending'     => 'bg-yellow-100 text-yellow-700 border-yellow-200',
                            'confirmed'   => 'bg-blue-100 text-blue-700 border-blue-200',
                            'preparing'   => 'bg-orange-100 text-orange-700 border-orange-200',
                            'ready'       => 'bg-green-100 text-green-700 border-green-200',
                            'on_delivery' => 'bg-purple-100 text-purple-700 border-purple-200',
                            'completed'   => 'bg-green-100 text-green-700 border-green-200',
                            'cancelled'   => 'bg-red-100 text-red-700 border-red-200',
                        ];
                        $statusEmoji = [
                            'pending' => '⏳', 'confirmed' => '✅', 'preparing' => '👨‍🍳',
                            'ready' => '🔔', 'on_delivery' => '🛵', 'completed' => '🎉', 'cancelled' => '❌'
                        ];
                        $statusLabel = [
                            'pending' => 'Menunggu', 'confirmed' => 'Dikonfirmasi',
                            'preparing' => 'Dimasak', 'ready' => 'Siap Diambil',
                            'on_delivery' => 'Dikirim', 'completed' => 'Selesai', 'cancelled' => 'Dibatalkan'
                        ];
                        @endphp
                        <span class="px-3 py-1.5 rounded-xl text-xs font-bold border
                                     {{ $statusConfig[$order->status] ?? 'bg-gray-100 text-gray-700 border-gray-200' }}">
                            {{ $statusEmoji[$order->status] ?? '' }}
                            {{ $statusLabel[$order->status] ?? $order->status }}
                        </span>
                        <span class="px-3 py-1.5 rounded-xl text-xs font-bold border
                                     {{ $order->payment_status === 'paid'
                                         ? 'bg-green-100 text-green-700 border-green-200'
                                         : 'bg-red-100 text-red-700 border-red-200' }}">
                            {{ $order->payment_status === 'paid' ? '💳 Lunas' : '💸 Belum Bayar' }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Order Items Preview -->
            <div class="p-5">
                <div class="flex items-center gap-3 mb-4">
                    @foreach($order->orderItems->take(3) as $item)
                    <div class="flex items-center gap-2 bg-gray-50 rounded-xl px-3 py-2 text-sm">
                        <span class="w-5 h-5 bg-blue-600 text-white rounded-md flex items-center
                                     justify-center text-xs font-bold">
                            {{ $item->quantity }}
                        </span>
                        <span class="text-gray-700 font-medium text-xs">
                            {{ Str::limit($item->menu_name, 20) }}
                        </span>
                    </div>
                    @endforeach
                    @if($order->orderItems->count() > 3)
                    <span class="text-gray-400 text-xs font-medium">
                        +{{ $order->orderItems->count() - 3 }} lainnya
                    </span>
                    @endif
                </div>

                <!-- Order Tracking -->
                @if(!in_array($order->status, ['cancelled', 'completed']))
                <div class="mb-4">
                    <div class="flex items-center gap-0">
                        @php
                        $steps = ['pending', 'confirmed', 'preparing', 'ready', 'completed'];
                        if($order->order_type === 'delivery') {
                            $steps = ['pending', 'confirmed', 'preparing', 'on_delivery', 'completed'];
                        }
                        $currentIdx = array_search($order->status, $steps);
                        @endphp
                        @foreach($steps as $idx => $step)
                        <div class="flex-1 flex items-center {{ $idx < count($steps)-1 ? '' : '' }}">
                            <div class="flex flex-col items-center w-full">
                                <div class="w-7 h-7 rounded-full flex items-center justify-center text-xs font-bold
                                            {{ $idx <= $currentIdx
                                                ? 'bg-blue-600 text-white'
                                                : 'bg-gray-200 text-gray-400' }}">
                                    @if($idx < $currentIdx)
                                        <i class="fas fa-check text-xs"></i>
                                    @else
                                        {{ $idx + 1 }}
                                    @endif
                                </div>
                                <span class="text-xs mt-1 text-center leading-tight
                                             {{ $idx <= $currentIdx ? 'text-blue-600 font-semibold' : 'text-gray-400' }}">
                                    {{ ['Menunggu','Konfirmasi','Masak','Siap/Kirim','Selesai'][$idx] ?? '' }}
                                </span>
                            </div>
                            @if($idx < count($steps)-1)
                            <div class="h-0.5 flex-1 -mt-4
                                        {{ $idx < $currentIdx ? 'bg-blue-600' : 'bg-gray-200' }}">
                            </div>
                            @endif
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

                <!-- Actions -->
                <div class="flex items-center justify-between pt-4 border-t border-gray-50">
                    <p class="text-2xl font-black text-blue-700">
                        Rp {{ number_format($order->total, 0, ',', '.') }}
                    </p>
                    <div class="flex gap-2">
                        @if($order->payment_status === 'unpaid' && $order->status === 'pending')
                        <a href="{{ route('payment.index', $order->order_number) }}"
                           class="flex items-center gap-2 bg-green-600 text-white px-4 py-2.5
                                  rounded-xl text-sm font-bold hover:bg-green-700 transition-all">
                            <i class="fas fa-credit-card"></i>
                            Bayar
                        </a>
                        @endif
                        <a href="{{ route('order.detail', $order->order_number) }}"
                           class="flex items-center gap-2 bg-blue-50 text-blue-700 px-4 py-2.5
                                  rounded-xl text-sm font-bold hover:bg-blue-100 transition-all">
                            <i class="fas fa-eye"></i>
                            Detail
                        </a>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Pagination -->
    @if($orders->hasPages())
    <div class="mt-8 flex justify-center gap-2">
        @if(!$orders->onFirstPage())
        <a href="{{ $orders->previousPageUrl() }}"
           class="w-10 h-10 flex items-center justify-center rounded-xl bg-white border border-gray-200
                  text-gray-600 hover:bg-blue-50 hover:border-blue-300 hover:text-blue-600 transition-all">
            <i class="fas fa-chevron-left text-sm"></i>
        </a>
        @endif

        @foreach($orders->getUrlRange(1, $orders->lastPage()) as $page => $url)
        @if($page == $orders->currentPage())
        <span class="w-10 h-10 flex items-center justify-center rounded-xl bg-blue-600 text-white font-bold">
            {{ $page }}
        </span>
        @else
        <a href="{{ $url }}"
           class="w-10 h-10 flex items-center justify-center rounded-xl bg-white border border-gray-200
                  text-gray-600 hover:bg-blue-50 hover:border-blue-300 hover:text-blue-600 transition-all">
            {{ $page }}
        </a>
        @endif
        @endforeach

        @if($orders->hasMorePages())
        <a href="{{ $orders->nextPageUrl() }}"
           class="w-10 h-10 flex items-center justify-center rounded-xl bg-white border border-gray-200
                  text-gray-600 hover:bg-blue-50 hover:border-blue-300 hover:text-blue-600 transition-all">
            <i class="fas fa-chevron-right text-sm"></i>
        </a>
        @endif
    </div>
    @endif
    @endif
</div>
@endsection