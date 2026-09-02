<?php

namespace App\Http\Controllers;

use App\Http\Requests\NewsRequest;
use App\Models\News;
use Illuminate\Http\Request;

class NewsAdminController extends Controller
{
    public function index(){
        $news = News::all();
        return view("news.index", ["news"=> $news]);
    }

    public function create(){
        return view("news.create");
    }

    public function store(NewsRequest $request){
        $data = $request->validated();
          if ($request->hasFile('image')) {
        $data['image'] = $request->file('image')->store('news', 'public');
    }
        News::create($data);
        return redirect(route("news.index"));
    }

    public function edit(News $news){
        return view("news.edit" , ["news"=> $news]);
    }

    public function update(News $news, NewsRequest $request){
        $data = $request->validated();
          if ($request->hasFile('image')) {
        $data['image'] = $request->file('image')->store('news', 'public');
    }
        $news->update($data);
        return redirect(route("news.index"));
    }

    public function delete(News $news){
        $news->delete();
        return redirect(route("news.index"));
    }
}
