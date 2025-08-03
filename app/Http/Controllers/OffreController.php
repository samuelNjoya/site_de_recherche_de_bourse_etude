<?php

namespace App\Http\Controllers;

use App\Models\Offre;
use App\Models\Categorie;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Collection;


class OffreController extends Controller
{
    public function index()
    {
       // $offres = Offre::all()->paginate(5);
       // $page = Offre::paginate(2);
       $offres = Offre::orderBy("id","asc")->paginate(7);
        return view('admin.offres.index', compact('offres'));
    }

    public function create()
    {
        $categories = Categorie::all();
        return view('admin.offres.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'titre' => 'required',
            'description' => 'required',
            'categorie_id' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'delais_date' => 'required',
        ]);

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('images'), $imageName);
        } else {
            $imageName = null;
        }

        Offre::create([
            'titre' => $request->titre,
            'description' => $request->description,
            'categorie_id' => $request->categorie_id,
            'image' => $imageName,
            'delais_date' => $request->delais_date
        ]);

        return redirect()->route('offres_etude.index')->with('success', "Bourse d'étude ajoutée avec succès!");
    }

    public function show(Offre $offre)
    {
        return view('admin.offres.show', compact('offre'));
    }
    // public function shows(Offre $offre)
    // {
    //     return view('BourseT.complete&incomplet.vpBcomplete', compact('offre'));
    // }

    // voir plus offres_etude.voirPlusBC
    public function voirPlus(Offre $offre){
        return view("BourseT.complete&incomplet.voirPlus",compact('offre'));
    }

    public function voirPlusBC(Offre $offre){
        // $offre = Offre::find($offre);
        return view("BourseT.complete&incomplet.vpBcomplete",compact('offre'));
    }

    public function edit(Offre $offre)
    {
        $categories = Categorie::all();
        return view('admin.offres.edit', compact('offre', 'categories'));
    }

    public function update(Request $request, Offre $offre)
    {
        $request->validate([
            'titre' => 'required',
            'description' => 'required',
            'categorie_id' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'delais_date' =>'required',
        ]);

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('images'), $imageName);
        } else {
            $imageName = $offre->image;
        }

        $offre->update([
            'titre' => $request->titre,
            'description' => $request->description,
            'categorie_id' => $request->categorie_id,
            'image' => $imageName,
            'delais_date' => $request->delais_date
        ]);

        return redirect()->route('offres_etude.index')->with('success', "Bourse d'étude mise à jour avec succès!");
    }

    public function destroy(Offre $offre)
    {
        $offre->delete();
        return redirect()->route('offres_etude.index')->with('success', "Bourse d'étude supprimée avec succès!");
    }






}
