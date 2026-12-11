<?php

namespace App\controllers;

use App\models\UserModel;

// CRUD de usuarios (solo administrador) y perfil del usuario autenticado
class UserController
{
    public function viewUsers($data)
    {
        echo json_encode(UserModel::viewUsers());
    }

    public function viewUser($data)
    {
        echo json_encode(UserModel::viewUser($data->idusers ?? ''));
    }

    public function createUser($data)
    {
        echo json_encode(UserModel::createUser($data));
    }

    public function updateUser($data)
    {
        echo json_encode(UserModel::updateUser($data));
    }

    public function deleteUser($data)
    {
        echo json_encode(UserModel::deleteUser($data->idusers ?? ''));
    }

    public function profile($data)
    {
        echo json_encode(UserModel::profile());
    }

    public function updateProfile($data)
    {
        echo json_encode(UserModel::updateProfile($data));
    }
}
