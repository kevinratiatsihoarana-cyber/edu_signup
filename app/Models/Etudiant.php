<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Etudiant extends Model
{
       protected $fillable = [
        'nom',
        'classe',
        'numeros_telephone',
        'parent',
        'addresse',
    ];
    
}
