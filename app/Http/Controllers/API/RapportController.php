<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Objectif;
use App\Models\Rapport;

/**
 * @OA\Tag(
 *     name="Rapports",
 *     description="Gestion des rapports journaliers (protégé par Sanctum)"
 * )
 */
class RapportController extends Controller
{
      /**
     * @OA\Post(
     *     path="/api/rapports/generer",
     *     tags={"Rapports"},
     *     summary="Générer le rapport journalier (Stagiaire connecté)",
     *     description="Permet à un stagiaire authentifié via Sanctum de générer son rapport journalier à partir de ses objectifs et commentaires.",
     *     security={{"sanctum":{}}},
     *     @OA\RequestBody(
     *         required=false,
     *         @OA\JsonContent(
     *             @OA\Property(property="date", type="string", format="date", example="2025-08-20")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Rapport généré avec succès",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(
     *                 property="rapport",
     *                 type="object",
     *                 @OA\Property(property="id", type="integer", example=1),
     *                 @OA\Property(property="date", type="string", format="date", example="2025-08-20"),
     *                 @OA\Property(property="stagiaire_id", type="integer", example=3),
     *                 @OA\Property(
     *                     property="contenu",
     *                     type="array",
     *                     @OA\Items(
     *                         type="object",
     *                         @OA\Property(property="titre", type="string", example="Objectif 1"),
     *                         @OA\Property(property="description", type="string", example="Tâche X"),
     *                         @OA\Property(property="statut", type="string", example="en attente"),
     *                         @OA\Property(
     *                             property="commentaires",
     *                             type="array",
     *                             @OA\Items(type="string", example="Besoin de plus de détails")
     *                         )
     *                     )
     *                 )
     *             )
     *         )
     *     )
     * )
     */
    public function genererRapport(Request $request)
    {
        $stagiaire = $request->user();
        $date = $request->date ?? now()->toDateString();

        $objectifs = Objectif::with('commentaires')
            ->where('stagiaire_id', $stagiaire->id)
            ->whereDate('debut', '<=', $date)
            ->whereDate('fin', '>=', $date)
            ->get();

        $contenu = $objectifs->map(function($obj) {
            return [
                'titre' => $obj->titre,
                'description' => $obj->description,
                'statut' => $obj->statut,
                'commentaires' => $obj->commentaires->map(fn($c) => $c->commentaire)
            ];
        });

        $rapport = Rapport::create([
            'date' => $date,
            'stagiaire_id' => $stagiaire->id,
            'contenu' => json_encode($contenu)
        ]);

        return response()->json([
            'success' => true,
            'rapport' => $rapport
        ]);
    }

    /**
     * @OA\Get(
     *     path="/api/rapports/mes-rapports",
     *     tags={"Rapports"},
     *     summary="Lister ses rapports (Stagiaire connecté)",
     *     description="Retourne tous les rapports générés par le stagiaire actuellement authentifié.",
     *     security={{"sanctum":{}}},
     *     @OA\Response(
     *         response=200,
     *         description="Liste des rapports",
     *         @OA\JsonContent(
     *             type="array",
     *             @OA\Items(
     *                 type="object",
     *                 @OA\Property(property="id", type="integer", example=1),
     *                 @OA\Property(property="date", type="string", format="date", example="2025-08-20"),
     *                 @OA\Property(property="stagiaire_id", type="integer", example=3),
     *                 @OA\Property(
     *                     property="contenu",
     *                     type="array",
     *                     @OA\Items(
     *                         type="object",
     *                         @OA\Property(property="titre", type="string", example="Objectif 1"),
     *                         @OA\Property(property="description", type="string", example="Tâche X"),
     *                         @OA\Property(property="statut", type="string", example="en attente"),
     *                         @OA\Property(
     *                             property="commentaires",
     *                             type="array",
     *                             @OA\Items(type="string", example="Très bon travail")
     *                         )
     *                     )
     *                 )
     *             )
     *         )
     *     )
     * )
     */
    public function mesRapports(Request $request)
    {
        $stagiaire = $request->user();
        $rapports = Rapport::where('stagiaire_id', $stagiaire->id)->get();

        return response()->json($rapports);
    }

   /**
     * @OA\Post(
     *     path="/api/rapports/generer/{stagiaireId}",
     *     tags={"Rapports"},
     *     summary="Générer un rapport pour un stagiaire (Encadreur)",
     *     description="Un encadreur peut générer un rapport pour un stagiaire spécifique, basé sur ses objectifs de la journée.",
     *     security={{"sanctum":{}}},
     *     @OA\Parameter(
     *         name="stagiaireId",
     *         in="path",
     *         required=true,
     *         description="ID du stagiaire",
     *         @OA\Schema(type="integer", example=5)
     *     ),
     *     @OA\RequestBody(
     *         required=false,
     *         @OA\JsonContent(
     *             @OA\Property(property="date", type="string", format="date", example="2025-08-20")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Rapport généré avec succès",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(
     *                 property="rapport",
     *                 type="object",
     *                 @OA\Property(property="id", type="integer", example=10),
     *                 @OA\Property(property="date", type="string", format="date", example="2025-08-20"),
     *                 @OA\Property(property="stagiaire_id", type="integer", example=5),
     *                 @OA\Property(
     *                     property="contenu",
     *                     type="array",
     *                     @OA\Items(
     *                         type="object",
     *                         @OA\Property(property="titre", type="string", example="Objectif Y"),
     *                         @OA\Property(property="description", type="string", example="Faire le test unitaire"),
     *                         @OA\Property(property="statut", type="string", example="terminé"),
     *                         @OA\Property(
     *                             property="commentaires",
     *                             type="array",
     *                             @OA\Items(type="string", example="À améliorer")
     *                         )
     *                     )
     *                 )
     *             )
     *         )
     *     )
     * )
     */
    public function genererRapportStagiaire(Request $request, $stagiaireId)
{
    $date = $request->date ?? now()->toDateString();

    $objectifs = Objectif::with('commentaires')
        ->where('stagiaire_id', $stagiaireId)
        ->whereDate('debut', '<=', $date)
        ->whereDate('fin', '>=', $date)
        ->get();

    $contenu = $objectifs->map(function($obj) {
        return [
            'titre' => $obj->titre,
            'description' => $obj->description,
            'statut' => $obj->statut,
            'commentaires' => $obj->commentaires->map(fn($c) => $c->commentaire)
        ];
    });

    $rapport = Rapport::create([
        'date' => $date,
        'stagiaire_id' => $stagiaireId,
        'contenu' => json_encode($contenu)
    ]);

    return response()->json([
        'success' => true,
        'rapport' => $rapport
    ]);
}

}
