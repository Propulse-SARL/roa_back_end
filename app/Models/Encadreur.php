<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Laravel\Sanctum\HasApiTokens;

class Encadreur extends Model
{
    use HasFactory,HasApiTokens;

    protected $fillable = [
        'user_id',
        'nom',
        'prenom',
        'age',
        'email',
        'departement',
        'mot_de_passe'
    ];

    // Relation avec User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Un encadreur peut avoir plusieurs objectifs
    public function objectifs()
    {
        return $this->hasMany(Objectif::class);
    }


}
