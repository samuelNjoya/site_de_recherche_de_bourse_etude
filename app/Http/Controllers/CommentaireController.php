<?php

namespace App\Http\Controllers;


use App\Models\UserCmt;
use App\Models\Commentaire;
use Illuminate\Http\Request;

class CommentaireController extends Controller
{
    public function create()
    {
        return view('BourseT.contact');
    }

    public function store(Request $request)
    {
        $usercmt = UserCmt::create([
            'name' => $request->input('name'),
            'email' => $request->input('email'),
        ]);

        $commentaire = Commentaire::create([
            'libellecmt' => $request->input('libellecmt'),
            'usercmt_id' => $usercmt->id,
        ]);

        // Redirection vers la page des commentaires
        return redirect()->route('commentaires.index');
    }

    public function index(){                                              //->get();//
        $commentairess = Commentaire::with('usercmt')->latest()->take(3)->get();

        return view('commentaire.index', compact('commentairess'));
    }

    public function plusCommentaire(){
        $commentairess = Commentaire::with('usercmt')->latest()->paginate(6);

        return view("commentaire.plusCommentaire", compact('commentairess'));
    }


    public function statCommentaire(){
        $postulants = Commentaire::with('usercmt')->paginate(6);

        return view("admin.index", compact('postulants'));
    }


}
