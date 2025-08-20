<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Objectif;
use Illuminate\Http\Request;

/**
 * @OA\Tag(
 *     name="Objectifs",
 *     description="Gestion des objectifs par les encadreurs"
 * )
 */
class ObjectifController extends Controller
{

    /**
     * @OA\Get(
     *     path="/api/stagiaires/{stagiaireId}/objectifs",
     *     tags={"Objectifs"},
     *     summary="Lister les objectifs d’un stagiaire",
     *     description="Permet à l'encadreur connecté de voir les objectifs d’un stagiaire spécifique.",
     *     security={{"sanctum":{}}},
     *     @OA\Parameter(
     *         name="stagiaireId",
     *         in="path",
     *         required=true,
     *         description="ID du stagiaire",
     *         @OA\Schema(type="integer", example=5)
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Liste des objectifs",
     *         @OA\JsonContent(type="array", @OA\Items(
     *             @OA\Property(property="id", type="integer", example=1),
     *             @OA\Property(property="titre", type="string", example="Développer une API"),
     *             @OA\Property(property="description", type="string", example="Créer les endpoints pour la gestion des utilisateurs"),
     *             @OA\Property(property="type", type="string", example="Développement"),
     *             @OA\Property(property="nature", type="string", example="Individuel"),
     *             @OA\Property(property="quantite", type="integer", example=10),
     *             @OA\Property(property="debut", type="string", format="date-time", example="2025-08-20 10:00:00"),
     *             @OA\Property(property="fin", type="string", format="date-time", example="2025-09-01 18:00:00"),
     *             @OA\Property(property="statut", type="string", example="en attente")
     *         ))
     *     )
     * )
     */
    public function objectifsStagiaire($stagiaireId)
    {
    $objectifs = Objectif::where('stagiaire_id', $stagiaireId)->get();
    return response()->json($objectifs);
    }


/**
 * @OA\Post(
 *     path="/api/stagiaires/{stagiaireId}/objectifs",
 *     tags={"Objectifs"},
 *     summary="Créer un objectif pour un stagiaire",
 *     description="Un encadreur authentifié peut créer un objectif pour un stagiaire donné.",
 *     security={{"sanctum":{}}},
 *     @OA\Parameter(
 *         name="stagiaireId",
 *         in="path",
 *         required=true,
 *         description="ID du stagiaire",
 *         @OA\Schema(type="integer", example=5)
 *     ),
 *     @OA\RequestBody(
 *         required=true,
 *         @OA\JsonContent(
 *             required={"titre","description","type","nature","quantite","fin"},
 *             @OA\Property(property="titre", type="string", example="Réaliser un rapport"),
 *             @OA\Property(property="description", type="string", example="Écrire le rapport hebdomadaire"),
 *             @OA\Property(property="type", type="string", example="Rédaction"),
 *             @OA\Property(property="nature", type="string", example="Individuel"),
 *             @OA\Property(property="quantite", type="integer", example=1),
 *             @OA\Property(property="fin", type="string", format="date-time", example="2025-09-10 18:00:00")
 *         )
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Objectif créé avec succès",
 *         @OA\JsonContent(
 *             @OA\Property(property="message", type="string", example="Objectif créé avec succès")
 *         )
 *     )
 * )
 */
public function creerObjectif(Request $request, $stagiaireId)
{
    // $encadreurId = auth('encadreur')->id(); // encadreur connecté

    $encadreur = $request->user(); // encadreur connecté via Sanctum
    $encadreurId = $encadreur->id;

    Objectif::create([
        'titre' => $request->titre,
        'description' => $request->description,
        'type' => $request->type,
        'nature' => $request->nature,
        'quantite' => $request->quantite,
        'debut' => now(),
        'fin' => $request->fin,
        'statut' => 'en attente',
        'encadreur_id' => $encadreurId,
        'stagiaire_id' => $stagiaireId
    ]);

    return response()->json(['message' => 'Objectif créé avec succès']);
}

/**
 * @OA\Put(
 *     path="/api/objectifs/{id}",
 *     tags={"Objectifs"},
 *     summary="Mettre à jour un objectif",
 *     description="Un encadreur peut modifier un objectif existant.",
 *     security={{"sanctum":{}}},
 *     @OA\Parameter(
 *         name="id",
 *         in="path",
 *         required=true,
 *         description="ID de l'objectif",
 *         @OA\Schema(type="integer", example=3)
 *     ),
 *     @OA\RequestBody(
 *         @OA\JsonContent(
 *             @OA\Property(property="titre", type="string", example="API améliorée"),
 *             @OA\Property(property="description", type="string", example="Ajouter la documentation Swagger"),
 *             @OA\Property(property="type", type="string", example="Développement"),
 *             @OA\Property(property="nature", type="string", example="Individuel"),
 *             @OA\Property(property="quantite", type="integer", example=2),
 *             @OA\Property(property="fin", type="string", format="date-time", example="2025-09-20 18:00:00"),
 *             @OA\Property(property="statut", type="string", example="en cours")
 *         )
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Objectif mis à jour avec succès",
 *         @OA\JsonContent(
 *             @OA\Property(property="message", type="string", example="Objectif mis à jour avec succès"),
 *             @OA\Property(property="objectif", type="object")
 *         )
 *     )
 * )
 */
public function updateObjectif(Request $request, $id)
{
    $objectif = Objectif::findOrFail($id);

    $objectif->update([
        'titre' => $request->titre ?? $objectif->titre,
        'description' => $request->description ?? $objectif->description,
        'type' => $request->type ?? $objectif->type,
        'nature' => $request->nature ?? $objectif->nature,
        'quantite' => $request->quantite ?? $objectif->quantite,
        'fin' => $request->fin ?? $objectif->fin,
        'statut' => $request->statut ?? $objectif->statut,
    ]);

    return response()->json([
        'message' => 'Objectif mis à jour avec succès',
        'objectif' => $objectif
    ]);
}

/**
 * @OA\Get(
 *     path="/api/objectifs/{id}",
 *     tags={"Objectifs"},
 *     summary="Consulter un objectif spécifique",
 *     description="Un encadreur peut consulter le détail d’un objectif précis.",
 *     security={{"sanctum":{}}},
 *     @OA\Parameter(
 *         name="id",
 *         in="path",
 *         required=true,
 *         description="ID de l'objectif",
 *         @OA\Schema(type="integer", example=2)
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Détails de l'objectif",
 *         @OA\JsonContent(
 *             @OA\Property(property="id", type="integer", example=2),
 *             @OA\Property(property="titre", type="string", example="Finaliser la documentation"),
 *             @OA\Property(property="description", type="string", example="Documenter toutes les routes de l’API"),
 *             @OA\Property(property="statut", type="string", example="terminé")
 *         )
 *     )
 * )
 */

public function getObjectifsByStagiaire($stagiaireId)
{
    $objectifs = Objectif::where('stagiaire_id', $stagiaireId)->get();

    return response()->json($objectifs);
}

// Récupérer un objectif spécifique
public function getObjectif($id)
{
    $objectif = Objectif::findOrFail($id);

    return response()->json($objectif);
}

/**
 * @OA\Delete(
 *     path="/api/objectifs/{id}",
 *     tags={"Objectifs"},
 *     summary="Supprimer un objectif",
 *     description="Un encadreur peut supprimer un objectif existant.",
 *     security={{"sanctum":{}}},
 *     @OA\Parameter(
 *         name="id",
 *         in="path",
 *         required=true,
 *         description="ID de l'objectif",
 *         @OA\Schema(type="integer", example=4)
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Objectif supprimé avec succès",
 *         @OA\JsonContent(
 *             @OA\Property(property="message", type="string", example="Objectif supprimé avec succès")
 *         )
 *     )
 * )
 */
public function deleteObjectif($id)
{
    $objectif = Objectif::findOrFail($id);
    $objectif->delete();

    return response()->json(['message' => 'Objectif supprimé avec succès']);
}



}
