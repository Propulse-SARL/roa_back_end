<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Stagiaire;

class StagiaireSeeder extends Seeder
{
    public function run()
    {
        for ($i = 1; $i <= 10; $i++) {
            // Création du user
            $user = User::create([
                'username' => 'stagiaire' . $i,
                'email' => 'stagiaire' . $i . '@example.com',
                'password' => Hash::make('password123'),
                'role' => 'stagiaire',
            ]);

            // Création du profil stagiaire lié au user
            Stagiaire::create([
                'user_id' => $user->id,
                'age' => rand(18, 30),
                'niv_scolaire' => 'Licence',
                'ecole' => 'Université X',
                'dte_debut_stage' => now(),
                'dte_fin_stage' => now()->addMonths(3),
                'departement' => 'Informatique',
                'statut' => 'En cours',
                'image' => 'default.png',
            ]);
        }
    }
}
