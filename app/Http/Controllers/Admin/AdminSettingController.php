<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class AdminSettingController extends Controller
{
    public function index()
    {
        $settings = Setting::all()->keyBy('key');
        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'restaurant_name'    => 'required|string|max:100',
            'restaurant_phone'   => 'required|string|max:20',
            'restaurant_email'   => 'required|email',
            'restaurant_address' => 'required|string|max:500',
            'tax_percentage'     => 'required|integer|min:0|max:100',
            'delivery_fee'       => 'required|integer|min:0',
            'open_hour'          => 'required',
            'close_hour'         => 'required',
        ]);

        $settings = [
            'restaurant_name'        => ['value' => $request->restaurant_name, 'group' => 'general'],
            'restaurant_phone'       => ['value' => $request->restaurant_phone, 'group' => 'general'],
            'restaurant_email'       => ['value' => $request->restaurant_email, 'group' => 'general'],
            'restaurant_address'     => ['value' => $request->restaurant_address, 'group' => 'general'],
            'restaurant_description' => ['value' => $request->restaurant_description, 'group' => 'general'],
            'tax_percentage'         => ['value' => $request->tax_percentage, 'group' => 'payment'],
            'delivery_fee'           => ['value' => $request->delivery_fee, 'group' => 'payment'],
            'min_order_delivery'     => ['value' => $request->min_order_delivery, 'group' => 'payment'],
            'open_hour'              => ['value' => $request->open_hour, 'group' => 'operational'],
            'close_hour'             => ['value' => $request->close_hour, 'group' => 'operational'],
            'is_open'                => ['value' => $request->has('is_open') ? '1' : '0', 'group' => 'operational'],
            'facebook'               => ['value' => $request->facebook, 'group' => 'social'],
            'instagram'              => ['value' => $request->instagram, 'group' => 'social'],
            'whatsapp'               => ['value' => $request->whatsapp, 'group' => 'social'],
        ];

        foreach ($settings as $key => $data) {
            Setting::set($key, $data['value'], 'text', $data['group']);
        }

        return back()->with('success', 'Pengaturan berhasil disimpan! ✅');
    }
}