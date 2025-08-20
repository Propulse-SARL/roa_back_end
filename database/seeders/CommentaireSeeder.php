<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Commentaire;
use App\Models\Objectif;

class CommentaireSeeder extends Seeder
{
    public function run(): void
    {
        $phrases = [
            "Je travaille sur cet objectif.",
            "Avancement : j'ai déjà bien progressé.",
            "Prochaine étape : finaliser la tâche.",
            "J’ai rencontré quelques difficultés mais j’avance.",
            "L’objectif sera atteint avant la date prévue."
        ];

        foreach (Objectif::all() as $objectif) {
            foreach (range(1, 3) as $i) {
                Commentaire::create([
                    'objectif_id'  => $objectif->id,
                    'stagiaire_id' => $objectif->stagiaire_id,
                    'commentaire'  => $phrases[array_rand($phrases)], // choisi une phrase aléatoire
                ]);
            }
        }
    }
}
