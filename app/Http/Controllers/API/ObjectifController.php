<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Objectif;
use Illuminate\Http\Request;

class ObjectifController extends Controller
{

    //liste des objectifs a faire par le stagiaire
    public function objectifsStagiaire($stagiaireId)
    {
    $objectifs = Objectif::where('stagiaire_id', $stagiaireId)->get();
    return response()->json($objectifs);
    }

//creation des objectifs par l'encadreur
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
// Mise à jour d’un objectif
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
// Récupérer tous les objectifs d’un stagiaire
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

// Supprimer un objectif
public function deleteObjectif($id)
{
    $objectif = Objectif::findOrFail($id);
    $objectif->delete();

    return response()->json(['message' => 'Objectif supprimé avec succès']);
}

//valider des objectifs par le stagiaire

public function validerObjectif($objectifId)
{
    $objectif = Objectif::findOrFail($objectifId);
    $objectif->statut = 'terminé';
    $objectif->save();

    return response()->json(['message' => 'Objectif validé !']);
}


}
