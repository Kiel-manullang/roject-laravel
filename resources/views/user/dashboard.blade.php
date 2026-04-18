@extends('layouts.app')

@section('title', 'Dashboard - Makan Yuk!')

@section('content')

<!-- Header -->
<div class="bg-gradient-to-r from-blue-700 via-blue-600 to-blue-800 py-12">
    <div class="max-w-7xl mx-auto px-4">
        <div class="flex items-center gap-5">
            <div class="w-20 h-20 bg-white/20 rounded-3xl flex items-center justify-center
                        text-4xl font-black text-white border-2 border-white/30 shadow-xl">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>
            <div>
                <p class="text-blue-200 text-sm mb-1">Selamat datang kembali 👋</p>
                <h1 class="text-3xl font-black text-white">{{ auth()->user()->name }}</h1>
                <div class="flex items-center gap-3 mt-2">
                    <span class="flex items-center gap-1.5 bg-green-500/20 text-green-300
                                 text-xs px-3 py-1 rounded-full font-medium">
                        <span class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></span>
                        Akun Aktif
                    </span>
                    <span class="text-blue-200 text-xs">
                        <i class="fas fa-envelope mr-1"></i>{{ auth()->user()->email }}
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 py-10">

    <!-- Stats Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-10">
        @php
        $statCards = [
            ['icon' => 'fa-receipt', 'color' => 'blue', 'value' => $stats['total_orders'], 'label' => 'Total Pesanan', 'prefix' => ''],
            ['icon' => 'fa-circle-check', 'color' => 'green', 'value' => $stats['completed_orders'], 'label' => 'Pesanan Selesai', 'prefix' => ''],
            ['icon' => 'fa-clock', 'color' => 'yellow', 'value' => $stats['pending_orders'], 'label' => 'Sedang Diproses', 'prefix' => ''],
            ['icon' => 'fa-wallet', 'color' => 'purple', 'value' => 'Rp ' . number_format($stats['total_spent'], 0, ',', '.'), 'label' => 'Total Belanja', 'prefix' => ''],
        ];
        @endphp

        @foreach($statCards as $card)
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 hover:shadow-lg transition-all group">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-{{ $card['color'] }}-100 group-hover:bg-{{ $card['color'] }}-600
                            rounded-2xl flex items-center justify-center transition-all">
                    <i class="fas {{ $card['icon'] }} text-{{ $card['color'] }}-600
                               group-hover:text-white transition-colors text-lg"></i>
                </div>
            </div>
            <p class="text-2xl font-black text-gray-900">{{ $card['value'] }}</p>
            <p class="text-gray-500 text-sm mt-1">{{ $card['label'] }}</p>
        </div>
        @endforeach
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

        <!-- Recent Orders -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="flex items-center justify-between p-6 border-b border-gray-100">
                    <h2 class="text-xl font-black text-gray-900 flex items-center gap-2">
                        <i class="fas fa-clock-rotate-left text-blue-600"></i>
                        Pesanan Terbaru
                    </h2>
                    <a href="{{ route('user.orders') }}"
                       class="text-blue-600 text-sm font-semibold hover:text-blue-800
                              flex items-center gap-1 group">
                        Lihat Semua
                        <i class="fas fa-arrow-right text-xs group-hover:translate-x-1 transition-transform"></i>
                    </a>
                </div>

                @if($orders->isEmpty())
                <div class="text-center py-16">
                    <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-receipt text-3xl text-gray-300"></i>
                    </div>
                    <p class="text-gray-500 font-medium">Belum ada pesanan</p>
                    <a href="{{ route('menu.index') }}"
                       class="inline-flex items-center gap-2 mt-4 bg-blue-600 text-white
                              px-6 py-3 rounded-xl text-sm font-bold hover:bg-blue-700 transition-all">
                        <i class="fas fa-utensils"></i> Pesan Sekarang
                    </a>
                </div>
                @else
                <div class="divide-y divide-gray-50">
                    @foreach($orders as $order)
                    <div class="p-5 hover:bg-gray-50 transition-colors group">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-4">
                                <!-- Order Type Icon -->
                                <div class="w-12 h-12 rounded-2xl flex items-center justify-center text-xl
                                            {{ $order->order_type === 'dine_in' ? 'bg-blue-100' :
                                               ($order->order_type === 'delivery' ? 'bg-green-100' : 'bg-yellow-100') }}">
                                    {{ $order->order_type === 'dine_in' ? '🪑' :
                                       ($order->order_type === 'delivery' ? '🛵' : '🛍️') }}
                                </div>
                                <div>
                                    <p class="font-bold text-gray-900">{{ $order->order_number }}</p>
                                    <p class="text-gray-500 text-xs mt-0.5">
                                        {{ $order->orderItems->count() }} item •
                                        {{ $order->created_at->format('d M Y, H:i') }}
                                    </p>
                                    <div class="flex items-center gap-2 mt-1">
                                        <!-- Status Badge -->
                                        @php
                                        $statusConfig = [
                                            'pending'     => ['bg-yellow-100 text-yellow-700', '⏳'],
                                            'confirmed'   => ['bg-blue-100 text-blue-700', '✅'],
                                            'preparing'   => ['bg-orange-100 text-orange-700', '👨‍🍳'],
                                            'ready'       => ['bg-green-100 text-green-700', '🔔'],
                                            'on_delivery' => ['bg-purple-100 text-purple-700', '🛵'],
                                            'completed'   => ['bg-green-100 text-green-700', '✅'],
                                            'cancelled'   => ['bg-red-100 text-red-700', '❌'],
                                        ];
                                        $statusLabels = [
                                            'pending'     => 'Menunggu',
                                            'confirmed'   => 'Dikonfirmasi',
                                            'preparing'   => 'Dimasak',
                                            'ready'       => 'Siap',
                                            'on_delivery' => 'Dikirim',
                                            'completed'   => 'Selesai',
                                            'cancelled'   => 'Dibatalkan',
                                        ];
                                        @endphp
                                        <span class="text-xs px-2.5 py-1 rounded-full font-semibold
                                                     {{ $statusConfig[$order->status][0] ?? 'bg-gray-100 text-gray-700' }}">
                                            {{ $statusConfig[$order->status][1] ?? '' }}
                                            {{ $statusLabels[$order->status] ?? $order->status }}
                                        </span>
                                        <!-- Payment Badge -->
                                        <span class="text-xs px-2.5 py-1 rounded-full font-semibold
                                                     {{ $order->payment_status === 'paid' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                            {{ $order->payment_status === 'paid' ? '💳 Lunas' : '⚠️ Belum Bayar' }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="text-right">
                                <p class="font-black text-blue-700 text-lg">
                                    Rp {{ number_format($order->total, 0, ',', '.') }}
                                </p>
                                <a href="{{ route('order.detail', $order->order_number) }}"
                                   class="text-xs text-blue-600 hover:text-blue-800 font-semibold
                                          group-hover:underline mt-1 block">
                                    Detail →
                                </a>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                @endif
            </div>
        </div>

        <!-- Right Panel -->
        <div class="space-y-6">

            <!-- Quick Actions -->
            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-6">
                <h3 class="font-black text-gray-900 text-lg mb-5 flex items-center gap-2">
                    <i class="fas fa-bolt text-yellow-500"></i>
                    Aksi Cepat
                </h3>
                <div class="space-y-3">
                    @foreach([
                        ['href' => route('menu.index'), 'icon' => 'fa-utensils', 'color' => 'blue', 'title' => 'Pesan Makanan', 'desc' => 'Browse menu & pesan'],
                        ['href' => route('cart.index'), 'icon' => 'fa-cart-shopping', 'color' => 'green', 'title' => 'Keranjang', 'desc' => 'Lihat keranjang kamu'],
                        ['href' => route('user.orders'), 'icon' => 'fa-receipt', 'color' => 'purple', 'title' => 'Pesanan Saya', 'desc' => 'Tracking pesanan'],
                        ['href' => route('user.profile'), 'icon' => 'fa-user-pen', 'color' => 'orange', 'title' => 'Edit Profil', 'desc' => 'Update data diri'],
                    ] as $action)
                    <a href="{{ $action['href'] }}"
                       class="flex items-center gap-3 p-3 rounded-2xl hover:bg-gray-50 transition-all group">
                        <div class="w-11 h-11 bg-{{ $action['color'] }}-100 rounded-xl flex items-center
                                    justify-center group-hover:bg-{{ $action['color'] }}-600 transition-all">
                            <i class="fas {{ $action['icon'] }} text-{{ $action['color'] }}-600
                                       group-hover:text-white transition-colors"></i>
                        </div>
                        <div>
                            <p class="font-semibold text-gray-800 text-sm">{{ $action['title'] }}</p>
                            <p class="text-gray-400 text-xs">{{ $action['desc'] }}</p>
                        </div>
                        <i class="fas fa-chevron-right text-gray-300 ml-auto text-xs
                                  group-hover:text-{{ $action['color'] }}-500 group-hover:translate-x-1
                                  transition-all"></i>
                    </a>
                    @endforeach
                </div>
            </div>

            <!-- Profile Info -->
            <div class="bg-gradient-to-br from-blue-600 to-blue-800 rounded-3xl p-6 text-white">
                <h3 class="font-black text-lg mb-4 flex items-center gap-2">
                    <i class="fas fa-user-circle"></i>
                    Info Akun
                </h3>
                <div class="space-y-3">
                    <div class="flex items-center gap-3 bg-white/10 rounded-xl p-3">
                        <i class="fas fa-user text-blue-200 w-4"></i>
                        <div>
                            <p class="text-xs text-blue-200">Nama</p>
                            <p class="font-semibold text-sm">{{ auth()->user()->name }}</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3 bg-white/10 rounded-xl p-3">
                        <i class="fas fa-envelope text-blue-200 w-4"></i>
                        <div>
                            <p class="text-xs text-blue-200">Email</p>
                            <p class="font-semibold text-sm truncate">{{ auth()->user()->email }}</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3 bg-white/10 rounded-xl p-3">
                        <i class="fas fa-phone text-blue-200 w-4"></i>
                        <div>
                            <p class="text-xs text-blue-200">Nomor HP</p>
                            <p class="font-semibold text-sm">{{ auth()->user()->phone ?? '-' }}</p>
                        </div>
                    </div>
                </div>
                <a href="{{ route('user.profile') }}"
                   class="mt-4 w-full flex items-center justify-center gap-2 bg-white/20
                          hover:bg-white/30 text-white py-3 rounded-xl font-semibold text-sm
                          transition-all border border-white/20">
                    <i class="fas fa-pen"></i> Edit Profil
                </a>
            </div>
        </div>
    </div>
</div>

@endsection