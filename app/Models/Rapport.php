<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Laravel\Sanctum\HasApiTokens;

class Rapport extends Model
{
    use HasFactory,HasApiTokens;

    protected $fillable = ['date', 'stagiaire_id', 'contenu'];

    public function stagiaire() {
        return $this->belongsTo(Stagiaire::class);
    }

    public function encadreur() {
        return $this->belongsTo(Encadreur::class);
    }
}

