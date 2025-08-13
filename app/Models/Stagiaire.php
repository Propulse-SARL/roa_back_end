<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Stagiaire extends Model
{
    use HasFactory;

    protected $fillable = [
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

    // Un stagiaire peut avoir plusieurs objectifs via la table pivot checkers
    public function objectifs()
    {
        return $this->belongsToMany(Objectif::class, 'checkers', 'stagiaire_id', 'objectif_id')
                    ->withPivot('date_check');
    }
}
