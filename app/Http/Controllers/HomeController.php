<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Menu;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class HomeController extends Controller
{
    public function index()
    {
        $categories   = Category::where('is_active', true)->orderBy('order')->get();
        $recommended  = Menu::where('is_recommended', true)->where('is_available', true)->with('category')->take(8)->get();
        $popularMenus = Menu::where('is_available', true)->orderBy('total_sold', 'desc')->with('category')->take(8)->get();
        $foodMenus    = Menu::where('type', 'food')->where('is_available', true)->with('category')->take(4)->get();
        $drinkMenus   = Menu::where('type', 'drink')->where('is_available', true)->with('category')->take(4)->get();

        return view('home', compact(
            'categories',
            'recommended',
            'popularMenus',
            'foodMenus',
            'drinkMenus'
        ));
    }

    public function about()
    {
        return view('about');
    }

    public function contact()
    {
        return view('contact');
    }

    public function sendContact(Request $request)
    {
        $request->validate([
            'name'    => 'required|string|max:100',
            'email'   => 'required|email',
            'subject' => 'required|string|max:200',
            'message' => 'required|string|max:1000',
        ]);

        // Kirim email ke restoran
        Mail::send([], [], function ($message) use ($request) {
            $message->to('info@horas.com')
                ->subject('Pesan Kontak: ' . $request->subject)
                ->html('
                    <h3>Pesan dari: ' . $request->name . '</h3>
                    <p>Email: ' . $request->email . '</p>
                    <p>Pesan: ' . $request->message . '</p>
                ');
        });

        return back()->with('success', 'Pesan berhasil dikirim! Kami akan segera menghubungi Anda. 😊');
    }
}