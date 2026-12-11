<?php

namespace App\services;

use Config\database\Methods as db;

class UserService
{
    // Lista al personal activo (sin clientes ni usuarios dados de baja)
    public static function viewUsers()
    {
        $query = (object)[
            "query" => "SELECT idusers, name, phone, rol FROM users WHERE rol IN (0,1,2) ORDER BY rol, name",
            "params" => []
        ];
        return db::query($query);
    }

    public static function viewUser(string $idusers)
    {
        $query = (object)[
            "query" => "SELECT idusers, name, phone, rol FROM users WHERE idusers = ? AND rol <> 4",
            "params" => [$idusers]
        ];
        return db::query_one($query);
    }

    // El nombre es el usuario de inicio de sesión, por lo que debe ser único entre usuarios activos
    public static function nameExists(string $name, ?string $exceptId = null): bool
    {
        $query = (object)[
            "query" => "SELECT idusers FROM users WHERE name = ? AND rol <> 4 AND idusers <> ?",
            "params" => [$name, $exceptId ?? '']
        ];
        $res = db::query_one($query);
        return !$res->error && !is_null($res->msg);
    }

    public static function createUser(string $id, string $name, string $hash, ?string $phone, int $rol)
    {
        $query = (object)[
            "query" => "INSERT INTO users (idusers, name, password, phone, rol) VALUES (?,?,?,?,?)",
            "params" => [$id, $name, $hash, $phone, $rol]
        ];
        return db::save($query);
    }

    public static function updateUser(string $id, string $name, ?string $phone, int $rol, ?string $hash)
    {
        $query = (object)[
            "query" => "UPDATE users SET name = ?, phone = ?, rol = ?, password = COALESCE(?, password) WHERE idusers = ?",
            "params" => [$name, $phone, $rol, $hash, $id]
        ];
        return db::save($query);
    }

    public static function deleteUser(string $id)
    {
        $query = (object)[
            "query" => "UPDATE users SET rol = 4, actual_order = NULL WHERE idusers = ?",
            "params" => [$id]
        ];
        return db::save($query);
    }

    public static function updateProfile(string $id, string $name, string $phone, ?string $hash)
    {
        $query = (object)[
            "query" => "UPDATE users SET name = ?, phone = ?, password = COALESCE(?, password) WHERE idusers = ?",
            "params" => [$name, $phone, $hash, $id]
        ];
        return db::save($query);
    }
}
