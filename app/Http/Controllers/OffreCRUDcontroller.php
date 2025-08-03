<?php

namespace App\Http\Controllers;

use App\Models\offresEtudes;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use App\Http\Requests\offresStoreRequest;

class OffreCRUDcontroller extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $all_offre = offresEtudes::all();//offresEtudes::get();
        return view('homeOffre.index', compact('all_offre'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {

        return view('homeOffre.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(offresStoreRequest $request)
    {
    //    dd($request->all());
    $path = $request ->image->store('public/assets/imgOffres');
    offresEtudes::create([
       "titre"=>$request->titre,
       "description"=> $request->description,
       "image"=>$path
    ]);
    return Redirect::route('offres.index')->with('message','offre ajouter avec succes');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {

        $offreCol = offresEtudes::find($id);
        return view('homeOffre.edit',compact('offreCol'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $offreT = offresEtudes::where("id",$id)->first();
        $offreT = delete();
        return back()->withSuccess('product succesfull  !!');
    }
}
