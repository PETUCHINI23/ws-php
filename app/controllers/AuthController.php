<?php

namespace App\controllers;

use App\models\AuthModel;

class AuthController
{
    // Inicio de sesión de cualquier rol
    public function sign_in($data)
    {
        echo json_encode(AuthModel::sign_in($data->name ?? '', $data->password ?? ''));
    }

    // Registro público: únicamente crea cuentas con rol cliente
    public function sign_up($data)
    {
        echo json_encode(AuthModel::sign_up($data->name ?? '', $data->password ?? '', $data->phone ?? ''));
    }
}
