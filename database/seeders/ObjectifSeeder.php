<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Objectif;
use App\Models\Encadreur;
use App\Models\Stagiaire;

class ObjectifSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // On récupère un encadreur existant (par exemple le premier encadreur)
        $encadreur = Encadreur::first();

        if (!$encadreur) {
            $this->command->warn("⚠️ Aucun encadreur trouvé. Veuillez d'abord créer des encadreurs.");
            return;
        }
        // On récupère un stagiaire existant (par exemple le premier stagiaire)
        $stagiaire = Stagiaire::first();

        if (!$stagiaire) {
            $this->command->warn("⚠️ Aucun stagiaire trouvé. Veuillez d'abord créer des stagiaires.");
            return;
        }


        // Création de 10 objectifs
        for ($i = 1; $i <= 10; $i++) {
            Objectif::create([
                'titre'       => "Objectif $i",
                'description' => "Description de l’objectif $i",
                'type'        => "Type $i",
                'nature'      => "Nature $i",
                'quantite'    => rand(1, 100),
                'debut'       => now(),
                'fin'         => now()->addDays(rand(10, 30)),
                // 'priorite'    => ['faible', 'moyenne', 'élevée'][array_rand(['faible', 'moyenne', 'élevée'])],
                'statut'      => ['en attente', 'en cours', 'terminé'][array_rand(['en attente', 'en cours', 'terminé'])],
                // 'commentaire' => "Commentaire pour l’objectif $i",
                'encadreur_id'=> $encadreur->id, // associé au premier encadreur
                'stagiaire_id'=> $stagiaire->id, // associe au premier stagiaire
            ]);
        }
    }
}
