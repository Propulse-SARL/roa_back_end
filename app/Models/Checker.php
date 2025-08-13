<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Checker extends Model
{
    use HasFactory;

    protected $table = 'checkers';
    public $timestamps = false; // Pas de created_at ni updated_at dans cette table

    protected $fillable = [
        'stagiaire_id',
        'objectif_id',
        'date_check'
    ];

    // Relation vers stagiaire
    public function stagiaire()
    {
        return $this->belongsTo(Stagiaire::class, 'stagiaire_id');
    }

    // Relation vers objectif
    public function objectif()
    {
        return $this->belongsTo(Objectif::class, 'objectif_id');
    }
}
