<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Laravel\Sanctum\HasApiTokens;

class Stagiaire extends Model
{
    use HasFactory,HasApiTokens;

    protected $appends = ['username'];

    protected $fillable = [
        'user_id',
        'nom',
        'prenom',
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

    public function getUsernameAttribute()
    {
    return $this->user ? $this->user->username : null;
    }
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
