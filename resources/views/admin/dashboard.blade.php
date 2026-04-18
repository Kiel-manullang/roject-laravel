@extends('layouts.admin')

@section('title', 'Admin Dashboard - Makan Yuk!')
@section('page-title', 'Dashboard')

@section('content')

<!-- Welcome -->
<div class="mb-8">
    <h1 class="text-2xl font-black text-gray-900">
        Selamat Datang, <span class="text-blue-600">{{ auth()->user()->name }}! 👋</span>
    </h1>
    <p class="text-gray-500 mt-1">
        {{ now()->format('l, d F Y') }} •
        <span class="text-green-600 font-medium">
            <i class="fas fa-circle text-xs animate-pulse"></i> Restoran Aktif
        </span>
    </p>
</div>

<!-- Stats Cards -->
<div class="grid grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
    @php
    $cards = [
        [
            'label'  => 'Total Pesanan',
            'value'  => number_format($stats['total_orders']),
            'today'  => $stats['today_orders'] . ' hari ini',
            'icon'   => 'fa-receipt',
            'color'  => 'blue',
            'bg'     => 'from-blue-500 to-blue-700',
        ],
        [
            'label'  => 'Pendapatan Bulan Ini',
            'value'  => 'Rp ' . number_format($stats['monthly_revenue'], 0, ',', '.'),
            'today'  => 'Rp ' . number_format($stats['today_revenue'], 0, ',', '.') . ' hari ini',
            'icon'   => 'fa-money-bill-wave',
            'color'  => 'green',
            'bg'     => 'from-green-500 to-green-700',
        ],
        [
            'label'  => 'Pesanan Pending',
            'value'  => number_format($stats['pending_orders']),
            'today'  => 'Perlu dikonfirmasi',
            'icon'   => 'fa-clock',
            'color'  => 'yellow',
            'bg'     => 'from-yellow-500 to-orange-500',
        ],
        [
            'label'  => 'Total Pengguna',
            'value'  => number_format($stats['total_users']),
            'today'  => number_format($stats['total_menus']) . ' menu tersedia',
            'icon'   => 'fa-users',
            'color'  => 'purple',
            'bg'     => 'from-purple-500 to-purple-700',
        ],
    ];
    @endphp

    @foreach($cards as $card)
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden
                hover:shadow-lg transition-all group">
        <div class="bg-gradient-to-r {{ $card['bg'] }} p-4">
            <div class="flex items-center justify-between">
                <div class="w-12 h-12 bg-white/20 rounded-2xl flex items-center justify-center">
                    <i class="fas {{ $card['icon'] }} text-white text-xl"></i>
                </div>
                <i class="fas fa-arrow-trend-up text-white/50 text-2xl"></i>
            </div>
        </div>
        <div class="p-4">
            <p class="text-2xl font-black text-gray-900 mt-1">{{ $card['value'] }}</p>
            <p class="text-gray-500 text-xs font-medium">{{ $card['label'] }}</p>
            <p class="text-xs mt-2 text-gray-400">
                <i class="fas fa-circle-info mr-1"></i>{{ $card['today'] }}
            </p>
        </div>
    </div>
    @endforeach
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">

    <!-- Revenue Chart -->
    <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h3 class="text-lg font-black text-gray-900">Grafik Pendapatan</h3>
                <p class="text-gray-400 text-sm">7 hari terakhir</p>
            </div>
            <div class="flex items-center gap-2 text-xs">
                <span class="flex items-center gap-1 text-blue-600 font-semibold">
                    <span class="w-3 h-3 bg-blue-600 rounded"></span> Pendapatan
                </span>
            </div>
        </div>

        <!-- Chart Bars -->
        <div class="flex items-end gap-3 h-48">
            @php
            $maxRevenue = max(array_column($chartData, 'revenue')) ?: 1;
            @endphp
            @foreach($chartData as $data)
            <div class="flex-1 flex flex-col items-center gap-2 group">
                <p class="text-xs font-bold text-gray-600 opacity-0 group-hover:opacity-100
                           transition-opacity">
                    Rp {{ number_format($data['revenue'], 0, ',', '.') }}
                </p>
                <div class="w-full rounded-t-xl transition-all duration-500 cursor-pointer
                            bg-gradient-to-t from-blue-700 to-blue-500 hover:from-blue-800 hover:to-blue-600"
                     style="height: {{ $maxRevenue > 0 ? max(4, ($data['revenue']/$maxRevenue)*180) : 4 }}px">
                </div>
                <p class="text-xs text-gray-400 font-medium">{{ $data['date'] }}</p>
                <p class="text-xs font-bold text-blue-600">{{ $data['orders'] }}</p>
            </div>
            @endforeach
        </div>
        <p class="text-center text-xs text-gray-400 mt-2">Angka di bawah = Jumlah Pesanan</p>
    </div>

    <!-- Order Status -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <h3 class="text-lg font-black text-gray-900 mb-6">Status Pesanan</h3>
        <div class="space-y-3">
            @php
            $statusConfig = [
                'pending'     => ['label' => 'Menunggu', 'color' => 'yellow', 'emoji' => '⏳'],
                'confirmed'   => ['label' => 'Dikonfirmasi', 'color' => 'blue', 'emoji' => '✅'],
                'preparing'   => ['label' => 'Dimasak', 'color' => 'orange', 'emoji' => '👨‍🍳'],
                'ready'       => ['label' => 'Siap', 'color' => 'green', 'emoji' => '🔔'],
                'completed'   => ['label' => 'Selesai', 'color' => 'green', 'emoji' => '🎉'],
                'cancelled'   => ['label' => 'Dibatalkan', 'color' => 'red', 'emoji' => '❌'],
            ];
            $totalOrders = array_sum($orderStatus) ?: 1;
            @endphp

            @foreach($orderStatus as $status => $count)
            @if(isset($statusConfig[$status]))
            <div>
                <div class="flex items-center justify-between mb-1">
                    <span class="text-sm text-gray-600 flex items-center gap-1">
                        {{ $statusConfig[$status]['emoji'] }}
                        {{ $statusConfig[$status]['label'] }}
                    </span>
                    <span class="text-sm font-bold text-gray-900">{{ $count }}</span>
                </div>
                <div class="w-full bg-gray-100 rounded-full h-2">
                    <div class="h-2 rounded-full bg-{{ $statusConfig[$status]['color'] }}-500 transition-all"
                         style="width: {{ ($count/$totalOrders)*100 }}%">
                    </div>
                </div>
            </div>
            @endif
            @endforeach
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

    <!-- Recent Orders -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="flex items-center justify-between p-5 border-b border-gray-100">
            <h3 class="text-lg font-black text-gray-900 flex items-center gap-2">
                <i class="fas fa-receipt text-blue-600"></i>
                Pesanan Terbaru
            </h3>
            <a href="{{ route('admin.orders') }}"
               class="text-blue-600 text-sm font-semibold hover:text-blue-800 flex items-center gap-1">
                Semua <i class="fas fa-arrow-right text-xs"></i>
            </a>
        </div>

        <div class="divide-y divide-gray-50">
            @foreach($recentOrders->take(6) as $order)
            <div class="p-4 hover:bg-gray-50 transition-colors flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl flex items-center justify-center text-lg flex-shrink-0
                            {{ $order->order_type === 'dine_in' ? 'bg-blue-50' :
                               ($order->order_type === 'delivery' ? 'bg-green-50' : 'bg-yellow-50') }}">
                    {{ $order->order_type === 'dine_in' ? '🪑' :
                       ($order->order_type === 'delivery' ? '🛵' : '🛍️') }}
                </div>
                <div class="flex-1 min-w-0">
                    <p class="font-bold text-gray-900 text-sm">{{ $order->order_number }}</p>
                    <p class="text-gray-400 text-xs truncate">{{ $order->customer_name }}</p>
                </div>
                <div class="text-right flex-shrink-0">
                    <p class="font-bold text-blue-700 text-sm">
                        Rp {{ number_format($order->total, 0, ',', '.') }}
                    </p>
                    @php
                    $statusColors = [
                        'pending' => 'bg-yellow-100 text-yellow-700',
                        'confirmed' => 'bg-blue-100 text-blue-700',
                        'preparing' => 'bg-orange-100 text-orange-700',
                        'ready' => 'bg-green-100 text-green-700',
                        'completed' => 'bg-green-100 text-green-700',
                        'cancelled' => 'bg-red-100 text-red-700',
                        'on_delivery' => 'bg-purple-100 text-purple-700',
                    ];
                    $statusLabels = [
                        'pending' => 'Pending', 'confirmed' => 'Konfirmasi',
                        'preparing' => 'Masak', 'ready' => 'Siap',
                        'completed' => 'Selesai', 'cancelled' => 'Batal',
                        'on_delivery' => 'Kirim'
                    ];
                    @endphp
                    <span class="text-xs px-2 py-0.5 rounded-lg font-semibold
                                 {{ $statusColors[$order->status] ?? 'bg-gray-100 text-gray-700' }}">
                        {{ $statusLabels[$order->status] ?? $order->status }}
                    </span>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <!-- Popular Menus -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="flex items-center justify-between p-5 border-b border-gray-100">
            <h3 class="text-lg font-black text-gray-900 flex items-center gap-2">
                <i class="fas fa-fire text-orange-500"></i>
                Menu Terlaris
            </h3>
            <a href="{{ route('admin.menus') }}"
               class="text-blue-600 text-sm font-semibold hover:text-blue-800 flex items-center gap-1">
                Semua <i class="fas fa-arrow-right text-xs"></i>
            </a>
        </div>

        <div class="divide-y divide-gray-50">
            @foreach($popularMenus as $idx => $menu)
            <div class="p-4 hover:bg-gray-50 transition-colors flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl flex items-center justify-center font-black
                            {{ $idx < 3 ? 'bg-yellow-100 text-yellow-700' : 'bg-gray-100 text-gray-600' }}">
                    @if($idx < 3)
                        {{ ['🥇','🥈','🥉'][$idx] }}
                    @else
                        {{ $idx + 1 }}
                    @endif
                </div>
                <div class="w-12 h-12 rounded-xl overflow-hidden flex-shrink-0">
                    <img src="{{ $menu->getImageUrl() }}" alt="{{ $menu->name }}"
                         class="w-full h-full object-cover">
                </div>
                <div class="flex-1 min-w-0">
                    <p class="font-bold text-gray-900 text-sm truncate">{{ $menu->name }}</p>
                    <p class="text-gray-400 text-xs">{{ $menu->category->name }}</p>
                </div>
                <div class="text-right flex-shrink-0">
                    <p class="font-bold text-blue-700 text-sm">
                        Rp {{ number_format($menu->price, 0, ',', '.') }}
                    </p>
                    <p class="text-xs text-orange-500 font-semibold">
                        <i class="fas fa-fire text-xs"></i>
                        {{ number_format($menu->total_sold) }}x
                    </p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>

@endsection