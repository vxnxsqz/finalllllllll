<?php

namespace App\Http\Controllers;
use App\Models\Artwork;
use App\Models\Artist;
use App\Models\Exhibition;
use Illuminate\Http\Request;

class ArtworkController extends Controller
{
    public function index(){
        $status = "insert";
        $artworks = Artwork::orderBy('title')->get();
        $artists = Artist::all();
        $exhibitions = Exhibition::all();
        return view("artworks",compact("artworks","artists","exhibitions","status"));
    }

    public function insert(Request $request){
        $new_artworks = new Artwork;
        $new_artworks->title = $request->title;
        $new_artworks->artist_id = $request->artist_id;
        $new_artworks->exhibition_id = $request->exhibition_id;
        $new_artworks->save();

        $status = "insert";
        $artworks = Artwork::orderBy('title')->get();
        $artists = Artist::all();
        $exhibitions = Exhibition::all();
        return view("artworks", compact("artworks", "artists", "exhibitions", "status"));
    }
    public function edit(Request $request , $id){
        $artwork = Artwork::find($id);
        $status = "edit";
        $artworks = Artwork::orderBy('title')->get();
        $artists = Artist::all();
        $exhibitions = Exhibition::all();
        return view("artworks",compact("artworks","artists","exhibitions","artwork","status"));
    }
    public function update(Request $request, $id)
    {
        $artwork = Artwork::find($id);
        $artwork->title = $request->title;
        $artwork->artist_id = $request->artist_id;
        $artwork->exhibition_id = $request->exhibition_id;
        $artwork->save();

        $status = "insert";
        $artworks = Artwork::orderBy('title')->get();
        $artists = Artist::all();
        $exhibitions = Exhibition::all();

        return view("artworks", compact("artworks", "artists", "exhibitions", "status"));
    }

    public function delete(Request $request , $id){
        Artwork::destroy($id);
        $status = "insert";
        $artworks = Artwork::orderBy('title')->get();
        $artists = Artist::all();
        $exhibitions = Exhibition::all();
        return view("artworks",compact("artworks","artists","exhibitions","status"));
    }
}
