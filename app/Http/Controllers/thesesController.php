<?php

namespace App\Http\Controllers;

// use App\Models\These;
use App\Models\these;
use Illuminate\Http\Request;
use App\Models\CategorieTheses;
use Illuminate\Database\Eloquent\Collection;


class thesesController extends Controller
{
    public function index()
    {

       $theses = These::orderBy("id","asc")->paginate(8);
        return view('admin.theses.index', compact('theses'));
    }

    public function create()
    {
        $categorietheses = CategorieTheses::all();
        return view('admin.theses.create', compact('categorietheses'));
    }

    public function accueil(){
        $theses = These::orderBy("id","asc")->paginate(8);
        return view('admin.theses.accueil', compact('theses'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'titre' => 'required',
            'description' => 'required',
            'categorieth_id' => 'required',
            'delais_date' => 'required',
        ]);



        these::create([
            'titre' => $request->titre,
            'description' => $request->description,
            'categorieth_id' => $request->categorieth_id,
            'delais_date' => $request->delais_date
        ]);

        return redirect()->route('theses_etude.index')->with('success', 'These créée avec succès!');
    }

    public function thesesVoirPlus(These $these){
        return view('admin.theses.voirPlusThese', compact('these'));
     }


    public function show(These $these)
    {
        return view('admin.theses.show', compact('these'));
    }



    public function edit(These $these)
    {
        $categorietheses = CategorieTheses::all();
        return view('admin.theses.edit', compact('these', 'categorietheses'));
    }

    public function update(Request $request, These $these)
    {
        $request->validate([
            'titre' => 'required',
            'description' => 'required',
            'categorieth_id' => 'required',
            'delais_date' =>'required',
        ]);



        $these->update([
            'titre' => $request->titre,
            'description' => $request->description,
            'categorieth_id' => $request->categorieth_id,
            'delais_date' => $request->delais_date
        ]);

        return redirect()->route('theses_etude.index')->with('success', 'Thèse mise à jour avec succès!');
    }

    public function destroy(These $these)
    {
        $these->delete();
        return redirect()->route('theses_etude.index')->with('success', 'Thèse supprimée avec succès!');
    }



}
