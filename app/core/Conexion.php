<?php

namespace App\Core;
use PDO;

class Conexion {

    protected $db_host = DB_HOST;
    protected $db_name = DB_NAME;
    protected $db_user = DB_USER;
    protected $db_pass = DB_PASS;

    protected $connect;

    function conectar() {
        try {
            $pdo = "mysql:dbname=" . $this->db_name . ";host=" . $this->db_host;
            $opciones = array(
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_EMULATE_PREPARES => false,
                PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8"
            );

            $this->connect = new PDO($pdo, $this->db_user, $this->db_pass, $opciones);
            return $this->connect;

        } catch (\PDOException $e) {
            echo "Error de conexión: " . $e->getMessage();
            return null;
        }
    }

    function create($data)
    {
        // Map incoming request keys to actual DB column names.
        // Accept lowercase and capitalized keys for flexibility.
        $columns = [
            'correo' => 'correo',
            'pass' => 'clave',
            'nombre' => 'nombre',
            'Nombre' => 'nombre',
            'apaterno' => 'apaterno',
            'Paterno' => 'apaterno',
            'amaterno' => 'amaterno',
            'Materno' => 'amaterno'
        ];

        $cols = [];
        $placeholders = [];
        $values = [];

        foreach ($columns as $key => $colName) {
            if (isset($data[$key])) {
                $cols[] = $colName;
                $placeholders[] = ':' . $key;
                $values[$key] = $data[$key];
            }
        }

        if (empty($cols)) {
            throw new \Exception('No data provided for insert');
        }

        $sql = "INSERT INTO usuarios (" . implode(', ', $cols) . ") VALUES (" . implode(', ', $placeholders) . ")";
        $query = $this->conectar()->prepare($sql);

        foreach ($values as $key => $val) {
            $query->bindValue(':' . $key, $val);
        }

        $query->execute();

        $user_id = $this->connect->lastInsertId();
        return $user_id;
        
    }

    function findByCorreo($correo) {
        // Return user row (id, correo, clave) if exists
        $sql ="SELECT id, correo, clave FROM usuarios WHERE correo = :correo LIMIT 1";
        $query = $this->conectar()->prepare($sql);
        $query->bindParam(':correo', $correo);
        $query->execute();
        return $query->fetch(PDO::FETCH_ASSOC);
    }
}