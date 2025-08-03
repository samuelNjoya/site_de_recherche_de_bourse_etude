<?php

namespace App\Http\Controllers;


use App\Models\User;
use App\Models\postulant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function AdminDashbord(){
   // dans cette partie nous afficherons les informations du postulant

      $postulants = User::orderBy('id','asc')->paginate(7);

        return view('admin.index',compact('postulants'));
    }

    public function AdminLogout(Request $request)
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/admin/login');
    }

    public function AdminLogin(){
        return view('admin.admin_login');
    }

    //verification de route administrateur
     public function postLoginAdmin(Request $request){
        // $credentials = [
        //     'email' => $request->login,
        //     'password' => $request->password
        // ];

        // if (Auth::attempt($credentials)) {
        //     // Authentification réussie
        //     return redirect('/admin/login');
        // }
        // return back()->with('error','Email ou mot de passe incorect');
        // if(Auth::attempt($credentials)){
        //     return redirect()->route('admin.dashboard');
        // }else{
        //     return back()->with('error', 'l email ou le mot de pass est incorrect veillez ressayer');
        // }

        $credentials = $request->validate([
            'email' => 'required|string|email',
            'password' => 'required|string',
        ]);

        if (Auth::attempt($credentials)) {
            // Authentification réussie
            return redirect('/home');
        }
        return back()->with('error','Email ou mot de passe incorect');
    }
    //fin verification route admin

    public function AdminProfile(){
        $id = Auth::user()->id;
        $profileData = User::find($id);
        return view('admin.admin_profile',compact('profileData'));
    }

    public function AdminProfileUpdate(Request $request){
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

        $notification = array(
           'message' => 'modification effectuer',
           'alert-type' => 'success'
        );
        return  redirect()->back()->with($notification);

    }

    public function AdminChangePassword(){
        $id = Auth::user()->id;
        $profileData = User::find($id);
        return view('admin.admin_changePWD',compact('profileData'));
    }

    public function AdminUpdatePassword(Request $request){

        //validation
        $request-> validate([
           'old_password' => 'required',
           'new_password' => 'required|confirmed'
        ]);

        //match the all password
        if(!Hash::check($request->old_password, auth::user()->password)){
            $notification = array(
                'message' => 'not confimer',
                'alert-type' => 'error'
            );
            return back()->with($notification);
        }
       //update the new password
       User::whereId(Auth()->user()->id)->update([
           'password' => Hash::make($request->new_password)
       ]);

       $notification = array(
        'message' => 'password confirmed',
        'alert-type' => 'succes'
    );
    return back()->with($notification);
    }
}
