<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function index()
    {
        require app_path('data.php');
        $featuredProducts = getFeaturedProducts();
        return view('home', compact('categories', 'featuredProducts', 'config'));
    }

    public function contact()
    {
        require app_path('data.php');
        return view('contact', compact('config', 'faq'));
    }

    public function cgv()
    {
        require app_path('data.php');
        return view('cgv', compact('cgv', 'config'));
    }
}
