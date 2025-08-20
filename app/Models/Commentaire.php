<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Laravel\Sanctum\HasApiTokens;

class Commentaire extends Model
{
    use HasFactory,HasApiTokens;

    protected $fillable = [
        'objectif_id',
        'stagiaire_id',
        'commentaire',
    ];

    /**
     * Un commentaire appartient à un objectif
     */
    public function objectif()
    {
        return $this->belongsTo(Objectif::class);
    }

    /**
     * Un commentaire est rédigé par un stagiaire
     */
    public function stagiaire()
    {
        return $this->belongsTo(Stagiaire::class);
    }
}
