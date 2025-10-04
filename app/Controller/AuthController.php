<?php

namespace App\Controller;

use App\Models\User;
use App\Traits\{Request, Response, Authjwt};

class AuthController
{
    use Request, Response, Authjwt;

    public function register()
    {
        $user = new User;
        $req = $this->body();

        $req['pass'] = $user->passHash($req['pass']);

        $userSaved = $user->create($req);
        return $this->json($userSaved);

    }

    function login()
    {
        $user = new User;
        $req = $this->body();

        $userData = $user->findByCorreo($req['correo']);
        if (!$userData) {
            return $this->json(['error' => 'Usuario no encontrado']);
        }

        if (!password_verify($req['pass'], $userData['clave'])) {
            return $this->json(['error' => 'Contraseña incorrecta']);
        }

        $token = $this->generateToken($userData['id'], $userData['correo']);
        $this->headerSend($userData, 200, ["authorization" => $token]);


        return $this->json(['message' => 'Login exitoso', 'token' => $token]);

    }

    public function loginForm() {
        require './app/view/forms/loginForm.php';
    }
}