<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\News;

class NewsController extends Controller
{
    // FRONTEND
    public function index()
    {
        $news = News::latest()->get();

        return view('news', compact('news'));
    }

    public function show($id)
    {
        $news = News::findOrFail($id);

        return view('news-detail', compact('news'));
    }

    // ADMIN
    public function create()
    {
        return view('admin.news.create');
    }

    public function store(Request $request)
    {
        $data = $request->all();

        if($request->hasFile('image')){
            $data['image'] = $request->file('image')
                ->store('news', 'public');
        }

        News::create($data);

        return redirect()->route('admin.news.index');
    }

    public function edit($id)
    {
        $news = News::findOrFail($id);

        return view('admin.news.edit', compact('news'));
    }

    public function update(Request $request, $id)
    {
        $news = News::findOrFail($id);

        $data = $request->all();

        if($request->hasFile('image')){
            $data['image'] = $request->file('image')
                ->store('news', 'public');
        }

        $news->update($data);

        return redirect()->route('admin.news.index');
    }

    public function destroy($id)
    {
        News::destroy($id);

        return redirect()->back();
    }
}