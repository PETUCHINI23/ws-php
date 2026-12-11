<?php

namespace App\models;

use App\services\GraphicsService;
use Config\utils\CustomException as excep;
use Config\utils\Session;

class GraphicsModel
{
    const MESES = ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'];

    // Valida el mes recibido; si no llega se usa el mes actual
    private static function month($mes): int
    {
        if ($mes === null || $mes === '') return (int) date('n');
        $mes = (int) $mes;
        if ($mes < 1 || $mes > 12) throw new excep("007");
        return $mes;
    }

    // Convierte filas {producto, categoria, cantidad} al formato labels/data de Chart.js
    private static function toChart($res)
    {
        if ($res->error) return $res;
        $labels = [];
        $data = [];
        foreach ($res->msg as $row) {
            $labels[] = $row->categoria . ': ' . $row->producto;
            $data[] = (int) $row->cantidad;
        }
        return ['error' => false, 'msg' => ['labels' => $labels, 'data' => $data]];
    }

    public static function totalSales()
    {
        return GraphicsService::totalSales();
    }

    // Gráfica de pastel de productos más vendidos
    public static function bestSeller($mes)
    {
        return self::toChart(GraphicsService::bestSeller(self::month($mes)));
    }

    public static function bestClient()
    {
        $res = GraphicsService::bestClient();
        if ($res->error) return $res;
        // Se conserva el orden de "podio" de la gráfica original: #2, #1, #3
        $labels = ["", "", ""];
        $data = [0, 0, 0];
        $pos = [1, 0, 2];
        foreach ($res->msg as $i => $element) {
            $labels[$pos[$i]] = "#" . ($i + 1) . " " . $element->client;
            $data[$pos[$i]] = (int) $element->compras;
        }
        return ['error' => false, 'msg' => ["labels" => $labels, "data" => $data]];
    }

    public static function sales()
    {
        $res = GraphicsService::sales();
        if ($res->error) return $res;
        $data = array_fill(0, 12, 0);
        foreach ($res->msg as $element) {
            $data[(int) $element->mes - 1] = (float) $element->total;
        }
        return ['error' => false, 'msg' => ["labels" => self::MESES, "data" => $data]];
    }

    public static function avgTime()
    {
        return GraphicsService::avgTime();
    }

    // Estadística del cliente: sus productos más pedidos en el mes
    public static function myTopProducts($mes)
    {
        return self::toChart(GraphicsService::topProductsByUser(Session::id(), self::month($mes)));
    }

    public static function clientsTopProducts($mes)
    {
        return GraphicsService::clientsTopProducts(self::month($mes));
    }
}
