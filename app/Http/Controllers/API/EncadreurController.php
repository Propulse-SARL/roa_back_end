<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Objectif; // Assurez-vous d'importer votre modèle
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Auth as FacadesAuth;

/**
 * @OA\Tag(
 *     name="Encadreur",
 *     description="Opérations réservées aux encadreurs"
 * )
 */
class EncadreurController extends Controller
{

    /**
     * @OA\Put(
     *     path="/api/profil",
     *     tags={"Encadreur"},
     *     summary="Modifier le profil de l'encadreur connecté",
     *     description="L'encadreur peut modifier son profil (username, email, password, département). Requiert l'authentification Sanctum.",
     *     security={{"sanctum":{}}},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"username","email","departement"},
     *             @OA\Property(property="username", type="string", example="encadreur1"),
     *             @OA\Property(property="email", type="string", format="email", example="encadreur1@example.com"),
     *             @OA\Property(property="password", type="string", format="password", example="newpassword123"),
     *             @OA\Property(property="departement", type="string", example="Informatique")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Profil mis à jour avec succès",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="Profil mis à jour avec succès.")
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Encadreur non trouvé",
     *         @OA\JsonContent(
     *             @OA\Property(property="error", type="string", example="Encadreur non trouvé")
     *         )
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Validation échouée",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="The given data was invalid."),
     *             @OA\Property(property="errors", type="object")
     *         )
     *     )
     * )
     */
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

      /**
     * @OA\Get(
     *     path="/api/rapport",
     *     tags={"Encadreur"},
     *     summary="Consulter le rapport de l'encadreur connecté",
     *     description="L'encadreur peut consulter ses rapports journaliers. Requiert l'authentification Sanctum.",
     *     security={{"sanctum":{}}},
     *     @OA\Response(
     *         response=200,
     *         description="Retourne le rapport",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="Voici votre rapport.")
     *         )
     *     ),
     *     @OA\Response(
     *         response=401,
     *         description="Non autorisé",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="Unauthenticated.")
     *         )
     *     )
     * )
     */
    public function consulterRapport()
    {
        // Logique pour consulter un rapport (à définir selon vos besoins)
        return response()->json(['message' => 'Voici votre rapport.']);
    }
}
