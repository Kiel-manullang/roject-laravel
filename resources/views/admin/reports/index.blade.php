@extends('layouts.admin')
@section('title', 'Laporan Penjualan')
@section('page-title', 'Laporan Penjualan')

@section('content')

<!-- Filter Date -->
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 mb-6">
    <form method="GET" class="flex flex-wrap items-end gap-4">
        <div>
            <label class="block text-sm font-bold text-gray-700 mb-2">
                <i class="fas fa-calendar text-blue-600 mr-1"></i> Dari Tanggal
            </label>
            <input type="date" name="start_date"
                   value="{{ $startDate->format('Y-m-d') }}"
                   class="px-4 py-2.5 border-2 border-gray-200 rounded-xl focus:outline-none
                          focus:border-blue-500 bg-gray-50 text-gray-700 transition-all text-sm">
        </div>
        <div>
            <label class="block text-sm font-bold text-gray-700 mb-2">
                <i class="fas fa-calendar text-blue-600 mr-1"></i> Sampai Tanggal
            </label>
            <input type="date" name="end_date"
                   value="{{ $endDate->format('Y-m-d') }}"
                   class="px-4 py-2.5 border-2 border-gray-200 rounded-xl focus:outline-none
                          focus:border-blue-500 bg-gray-50 text-gray-700 transition-all text-sm">
        </div>
        <div class="flex gap-2">
            <button type="submit"
                    class="flex items-center gap-2 px-5 py-2.5 bg-blue-600 text-white rounded-xl
                           text-sm font-semibold hover:bg-blue-700 transition-all">
                <i class="fas fa-filter text-xs"></i> Filter
            </button>
            <a href="{{ route('admin.reports.export', request()->all()) }}"
               class="flex items-center gap-2 px-5 py-2.5 bg-green-600 text-white rounded-xl
                      text-sm font-semibold hover:bg-green-700 transition-all">
                <i class="fas fa-download text-xs"></i> Export CSV
            </a>
        </div>

        <!-- Quick Filters -->
        <div class="flex gap-2 ml-auto">
            @foreach([
                ['label' => 'Hari Ini', 'start' => now()->format('Y-m-d'), 'end' => now()->format('Y-m-d')],
                ['label' => '7 Hari', 'start' => now()->subDays(7)->format('Y-m-d'), 'end' => now()->format('Y-m-d')],
                ['label' => 'Bulan Ini', 'start' => now()->startOfMonth()->format('Y-m-d'), 'end' => now()->format('Y-m-d')],
            ] as $quick)
            <a href="{{ route('admin.reports', ['start_date' => $quick['start'], 'end_date' => $quick['end']]) }}"
               class="px-3 py-2 bg-gray-100 text-gray-600 rounded-lg text-xs font-semibold
                      hover:bg-blue-100 hover:text-blue-700 transition-all">
                {{ $quick['label'] }}
            </a>
            @endforeach
        </div>
    </form>
</div>

<!-- Summary Stats -->
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    @php
    $summaryCards = [
        ['icon' => 'fa-money-bill-wave', 'label' => 'Total Pendapatan', 'value' => 'Rp ' . number_format($stats['total_revenue'], 0, ',', '.'), 'color' => 'green', 'bg' => 'from-green-500 to-green-700'],
        ['icon' => 'fa-receipt', 'label' => 'Total Pesanan', 'value' => number_format($stats['total_orders']), 'color' => 'blue', 'bg' => 'from-blue-500 to-blue-700'],
        ['icon' => 'fa-chart-line', 'label' => 'Rata-rata/Pesanan', 'value' => 'Rp ' . number_format($stats['avg_order'], 0, ',', '.'), 'color' => 'purple', 'bg' => 'from-purple-500 to-purple-700'],
        ['icon' => 'fa-percent', 'label' => 'Total Pajak 11%', 'value' => 'Rp ' . number_format($stats['total_tax'], 0, ',', '.'), 'color' => 'orange', 'bg' => 'from-orange-500 to-orange-600'],
    ];
    @endphp

    @foreach($summaryCards as $card)
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="bg-gradient-to-r {{ $card['bg'] }} p-4">
            <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center">
                <i class="fas {{ $card['icon'] }} text-white"></i>
            </div>
        </div>
        <div class="p-4">
            <p class="text-xl font-black text-gray-900">{{ $card['value'] }}</p>
            <p class="text-gray-500 text-xs mt-1">{{ $card['label'] }}</p>
            <p class="text-xs text-gray-400 mt-1">
                {{ $startDate->format('d M') }} - {{ $endDate->format('d M Y') }}
            </p>
        </div>
    </div>
    @endforeach
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">

    <!-- Revenue Chart -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <h3 class="text-lg font-black text-gray-900 mb-6 flex items-center gap-2">
            <i class="fas fa-chart-bar text-blue-600"></i>
            Grafik Pendapatan Harian
        </h3>
        @if(!empty($revenueByDay))
        <div class="flex items-end gap-1 h-48 overflow-x-auto">
            @php
            $maxRev = max(array_column($revenueByDay, 'revenue')) ?: 1;
            @endphp
            @foreach($revenueByDay as $day)
            <div class="flex-shrink-0 flex flex-col items-center gap-1 group"
                 style="min-width: {{ count($revenueByDay) > 15 ? '20px' : '30px' }}">
                <p class="text-xs text-gray-500 opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap">
                    Rp {{ number_format($day['revenue'], 0, ',', '.') }}
                </p>
                <div class="w-full rounded-t-lg transition-all duration-300 cursor-pointer
                            {{ $day['revenue'] > 0 ? 'bg-gradient-to-t from-blue-700 to-blue-500 hover:from-blue-800 hover:to-blue-600' : 'bg-gray-100' }}"
                     style="height: {{ $day['revenue'] > 0 ? max(4, ($day['revenue']/$maxRev)*160) : 4 }}px">
                </div>
                <p class="text-xs text-gray-400 whitespace-nowrap" style="font-size:10px">
                    {{ $day['date'] }}
                </p>
            </div>
            @endforeach
        </div>
        @else
        <div class="flex items-center justify-center h-48 text-gray-400">
            <div class="text-center">
                <i class="fas fa-chart-bar text-4xl mb-3 text-gray-200"></i>
                <p>Tidak ada data untuk periode ini</p>
            </div>
        </div>
        @endif
    </div>

    <!-- Order by Type Chart -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <h3 class="text-lg font-black text-gray-900 mb-6 flex items-center gap-2">
            <i class="fas fa-chart-pie text-blue-600"></i>
            Distribusi Jenis Pesanan
        </h3>
        @php
        $totalOrderByType = array_sum($orderByType) ?: 1;
        $typeConfig = [
            'dine_in'  => ['label' => '🪑 Dine-In',  'color' => 'blue'],
            'delivery' => ['label' => '🛵 Delivery',  'color' => 'green'],
            'takeaway' => ['label' => '🛍️ Takeaway', 'color' => 'yellow'],
        ];
        @endphp
        <div class="space-y-5">
            @foreach($orderByType as $type => $count)
            @php $pct = round(($count/$totalOrderByType)*100); @endphp
            <div>
                <div class="flex items-center justify-between mb-2">
                    <span class="text-sm font-semibold text-gray-700">
                        {{ $typeConfig[$type]['label'] ?? $type }}
                    </span>
                    <div class="flex items-center gap-3">
                        <span class="text-sm font-bold text-gray-900">{{ $count }} pesanan</span>
                        <span class="text-xs bg-gray-100 text-gray-600 px-2 py-0.5 rounded-full font-semibold">
                            {{ $pct }}%
                        </span>
                    </div>
                </div>
                <div class="w-full bg-gray-100 rounded-full h-3">
                    <div class="h-3 rounded-full transition-all duration-700
                                bg-{{ $typeConfig[$type]['color'] ?? 'blue' }}-500"
                         style="width: {{ $pct }}%"></div>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Total Summary -->
        <div class="mt-6 pt-6 border-t border-gray-100 grid grid-cols-3 gap-4 text-center">
            @foreach($orderByType as $type => $count)
            <div class="bg-gray-50 rounded-xl p-3">
                <p class="text-xl font-black text-gray-900">{{ $count }}</p>
                <p class="text-xs text-gray-500 mt-1">
                    {{ $type === 'dine_in' ? 'Dine-In' : ($type === 'delivery' ? 'Delivery' : 'Takeaway') }}
                </p>
            </div>
            @endforeach
        </div>
    </div>
</div>

<!-- Top Selling Menus -->
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="flex items-center justify-between p-5 border-b border-gray-100">
        <h3 class="text-lg font-black text-gray-900 flex items-center gap-2">
            <i class="fas fa-fire text-orange-500"></i>
            Menu Terlaris Periode Ini
        </h3>
        <span class="text-sm text-gray-500">
            {{ $startDate->format('d M') }} - {{ $endDate->format('d M Y') }}
        </span>
    </div>

    @if($topMenus->isEmpty())
    <div class="text-center py-16">
        <i class="fas fa-chart-bar text-4xl text-gray-200 mb-3"></i>
        <p class="text-gray-500">Tidak ada data penjualan untuk periode ini</p>
    </div>
    @else
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="bg-gray-50 border-b border-gray-100">
                    <th class="text-left px-5 py-3 text-xs font-bold text-gray-500 uppercase">Rank</th>
                    <th class="text-left px-5 py-3 text-xs font-bold text-gray-500 uppercase">Menu</th>
                    <th class="text-left px-5 py-3 text-xs font-bold text-gray-500 uppercase">Terjual</th>
                    <th class="text-left px-5 py-3 text-xs font-bold text-gray-500 uppercase">Pendapatan</th>
                    <th class="text-left px-5 py-3 text-xs font-bold text-gray-500 uppercase">Share</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @foreach($topMenus as $idx => $menu)
                @php
                $totalRevenue = $topMenus->sum('total_revenue') ?: 1;
                $share = round(($menu->total_revenue / $totalRevenue) * 100);
                @endphp
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-5 py-4">
                        <div class="w-9 h-9 rounded-xl flex items-center justify-center font-black text-lg
                                    {{ $idx < 3 ? 'bg-yellow-100' : 'bg-gray-100' }}">
                            {{ ['🥇','🥈','🥉'][$idx] ?? ($idx + 1) }}
                        </div>
                    </td>
                    <td class="px-5 py-4">
                        <p class="font-bold text-gray-900">{{ $menu->menu_name }}</p>
                    </td>
                    <td class="px-5 py-4">
                        <span class="inline-flex items-center gap-1 bg-orange-100 text-orange-700
                                     text-sm font-bold px-3 py-1 rounded-lg">
                            <i class="fas fa-fire text-xs"></i>
                            {{ number_format($menu->total_sold) }}x
                        </span>
                    </td>
                    <td class="px-5 py-4">
                        <p class="font-black text-blue-700">
                            Rp {{ number_format($menu->total_revenue, 0, ',', '.') }}
                        </p>
                    </td>
                    <td class="px-5 py-4">
                        <div class="flex items-center gap-2">
                            <div class="flex-1 bg-gray-100 rounded-full h-2">
                                <div class="h-2 bg-blue-500 rounded-full"
                                     style="width:{{ $share }}%"></div>
                            </div>
                            <span class="text-xs font-bold text-gray-600 w-8">{{ $share }}%</span>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif
</div>

@endsection