<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Communities;

class CommunitiesController extends Controller
{
    public function index(){
        $Communities = Communities::all();
        return view('Communities.index', compact('Communities'));
    }

    public function create(){
        return view('Communities.create');
    }

    public function store(Request $request){
        $request->validate([
            'name' => 'required',
            'lat' => 'required|numeric',
            'long' => 'required|numeric',
            'district' => 'required',
            'province' => 'required',
        ]);

        Communities::create($request->post());

        return redirect()->route('Communities.index')->with('success','Communities has been added');
    }

    public function edit(Communities $Community){
        return view('Communities.edit', compact('Community'));
    }

    public function update(Request $request, Communities $Community){
        $request->validate([
            'name' => 'required',
            'lat' => 'required|numeric',
            'long' => 'required|numeric',
            'district' => 'required',
            'province' => 'required',
        ]);

        $Community->fill($request->post())->save();

        return redirect()->route('Communities.index')->with('success','Communities has been updated');
    }

    public function destroy(Communities $Community){
        $Community->delete();
        return redirect()->route('Communities.index')->with('success','Communities has been deleted');
    }

    public function show(Communities $Community){
        return view('Communities.show', compact('Community'));
    }
}