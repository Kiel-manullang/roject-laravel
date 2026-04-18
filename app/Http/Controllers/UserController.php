<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    public function dashboard()
    {
        $user   = auth()->user();
        $orders = Order::where('user_id', $user->id)
                       ->with('orderItems')
                       ->latest()
                       ->take(5)
                       ->get();

        $stats = [
            'total_orders'     => Order::where('user_id', $user->id)->count(),
            'completed_orders' => Order::where('user_id', $user->id)->where('status', 'completed')->count(),
            'pending_orders'   => Order::where('user_id', $user->id)->whereIn('status', ['pending', 'confirmed', 'preparing'])->count(),
            'total_spent'      => Order::where('user_id', $user->id)->where('payment_status', 'paid')->sum('total'),
        ];

        return view('user.dashboard', compact('user', 'orders', 'stats'));
    }

    public function orders(Request $request)
    {
        $query = Order::where('user_id', auth()->id())
                      ->with(['orderItems.menu', 'payment'])
                      ->latest();

        if ($request->status && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        $orders = $query->paginate(10);

        return view('user.orders', compact('orders'));
    }

    public function profile()
    {
        $user = auth()->user();
        return view('user.profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'name'    => 'required|string|min:3|max:100',
            'phone'   => 'required|string|min:10|max:15',
            'address' => 'nullable|string|max:500',
            'avatar'  => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ], [
            'name.required'  => 'Nama wajib diisi!',
            'phone.required' => 'Nomor HP wajib diisi!',
            'avatar.image'   => 'File harus berupa gambar!',
            'avatar.max'     => 'Ukuran gambar maksimal 2MB!',
        ]);

        $data = [
            'name'    => $request->name,
            'phone'   => $request->phone,
            'address' => $request->address,
        ];

        // Upload avatar
        if ($request->hasFile('avatar')) {
            if ($user->avatar && $user->avatar !== 'default-avatar.png') {
                Storage::disk('public')->delete('avatars/' . $user->avatar);
            }
            $filename = time() . '_' . $user->id . '.' . $request->avatar->extension();
            $request->avatar->storeAs('avatars', $filename, 'public');
            $data['avatar'] = $filename;
        }

        $user->update($data);

        return back()->with('success', 'Profil berhasil diperbarui! ✅');
    }

    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password'      => 'required',
            'password'              => 'required|min:8|confirmed',
            'password_confirmation' => 'required',
        ], [
            'current_password.required' => 'Password saat ini wajib diisi!',
            'password.required'         => 'Password baru wajib diisi!',
            'password.min'              => 'Password minimal 8 karakter!',
            'password.confirmed'        => 'Konfirmasi password tidak cocok!',
        ]);

        $user = auth()->user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Password saat ini salah!']);
        }

        $user->update([
            'password' => Hash::make($request->password)
        ]);

        return back()->with('success', 'Password berhasil diubah! 🔐');
    }
}