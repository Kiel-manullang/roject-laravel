<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminCategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('menus')->orderBy('order')->get();
        return view('admin.categories.index', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:100',
            'description' => 'nullable|string|max:300',
            'icon'        => 'nullable|string|max:10',
            'order'       => 'nullable|integer|min:0',
        ]);

        Category::create([
            'name'        => $request->name,
            'slug'        => Str::slug($request->name) . '-' . time(),
            'description' => $request->description,
            'icon'        => $request->icon ?? '🍽️',
            'is_active'   => $request->has('is_active'),
            'order'       => $request->order ?? 0,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Kategori berhasil ditambahkan!'
        ]);
    }

    public function update(Request $request, $id)
    {
        $category = Category::findOrFail($id);

        $request->validate([
            'name'        => 'required|string|max:100',
            'description' => 'nullable|string|max:300',
            'icon'        => 'nullable|string|max:10',
            'order'       => 'nullable|integer|min:0',
        ]);

        $category->update([
            'name'        => $request->name,
            'description' => $request->description,
            'icon'        => $request->icon,
            'is_active'   => $request->has('is_active'),
            'order'       => $request->order ?? 0,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Kategori berhasil diperbarui!'
        ]);
    }

    public function destroy($id)
    {
        $category = Category::findOrFail($id);

        if ($category->menus()->count() > 0) {
            return response()->json([
                'success' => false,
                'message' => 'Kategori tidak bisa dihapus karena masih memiliki menu!'
            ], 400);
        }

        $category->delete();

        return response()->json([
            'success' => true,
            'message' => 'Kategori berhasil dihapus!'
        ]);
    }
}