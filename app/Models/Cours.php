<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cours extends Model
{
    protected $fillable = [
        'matiere',
        'debut_cours',
        'professeur',
        'nombre_etudiant',
    ];
    
}
