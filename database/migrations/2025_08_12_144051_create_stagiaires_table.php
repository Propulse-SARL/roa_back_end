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
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->integer('age'); // Champ obligatoire
            $table->string('niv_scolaire'); // Champ obligatoire
            $table->string('ecole'); // Champ obligatoire
            $table->date('dte_debut_stage'); // Champ obligatoire
            $table->date('dte_fin_stage'); // Champ obligatoire
            $table->string('departement'); // Champ obligatoire
            $table->string('statut'); // Champ obligatoire
            $table->string('image'); // Champ obligatoire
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
