<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Commentaire;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Objectif;
use App\Models\Rapport;
use App\Models\Stagiaire;

/**
 * @OA\Tag(
 *     name="Stagiaire",
 *     description="Opérations réservées aux stagiaires"
 * )
 */

class StagiaireController extends Controller
{

   /**
     * @OA\Put(
     *     path="/api/stagiaire/profil",
     *     tags={"Stagiaire"},
     *     summary="Modifier son profil",
     *     description="Seul le stagiaire connecté peut modifier son profil",
     *     security={{"sanctum":{}}},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *              required={"username","email","age","niv_scolaire","ecole","dte_debut_stage","dte_fin_stage","departement","statut","image"},
     *              @OA\Property(property="username", type="string"),
     *              @OA\Property(property="email", type="string", format="email"),
     *              @OA\Property(property="password", type="string", nullable=true),
     *              @OA\Property(property="niv_scolaire", type="string"),
     *              @OA\Property(property="ecole", type="string"),
     *              @OA\Property(property="dte_debut_stage", type="string", format="date"),
     *              @OA\Property(property="dte_fin_stage", type="string", format="date"),
     *              @OA\Property(property="departement", type="string"),
     *              @OA\Property(property="statut", type="string"),
     *              @OA\Property(property="image", type="string")
     *          )
     *     ),
     *     @OA\Response(response=200, description="Profil mis à jour avec succès"),
     *     @OA\Response(response=404, description="Stagiaire non trouvé"),
     *     @OA\Response(response=401, description="Non autorisé")
     * )
     */
   public function modifierProfil(Request $request)
   {
    // Validation des données
    $validated = $request->validate([
        'username' => 'required|string|unique:users,username,' . Auth::id(),
        'email' => 'required|email|unique:users,email,' . Auth::id(),
        'password' => 'nullable|string|min:6', // Password peut être optionnel
        'niv_scolaire' => 'required|string|max:255',
        'ecole' => 'required|string|max:255',
        'dte_debut_stage' => 'required|date',
        'dte_fin_stage' => 'required|date',
        'departement' => 'required|string|max:255',
        'statut' => 'required|string|max:255',
        'image' => 'required|string|max:255',
    ]);

    $user = Auth::user(); // Récupère l'utilisateur connecté
    $stagiaire = $user->stagiaire; // Récupère le stagiaire associé à l'utilisateur

    if (!$stagiaire) {
        return response()->json(['error' => 'Stagiaire non trouvé'], 404);
    }

    // Mise à jour des données de l'utilisateur
    $user->update($request->only(['username', 'email', 'password']));

    // Mise à jour des données du stagiaire
    $stagiaire->update($request->only(['age', 'niv_scolaire', 'ecole', 'dte_debut_stage', 'dte_fin_stage', 'departement', 'statut', 'image']));

    return response()->json(['message' => 'Profil mis à jour avec succès.']);
    }

     /**
     * @OA\Post(
     *     path="/api/stagiaire/objectifs/{objectifId}/valider",
     *     tags={"Stagiaire"},
     *     summary="Valider un objectif",
     *     description="Le stagiaire valide un objectif comme terminé",
     *     security={{"sanctum":{}}},
     *     @OA\Parameter(
     *         name="objectifId",
     *         in="path",
     *         required=true,
     *         description="ID de l'objectif",
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(response=200, description="Objectif validé"),
     *     @OA\Response(response=401, description="Non autorisé"),
     *     @OA\Response(response=404, description="Objectif non trouvé")
     * )
     */
public function validerObjectif($objectifId)
{
    $objectif = Objectif::findOrFail($objectifId);
    $objectif->statut = 'terminé';
    $objectif->save();

    return response()->json(['message' => 'Objectif validé !']);
}
     /**
     * @OA\Get(
     *     path="/api/stagiaire/rapport",
     *     tags={"Stagiaire"},
     *     summary="Consulter son rapport",
     *     description="Retourne le rapport du stagiaire connecté",
     *     security={{"sanctum":{}}},
     *     @OA\Response(response=200, description="Rapport récupéré avec succès"),
     *     @OA\Response(response=401, description="Non autorisé")
     * )
     */
    public function consulterRapport()
    {
        // À adapter selon ta logique métier
        return response()->json(['rapport' => 'Contenu du rapport ici']);
    }

      /**
     * @OA\Get(
     *     path="/api/stagiaire/objectifs",
     *     tags={"Stagiaire"},
     *     summary="Lister ses objectifs",
     *     description="Retourne la liste des objectifs du stagiaire connecté",
     *     security={{"sanctum":{}}},
     *     @OA\Response(response=200, description="Liste des objectifs du stagiaire"),
     *     @OA\Response(response=401, description="Non autorisé")
     * )
     */
    public function consulterObjectifs()
    {
        $stagiaire = Auth::user();
        $objectifs = $stagiaire->objectifs;

        return response()->json($objectifs);
    }

     /**
     * @OA\Post(
     *     path="/api/stagiaire/objectifs/{objectifId}/commentaires",
     *     tags={"Stagiaire"},
     *     summary="Ajouter ou mettre à jour un commentaire",
     *     description="Le stagiaire peut commenter ou mettre à jour son commentaire sur un objectif",
     *     security={{"sanctum":{}}},
     *     @OA\Parameter(
     *         name="objectifId",
     *         in="path",
     *         required=true,
     *         description="ID de l'objectif",
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *              required={"commentaire"},
     *              @OA\Property(property="commentaire", type="string", maxLength=1000)
     *         )
     *     ),
     *     @OA\Response(response=200, description="Commentaire ajouté ou mis à jour avec succès"),
     *     @OA\Response(response=401, description="Non autorisé"),
     *     @OA\Response(response=404, description="Objectif non trouvé")
     * )
     */
   public function ajouterCommentaire(Request $request, $objectifId)
   {
    $request->validate([
        'commentaire' => 'required|string|max:1000'
    ]);

    $stagiaire = $request->user();
    $stagiaireId = $stagiaire->id;

    // Vérifier s’il existe déjà un commentaire pour ce stagiaire sur cet objectif
    $commentaire = Commentaire::where('objectif_id', $objectifId)
        ->where('stagiaire_id', $stagiaireId)
        ->first();

    if ($commentaire) {
        // Mise à jour
        $commentaire->update([
            'commentaire' => $request->commentaire
        ]);
        $message = 'Commentaire mis à jour avec succès';
    } else {
        // Création
        Commentaire::create([
            'objectif_id' => $objectifId,
            'stagiaire_id' => $stagiaireId,
            'commentaire' => $request->commentaire
        ]);
        $message = 'Commentaire ajouté avec succès';
    }

    return response()->json([
        'success' => true,
        'message' => $message
    ]);
   }


  /**
     * @OA\Get(
     *     path="/api/stagiaire/objectifs/{objectifId}/commentaires",
     *     tags={"Stagiaire"},
     *     summary="Lister les commentaires d’un objectif",
     *     description="Retourne tous les commentaires associés à un objectif",
     *     security={{"sanctum":{}}},
     *     @OA\Parameter(
     *         name="objectifId",
     *         in="path",
     *         required=true,
     *         description="ID de l'objectif",
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(response=200, description="Commentaires récupérés avec succès"),
     *     @OA\Response(response=401, description="Non autorisé"),
     *     @OA\Response(response=404, description="Objectif non trouvé")
     * )
     */
   public function commentairesParObjectif($objectifId)
   {
    $objectif = Objectif::with('commentaires.stagiaire')->findOrFail($objectifId);

    return response()->json($objectif->commentaires);
   }

   //Gestion des stagiaires

    /**
     * @OA\Get(
     *     path="/api/stagiaires",
     *     summary="Lister les stagiaires",
     *     description="Récupère la liste de tous les stagiaires avec les informations de l'utilisateur associé.",
     *     tags={"Gestion Stagiaires"},
     *     security={{"sanctum": {}}},
     *     @OA\Response(
     *         response=200,
     *         description="Liste des stagiaires récupérée avec succès",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="Liste des stagiaires récupérée avec succès"),
     *             @OA\Property(
     *                 property="data",
     *                 type="array",
     *                 @OA\Items(
     *                     type="object",
     *                     @OA\Property(property="id", type="integer", example=1),
     *                     @OA\Property(property="nom", type="string", example="Doe"),
     *                     @OA\Property(property="prenom", type="string", example="John"),
     *                     @OA\Property(
     *                         property="user",
     *                         type="object",
     *                         @OA\Property(property="id", type="integer", example=10),
     *                         @OA\Property(property="username", type="string", example="johndoe"),
     *                         @OA\Property(property="email", type="string", example="johndoe@example.com")
     *                     )
     *                 )
     *             )
     *         )
     *     )
     * )
     */
   public function getStagiaires()
    {
    // Charger stagiaire + infos utilisateur lié avec id (decroissant)
    $stagiaires = Stagiaire::with('user')->orderBy('id', 'desc')->get();

    return response()->json([
        'message' => 'Liste des stagiaires récupérée avec succès',
        'data' => $stagiaires,
    ], 200);
    }
   /**
     * @OA\Get(
     *     path="/api/stagiaires/{id}",
     *     summary="Récupérer un stagiaire par son ID",
     *     description="Retourne les informations d'un stagiaire avec l'utilisateur lié.",
     *     tags={"Gestion Stagiaires"},
     *     security={{"sanctum": {}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="ID du stagiaire",
     *         required=true,
     *         @OA\Schema(type="integer", example=1)
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Stagiaire récupéré avec succès",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="Stagiaire récupéré avec succès"),
     *             @OA\Property(
     *                 property="data",
     *                 type="object",
     *                 @OA\Property(property="id", type="integer", example=1),
     *                 @OA\Property(property="nom", type="string", example="Doe"),
     *                 @OA\Property(property="prenom", type="string", example="John"),
     *                 @OA\Property(
     *                     property="user",
     *                     type="object",
     *                     @OA\Property(property="id", type="integer", example=10),
     *                     @OA\Property(property="username", type="string", example="johndoe"),
     *                     @OA\Property(property="email", type="string", example="johndoe@example.com")
     *                 )
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Stagiaire non trouvé",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="Stagiaire non trouvé")
     *         )
     *     )
     * )
     */
    public function getStagiaireById($id)
    {
        $stagiaire = Stagiaire::with('user')->find($id);

        if (!$stagiaire) {
            return response()->json([
                'message' => 'Stagiaire non trouvé'
            ], 404);
        }

        return response()->json([
            'message' => 'Stagiaire récupéré avec succès',
            'data' => $stagiaire
        ], 200);
    }

    /**
     * @OA\Delete(
     *     path="/api/stagiaires/{id}",
     *     summary="Supprimer un stagiaire par son ID",
     *     description="Supprime un stagiaire existant.",
     *     tags={"Gestion Stagiaires"},
     *     security={{"sanctum": {}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="ID du stagiaire à supprimer",
     *         required=true,
     *         @OA\Schema(type="integer", example=1)
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Stagiaire supprimé avec succès",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="Stagiaire supprimé avec succès")
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Stagiaire non trouvé",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="Stagiaire non trouvé")
     *         )
     *     )
     * )
     */
    public function deleteStagiaire($id)
    {
        $stagiaire = Stagiaire::find($id);

        if (!$stagiaire) {
            return response()->json([
                'message' => 'Stagiaire non trouvé'
            ], 404);
        }

        $stagiaire->delete();

        return response()->json([
            'message' => 'Stagiaire supprimé avec succès'
        ], 200);
    }


}
