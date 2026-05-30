<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Etudiant;
use Illuminate\Http\Request;

class EtudiantController extends Controller
{
    public function index(){
        $data['etudiants']=Etudiant::all();

        return view('Etudiants/etudiant')->with($data);  
    }
     public function edit_etudiant($id ,Request $request){
      $etudiant=Etudiant::find($id);
      if($etudiant==""){
     return redirect('Etudiants/edit_Etudiant');
  }
  $submit=$request["submit"];
  if($submit=="submit"){
   $request->validate([
     "nom" => "required",
     "prenom" => "required",
     "date_naissance"=>"required" ,
     "numero" =>"required",
     "numero_matricule" =>"required",
   ]);

   $etudiant->nom=$request['nom'];
   $etudiant->prenom=$request['prenom'];
   $etudiant->date_naissance=$request['date_naissance'];
   $etudiant->numero=$request['numero'];
   $etudiant->numero_matricule=$request['numero_matricule'];
   $etudiant->save();

   $notification=array(
     'message'=>'Vous avez ajouter un etudiant',
     'alert-type'=>'success'
 );
   return redirect()->route('etudiant')->with($notification);
  }
  
  
  $data['etudiant_details']=$etudiant;

  return view('Etudiants/edit_etudiant')->with($data);


        return view('Etudiants/edit_etudiant')->with($data);  
    }
public function ajouter_etudiant(Request $request){

  $submit=$request["submit"];
  if($submit=="submit"){
   $request->validate([
      "nom" => "required",
      "prenom" => "required",
     "date_naissance"=>"required" ,
     "numero" =>"required",
     "numero_matricule" =>"required",
   ]);
   $etudiant=new Etudiant;
   $etudiant->nom=$request['nom'];
   $etudiant->prenom=$request['prenom'];
   $etudiant->date_naissance=$request['date_naissance'];
   $etudiant->numero=$request['numero'];
   $etudiant->numero_matricule=$request['numero_matricule'];
   $etudiant->save();

   $notification=array(
     'message'=>'Vous avez ajouter un etudiant',
     'alert-type'=>'success'
 );
   return redirect()->route('etudiant')->with($notification);
  }
  
        return view('Etudiants/ajouter_etudiant');  
    }
     public function delete_client($id){
     $etudiant=Etudiant::find($id);
     if($etudiant==""){
      return redirect('Etudiants/etudiant');
  
     }else{
      $etudiant->delete();
      $notification=array(
        'message'=>'Vous avez supprimer un client',
        'alert-type'=>'success'
    );
      return redirect()->route('etudiant')->with($notification);
     }
   }
}

