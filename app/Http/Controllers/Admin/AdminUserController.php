<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;

class AdminUserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::where('role', 'user')->withCount('orders');

        if ($request->search) {
            $query->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%');
        }

        $users = $query->latest()->paginate(15);

        return view('admin.users.index', compact('users'));
    }

    public function show($id)
    {
        $user   = User::findOrFail($id);
        $orders = Order::where('user_id', $id)->with('orderItems')->latest()->take(10)->get();
        $stats  = [
            'total_orders'  => Order::where('user_id', $id)->count(),
            'total_spent'   => Order::where('user_id', $id)->where('payment_status', 'paid')->sum('total'),
            'last_order'    => Order::where('user_id', $id)->latest()->first(),
        ];

        return view('admin.users.show', compact('user', 'orders', 'stats'));
    }

    public function toggle($id)
    {
        $user = User::findOrFail($id);
        $user->update(['is_verified' => !$user->is_verified]);

        return response()->json([
            'success' => true,
            'message' => 'Status user berhasil diubah!',
            'status'  => $user->is_verified,
        ]);
    }
}