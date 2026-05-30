<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Cours;

class CoursController extends Controller
{
    public function index(Request $request){
       $data['cours']=Cours::all();
   return view('Cours.Cours')->with($data);
   }
    public function edit_cours($id ,Request $request){
      $cours=Cours::find($id);
      if($cours==""){
     return redirect('/edit_cours');
  }
  $submit=$request["submit"];
  if($submit=="submit"){
   $request->validate([
     "matiere" => "required",
     "debut_cours" => "required",
      "durer_cours" =>"required",
     "professeur"=>"required" ,
     "nombre_etudiant" =>"required",
     "image" =>"required",
   ]);

   $cours->matiere=$request['matiere'];
   $cours->debut_cours=$request['debut_cours'];
   $cours->professeur=$request['professeur'];
   $cours->durer_cours=$request['durer_cours'];
   $cours->nombre_etudiant=$request['nombre_etudiant'];
    if($request->file('image')){
        $file=$request->file('image');
        @unlink(public_path('upload/cours_images/'.$cours->image));
        $filename=$file->getclientOriginalName();
        $file->move(public_path('upload/cours_images'),$filename);
        $cours['image']=$filename;
    
    }
   $cours->save();

   $notification=array(
     'message'=>'Vous avez ajouter un enseignant',
     'alert-type'=>'success'
 );
   return redirect()->route('Cours')->with($notification);
  }
  
  
  $data['cours_details']=$cours;

  return view('Cours/edit_cours')->with($data);

}


public function ajouter_cours(Request $request){

  $submit=$request["submit"];
  if($submit=="submit"){
   $request->validate([
      "matiere" => "required",
     "debut_cours" => "required",
     "professeur"=>"required" ,
     "nombre_etudiant" =>"required",
     "durer_cours" =>"required",
     "image" =>"required",
   ]);
   $cours=new Cours;
   
   $cours->matiere=$request['matiere'];
   $cours->debut_cours=$request['debut_cours'];
   $cours->professeur=$request['professeur'];
   $cours->durer_cours=$request['durer_cours'];
   $cours->nombre_etudiant=$request['nombre_etudiant'];
  if($request->file('image')){
        $file=$request->file('image');
        @unlink(public_path('upload/cours_images/'.$cours->image));
        $filename=$file->getclientOriginalName();
        $file->move(public_path('upload/cours_images'),$filename);
        $cours['image']=$filename;
    
    }

   
   $cours->save();

   $notification=array(
     'message'=>'Vous avez ajouter un enseignant',
     'alert-type'=>'success'
 );
   return redirect()->route('Cours')->with($notification);
  }
  
    return view('Cours/ajouter_cours');  
}
      public function delete_cours($id){
     $cours=Cours::find($id);
     if($cours==""){
      return redirect('Cours/Cour');
  
     }else{
      $cours->delete();
      $notification=array(
        'message'=>'Vous avez supprimer un cours',
        'alert-type'=>'success'
    );
      return redirect()->route('Cours')->with($notification);
     }
   }
   public function voir_cours($id ,Request $request){
    $cours=Cours::find($id);
      if($cours==""){
     return redirect('/voir_cours');
      }
    $data['cours_details']=$cours;

    return view('Cours/Voir_cours')->with($data);
   }

}


