<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Commentaire;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Objectif;
use App\Models\Rapport;
use App\Models\Stagiaire;

class StagiaireController extends Controller
{
    // Modifier son profil
   public function modifierProfil(Request $request)
   {
    // Validation des données
    $validated = $request->validate([
        'username' => 'required|string|unique:users,username,' . Auth::id(),
        'email' => 'required|email|unique:users,email,' . Auth::id(),
        'password' => 'nullable|string|min:6', // Password peut être optionnel
        'age' => 'required|integer',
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

    // Consulter le rapport
    public function consulterRapport()
    {
        // À adapter selon ta logique métier
        return response()->json(['rapport' => 'Contenu du rapport ici']);
    }

    // Consulter tous ses objectifs
    public function consulterObjectifs()
    {
        $stagiaire = Auth::user();
        $objectifs = $stagiaire->objectifs;

        return response()->json($objectifs);
    }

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


   //recupere des commentaire d'un objectif
   public function commentairesParObjectif($objectifId)
   {
    $objectif = Objectif::with('commentaires.stagiaire')->findOrFail($objectifId);

    return response()->json($objectif->commentaires);
   }

}
