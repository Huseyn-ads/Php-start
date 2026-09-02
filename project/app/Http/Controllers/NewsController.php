<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    public function index(){
        $news = News::orderByDesc('published_at')->get();

        $featured = $news->first();
        $latest = $news->slice(1, 5);
        $posts = News::orderByDesc('published_at')->paginate(9);
        return view("home", compact('featured', 'latest', 'posts'));
    }

    public function show(News $news)
{
    return view('news.show', ['news' => $news]);
}
}
