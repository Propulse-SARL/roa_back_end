<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Encadreur extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'prenom',
        'age',
        'email',
        'departement',
        'mot_de_passe'
    ];

    // Un encadreur peut avoir plusieurs objectifs
    public function objectifs()
    {
        return $this->hasMany(Objectif::class, 'encadreur_id');
    }
}
