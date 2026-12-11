<?php

namespace App\services;

use Config\database\Methods as db;
use Config\utils\Utils;
use Config\utils\CustomException as excep;

class AuthService
{
    // Busca al usuario activo (rol 4 = dado de baja) y valida su contraseña
    public static function sign_in(string $name, string $password)
    {
        $query = (object)[
            "query" => "SELECT * FROM users WHERE name = ? AND rol NOT IN (4);",
            "params" => [$name]
        ];
        $res = db::query_one($query);
        if ($res->error || is_null($res->msg)) throw new excep("004");
        if (!Utils::verify($password, $res->msg->password)) throw new excep("005");
        return (object)["error" => false, "msg" => $res->msg];
    }

    // Inserta un usuario con el rol indicado (antes el rol estaba fijo en "2")
    public static function sign_up(string $name, string $password, string $id, string $phone, int $rol)
    {
        $query = (object)[
            "query" => "INSERT INTO `users`(`idusers`, `name`, `password`, `phone`, `rol`) VALUES (?,?,?,?,?)",
            "params" => [$id, $name, $password, $phone, $rol]
        ];
        return db::save($query);
    }
}
