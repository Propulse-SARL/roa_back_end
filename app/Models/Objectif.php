<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Objectif extends Model
{
    use HasFactory;

    protected $fillable = [
        'titre',
        'description',
        'type',
        'nature',
        'quantite',
        'debut',
        'fin',
        'priorite',
        'statut',
        'commentaire',
        'encadreur_id'
    ];

    // Un objectif appartient à un encadreur
    public function encadreur()
    {
        return $this->belongsTo(Encadreur::class, 'encadreur_id');
    }

    // Un objectif peut concerner plusieurs stagiaires via la table pivot checkers
    public function stagiaires()
    {
        return $this->belongsToMany(Stagiaire::class, 'checkers', 'objectif_id', 'stagiaire_id')
                    ->withPivot('date_check');
    }
}