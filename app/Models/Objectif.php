<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Laravel\Sanctum\HasApiTokens;

class Objectif extends Model
{
    use HasFactory,HasApiTokens;

    protected $fillable = [
        'titre',
        'description',
        'type',
        'nature',
        'quantite',
        'debut',
        'fin',
        'statut',
        'commentaire',
        'encadreur_id',
        'stagiaire_id'
    ];

    // Un objectif appartient à un encadreur
    public function encadreur()
    {
        return $this->belongsTo(Encadreur::class, 'encadreur_id');
    }
    /**
     * Un objectif appartient à un stagiaire
     */
   public function stagiaire() {
        return $this->belongsTo(Stagiaire::class);
    }
     /**
     * Un objectif peut avoir plusieurs commentaires
     */
    public function commentaires()
    {
        return $this->hasMany(Commentaire::class);
    }

}
