<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
//ulilisation de la ducmentation de l5-swagger
use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *     schema="User",
 *     type="object",
 *     title="Utilisateur",
 *     description="Modèle représentant un utilisateur de l’application",
 *     @OA\Xml(name="User")
 * )
 */
class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasApiTokens;

    /**
     * @OA\Property(
     *     property="id",
     *     title="ID",
     *     description="Identifiant unique de l’utilisateur",
     *     format="int64",
     *     example=1
     * )
     */

    /**
     * @OA\Property(
     *     property="username",
     *     title="Nom d’utilisateur",
     *     description="Identifiant de connexion de l’utilisateur",
     *     example="john_doe"
     * )
     */

    /**
     * @OA\Property(
     *     property="email",
     *     title="Email",
     *     description="Adresse email de l’utilisateur",
     *     format="email",
     *     example="john@example.com"
     * )
     */

    /**
     * @OA\Property(
     *     property="password",
     *     title="Mot de passe",
     *     description="Mot de passe de l’utilisateur (hashé)",
     *     format="string",
     *     example="********"
     * )
     */

    /**
     * @OA\Property(
     *     property="role",
     *     title="Rôle",
     *     description="Rôle de l’utilisateur (ex: admin, encadreur, stagiaire)",
     *     example="admin"
     * )
     */

    /**
     * @OA\Property(
     *     property="created_at",
     *     title="Créé le",
     *     description="Date de création du compte",
     *     format="datetime",
     *     example="2025-08-20T12:34:56Z"
     * )
     */

    /**
     * @OA\Property(
     *     property="updated_at",
     *     title="Mis à jour le",
     *     description="Date de mise à jour du compte",
     *     format="datetime",
     *     example="2025-08-20T12:34:56Z"
     * )
     */

    protected $fillable = [
        'username',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function encadreur()
    {
        return $this->hasOne(Encadreur::class);
    }

    public function stagiaire()
    {
        return $this->hasOne(Stagiaire::class);
    }
}
