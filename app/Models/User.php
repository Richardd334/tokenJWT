<?php

namespace App\Models;

use App\Core\Conexion;

class User extends Conexion
{
    function __construct()
    {
        return $this->conectar();
    }

    function passHash(string $pass)
    {
        return password_hash($pass, PASSWORD_BCRYPT);
    }
}
