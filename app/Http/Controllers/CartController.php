<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Menu;
use Illuminate\Http\Request;

class CartController extends Controller
{
    // ==========================================
    // TAMPIL CART
    // ==========================================
    public function index()
    {
        $user  = auth()->user();
        $carts = Cart::where('user_id', $user->id)
                     ->with('menu')
                     ->get();

        // Hitung semua nilai
        $subtotal = 0;
        foreach ($carts as $cart) {
            $subtotal += $cart->price * $cart->quantity;
        }

        $taxRate     = (int) env('TAX_PERCENTAGE', 11);
        $tax         = $subtotal * $taxRate / 100;
        $deliveryFee = (int) env('DELIVERY_FEE', 15000);
        $total       = $subtotal + $tax;

        return view('cart.index', compact(
            'carts',
            'subtotal',
            'tax',
            'taxRate',
            'deliveryFee',
            'total'
        ));
    }

    // ==========================================
    // TAMBAH KE CART
    // ==========================================
    public function add(Request $request)
    {
        $request->validate([
            'menu_id'  => 'required|exists:menus,id',
            'quantity' => 'required|integer|min:1|max:20',
            'notes'    => 'nullable|string|max:200',
        ]);

        $menu = Menu::findOrFail($request->menu_id);

        if (!$menu->is_available) {
            return response()->json([
                'success' => false,
                'message' => 'Menu sedang tidak tersedia!'
            ], 400);
        }

        $user = auth()->user();

        // Cek apakah sudah ada di cart
        $cartItem = Cart::where('user_id', $user->id)
                        ->where('menu_id', $menu->id)
                        ->first();

        if ($cartItem) {
            $cartItem->update([
                'quantity' => $cartItem->quantity + (int)$request->quantity,
                'notes'    => $request->notes ?? $cartItem->notes,
            ]);
            $message = 'Jumlah ' . $menu->name . ' diperbarui!';
        } else {
            Cart::create([
                'user_id'  => $user->id,
                'menu_id'  => $menu->id,
                'quantity' => (int)$request->quantity,
                'price'    => $menu->price,
                'notes'    => $request->notes,
            ]);
            $message = $menu->name . ' ditambahkan ke keranjang! 🛒';
        }

        $cartCount = Cart::where('user_id', $user->id)->count();

        return response()->json([
            'success'    => true,
            'message'    => $message,
            'cart_count' => $cartCount,
        ]);
    }

    // ==========================================
    // UPDATE QTY
    // ==========================================
    public function update(Request $request)
    {
        $request->validate([
            'cart_id'  => 'required|exists:carts,id',
            'quantity' => 'required|integer|min:1|max:20',
        ]);

        $cart = Cart::where('id', $request->cart_id)
                    ->where('user_id', auth()->id())
                    ->firstOrFail();

        $cart->update(['quantity' => (int)$request->quantity]);

        // Recalculate totals
        $carts    = Cart::where('user_id', auth()->id())->with('menu')->get();
        $subtotal = 0;
        foreach ($carts as $c) {
            $subtotal += $c->price * $c->quantity;
        }

        $taxRate = (int) env('TAX_PERCENTAGE', 11);
        $tax     = $subtotal * $taxRate / 100;
        $total   = $subtotal + $tax;

        return response()->json([
            'success'       => true,
            'message'       => 'Keranjang berhasil diperbarui!',
            'item_subtotal' => 'Rp ' . number_format($cart->price * $cart->quantity, 0, ',', '.'),
            'subtotal'      => 'Rp ' . number_format($subtotal, 0, ',', '.'),
            'tax'           => 'Rp ' . number_format($tax, 0, ',', '.'),
            'total'         => 'Rp ' . number_format($total, 0, ',', '.'),
            'cart_count'    => $carts->count(),
        ]);
    }

    // ==========================================
    // HAPUS ITEM
    // ==========================================
    public function remove(Request $request)
    {
        $request->validate([
            'cart_id' => 'required|exists:carts,id',
        ]);

        $cart = Cart::where('id', $request->cart_id)
                    ->where('user_id', auth()->id())
                    ->firstOrFail();

        $cart->delete();

        // Recalculate
        $carts    = Cart::where('user_id', auth()->id())->with('menu')->get();
        $subtotal = 0;
        foreach ($carts as $c) {
            $subtotal += $c->price * $c->quantity;
        }

        $taxRate = (int) env('TAX_PERCENTAGE', 11);
        $tax     = $subtotal * $taxRate / 100;
        $total   = $subtotal + $tax;

        return response()->json([
            'success'    => true,
            'message'    => 'Item berhasil dihapus dari keranjang!',
            'cart_count' => $carts->count(),
            'subtotal'   => 'Rp ' . number_format($subtotal, 0, ',', '.'),
            'tax'        => 'Rp ' . number_format($tax, 0, ',', '.'),
            'total'      => 'Rp ' . number_format($total, 0, ',', '.'),
        ]);
    }

    // ==========================================
    // KOSONGKAN CART
    // ==========================================
    public function clear(Request $request)
    {
        Cart::where('user_id', auth()->id())->delete();

        return response()->json([
            'success' => true,
            'message' => 'Keranjang berhasil dikosongkan!'
        ]);
    }
}