<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Menu;
use App\Models\Review;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::where('is_active', true)->orderBy('order')->get();

        $query = Menu::where('is_available', true)->with('category');

        // Filter by category
        if ($request->category) {
            $query->whereHas('category', function ($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        // Filter by type
        if ($request->type && in_array($request->type, ['food', 'drink'])) {
            $query->where('type', $request->type);
        }

        // Search
        if ($request->search) {
            $query->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%');
        }

        // Sort
        switch ($request->sort) {
            case 'price_low':
                $query->orderBy('price', 'asc');
                break;
            case 'price_high':
                $query->orderBy('price', 'desc');
                break;
            case 'rating':
                $query->orderBy('rating', 'desc');
                break;
            case 'popular':
                $query->orderBy('total_sold', 'desc');
                break;
            default:
                $query->orderBy('is_recommended', 'desc')->orderBy('created_at', 'desc');
        }

        $menus = $query->paginate(12);

        return view('menu.index', compact('categories', 'menus'));
    }

    public function show($slug)
    {
        $menu    = Menu::where('slug', $slug)->with('category')->firstOrFail();
        $reviews = Review::where('menu_id', $menu->id)->with('user')->latest()->take(10)->get();
        $related = Menu::where('category_id', $menu->category_id)
                       ->where('id', '!=', $menu->id)
                       ->where('is_available', true)
                       ->take(4)->get();

        return view('menu.show', compact('menu', 'reviews', 'related'));
    }
}