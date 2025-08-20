<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Rapport;
use App\Models\Stagiaire;
use App\Models\Objectif;

class RapportSeeder extends Seeder
{
    public function run()
    {
        // Choisir une date pour les rapports
        $date = now()->toDateString();

        // Récupérer les 12 premiers stagiaires
        $stagiaires = Stagiaire::take(12)->get();

        foreach ($stagiaires as $stagiaire) {
            // Récupérer les objectifs du stagiaire pour cette date
            $objectifs = Objectif::with('commentaires')
                ->where('stagiaire_id', $stagiaire->id)
                ->whereDate('debut', '<=', $date)
                ->whereDate('fin', '>=', $date)
                ->get();

            // Préparer le contenu du rapport
            $contenu = $objectifs->map(function($obj) {
                return [
                    'titre' => $obj->titre,
                    'description' => $obj->description,
                    'statut' => $obj->statut,
                    'commentaires' => $obj->commentaires->map(fn($c) => $c->commentaire)
                ];
            });

            // Créer le rapport
            Rapport::create([
                'date' => $date,
                'stagiaire_id' => $stagiaire->id,
                'contenu' => json_encode($contenu)
            ]);
        }
    }
}
