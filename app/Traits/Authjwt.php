<?php
namespace App\Traits;


use \Firebase\JWT\JWT;
use \Firebase\JWT\Key;

trait Authjwt
{
    private $secretKey = SECRET_KEY;

    function generateToken(int $id, string $correo)
    {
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