<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    public function index(){
        $gallery = Gallery::all();
        return view('gallery.index',compact('gallery'));
    }
    public function create(){
        return view('gallery.create');
    }
    public function store(Request $request){
        $request->validate([
            'name' => 'required',
        ]);
        Gallery::create($request->post());


        return redirect()->route('gallery.index')->with('success','Tag has been added');
    }
    public function edit(Gallery $gallery){
        return view('gallery.edit',compact('gallery'));
    }
    public function update(Request $request,Gallery $gallery){
        $request->validate([
            'name' => 'required',
        ]);
        $gallery->fill($request->post())->save();


        return redirect()->route('gallery.index')->with('success','Tag has been updated');
    }
    public function destroy(Gallery $gallery){
        $gallery->delete();
        return redirect()->route('gallery.index')->with('success','Tag has been deleted');
    }

        public function show(Gallery $gallery){
        return view('gallery.show',compact('gallery'));
    }
}
