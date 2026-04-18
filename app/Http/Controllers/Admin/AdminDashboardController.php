<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\Order;
use App\Models\User;
use App\Models\Category;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AdminDashboardController extends Controller
{
    public function index()
    {
        // Statistics
        $stats = [
            'total_orders'     => Order::count(),
            'pending_orders'   => Order::where('status', 'pending')->count(),
            'total_revenue'    => Order::where('payment_status', 'paid')->sum('total'),
            'total_users'      => User::where('role', 'user')->count(),
            'total_menus'      => Menu::count(),
            'today_orders'     => Order::whereDate('created_at', today())->count(),
            'today_revenue'    => Order::whereDate('created_at', today())->where('payment_status', 'paid')->sum('total'),
            'monthly_revenue'  => Order::whereMonth('created_at', now()->month)->where('payment_status', 'paid')->sum('total'),
        ];

        // Recent Orders
        $recentOrders = Order::with(['user', 'orderItems'])
                             ->latest()
                             ->take(10)
                             ->get();

        // Popular Menus
        $popularMenus = Menu::orderBy('total_sold', 'desc')
                            ->with('category')
                            ->take(5)
                            ->get();

        // Revenue Chart (last 7 days)
        $chartData = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $chartData[] = [
                'date'    => $date->format('d M'),
                'revenue' => Order::whereDate('created_at', $date)
                                  ->where('payment_status', 'paid')
                                  ->sum('total'),
                'orders'  => Order::whereDate('created_at', $date)->count(),
            ];
        }

        // Order Status Distribution
        $orderStatus = [
            'pending'     => Order::where('status', 'pending')->count(),
            'confirmed'   => Order::where('status', 'confirmed')->count(),
            'preparing'   => Order::where('status', 'preparing')->count(),
            'ready'       => Order::where('status', 'ready')->count(),
            'completed'   => Order::where('status', 'completed')->count(),
            'cancelled'   => Order::where('status', 'cancelled')->count(),
        ];

        return view('admin.dashboard', compact(
            'stats', 'recentOrders', 'popularMenus', 'chartData', 'orderStatus'
        ));
    }
}