<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Stagiaire extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'nom',
        'prenom',
        'age',
        'email',
        'niv_scolaire',
        'ecole',
        'dte_debut_stage',
        'dte_fin_stage',
        'departement',
        'statut',
        'mot_de_passe',
        'image'
    ];
      //un stagiaire peut avoir plusieurs objectifs
      public function objectifs()
    {
        return $this->hasMany(Objectif::class);
    }
    // App\Models\Stagiaire.php
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    /**
     * Un stagiaire peut écrire plusieurs commentaires
     */
    public function commentaires()
    {
        return $this->hasMany(Commentaire::class);
    }

}
