<?php

namespace App\models;

use Config\jwt\Jwt;
use Config\utils\Utils as util;
use App\services\AuthService;
use App\services\UserService;
use Config\utils\CustomException as excep;

class AuthModel
{
    const ROL_CLIENTE = 3;

    public static function sign_in(string $name, string $password)
    {
        if (util::hasEmptyParamsAlt([$name, $password])) throw new excep("007");
        $res = AuthService::sign_in(trim($name), $password);
        $msg = $res->msg;
        // Para no incluir la contraseña en el token ni en la respuesta
        unset($msg->password);
        return [
            "error" => false,
            "msg" => [
                "idusers" => $msg->idusers,
                "name" => $msg->name,
                "token" => Jwt::SignIn($msg),
                "phone" => $msg->phone,
                "rol" => (int) $msg->rol,
                "actual_order" => $msg->actual_order
            ]
        ];
    }

    // Registro de clientes desde la pantalla de inicio de sesión
    public static function sign_up(string $name, string $password, string $phone)
    {
        $name = trim($name);
        if (util::hasEmptyParamsAlt([$name, $password, $phone])) throw new excep("007");
        if (UserService::nameExists($name)) throw new excep("010");
        $res = AuthService::sign_up($name, util::hash($password), util::uuid(), $phone, self::ROL_CLIENTE);
        if ($res['error']) throw new excep("008");
        return ["error" => false, "msg" => ["name" => $name, "rol" => self::ROL_CLIENTE]];
    }
}
