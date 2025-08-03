<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AgentController;
use App\Http\Controllers\OffreController;
use App\Http\Controllers\thesesController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\OffreCRUDcontroller;
use App\Http\Controllers\postulantController;
use App\Http\Controllers\homeOffreControlleur;
use App\Http\Controllers\CommentaireController;



Route::get('/', function () {
    return view('BourseT.accueil');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

//protection de la route admin et agent   /kernel  /middleware
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class,'AdminDashbord'])->name('admin.dashboard');
    Route::get('/admin/logout', [AdminController::class,'AdminLogout'])->name('admin.logout');
    Route::get('/admin/profile', [AdminController::class,'AdminProfile'])->name('admin.profile');
    Route::post('/admin/profile/update', [AdminController::class,'AdminProfileUpdate'])->name('admin.profile.update');
    Route::get('/admin/change/password', [AdminController::class,'AdminChangePassword'])->name('admin.change.password');
    Route::post('/admin/update/password', [AdminController::class,'AdminUpdatePassword'])->name('admin.update.password');
           //CRUD des offres
           Route::get('/offres', [OffreController::class, 'index'])->name('offres_etude.index');
           Route::get('/offres/create', [OffreController::class, 'create'])->name('offres_etude.create');
           Route::post('/offres', [OffreController::class, 'store'])->name('offres_etude.store');
           Route::get('/offres/{offre}', [OffreController::class, 'show'])->name('offres_etude.show');
        //    Route::get('/offress/{offre}', [OffreController::class, 'shows'])->name('offres_etude.shows');
           Route::get('/offres/{offre}/edit', [OffreController::class, 'edit'])->name('offres_etude.edit');
           Route::put('/offres/{offre}', [OffreController::class, 'update'])->name('offres_etude.update');
           Route::delete('/offres/{offre}', [OffreController::class, 'destroy'])->name('offres_etude.destroy');
           //fin de crud offres d'etudes

            //CRUD des thèses
            Route::get('/theses', [thesesController::class, 'index'])->name('theses_etude.index');
            Route::get('/theses/create', [thesesController::class, 'create'])->name('theses_etude.create');
            Route::post('/theses', [thesesController::class, 'store'])->name('theses_etude.store');
            Route::get('/theses/{these}', [thesesController::class, 'show'])->name('theses_etude.show');
            Route::get('/theses/{these}/edit', [thesesController::class, 'edit'])->name('theses_etude.edit');
            Route::put('/theses/{these}', [thesesController::class, 'update'])->name('theses_etude.update');
            Route::delete('/theses/{these}', [thesesController::class, 'destroy'])->name('theses_etude.destroy');
            //fin de crud des thèses

            //stat commentaire
            Route::get('/commentaires', [CommentaireController::class, 'statCommentaire'])->name('commentaires.stat');
});

Route::middleware(['auth', 'role:agent'])->group(function () {
    Route::get('/agent/dashboard', [AgentController::class,'AgentDashbord'])->name('agent.dashboard');
});
// fin de protection des routes

Route::get('/admin/login', [AdminController::class,'AdminLogin'])->name('admin.login');
// Route::post('/admin/login', [AdminController::class,'postLoginAdmin'])->name('loginAdmin');//validation des champs

//simple utilisateur


//utilisons home offre controller pour BourseT
Route::get('/home',[homeOffreControlleur::class,'index'])->name('accueil');
Route::get('/partenaire',[homeOffreControlleur::class,'partenaire'])->name('partenaire');
Route::get('/blog',[homeOffreControlleur::class,'blog'])->name('blog');
// Route::get('/inscription',[homeOffreControlleur::class,'inscription'])->name('inscription');
// Route::post('/inscription',[homeOffreControlleur::class,'postIncription'])->name('inscription.user');//

Route::get('/contact',[homeOffreControlleur::class,'contact'])->name('contact');
Route::get('/comment_postuler',[homeOffreControlleur::class,'comment_postuler'])->name('comment_postuler');
       //routage reservé au sous blog
       Route::get('/dix_meilleurs_sites_de_bourse_d_etude',[homeOffreControlleur::class,'dix_meilleurs_sites'])->name('dix_meilleurs_sites');
       Route::get('/comment_obtenir_une_abmission_pour_l_etranger',[homeOffreControlleur::class,'admissionEtranger'])->name('admissionEtranger');
       Route::get('/conseil_test_langue',[homeOffreControlleur::class,'conseil_test_langue'])->name('conseil_test_langue');
       Route::get('/choisir_la_specialisation',[homeOffreControlleur::class,'specialisation'])->name('specialisation');
       Route::get('/document_neccessaire_pour_une_bourse_etude',[homeOffreControlleur::class,'document_neccessaire'])->name('document_neccessaire');
       Route::get('/comment_obtenir_un_visa',[homeOffreControlleur::class,'obtenirVisa'])->name('obtenirVisa');
       Route::get('/les_defis_rencontre_par_les_etudiants',[homeOffreControlleur::class,'defisRencontrer'])->name('defisRencontrer');
       Route::get('/raison_de_poursuivre_ces_etudes_a_l_etranger',[homeOffreControlleur::class,'raisonPouivreEtranger'])->name('raisonPouivreEtranger');
       Route::get('/test',[homeOffreControlleur::class,'test'])->name('test');
//fin
//bourse d'etude complete et incomplete touteBourse
Route::get('/toute_bourse',[homeOffreControlleur::class,'touteBourse'])->name('touteBourse');
Route::get('/bourse_complete',[homeOffreControlleur::class,'BEcomplete'])->name('BEcomplete');
Route::get('/offre/{offre}', [OffreController::class, 'voirPlus'])->name('offres_etude.voirPlus')->middleware('auth.page');
Route::get('/complete/offre/{offre}', [OffreController::class, 'voirPlusBC'])->name('offres_etude.voirPlusBC')->middleware('auth.page');
Route::get('/bourse_incomplete',[homeOffreControlleur::class,'BEincomplete'])->name('BEincomplete');
Route::get('/Science_environnement',[homeOffreControlleur::class,'sEnvironnement'])->name('sEnvironnement');
Route::get('/Science_communication',[homeOffreControlleur::class,'sCommunication'])->name('sCommunication');
Route::get('/Science_naturelle',[homeOffreControlleur::class,'sNaturelle'])->name('sNaturelle');
Route::get('/Science_humaines',[homeOffreControlleur::class,'sHumaines'])->name('sHumaines');
Route::get('/Science_éducation',[homeOffreControlleur::class,'sEducation'])->name('sEducation');
Route::get('/Science_ingenerie',[homeOffreControlleur::class,'sIngenerie'])->name('sIngenerie');
Route::get('/Science_santé',[homeOffreControlleur::class,'sSanté'])->name('sSanté');
Route::get('/Science_sociale',[homeOffreControlleur::class,'sSociale'])->name('sSociale');


//voir plus thèse
Route::get('/theses/{these}', [thesesController::class, 'thesesVoirPlus'])->name('theses_etude.voirPlus');

//rechercher une bourse
Route::get('/search',[homeOffreControlleur::class,'search']);
Route::get('/filter',[homeOffreControlleur::class,'filter']);
//end bourse d'etude

//rechercher une thèse
Route::get('/searchT',[homeOffreControlleur::class,'searchT']);

Route::get('/theses_accueil', [thesesController::class, 'accueil'])->name('theses_etude.accueil');

//postulant controller
// Route::get('/inscriptionPostulant',[postulantController::class,'inscriptionPostulant'])->name('inscriptionPostulant');
// Route::post('/inscriptionPostulant',[postulantController::class,'postInscriptionPostulant'])->name('inscriptionPostulant.store');
Route::get('/connexionPostulant',[postulantController::class,'loginPostulantGet'])->name('loginPostulantGet');
Route::post('/connexionPostulant',[postulantController::class,'loginPostulant'])->name('loginPostulant');
Route::get('/postulant/logout', [postulantController::class,'postulantLogout'])->name('postulant.logout');
Route::get('/postulant/profile', [postulantController::class,'postulantProfile'])->name('postulant.profile');
Route::post('/postulant/profile/update', [postulantController::class,'postulantProfileUpdate'])->name('postulant.profile.update');
Route::get('/postulant/change/password', [postulantController::class,'PostulantChangePassword'])->name('postulant.change.password');
Route::post('/postulant/update/password', [postulantController::class,'PostulantUpdatePassword'])->name('postulant.update.password');

//debut commentaire controller

Route::get('/commentaires/create', [CommentaireController::class, 'create'])->name('commentaires.create');
Route::post('/commentaires', [CommentaireController::class, 'store'])->name('commentaires.store');
Route::get('/commentaires', [CommentaireController::class, 'index'])->name('commentaires.index');
Route::get('/commentaires/plus', [CommentaireController::class, 'plusCommentaire'])->name('commentaires.plus');
//fin commentaire controller
require __DIR__.'/auth.php';
