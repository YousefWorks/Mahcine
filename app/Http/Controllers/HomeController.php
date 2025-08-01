<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\News;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $featuredProducts = Product::featured()->inStock()->limit(3)->get();
        $latestNews = News::latest(3)->get();
        
        return view('pages.home', compact('featuredProducts', 'latestNews'));
    }

    public function slider()
    {
        $featuredProducts = Product::featured()->inStock()->limit(3)->get();
        $latestNews = News::latest(3)->get();
        
        return view('pages.home-slider', compact('featuredProducts', 'latestNews'));
    }
}