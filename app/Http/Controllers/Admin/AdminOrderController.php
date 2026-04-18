<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Table;
use Illuminate\Http\Request;

class AdminOrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with(['user', 'orderItems', 'payment', 'table'])->latest();

        if ($request->status && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        if ($request->order_type && $request->order_type !== 'all') {
            $query->where('order_type', $request->order_type);
        }

        if ($request->search) {
            $query->where('order_number', 'like', '%' . $request->search . '%')
                  ->orWhere('customer_name', 'like', '%' . $request->search . '%');
        }

        if ($request->date) {
            $query->whereDate('created_at', $request->date);
        }

        $orders = $query->paginate(15);

        $statusCounts = [
            'all'         => Order::count(),
            'pending'     => Order::where('status', 'pending')->count(),
            'confirmed'   => Order::where('status', 'confirmed')->count(),
            'preparing'   => Order::where('status', 'preparing')->count(),
            'ready'       => Order::where('status', 'ready')->count(),
            'on_delivery' => Order::where('status', 'on_delivery')->count(),
            'completed'   => Order::where('status', 'completed')->count(),
            'cancelled'   => Order::where('status', 'cancelled')->count(),
        ];

        return view('admin.orders.index', compact('orders', 'statusCounts'));
    }

    public function show($id)
    {
        $order = Order::with(['user', 'orderItems.menu', 'table', 'payment'])
                      ->findOrFail($id);

        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:confirmed,preparing,ready,on_delivery,completed,cancelled',
        ]);

        $order = Order::findOrFail($id);

        $order->update([
            'status'       => $request->status,
            'confirmed_at' => in_array($request->status, ['confirmed']) ? now() : $order->confirmed_at,
            'completed_at' => $request->status === 'completed' ? now() : $order->completed_at,
        ]);

        // Jika completed, bebaskan meja
        if ($request->status === 'completed' && $order->table_id) {
            Table::find($order->table_id)->update(['status' => 'available']);
        }

        // Jika cancelled, bebaskan meja
        if ($request->status === 'cancelled' && $order->table_id) {
            Table::find($order->table_id)->update(['status' => 'available']);
        }

        return response()->json([
            'success' => true,
            'message' => 'Status pesanan berhasil diperbarui!'
        ]);
    }
}