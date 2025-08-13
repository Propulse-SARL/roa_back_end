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
        Schema::create('stagiaires', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->string('prenom');
            $table->integer('age');
            $table->string('email')->unique();
            $table->string('niv_scolaire');
            $table->string('ecole');
            $table->date('dte_debut_stage');
            $table->date('dte_fin_stage');
            $table->string('departement');
            $table->string('statut');
            $table->string('mot_de_passe');
            $table->string('image')->nullable(); // Ajout du champ image
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stagiaires');
    }
};
