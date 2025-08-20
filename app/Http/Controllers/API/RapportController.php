<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Objectif;
use App\Models\Rapport;

class RapportController extends Controller
{
    // Générer le rapport journalier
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

    // Optionnel : récupérer tous ses rapports
    public function mesRapports(Request $request)
    {
        $stagiaire = $request->user();
        $rapports = Rapport::where('stagiaire_id', $stagiaire->id)->get();

        return response()->json($rapports);
    }

    //rapport avec une seule id specifique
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
