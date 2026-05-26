<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Gallery;
use App\Models\Artist;

class GalleryController extends Controller
{
    // FRONTEND
    public function index()
    {
        $gallery = Gallery::latest()->get();

        return view('gallery', compact('gallery'));
    }

    // ADMIN
    public function create()
    {
        $artists = Artist::all();

        return view('admin.gallery.create', compact('artists'));
    }

    public function store(Request $request)
    {
        $data = $request->all();

        if($request->hasFile('image')){
            $data['image'] = $request->file('image')
                ->store('gallery', 'public');
        }

        Gallery::create($data);

        return redirect()->route('admin.gallery.index');
    }

    public function edit($id)
    {
        $gallery = Gallery::findOrFail($id);
        $artists = Artist::all();

        return view('admin.gallery.edit', compact('gallery', 'artists'));
    }

    public function update(Request $request, $id)
    {
        $gallery = Gallery::findOrFail($id);

        $data = $request->all();

        if($request->hasFile('image')){
            $data['image'] = $request->file('image')
                ->store('gallery', 'public');
        }

        $gallery->update($data);

        return redirect()->route('admin.gallery.index');
    }

    public function destroy($id)
    {
        Gallery::destroy($id);

        return redirect()->back();
    }

    public function show($id)
    {
    }
}