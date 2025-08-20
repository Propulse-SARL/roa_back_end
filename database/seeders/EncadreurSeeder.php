<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Encadreur;
use Illuminate\Support\Facades\Hash;

class EncadreurSeeder extends Seeder
{
    public function run(): void
    {
        $departements = ['Informatique', 'Mathématiques', 'Physique', 'Chimie', 'Biologie',
                         'Génie Civil', 'Économie', 'Gestion', 'Droit', 'Lettres'];

        for ($i = 1; $i <= 10; $i++) {
            // Création d’un user
            $user = User::create([
                'username' => 'encadreur'.$i,
                'email' => 'encadreur'.$i.'@example.com',
                'password' => Hash::make('password'),
                'role' => 'encadreur',
            ]);

            // Création de l'encadreur lié
            Encadreur::create([
                'user_id' => $user->id,
                'departement' => $departements[$i-1], // on prend un département différent
            ]);
        }
    }
}

