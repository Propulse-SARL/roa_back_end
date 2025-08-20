<?php

use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\EncadreurController;
use App\Http\Controllers\API\ObjectifController;
use App\Http\Controllers\API\RapportController;
use App\Http\Controllers\API\StagiaireController;
use App\Http\Middleware\RoleMiddleware;
use App\Models\Stagiaire;
use Illuminate\Support\Facades\Route;



Route::post('/login', [AuthController::class, 'login']);

// Routes accessibles uniquement à l’admin
Route::middleware(['auth:sanctum', RoleMiddleware::class . ':admin'])->group(function () {
    Route::post('/register-encadreur', [AuthController::class, 'registerEncadreur']);
    Route::post('/register-stagiaire', [AuthController::class, 'registerStagiaire']);
});

//Routes de la gestion des objectifs
Route::middleware(['auth:sanctum', RoleMiddleware::class . ':encadreur'])->group(function () {
    // Encadreur crée un objectif pour un stagiaire
    Route::post('objectifs/{stagiaireId}', [ObjectifController::class, 'creerObjectif']);
    // Liste des objectifs pour un stagiaire
    Route::get('stagiaires/{stagiaireId}/objectifs', [ObjectifController::class, 'objectifsStagiaire']);

    //gerer en detail les objectifs

    //modifier objectif
    Route::put('/objectifs/{id}', [ObjectifController::class, 'updateObjectif']);
    Route::get('/stagiaires/{stagiaireId}/objectifs', [ObjectifController::class, 'getObjectifsByStagiaire']);
    Route::get('/objectifs/{id}', [ObjectifController::class, 'getObjectif']);
    Route::delete('/objectifs/{id}', [ObjectifController::class, 'deleteObjectif']);
});

//Routes pour les commentaires
Route::middleware('auth:sanctum')->group(function () {
    // Ajouter un commentaire sur un objectif
    Route::post('/objectifs/{id}/commentaires', [StagiaireController::class, 'ajouterCommentaire']);

    // Récupérer tous les commentaires d’un objectif
    Route::get('/objectifs/{id}/commentaires', [StagiaireController::class, 'commentairesParObjectif']);
});

//routes pour les rapports
Route::middleware('auth:sanctum')->group(function () {
    // Générer le rapport journalier pour le stagiaire connecté
    Route::post('/rapports/generer', [RapportController::class, 'genererRapport']);

    // Optionnel : récupérer ses rapports
    Route::get('/rapports', [RapportController::class, 'mesRapports']);

    //rapport avec une id specifique
    Route::post('/stagiaires/{id}/rapport', [RapportController::class, 'genererRapportStagiaire']);
});

// Routes protegees par un sanctum et un middleware Roles
Route::middleware(['auth:sanctum', RoleMiddleware::class . ':encadreur'])->group(function () {
    Route::put('/encadreur/profil', [EncadreurController::class, 'modifierProfil']);
    // Route::post('/objectifs', [EncadreurController::class, 'creerObjectif']);
    // Route::get('/objectifs/{id}', [EncadreurController::class, 'rechercherObjectif']);
    // Route::put('/objectifs/{id}', [EncadreurController::class, 'modifierObjectif']);
    // Route::delete('/objectifs/{id}', [EncadreurController::class, 'supprimerObjectif']);
    Route::get('/rapport', [EncadreurController::class, 'consulterRapport']);
});

// Routes protegees par un sanctum et un middleware Roles
Route::middleware(['auth:sanctum', RoleMiddleware::class . ':stagiaire'])->group(function () {
    Route::put('/stagiaire/profil', [StagiaireController::class, 'modifierProfil']);
    Route::get('/stagiaire/rapport', [StagiaireController::class, 'consulterRapport']);
    Route::get('/stagiaire/objectifs', [StagiaireController::class, 'consulterObjectifs']);
   // Stagiaire valide un objectif
    Route::patch('objectifs/{objectifId}/valider', [ObjectifController::class, 'validerObjectif']);
});

