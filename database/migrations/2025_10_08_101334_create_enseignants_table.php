<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('enseignants', function (Blueprint $table) {
            $table->id();
            $table->string('matiere')->nullable();
            $table->string('photo')->nullable();
            $table->string('date_naissance')->nullable();
            $table->string('numero')->nullable();
            $table->string('numero_matricule')->nullable();
            $table->string('addresse')->nullable();
            $table->timestamps();
 
           
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('enseignants');
    }
};
