<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Encadreur;
use App\Models\Stagiaire;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
        /**
     * Authentification d'un utilisateur
     */
    public function login(Request $request)
    {
        // Validation des données entrantes
        $validated = $request->validate([
            'identifier' => 'required|string', // Champ pour email ou username
            'password' => 'required|string|min:6',
        ]);

        // Recherche de l'utilisateur par email ou username
        $user = User::where('email', $validated['identifier'])
                    ->orWhere('username', $validated['identifier'])
                    ->first();

        // Vérification des informations d'identification
        if (!$user || !Hash::check($validated['password'], $user->password)) {
            throw ValidationException::withMessages([
                'identifier' => ['Les informations d\'identification ne correspondent pas.'],
            ]);
        }

        // Génération d'un token d'authentification (si vous utilisez des tokens)
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => 'Connexion réussie',
            'token' => $token,
        ], 200);
    }
    /**
     * Inscription d'un encadreur (uniquement admin)
     */
    public function registerEncadreur(Request $request)
    {
        // Validation des données
        $validated = $request->validate([
            'username' => 'required|string|unique:users,username',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'departement' => 'nullable|string|max:255',
            // Pas besoin de nom et prénom ici
        ]);

        // Création de l'utilisateur
        $user = User::create([
            'username' => $validated['username'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'encadreur',
        ]);

        // Création de l'encadreur
        $encadreur = Encadreur::create([
            'user_id' => $user->id,
            'departement' => $validated['departement'],
        ]);

        return response()->json([
            'message' => 'Encadreur créé avec succès',
            'data' => $encadreur,
        ], 201);
    }

    /**
     * Inscription d'un stagiaire (uniquement admin)
     */
    public function registerStagiaire(Request $request)
    {
    // Validation des données
    $validated = $request->validate([
        'username' => 'required|string|unique:users,username',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|string|min:6',
        'age' => 'required|integer',
        'niv_scolaire' => 'required|string|max:255',
        'ecole' => 'required|string|max:255',
        'dte_debut_stage' => 'required|date', // Ajout de la validation
        'dte_fin_stage' => 'required|date', // Ajout de la validation
        'departement' => 'required|string|max:255', // Ajout de la validation
        'statut' => 'required|string|max:255', // Ajout de la validation
        'image' => 'required|string|max:255', // Ajout de la validation
    ]);

    // Création de l'utilisateur
    $user = User::create([
        'username' => $validated['username'],
        'email' => $validated['email'],
        'password' => Hash::make($validated['password']),
        'role' => 'stagiaire',
    ]);

    // Vérification si l'utilisateur a été créé avec succès
    if (!$user) {
        return response()->json(['message' => 'Erreur lors de la création de l\'utilisateur'], 500);
    }

    try {
        // Création du stagiaire
        $stagiaire = Stagiaire::create([
            'user_id' => $user->id,
            'age' => $validated['age'],
            'niv_scolaire' => $validated['niv_scolaire'],
            'ecole' => $validated['ecole'],
            'dte_debut_stage' => $validated['dte_debut_stage'],
            'dte_fin_stage' => $validated['dte_fin_stage'],
            'departement' => $validated['departement'],
            'statut' => $validated['statut'],
            'image' => $validated['image'],
        ]);

        return response()->json([
            'message' => 'Stagiaire créé avec succès',
            'data' => $stagiaire,
        ], 201);
    } catch (\Exception $e) {
        return response()->json(['message' => 'Erreur lors de la création du stagiaire', 'error' => $e->getMessage()], 500);
    }
   }

}
