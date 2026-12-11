<?php

namespace App\models;

use App\services\UserService;
use Config\utils\CustomException as excep;
use Config\utils\Session;
use Config\utils\Utils as util;

class UserModel
{
    // Roles que el administrador puede gestionar: administrador, cajero y cocinero (no clientes)
    const STAFF_ROLES = [0, 1, 2];

    public static function viewUsers()
    {
        return UserService::viewUsers();
    }

    public static function viewUser(string $idusers)
    {
        if ($idusers === '') throw new excep("007");
        $res = UserService::viewUser($idusers);
        if (is_null($res->msg) || !in_array((int) $res->msg->rol, self::STAFF_ROLES, true)) throw new excep("013");
        return $res;
    }

    public static function createUser($data)
    {
        $name = trim($data->name ?? '');
        if (util::hasEmptyParamsAlt([$name, $data->password ?? null, $data->rol ?? null])) throw new excep("007");
        if (!in_array((int) $data->rol, self::STAFF_ROLES, true)) throw new excep("012");
        if (UserService::nameExists($name)) throw new excep("010");
        $id = (string) util::uuid();
        $res = UserService::createUser($id, $name, util::hash($data->password), $data->phone ?? null, (int) $data->rol);
        if ($res['error']) throw new excep("008");
        return ["error" => false, "msg" => ["idusers" => $id, "name" => $name, "phone" => $data->phone ?? null, "rol" => (int) $data->rol, "action" => "create"]];
    }

    public static function updateUser($data)
    {
        $id = $data->idusers ?? '';
        $name = trim($data->name ?? '');
        if (util::hasEmptyParamsAlt([$id, $name, $data->rol ?? null])) throw new excep("007");
        if (!in_array((int) $data->rol, self::STAFF_ROLES, true)) throw new excep("012");
        self::viewUser($id); // valida que exista y no sea cliente
        if (UserService::nameExists($name, $id)) throw new excep("010");
        // La contraseña solo se cambia si se envía una nueva
        $hash = empty($data->password) ? null : util::hash($data->password);
        $res = UserService::updateUser($id, $name, $data->phone ?? null, (int) $data->rol, $hash);
        if ($res['error']) throw new excep("009");
        return ["error" => false, "msg" => ["idusers" => $id, "name" => $name, "phone" => $data->phone ?? null, "rol" => (int) $data->rol, "action" => "update"]];
    }

    public static function deleteUser(string $idusers)
    {
        if ($idusers === '') throw new excep("007");
        if ($idusers === Session::id()) throw new excep("011"); // el admin no puede darse de baja a sí mismo
        self::viewUser($idusers);
        // Baja lógica (rol 4): las órdenes históricas conservan su referencia al usuario
        $res = UserService::deleteUser($idusers);
        if ($res['error']) throw new excep("009");
        return ["error" => false, "msg" => ["idusers" => $idusers, "action" => "delete"]];
    }

    // Perfil del usuario autenticado (tomado del token, no de los parámetros)
    public static function profile()
    {
        return UserService::viewUser(Session::id());
    }

    public static function updateProfile($data)
    {
        $id = Session::id();
        $name = trim($data->name ?? '');
        if (util::hasEmptyParamsAlt([$name, $data->phone ?? null])) throw new excep("007");
        if (UserService::nameExists($name, $id)) throw new excep("010");
        $hash = empty($data->password) ? null : util::hash($data->password);
        $res = UserService::updateProfile($id, $name, $data->phone, $hash);
        if ($res['error']) throw new excep("009");
        return ["error" => false, "msg" => ["idusers" => $id, "name" => $name, "phone" => $data->phone]];
    }
}
