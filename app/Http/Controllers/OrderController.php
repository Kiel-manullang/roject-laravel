<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Review;
use App\Models\Table;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    // ==========================================
    // CHECKOUT PAGE
    // ==========================================
    public function checkout()
    {
        $user  = auth()->user();
        $carts = Cart::where('user_id', $user->id)->with('menu')->get();

        if ($carts->isEmpty()) {
            return redirect()->route('menu.index')
                ->with('warning', 'Keranjang Anda kosong! Silakan pilih menu terlebih dahulu.');
        }

        // Hitung semua nilai yang dibutuhkan view
        $subtotal    = 0;
        foreach ($carts as $cart) {
            $subtotal += $cart->price * $cart->quantity;
        }

        $taxRate     = (int) env('TAX_PERCENTAGE', 11);
        $tax         = $subtotal * $taxRate / 100;
        $deliveryFee = (int) env('DELIVERY_FEE', 15000);
        $total       = $subtotal + $tax; // total tanpa ongkir (ongkir ditambah saat delivery dipilih)

        $tables = Table::where('status', 'available')
                       ->orderBy('table_number')
                       ->get();

        return view('order.checkout', compact(
            'carts',
            'subtotal',
            'tax',
            'taxRate',
            'deliveryFee',
            'total',
            'tables'
        ));
    }

    // ==========================================
    // PROCESS ORDER
    // ==========================================
    public function process(Request $request)
    {
        $request->validate([
            'order_type'       => 'required|in:dine_in,delivery,takeaway',
            'customer_name'    => 'required|string|max:100',
            'customer_phone'   => 'required|string|max:20',
            'notes'            => 'nullable|string|max:500',
            'table_id'         => 'required_if:order_type,dine_in|nullable|exists:tables,id',
            'delivery_address' => 'required_if:order_type,delivery|nullable|string|max:500',
        ], [
            'order_type.required'          => 'Pilih jenis pesanan!',
            'customer_name.required'       => 'Nama pemesan wajib diisi!',
            'customer_phone.required'      => 'Nomor HP wajib diisi!',
            'table_id.required_if'         => 'Pilih nomor meja untuk Dine-In!',
            'delivery_address.required_if' => 'Alamat pengiriman wajib diisi untuk Delivery!',
        ]);

        $user  = auth()->user();
        $carts = Cart::where('user_id', $user->id)->with('menu')->get();

        if ($carts->isEmpty()) {
            return redirect()->route('menu.index')
                ->with('error', 'Keranjang kosong! Silakan pilih menu terlebih dahulu.');
        }

        // Hitung total
        $subtotal = 0;
        foreach ($carts as $cart) {
            $subtotal += $cart->price * $cart->quantity;
        }

        $taxRate     = (int) env('TAX_PERCENTAGE', 11);
        $tax         = $subtotal * $taxRate / 100;
        $deliveryFee = $request->order_type === 'delivery'
                       ? (int) env('DELIVERY_FEE', 15000)
                       : 0;
        $total       = $subtotal + $tax + $deliveryFee;

        DB::beginTransaction();
        try {
            // Buat Order
            $order = Order::create([
                'user_id'          => $user->id,
                'table_id'         => $request->order_type === 'dine_in'
                                      ? $request->table_id
                                      : null,
                'order_type'       => $request->order_type,
                'delivery_address' => $request->delivery_address,
                'customer_name'    => $request->customer_name,
                'customer_phone'   => $request->customer_phone,
                'notes'            => $request->notes,
                'subtotal'         => $subtotal,
                'tax'              => $tax,
                'delivery_fee'     => $deliveryFee,
                'total'            => $total,
                'status'           => 'pending',
                'payment_status'   => 'unpaid',
            ]);

            // Buat Order Items
            foreach ($carts as $cart) {
                OrderItem::create([
                    'order_id'  => $order->id,
                    'menu_id'   => $cart->menu_id,
                    'menu_name' => $cart->menu->name,
                    'price'     => $cart->price,
                    'quantity'  => $cart->quantity,
                    'subtotal'  => $cart->price * $cart->quantity,
                    'notes'     => $cart->notes,
                ]);

                // Update total sold menu
                Menu::where('id', $cart->menu_id)
                    ->increment('total_sold', $cart->quantity);
            }

            // Update status meja jika Dine-In
            if ($request->order_type === 'dine_in' && $request->table_id) {
                Table::where('id', $request->table_id)
                     ->update(['status' => 'occupied']);
            }

            // Kosongkan cart user
            Cart::where('user_id', $user->id)->delete();

            DB::commit();

            return redirect()
                ->route('payment.index', $order->order_number)
                ->with('success', 'Pesanan berhasil dibuat! Silakan lakukan pembayaran. 🎉');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()
                ->with('error', 'Gagal membuat pesanan: ' . $e->getMessage())
                ->withInput();
        }
    }

    // ==========================================
    // ORDER DETAIL
    // ==========================================
    public function detail($orderNumber)
    {
        $order = Order::where('order_number', $orderNumber)
                      ->where('user_id', auth()->id())
                      ->with([
                          'orderItems.menu',
                          'table',
                          'payment',
                          'user'
                      ])
                      ->firstOrFail();

        return view('order.detail', compact('order'));
    }

    // ==========================================
    // CANCEL ORDER
    // ==========================================
    public function cancel(Request $request, $orderNumber)
    {
        $order = Order::where('order_number', $orderNumber)
                      ->where('user_id', auth()->id())
                      ->firstOrFail();

        if (!in_array($order->status, ['pending', 'confirmed'])) {
            return response()->json([
                'success' => false,
                'message' => 'Pesanan tidak dapat dibatalkan karena sudah diproses!'
            ], 400);
        }

        DB::beginTransaction();
        try {
            $order->update([
                'status'       => 'cancelled',
                'completed_at' => now(),
            ]);

            // Kembalikan status meja jika Dine-In
            if ($order->table_id) {
                Table::where('id', $order->table_id)
                     ->update(['status' => 'available']);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Pesanan berhasil dibatalkan!'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Gagal membatalkan pesanan: ' . $e->getMessage()
            ], 500);
        }
    }

    // ==========================================
    // SUBMIT REVIEW
    // ==========================================
    public function review(Request $request, $orderNumber)
    {
        $request->validate([
            'menu_id' => 'required|exists:menus,id',
            'rating'  => 'required|integer|min:1|max:5',
            'review'  => 'nullable|string|max:500',
        ]);

        $order = Order::where('order_number', $orderNumber)
                      ->where('user_id', auth()->id())
                      ->where('status', 'completed')
                      ->firstOrFail();

        // Cek apakah menu ada di order ini
        $orderItem = $order->orderItems()
                           ->where('menu_id', $request->menu_id)
                           ->first();

        if (!$orderItem) {
            return response()->json([
                'success' => false,
                'message' => 'Menu tidak ditemukan dalam pesanan ini!'
            ], 400);
        }

        // Cek apakah sudah pernah review
        $existingReview = \App\Models\Review::where('user_id', auth()->id())
                                            ->where('menu_id', $request->menu_id)
                                            ->where('order_id', $order->id)
                                            ->first();

        if ($existingReview) {
            return response()->json([
                'success' => false,
                'message' => 'Anda sudah memberikan review untuk menu ini!'
            ], 400);
        }

        DB::beginTransaction();
        try {
            // Simpan review
            \App\Models\Review::create([
                'user_id'  => auth()->id(),
                'menu_id'  => $request->menu_id,
                'order_id' => $order->id,
                'rating'   => $request->rating,
                'review'   => $request->review,
            ]);

            // Update rating menu
            $menu         = Menu::find($request->menu_id);
            $avgRating    = \App\Models\Review::where('menu_id', $menu->id)->avg('rating');
            $totalReviews = \App\Models\Review::where('menu_id', $menu->id)->count();

            $menu->update([
                'rating'        => round($avgRating, 1),
                'total_reviews' => $totalReviews,
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Review berhasil dikirim! Terima kasih 😊'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengirim review!'
            ], 500);
        }
    }
}