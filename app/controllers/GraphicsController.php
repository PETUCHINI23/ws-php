<?php

namespace App\controllers;

use App\models\GraphicsModel;

// Las excepciones las atrapa el Router, por lo que aquí no se repiten bloques try/catch
class GraphicsController
{
    public function totalSales($params)
    {
        echo json_encode(GraphicsModel::totalSales());
    }

    public function bestSeller($params)
    {
        echo json_encode(GraphicsModel::bestSeller($params->mes ?? null));
    }

    public function bestClient($params)
    {
        echo json_encode(GraphicsModel::bestClient());
    }

    public function sales($params)
    {
        echo json_encode(GraphicsModel::sales());
    }

    public function avgTime($params)
    {
        echo json_encode(GraphicsModel::avgTime());
    }

    public function myTopProducts($params)
    {
        echo json_encode(GraphicsModel::myTopProducts($params->mes ?? null));
    }

    public function clientsTopProducts($params)
    {
        echo json_encode(GraphicsModel::clientsTopProducts($params->mes ?? null));
    }
}
