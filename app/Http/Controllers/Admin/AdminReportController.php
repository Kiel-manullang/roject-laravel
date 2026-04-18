<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderItem;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AdminReportController extends Controller
{
    public function index(Request $request)
    {
        $startDate = $request->start_date ? Carbon::parse($request->start_date) : Carbon::now()->startOfMonth();
        $endDate   = $request->end_date ? Carbon::parse($request->end_date) : Carbon::now();

        $orders = Order::whereBetween('created_at', [$startDate->startOfDay(), $endDate->endOfDay()])
                       ->where('payment_status', 'paid');

        $stats = [
            'total_revenue'  => $orders->sum('total'),
            'total_orders'   => $orders->count(),
            'avg_order'      => $orders->count() > 0 ? $orders->sum('total') / $orders->count() : 0,
            'total_tax'      => $orders->sum('tax'),
        ];

        // Revenue by day
        $revenueByDay = [];
        $currentDate = clone $startDate;
        while ($currentDate->lte($endDate)) {
            $dayRevenue = Order::whereDate('created_at', $currentDate)
                               ->where('payment_status', 'paid')
                               ->sum('total');
            $revenueByDay[] = [
                'date'    => $currentDate->format('d M'),
                'revenue' => $dayRevenue,
            ];
            $currentDate->addDay();
        }

        // Top selling menus
        $topMenus = OrderItem::select('menu_id', 'menu_name')
                             ->selectRaw('SUM(quantity) as total_sold, SUM(subtotal) as total_revenue')
                             ->whereHas('order', function ($q) use ($startDate, $endDate) {
                                 $q->whereBetween('created_at', [$startDate, $endDate])
                                   ->where('payment_status', 'paid');
                             })
                             ->groupBy('menu_id', 'menu_name')
                             ->orderByDesc('total_sold')
                             ->take(10)
                             ->get();

        // Order by type
        $orderByType = [
            'dine_in'  => Order::whereBetween('created_at', [$startDate, $endDate])->where('order_type', 'dine_in')->count(),
            'delivery' => Order::whereBetween('created_at', [$startDate, $endDate])->where('order_type', 'delivery')->count(),
            'takeaway' => Order::whereBetween('created_at', [$startDate, $endDate])->where('order_type', 'takeaway')->count(),
        ];

        return view('admin.reports.index', compact(
            'stats', 'revenueByDay', 'topMenus', 'orderByType', 'startDate', 'endDate'
        ));
    }

    public function export(Request $request)
    {
        // Simple CSV export
        $startDate = $request->start_date ? Carbon::parse($request->start_date) : Carbon::now()->startOfMonth();
        $endDate   = $request->end_date ? Carbon::parse($request->end_date) : Carbon::now();

        $orders = Order::whereBetween('created_at', [$startDate, $endDate])
                       ->with(['user', 'orderItems'])
                       ->get();

        $csv = "No,Order Number,Customer,Type,Subtotal,Tax,Delivery Fee,Total,Status,Payment,Date\n";

        foreach ($orders as $i => $order) {
            $csv .= ($i + 1) . ',' .
                    $order->order_number . ',' .
                    $order->customer_name . ',' .
                    $order->order_type . ',' .
                    $order->subtotal . ',' .
                    $order->tax . ',' .
                    $order->delivery_fee . ',' .
                    $order->total . ',' .
                    $order->status . ',' .
                    $order->payment_status . ',' .
                    $order->created_at->format('d/m/Y H:i') . "\n";
        }

        return response($csv, 200, [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => 'attachment; filename="laporan-' . $startDate->format('d-m-Y') . '-sd-' . $endDate->format('d-m-Y') . '.csv"',
        ]);
    }
}