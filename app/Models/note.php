<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class note extends Model
{
    public function Etudiant(){

        return $this->belongsTo(Etudiant::class);
    }
}
