<?php

namespace App\models;

use App\services\OrderService;
use App\services\UserService;
use Config\utils\CustomException as excep;
use Config\utils\Session;

class OrderModel
{
    const ROL_CLIENTE = 3;
    const PARA_LLEVAR = 0;
    const ORIGEN_CAJA = 0;
    const ORIGEN_CLIENTE = 1;

    public static function createOrder($data)
    {
        $details = $data->order_details ?? [];
        if (empty($details) || !isset($data->total)) throw new excep("007");

        if (Session::rol() === self::ROL_CLIENTE) {
            // Orden creada por el cliente: el nombre se toma de su cuenta y siempre es para llevar
            $client = UserService::viewUser(Session::id())->msg->name;
            $origin = self::ORIGEN_CLIENTE;
            foreach ($details as $detail) $detail->order_type = self::PARA_LLEVAR;
        } else {
            $client = trim($data->client ?? '');
            if ($client === '') throw new excep("007");
            $origin = self::ORIGEN_CAJA;
        }

        $total = (float) $data->total;
        $comments = $data->comments ?? null;
        $res = OrderService::createOrder($total, $origin, $comments, $client, Session::id(), $details);
        if ($res['error']) throw new excep("008");
        return ['error' => false, 'msg' => [
            'idorder' => $res['msg'],
            'client' => $client,
            'total' => $total,
            'status' => 0,
            'origin' => $origin,
            'comments' => $comments,
            'mes' => (int) date('n'),
            'users_idusers' => Session::id()
        ]];
    }

    public static function viewOrders()
    {
        return OrderService::viewOrders();
    }

    public static function myOrders()
    {
        return OrderService::myOrders(Session::id());
    }

    public static function viewOrder(string $idorder)
    {
        if ($idorder === '') throw new excep("007");
        // Un cliente solo puede consultar sus propias órdenes
        if (Session::rol() === self::ROL_CLIENTE && !OrderService::belongsTo($idorder, Session::id())) throw new excep("011");
        return OrderService::viewOrder($idorder);
    }

    public static function updateStatus(string $idorder, int $status)
    {
        if ($idorder === '' || $status < 1 || $status > 4) throw new excep("007");
        $res = OrderService::updateStatus($idorder, $status, Session::id());
        if ($res['error']) throw new excep("009");
        return $res;
    }

    public static function lastOrder()
    {
        return OrderService::lastOrder(Session::id());
    }
}
