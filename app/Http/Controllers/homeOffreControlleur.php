<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Offre;
use App\Models\these;
use App\Models\categorie;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Eloquent\Collection;


class homeOffreControlleur extends Controller
{
    public function index(){
        return view('BourseT.accueil');
    }
    public function partenaire(){
        return view('BourseT.partenaire');
    }
    public function blog(){
        return view('BourseT.Blog');
    }
    // public function inscription(){
    //     return view('BourseT.inscription');
    // }
    //verification au niveau de l'inscription
    // public function postIncription(Request $request){

    // //     $check_email = User::where('email', $request->email)->first();
    // //     if($check_email){
    // //         return back()->with('error', 'Email already in use');
    // //    }

    // //    $user = User::create([
    // //     //'username' => $request->username,
    // //     'name' => $request->name,
    // //     'email' => $request->email,
    // //     'password' => Hash::make($request->password)
    // // ]);
    // // $credentials = [
    // //     'name' => $user->name,
    // //     'password' => $request->password,
    // // ];

    // // Auth::attempt($credentials);

    // // return redirect()->route('BourseT.accueil')->with('success', 'Congratulations, your account can be used! After exiting, Login using User ID and Password');

    //   $user = new User();
    //   $user->name = $request->name;
    //   $user->email = $request->email;
    //   $user->password = Hash::make($request->password);

    //   $user->save();
    //   return back()->with('success','register successful');


    // }


    //fin verification inscription
    public function contact(){
        return view('BourseT.contact');
    }
    public function comment_postuler(){
        return view('BourseT.postulerBourseEtude');
    }

            //ceci est une partie reservé au sous blog de notre site web
            public function dix_meilleurs_sites(){
                return view('BourseT.Sous blog.mPlateForme');
            }
            public function admissionEtranger(){
                return view('BourseT.Sous blog.commentObtenir admission');
            }
            public function conseil_test_langue(){
                return view('BourseT.Sous blog.conseilTestLangue');
            }
            public function specialisation(){
                return view('BourseT.Sous blog.choisir la specialisation');
            }
            public function document_neccessaire(){
                return view('BourseT.Sous blog.document');
            }
            public function obtenirVisa(){
                return view('BourseT.Sous blog.obtenirVisa');
            }
            public function defisRencontrer(){
                return view('BourseT.Sous blog.defis rencontrer par les etudiants');
            }
            public function raisonPouivreEtranger(){
                return view("BourseT.Sous blog.raison de poursuivre a l'etranger");
            }
            public function test(){
                return view('BourseT.Sous blog.test');
            }
     //
    //bourse d'etude complete et incomplete
    //

     //bourse complete
    public function BEcomplete(){
       // $offres = Offre::all();

    $offres = Offre::join('categories', 'offres.categorie_id', '=', 'categories.id')
                    ->where('categories.nom', "Complète")
                    ->select('offres.titre', 'offres.description', 'offres.image')
                    ->paginate(12);


        return view('BourseT.complete&incomplet.BEcomplet',compact('offres'));
    }

     //bourse incomplete
    public function BEincomplete(){
        $offres = Offre::join('categories', 'offres.categorie_id', '=', 'categories.id')
        ->where('categories.nom', "Partielle")
        ->select('offres.titre', 'offres.description', 'offres.image')
        ->paginate(12);

        return view('BourseT.complete&incomplet.BEincomplete',compact('offres'));
    }

    //toutes les bourses
     public function touteBourse(){
        $offres = Offre::orderBy("id","asc")->paginate(12);
        $categories = categorie::all();
        return view("BourseT.complete&incomplet.touteBourse",compact('offres','categories'));
     }


     //sEnvironnement 1
     public function sEnvironnement(){
        $offres = Offre::join('categories', 'offres.categorie_id', '=', 'categories.id')
        ->where('categories.nom', "Sciences de l'environnement")
        ->select('offres.titre', 'offres.description', 'offres.image')
        ->paginate(12);

       return view("BourseT.domaineEtude.sEnvironnement",compact('offres'));
    }

      //sCommunication 2
      public function sCommunication(){
        $offres = Offre::join('categories', 'offres.categorie_id', '=', 'categories.id')
        ->where('categories.nom', "Sciences de la communication")
        ->select('offres.titre', 'offres.description', 'offres.image')
        ->paginate(12);

       return view("BourseT.domaineEtude.sCommunication",compact('offres'));
    }

    //sNaturelle 3
    public function sNaturelle(){
        $offres = Offre::join('categories', 'offres.categorie_id', '=', 'categories.id')
        ->where('categories.nom', "Sciences naturelles")
        ->select('offres.titre', 'offres.description', 'offres.image')
        ->paginate(12);

       return view("BourseT.domaineEtude.Sciences naturelles",compact('offres'));
    }

      //sHumaines 4
      public function sHumaines(){
        $offres = Offre::join('categories', 'offres.categorie_id', '=', 'categories.id')
        ->where('categories.nom', "Sciences humaines")
        ->select('offres.titre', 'offres.description', 'offres.image')
        ->paginate(12);

       return view('BourseT.domaineEtude.sHumaine',compact('offres'));
    }

    //sEducation 5
    public function sEducation(){
        $offres = Offre::join('categories', 'offres.categorie_id', '=', 'categories.id')
        ->where('categories.nom', "Sciences de l'éducation")
        ->select('offres.titre', 'offres.description', 'offres.image')
        ->paginate(12);

       return view('BourseT.domaineEtude.sEducation',compact('offres'));
    }

     //sEducation 6
     public function sIngenerie(){
        $offres = Offre::join('categories', 'offres.categorie_id', '=', 'categories.id')
        ->where('categories.nom', "Sciences de l'ingenieur")
        ->select('offres.titre', 'offres.description', 'offres.image')
        ->paginate(12);

       return view("BourseT.domaineEtude.sIngenieur",compact('offres'));
    }

     //sEducation 7
     public function sSanté(){
        $offres = Offre::join('categories', 'offres.categorie_id', '=', 'categories.id')
        ->where('categories.nom', "Sciences de la santé")
        ->select('offres.titre', 'offres.description', 'offres.image')
        ->paginate(12);

       return view('BourseT.domaineEtude.sSanté',compact('offres'));
    }

     // Sciences sociales 8
     public function sSociale(categorie $categories){
      // $categories = categorie::all();

        $offres = Offre::join('categories', 'offres.categorie_id', '=', 'categories.id')
        ->where('categories.nom', "Science Sociales")
        ->select('offres.titre', 'offres.description', 'offres.image')
        ->paginate(12);

       return view('BourseT.domaineEtude.sSociale',compact('offres','categories'));
    }



    //rechercher les bourses
    public function search(Request $request){
         $search = $request->search;
         $offres = Offre::where(function($query) use ($search){
             $query->where("titre","like","%$search%")
             ->orwhere("description","like","%$search%");
         })->paginate(10);

         return view("BourseT.complete&incomplet.touteBourse",compact("offres","search"));
    }

    public function searchT(Request $request){
         $searchT = $request->searchT;
         $theses = these::where(function($query) use ($searchT){
             $query->where("titre","like","%$searchT%")
             ->orwhere("description","like","%$searchT%");
         })->paginate(10);

         return view("admin.theses.accueil",compact("theses","searchT"));
    }


    public function filter(Request $request){

        $start_date = $request->start_date;
        $end_date = $request->end_date;

        $offres = Offre::whereDate('created_at','>=',$start_date)
                            ->whereDate('created_at','<',$end_date)
                            ->paginate(10);
        return view('BourseT.complete&incomplet.touteBourse',compact('offres'));


    //     $offres = DB::table('Offres')
    //                 ->whereBetween('created_at',[$request->fin_date, $request->debut_date])
    //                 ->paginate(5);

    //   return view('BourseT.complete&incomplet.touteBourse',compact('offres'));

    }

//     public function search(Request $request){
//         $data = $request->input('search');
//       $offres = DB::table('offres')->where('titre' , 'like' , '%' .$data. '%')
//       ->orwhere('description' , 'like' , '%' .$data. '%')
//       ->paginate(10);
//       return view("BourseT.complete&incomplet.touteBourse",compact('offres'));
//    }

     //$offres = Offre::paginate(10);
    // public function voirPlus($id)
    // {
    //     //return view('BourseT.complete&incomplet.voirPlus', compact('offre'));
    // //     $posts = Offre::find($id);
    // //     if($posts === null){
    // //         abort(405);//return view('layouts.404');//
    // //    }
    //  // return view('BourseT.complete&incomplet.voirPlus',['offre'=>Offre::find($id)]);
    // }
}
