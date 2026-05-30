<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Etudiant;
use App\Models\Enseignant;
use App\Models\Cours;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
 
    public function AdminProfile(Request $request){

   return view('admin.admin_profile');
   }
   

  public function register(Request $req){
    $submit=$req["submit"];
    if($submit=="submit"){
     $req->validate([
      'name'=>'required',
      'email'=>'required|email',
      'password'=>'required',
     ]
    );
    $register=new User;
    $register->name=$req['name'];
    $register->email=$req['email'];
    $register->role='admin';
    $register->password=Hash::make($req['password']);
    $register->save();
    $notification=array(
        'message'=>'Mot de passe changer avec success',
        'alert-type'=>'success',
    );
    return redirect('/login')->with($notification);

} 
return view('admin.admin_register') ;

}
 public function login(Request $req)
   
   {

  
    $submit=$req["submit"];
    if($submit=="submit"){
     $req->validate([
      'email'=>'required|email',
      'password'=>'required',
     ]
 
    );
     if(Auth::attempt($req->only('email','password'))){
      return redirect()->route('dashboard');
     }else{
      return to_route('login')->withError('Votre email ou votre mot de passe est incorect');;
     }
    }

      return view('admin.admin_login');
   }
   public function dashboard()
    {
    $etudiant = Etudiant::count();
    $cours=Cours::count();
    $professeur=Enseignant::count();
      return view('admin.index',compact('etudiant','cours','professeur'));
    }
   public function logout(){
      \Session::flush();
      Auth::logout();
      return redirect('/login');
   } 
   
   
   public function AdminUpdatePassword(Request $request){
      $request->validate([
          'old_password'=> 'required',
          'new_password'=> 'required|confirmed'
      ]);


      if(!Hash::check($request->old_password,auth::user()->password)){
          $notification=array(
              'message'=>"l/'ancienne mot de passe ne correspond pas",
              'aler-type'=>'error'
          );
          return back()->with($notification);

      }
      user::whereId(auth()->user()->id)->update([
          'password'=>Hash::make($request->new_password)
      ]);
      $notification=array(
          'message'=>'Mot de passe changer avec success',
          'alert-type'=>'success'
      );
      return back()->with($notification);

  }
    public function AdminChangePassword(){
   $id=Auth::user()->id;
   $profileData=user::find($id);
return view('admin.admin_change_password',compact('profileData'));

}

}
