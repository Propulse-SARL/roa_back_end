<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Encadreur;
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

    //Gestion des encardreurs

    /**
     * @OA\Get(
     *     path="/api/encadreurs",
     *     summary="Lister les encadreurs",
     *     description="Seul un administrateur peut voir la liste des encadreurs.",
     *     tags={"Gestion Encadreurs"},
     *     security={{"sanctum": {}}},
     *     @OA\Response(
     *         response=200,
     *         description="Liste des encadreurs récupérée avec succès",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="Liste des encadreurs récupérée avec succès"),
     *             @OA\Property(
     *                 property="data",
     *                 type="array",
     *                 @OA\Items(
     *                     @OA\Property(property="id", type="integer", example=1),
     *                     @OA\Property(property="departement", type="string", example="Informatique"),
     *                     @OA\Property(
     *                         property="user",
     *                         type="object",
     *                         @OA\Property(property="id", type="integer", example=10),
     *                         @OA\Property(property="username", type="string", example="encadreur1"),
     *                         @OA\Property(property="email", type="string", example="encadreur1@roa.com")
     *                     )
     *                 )
     *             )
     *         )
     *     )
     * )
     */
    public function getEncadreurs()
    {
        $encadreurs = Encadreur::with('user')->get();

        return response()->json([
            'message' => 'Liste des encadreurs récupérée avec succès',
            'data' => $encadreurs
        ], 200);
    }

    /**
     * @OA\Get(
     *     path="/api/encadreurs/{id}",
     *     summary="Récupérer un encadreur par ID",
     *     description="Seul un administrateur peut voir les détails d’un encadreur.",
     *     tags={"Gestion Encadreurs"},
     *     security={{"sanctum": {}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         description="ID de l'encadreur",
     *         @OA\Schema(type="integer", example=1)
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Encadreur trouvé",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="Encadreur récupéré avec succès"),
     *             @OA\Property(property="data", type="object")
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Encadreur non trouvé",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="Encadreur non trouvé")
     *         )
     *     )
     * )
     */
    public function getEncadreurById($id)
    {
        $encadreur = Encadreur::with('user')->find($id);

        if (!$encadreur) {
            return response()->json(['message' => 'Encadreur non trouvé'], 404);
        }

        return response()->json([
            'message' => 'Encadreur récupéré avec succès',
            'data' => $encadreur
        ], 200);
    }

    /**
     * @OA\Delete(
     *     path="/api/encadreurs/{id}",
     *     summary="Supprimer un encadreur",
     *     description="Seul un administrateur peut supprimer un encadreur.",
     *     tags={"Gestion Encadreurs"},
     *     security={{"sanctum": {}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         description="ID de l'encadreur à supprimer",
     *         @OA\Schema(type="integer", example=1)
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Encadreur supprimé avec succès",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="Encadreur supprimé avec succès")
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Encadreur non trouvé",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="Encadreur non trouvé")
     *         )
     *     )
     * )
     */
    public function deleteEncadreur($id)
    {
        $encadreur = Encadreur::find($id);

        if (!$encadreur) {
            return response()->json(['message' => 'Encadreur non trouvé'], 404);
        }

        $encadreur->delete();

        return response()->json(['message' => 'Encadreur supprimé avec succès'], 200);
    }

}
