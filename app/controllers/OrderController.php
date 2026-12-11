<?php

namespace App\controllers;

use App\models\OrderModel;

class OrderController
{
    public function createOrder($data)
    {
        echo json_encode(OrderModel::createOrder($data));
    }

    public function viewOrders()
    {
        echo json_encode(OrderModel::viewOrders());
    }

    public function viewOrder($data)
    {
        echo json_encode(OrderModel::viewOrder($data->idorder ?? ''));
    }

    public function updateStatus($data)
    {
        echo json_encode(OrderModel::updateStatus($data->idorder ?? '', (int) ($data->status ?? -1)));
    }

    public function lastOrder()
    {
        echo json_encode(OrderModel::lastOrder());
    }

    // Órdenes del cliente autenticado
    public function myOrders()
    {
        echo json_encode(OrderModel::myOrders());
    }
}
