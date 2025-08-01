<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    public function index()
    {
        $news = News::published()->latest()->paginate(6);
        
        return view('news.index', compact('news'));
    }

    public function show($id)
    {
        $news = News::published()->findOrFail($id);
        $latestNews = News::published()->where('id', '!=', $news->id)->latest()->limit(3)->get();
        
        return view('news.show', compact('news', 'latestNews'));
    }
}