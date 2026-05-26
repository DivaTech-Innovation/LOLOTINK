<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Artist;

class ArtistController extends Controller
{
    // FRONTEND
    public function index()
    {
        $artists = Artist::latest()->get();

        return view('artist', compact('artists'));
    }

    // ADMIN
    public function create()
    {
        return view('admin.artists.create');
    }

    public function store(Request $request)
    {
        $data = $request->all();

        if($request->hasFile('image')){
            $data['image'] = $request->file('image')
                ->store('artists', 'public');
        }

        Artist::create($data);

        return redirect()->route('admin.artists.index');
    }

    public function edit($id)
    {
        $artist = Artist::findOrFail($id);

        return view('admin.artists.edit', compact('artist'));
    }

    public function update(Request $request, $id)
    {
        $artist = Artist::findOrFail($id);

        $data = $request->all();

        if($request->hasFile('image')){
            $data['image'] = $request->file('image')
                ->store('artists', 'public');
        }

        $artist->update($data);

        return redirect()->route('admin.artists.index');
    }

    public function destroy($id)
    {
        Artist::destroy($id);

        return redirect()->back();
    }

    public function show($id)
    {
    }

    public function indexAdmin()
    {
        $artists = Artist::latest()->get();

        return view('admin.artists.index', compact('artists'));
    }
}