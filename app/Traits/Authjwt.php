<?php
namespace App\Traits;


use \Firebase\JWT\JWT;
use \Firebase\JWT\Key;

trait Authjwt
{
    // Aquí puedes agregar métodos relacionados con JWT
    private $secretKey = SECRET_KEY;

    function generateToken(int $id, string $correo)
    {
        // Implementa la lógica para generar un token JWT
        $payload = [
            'iss' => 'your-issuer', // Emisor del token
            'aud' => 'your-audience', // Audiencia del token
            'iat' => time(), // Tiempo en que se emitió el token
            'nbf' => time(), // Tiempo antes del cual el token no es válido
            'exp' => strtotime("+30 minutes"), // Tiempo de expiración (30 minutos)
            'data' => [
                'id' => $id,
                'correo' => $correo
            ]
        ];

        return JWT::encode($payload, $this->secretKey, 'HS256');
    }
}