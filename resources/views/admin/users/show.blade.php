@extends('layouts.admin')
@section('title', 'Detail Pengguna - ' . $user->name)
@section('page-title', 'Detail Pengguna')

@section('content')

<div class="flex items-center gap-4 mb-6">
    <a href="{{ route('admin.users') }}"
       class="w-10 h-10 bg-white border border-gray-200 rounded-xl flex items-center justify-center
              text-gray-600 hover:bg-blue-50 hover:border-blue-300 hover:text-blue-600 transition-all">
        <i class="fas fa-arrow-left text-sm"></i>
    </a>
    <h2 class="text-xl font-black text-gray-900">Detail: {{ $user->name }}</h2>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    <!-- User Info -->
    <div class="space-y-5">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="bg-gradient-to-r from-blue-600 to-blue-700 p-8 text-center">
                <div class="w-24 h-24 bg-white/20 rounded-3xl flex items-center justify-center
                            mx-auto text-5xl font-black text-white mb-4 border-2 border-white/30">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
                <h3 class="text-xl font-black text-white">{{ $user->name }}</h3>
                <p class="text-blue-200 text-sm mt-1">{{ $user->email }}</p>
                <div class="mt-3">
                    <span class="px-3 py-1.5 rounded-xl text-xs font-bold
                                 {{ $user->is_verified
                                     ? 'bg-green-400/20 text-green-300 border border-green-400/30'
                                     : 'bg-red-400/20 text-red-300 border border-red-400/30' }}">
                        {{ $user->is_verified ? '✅ Terverifikasi' : '❌ Belum Verifikasi' }}
                    </span>
                </div>
            </div>
            <div class="p-5 space-y-3">
                @foreach([
                    ['icon' => 'fa-phone', 'label' => 'No HP', 'value' => $user->phone ?? '-'],
                    ['icon' => 'fa-location-dot', 'label' => 'Alamat', 'value' => $user->address ?? '-'],
                    ['icon' => 'fa-calendar', 'label' => 'Bergabung', 'value' => $user->created_at->format('d M Y')],
                ] as $info)
                <div class="flex items-start gap-3 p-3 bg-gray-50 rounded-xl">
                    <i class="fas {{ $info['icon'] }} text-blue-500 mt-0.5 w-4 flex-shrink-0"></i>
                    <div>
                        <p class="text-xs text-gray-400">{{ $info['label'] }}</p>
                        <p class="text-sm font-semibold text-gray-800">{{ $info['value'] }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Stats -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
            <h3 class="font-black text-gray-900 mb-4 flex items-center gap-2">
                <i class="fas fa-chart-bar text-blue-600"></i> Statistik
            </h3>
            <div class="space-y-3">
                @foreach([
                    ['label' => 'Total Pesanan', 'value' => $stats['total_orders'], 'icon' => 'fa-receipt', 'color' => 'blue'],
                    ['label' => 'Total Belanja', 'value' => 'Rp ' . number_format($stats['total_spent'], 0, ',', '.'), 'icon' => 'fa-wallet', 'color' => 'green'],
                ] as $stat)
                <div class="flex items-center gap-3 p-3 bg-{{ $stat['color'] }}-50 rounded-xl">
                    <i class="fas {{ $stat['icon'] }} text-{{ $stat['color'] }}-600"></i>
                    <div>
                        <p class="text-xs text-gray-500">{{ $stat['label'] }}</p>
                        <p class="font-black text-gray-900">{{ $stat['value'] }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Order History -->
    <div class="lg:col-span-2">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-5 border-b border-gray-100">
                <h3 class="font-black text-gray-900 text-lg flex items-center gap-2">
                    <i class="fas fa-history text-blue-600"></i>
                    Riwayat Pesanan
                </h3>
            </div>
            @if($orders->isEmpty())
            <div class="text-center py-16">
                <i class="fas fa-receipt text-4xl text-gray-200 mb-3"></i>
                <p class="text-gray-500">Belum ada pesanan</p>
            </div>
            @else
            <div class="divide-y divide-gray-50">
                @foreach($orders as $order)
                <div class="p-4 hover:bg-gray-50 transition-colors">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl flex items-center justify-center text-lg
                                        {{ $order->order_type === 'dine_in' ? 'bg-blue-50' :
                                           ($order->order_type === 'delivery' ? 'bg-green-50' : 'bg-yellow-50') }}">
                                {{ $order->order_type === 'dine_in' ? '🪑' : ($order->order_type === 'delivery' ? '🛵' : '🛍️') }}
                            </div>
                            <div>
                                <p class="font-bold text-gray-900 text-sm">{{ $order->order_number }}</p>
                                <p class="text-gray-400 text-xs">{{ $order->created_at->format('d M Y, H:i') }}</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="font-black text-blue-700">
                                Rp {{ number_format($order->total, 0, ',', '.') }}
                            </p>
                            @php
                            $sc = ['pending'=>'bg-yellow-100 text-yellow-700','confirmed'=>'bg-blue-100 text-blue-700','preparing'=>'bg-orange-100 text-orange-700','ready'=>'bg-green-100 text-green-700','completed'=>'bg-green-100 text-green-700','cancelled'=>'bg-red-100 text-red-700','on_delivery'=>'bg-purple-100 text-purple-700'];
                            $sl = ['pending'=>'Pending','confirmed'=>'Konfirmasi','preparing'=>'Masak','ready'=>'Siap','completed'=>'Selesai','cancelled'=>'Batal','on_delivery'=>'Kirim'];
                            @endphp
                            <span class="text-xs px-2 py-0.5 rounded-lg font-semibold mt-1 inline-block
                                         {{ $sc[$order->status] ?? 'bg-gray-100 text-gray-700' }}">
                                {{ $sl[$order->status] ?? $order->status }}
                            </span>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            @endif
        </div>
    </div>
</div>
@endsection