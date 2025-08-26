<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Encadreur;
use App\Models\Stagiaire;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

//ulilisation de la ducmentation de l5-swagger
use OpenApi\Annotations as OA;

class AuthController extends Controller
{
        /**
     * @OA\Post(
     *     path="/api/login",
     *     summary="Connexion d'un utilisateur",
     *     description="Authentifie un utilisateur et retourne un token Sanctum.",
     *     tags={"Authentification"},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"identifier","password"},
     *             @OA\Property(property="identifier", type="string", example="admin@example.com"),
     *             @OA\Property(property="password", type="string", example="secret123")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Connexion réussie",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="Connexion réussie"),
     *             @OA\Property(property="token", type="string", example="token_generé_par_sanctum")
     *         )
     *     ),
     *     @OA\Response(response=422, description="Erreur de validation ou identifiants invalides")
     * )
     */
    public function login(Request $request)
    {
        // Validation des données entrantes
        $validated = $request->validate([
            'identifier' => 'required|string', // Champ pour email ou username
            'password' => 'required|string|min:6',
        ]);

        // Recherche de l'utilisateur par email ou username
        $user = User::where('email', $validated['identifier'])
                    ->orWhere('username', $validated['identifier'])
                    ->first();

        // Vérification des informations d'identification
        if (!$user || !Hash::check($validated['password'], $user->password)) {
            throw ValidationException::withMessages([
                'identifier' => ['Les informations d\'identification ne correspondent pas.'],
            ]);
        }
        // Valeurs par défaut pour éviter Undefined variable
        $departement = null;
        $image = null;

            // Chercher infos selon le rôle
        if ($user->role === 'stagiaire' && $user->stagiaire) {
            $departement = $user->stagiaire->departement;
            $image = $user->stagiaire->image;
        } elseif ($user->role === 'encadreur' && $user->encadreur) {
            $departement = $user->encadreur->departement;
            // si encadreur a aussi une image en DB
            $image = $user->encadreur->image ?? null;
        }

        // On ajoute ces infos directement à l'objet user
        $user->departement = $departement;
        $user->image = $image;

        // Génération d'un token d'authentification (si vous utilisez des tokens)
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => 'Connexion réussie',
            'token' => $token,
            'user'=>$user,
        ], 200);
    }
    /**
     * @OA\Post(
     *     path="/api/register-encadreur",
     *     summary="Créer un encadreur",
     *     description="Uniquement un admin authentifié avec token peut créer un encadreur.",
     *     tags={"Gestion Utilisateurs"},
     *     security={{"sanctum": {}}},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"username","email","password"},
     *             @OA\Property(property="username", type="string", example="encadreur1"),
     *             @OA\Property(property="email", type="string", example="encadreur1@roa.com"),
     *             @OA\Property(property="password", type="string", example="secret123"),
     *             @OA\Property(property="departement", type="string", example="Informatique")
     *         )
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Encadreur créé avec succès",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="Encadreur créé avec succès"),
     *             @OA\Property(property="data", type="object")
     *         )
     *     )
     * )
     */
    public function registerEncadreur(Request $request)
    {
        // Validation des données
        $validated = $request->validate([
            'username' => 'required|string|unique:users,username',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'departement' => 'nullable|string|max:255',
            // Pas besoin de nom et prénom ici
        ]);

        // Création de l'utilisateur
        $user = User::create([
            'username' => $validated['username'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'encadreur',
        ]);

        // Création de l'encadreur
        $encadreur = Encadreur::create([
            'user_id' => $user->id,
            'departement' => $validated['departement'],
        ]);
        // $encadreur->load('user');
        return response()->json([
            'message' => 'Encadreur créé avec succès',
            'username' => $encadreur->user->username, // récupéré via User
            'data' => $encadreur,
        ], 201);
    }
    /**
     * @OA\Post(
     *     path="/api/register-stagiaire",
     *     summary="Créer un stagiaire",
     *     description="Uniquement un admin authentifié avec token peut créer un stagiaire.",
     *     tags={"Gestion Utilisateurs"},
     *     security={{"sanctum": {}}},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"username","email","password","age","niv_scolaire","ecole","dte_debut_stage","dte_fin_stage","departement","statut","image"},
     *             @OA\Property(property="username", type="string", example="stagiaire1"),
     *             @OA\Property(property="email", type="string", example="stagiaire1@roa.com"),
     *             @OA\Property(property="password", type="string", example="secret123"),
     *             @OA\Property(property="niv_scolaire", type="string", example="Licence 3"),
     *             @OA\Property(property="ecole", type="string", example="Université de Douala"),
     *             @OA\Property(property="dte_debut_stage", type="string", format="date", example="2025-08-01"),
     *             @OA\Property(property="dte_fin_stage", type="string", format="date", example="2025-12-01"),
     *             @OA\Property(property="departement", type="string", example="Informatique"),
     *             @OA\Property(property="statut", type="string", example="Actif"),
     *             @OA\Property(property="image", type="string", example="stagiaire1.jpg")
     *         )
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Stagiaire créé avec succès",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="Stagiaire créé avec succès"),
     *             @OA\Property(property="data", type="object")
     *         )
     *     )
     * )
     */
    public function registerStagiaire(Request $request)
    {
    // Validation des données
    $validated = $request->validate([
        'username' => 'required|string|unique:users,username',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|string|min:6',
        'niv_scolaire' => 'required|string|max:255',
        'ecole' => 'required|string|max:255',
        'dte_debut_stage' => 'required|date', // Ajout de la validation
        'dte_fin_stage' => 'required|date', // Ajout de la validation
        'departement' => 'required|string|max:255', // Ajout de la validation
        'statut' => 'required|string|max:255', // Ajout de la validation
        'image' => 'required|string|max:255', // Ajout de la validation
    ]);

    // Création de l'utilisateur
    $user = User::create([
        'username' => $validated['username'],
        'email' => $validated['email'],
        'password' => Hash::make($validated['password']),
        'role' => 'stagiaire',
    ]);

    // Vérification si l'utilisateur a été créé avec succès
    if (!$user) {
        return response()->json(['message' => 'Erreur lors de la création de l\'utilisateur'], 500);
    }

    try {
        // Création du stagiaire
        $stagiaire = Stagiaire::create([
            'user_id' => $user->id,
            'niv_scolaire' => $validated['niv_scolaire'],
            'ecole' => $validated['ecole'],
            'dte_debut_stage' => $validated['dte_debut_stage'],
            'dte_fin_stage' => $validated['dte_fin_stage'],
            'departement' => $validated['departement'],
            'statut' => $validated['statut'],
            'image' => $validated['image'],
        ]);

        return response()->json([
            'message' => 'Stagiaire créé avec succès',
            'username' => $stagiaire->user->username, // récupéré via User
            'data' => $stagiaire,
        ], 201);
    } catch (\Exception $e) {
        return response()->json(['message' => 'Erreur lors de la création du stagiaire', 'error' => $e->getMessage()], 500);
    }
   }

}
