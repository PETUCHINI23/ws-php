<?php

namespace Config\utils;

// Usuario autenticado en la petición actual (lo asigna el Router a partir del JWT)
class Session
{
    public static $user = null;

    public static function id(): string
    {
        return (string) self::$user->idusers;
    }

    public static function rol(): int
    {
        return (int) self::$user->rol;
    }
}
