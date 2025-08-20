<?php

namespace App\Swagger;
use OpenApi\Annotations as OA;

/**
 * @OA\Info(
 *      version="1.0.0",
 *      title="API ROA Backend",
 *      description="Documentation de l'API ROA Backend avec Sanctum",
 *      @OA\Contact(email="contact@roa.com")
 * )
 *
 * @OA\Server(
 *      url=L5_SWAGGER_CONST_HOST,
 *      description="Serveur de développement"
 * )
 *
 * @OA\SecurityScheme(
 *     securityScheme="sanctum",
 *     type="http",
 *     scheme="bearer",
 *     bearerFormat="Sanctum",
 *     description="Utiliser le token généré par la connexion pour accéder aux routes protégées."
 * )
 */
class SwaggerInfo {}
