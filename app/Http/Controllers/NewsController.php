<?php

namespace App\Http\Controllers;
use App\Models\News;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    public function index()
    {
        $news = News::where('is_active', true)
            ->latest()
            ->get();

        return view('public.news', [
            'news' => $news,
        ]);
    }
}
