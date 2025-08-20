<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Objectif; // Assurez-vous d'importer votre modèle
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Auth as FacadesAuth;

class EncadreurController extends Controller
{
    // Modifier son profil
    public function modifierProfil(Request $request)
   {
    // Validation des données
    $validated = $request->validate([
        'username' => 'required|string|unique:users,username,' . Auth::id(),
        'email' => 'required|email|unique:users,email,' . Auth::id(),
        'password' => 'nullable|string|min:6', // Password peut être optionnel
        'departement' => 'required|string|max:255',
    ]);

    $user = Auth::user(); // Récupère l'utilisateur connecté
    $encadreur = $user->encadreur; // Récupère le encadreur associé à l'utilisateur

    if (!$encadreur) {
        return response()->json(['error' => 'Encadreur non trouvé'], 404);
    }

    // Mise à jour des données de l'utilisateur
    $user->update($request->only(['username', 'email', 'password']));

    // Mise à jour des données du stagiaire
    $encadreur->update($request->only([ 'departement',]));

    return response()->json(['message' => 'Profil mis à jour avec succès.']);
    }

    // Consulter un rapport
    public function consulterRapport()
    {
        // Logique pour consulter un rapport (à définir selon vos besoins)
        return response()->json(['message' => 'Voici votre rapport.']);
    }
}
