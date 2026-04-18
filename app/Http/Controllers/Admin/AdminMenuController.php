<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdminMenuController extends Controller
{
    public function index(Request $request)
    {
        $query = Menu::with('category');

        if ($request->category_id) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->search) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->type) {
            $query->where('type', $request->type);
        }

        $menus      = $query->latest()->paginate(15);
        $categories = Category::where('is_active', true)->get();

        return view('admin.menus.index', compact('menus', 'categories'));
    }

    public function create()
    {
        $categories = Category::where('is_active', true)->get();
        return view('admin.menus.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_id'   => 'required|exists:categories,id',
            'name'          => 'required|string|max:100',
            'description'   => 'nullable|string|max:500',
            'price'         => 'required|numeric|min:1000',
            'stock'         => 'required|integer|min:0',
            'type'          => 'required|in:food,drink',
            'image'         => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'is_available'  => 'nullable|boolean',
            'is_recommended'=> 'nullable|boolean',
        ]);

        $data = $request->except(['image', '_token']);
        $data['is_available']   = $request->has('is_available');
        $data['is_recommended'] = $request->has('is_recommended');
        $data['slug']           = Str::slug($request->name) . '-' . time();

        if ($request->hasFile('image')) {
            $filename = time() . '.' . $request->image->extension();
            $request->image->storeAs('menus', $filename, 'public');
            $data['image'] = $filename;
        }

        Menu::create($data);

        return redirect()->route('admin.menus')
            ->with('success', 'Menu berhasil ditambahkan! ✅');
    }

    public function edit($id)
    {
        $menu       = Menu::findOrFail($id);
        $categories = Category::where('is_active', true)->get();
        return view('admin.menus.edit', compact('menu', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $menu = Menu::findOrFail($id);

        $request->validate([
            'category_id'   => 'required|exists:categories,id',
            'name'          => 'required|string|max:100',
            'description'   => 'nullable|string|max:500',
            'price'         => 'required|numeric|min:1000',
            'stock'         => 'required|integer|min:0',
            'type'          => 'required|in:food,drink',
            'image'         => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data = $request->except(['image', '_token', '_method']);
        $data['is_available']   = $request->has('is_available');
        $data['is_recommended'] = $request->has('is_recommended');

        if ($request->hasFile('image')) {
            if ($menu->image && $menu->image !== 'default-menu.jpg') {
                Storage::disk('public')->delete('menus/' . $menu->image);
            }
            $filename = time() . '.' . $request->image->extension();
            $request->image->storeAs('menus', $filename, 'public');
            $data['image'] = $filename;
        }

        $menu->update($data);

        return redirect()->route('admin.menus')
            ->with('success', 'Menu berhasil diperbarui! ✅');
    }

    public function destroy($id)
    {
        $menu = Menu::findOrFail($id);

        if ($menu->image && $menu->image !== 'default-menu.jpg') {
            Storage::disk('public')->delete('menus/' . $menu->image);
        }

        $menu->delete();

        return response()->json([
            'success' => true,
            'message' => 'Menu berhasil dihapus!'
        ]);
    }
}