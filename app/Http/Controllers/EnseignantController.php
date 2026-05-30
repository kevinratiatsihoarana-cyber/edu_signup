<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Enseignant;

class EnseignantController extends Controller
{
    public function index(){
        $data['enseignant']=Enseignant::all();

        return view('Enseignants/Enseignant')->with($data);  
    }
     public function edit_enseignant($id ,Request $request){
      $enseignant=Enseignant::find($id);
      if($enseignant==""){
     return redirect('/edit_enseignant');
  }
  $submit=$request["submit"];
  if($submit=="submit"){
   $request->validate([
     "nom" => "required",
     "prenom" => "required",
     "date_naissance"=>"required" ,
     "numeros" =>"required",
     "numero_matricule" =>"required",
   ]);

   $enseignant->nom=$request['nom'];
   $enseignant->prenom=$request['prenom'];
   $enseignant->date_naissance=$request['date_naissance'];
   $enseignant->numero=$request['numeros'];
   $enseignant->numero_matricule=$request['numero_matricule'];
   $enseignant->save();

   $notification=array(
     'message'=>'Vous avez ajouter un enseignant',
     'alert-type'=>'success'
 );
   return redirect()->route('Enseignant')->with($notification);
  }
  
  
  $data['enseignant_details']=$enseignant;

  return view('Enseignants/Edit_enseignant')->with($data);


        return view('Enseignants/Edit_enseignant')->with($data);  
    }
public function ajouter_enseignant(Request $request){

  $submit=$request["submit"];
  if($submit=="submit"){
   $request->validate([
     "nom" => "required",
     "prenom" => "required",
     "date_naissance"=>"required" ,
     "numeros" =>"required",
     "numero_matricule" =>"required",
   ]);
   $enseignant=new Enseignant;
   $enseignant->nom=$request['nom'];
   $enseignant->prenom=$request['prenom'];
   $enseignant->date_naissance=$request['date_naissance'];
   $enseignant->numero=$request['numeros'];
   $enseignant->numero_matricule=$request['numero_matricule'];
   
   $enseignant->save();

   $notification=array(
     'message'=>'Vous avez ajouter un enseignant',
     'alert-type'=>'success'
 );
   return redirect()->route('Enseignant')->with($notification);
  }
  
        return view('Enseignants/Ajouter_enseignant');  
    }
        public function delete_enseignant($id){
     $enseignant=Enseignant::find($id);
     if($enseignant==""){
      return redirect('Etudiants/etudiant');
  
     }else{
      $enseignant->delete();
      $notification=array(
        'message'=>'Vous avez supprimer un client',
        'alert-type'=>'success'
    );
      return redirect()->route('etudiant')->with($notification);
     }
   }
    
}
