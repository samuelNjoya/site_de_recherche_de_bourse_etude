<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\postulant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class postulantController extends Controller
{


   public function inscriptionPostulant(){
    return view('BourseT.inscription');
   }

   public function postulantLogout(Request $request)
   {
       Auth::guard('web')->logout();

       $request->session()->invalidate();

       $request->session()->regenerateToken();

       return redirect('/connexionPostulant');
   }

   public function PostulantProfile(){
    $id = Auth::user()->id;
    $profileData = User::find($id);
    return view('postulant.postulant_profile',compact('profileData'));
}


public function PostulantProfileUpdate(Request $request){
    $id = Auth::user()->id;
    $data = User::find($id);
    $data->username = $request->username;
    $data->name = $request->name;
    $data->email = $request->email;
    $data->phone = $request->phone;

    if($request->file('photo')){
        $file = $request->file('photo');
        @unlink(public_path('assets/admin_images/'.$data->photo));//ecrase la modification
        $filename = date('YmdHi').$file->getClientOriginalName();
        $file->move(public_path("assets/admin_images"),$filename);
        $data['photo'] = $filename;
    }
    $data->save();

    // $notification = array(
    //    'message' => 'modification effectuer',
    //    'alert-type' => 'success'
    // );
    return  redirect()->back();//->with($notification);

}

public function PostulantChangePassword(){
    $id = Auth::user()->id;
    $profileData = User::find($id);
    return view('postulant.P_Change_password',compact('profileData'));
}

public function PostulantUpdatePassword(Request $request){

    //validation
    $request->validate([
       'old_password' => 'required',
       'new_password' => 'required|confirmed'
    ]);

    //match the all password
    if(!Hash::check($request->old_password, auth::user()->password)){

        return back();
    }
   //update the new password
   User::whereId(Auth()->user()->id)->update([
       'password' => Hash::make($request->new_password)
   ]);


return back();
}











   //verification du double email

    public function postInscriptionPostulant(Request $request){
        $check_email = postulant::where('email', $request->email)->first();
        if($check_email){
            return back()->with('error', 'cet Email est deja utilisé');
        }

          $user = new postulant();
          $user->name = $request->name;
          $user->email = $request->email;
          $user->password = Hash::make($request->password);

          $user->save();
         // return back()->with('success','inscription reussie');
        //  redirect()->route('BEincomplete')->with('success', 'Congratulations, connecter');
          return redirect('/connexionPostulant');

        }

        public function loginPostulantGet(){
            return view('BourseT.connexion');
        }



        public function loginPostulant(Request $request){
            // $credetials = [
            //     'email' => $request->email,
            //     'password' => $request->password,
            //  ];

            // //  if(Auth::attempt($credetials)){
            // //    return redirect('/toute_bourse');
            // //  }
            //  if(Auth::attempt($credetials)){
            //     return redirect()->route('accueil');
            // }else{
            //     return back()->with('error','Email ou mot de passe incorect');
            // }

            $credentials = $request->validate([
                'email' => 'required|string|email',
                'password' => 'required|string',
            ]);

            if (Auth::attempt($credentials)) {
                // Authentification réussie
                return redirect('/dashboard');
            }
            return back()->with('error','Email ou mot de passe incorect');

       }

}

