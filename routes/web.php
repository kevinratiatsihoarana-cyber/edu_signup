<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\EtudiantController;
use App\Http\Controllers\EnseignantController;
use App\Http\Controllers\CoursController;
use Illuminate\Support\Facades\Route;


Route::get('/login',[AdminController::class,'login'])->name('login');
Route::post('/register',[AdminController::class,'register'])->name('register');
Route::post('/login',[AdminController::class,'login']);
Route::get('/register',[AdminController::class,'register']);
Route::get('/logout',[AdminController::class,'logout']);
Route::get('/profile',[AdminController::class,'Adminprofile']);

Route::middleware('auth')->group(function(){
Route::get('/admin/dashboard',[AdminController::class,'dashboard'])->name('dashboard');
Route::group(['prefix' => 'Etudiants'],function(){
Route::get('/etudiant',[EtudiantController::class,'index'])->name('etudiant');
Route::get('/ajouter_etudiant',[EtudiantController::class,'ajouter_etudiant'])->name('ajouter_etudiant');
Route::post('/ajouter_etudiant',[EtudiantController::class,'ajouter_etudiant']);
Route::get('/edit_etudiant/{id}',[EtudiantController::class,'edit_etudiant']);
Route::post('/edit_etudiant/{id}',[EtudiantController::class,'edit_etudiant']);
Route::get('/delete_etudiant/{id}',[EtudiantController::class,'delete_client']);



});

Route::group(['prefix' => 'Enseignants'],function(){
Route::get('/Enseignant',[EnseignantController::class,'index'])->name('Enseignant');
Route::get('/ajouter_enseignant',[EnseignantController::class,'ajouter_enseignant'])->name('ajouter_enseignant');
Route::post('/ajouter_enseignant',[EnseignantController::class,'ajouter_enseignant']);
Route::get('/edit_enseignant/{id}',[EnseignantController::class,'edit_enseignant'])->name('edit_enseignant');
Route::post('/edit_enseignant/{id}',[EnseignantController::class,'edit_enseignant']);
Route::get('/delete_enseignant/{id}',[EnseignantController::class,'delete_enseignant']);

});

Route::group(['prefix' => 'Cours'],function(){
Route::get('/Cour',[CoursController::class,'index'])->name('Cours');
Route::get('/ajouter_cours',[CoursController::class,'ajouter_cours'])->name('ajouter_cours');
Route::post('/ajouter_cours',[CoursController::class,'ajouter_cours']);
Route::get('/edit_cours/{id}',[CoursController::class,'edit_cours'])->name('edit_cours');
Route::post('/edit_cours/{id}',[CoursController::class,'edit_cours']);
Route::get('/voir_cours/{id}',[CoursController::class,'voir_cours']);
Route::get('/delete_cours/{id}',[CoursController::class,'delete_cours']);

});
});
