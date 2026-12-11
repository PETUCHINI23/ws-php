<?php

namespace App\services;

use Config\database\Methods as db;

class GraphicsService
{
    // Productos más vendidos del mes indicado (año en curso, sin órdenes canceladas)
    public static function bestSeller(int $mes, int $limit = 5)
    {
        $query = (object)[
            "query" => "SELECT p.name AS producto, c.name AS categoria, COUNT(*) AS cantidad
                        FROM order_details od
                        INNER JOIN products p ON p.idproducts = od.products_idproducts
                        INNER JOIN `order` o ON o.idorder = od.order_idorder
                        INNER JOIN category c ON p.category_idcategory = c.idcategory
                        WHERE YEAR(o.date) = YEAR(NOW()) AND MONTH(o.date) = ? AND o.status <> 4
                        GROUP BY p.idproducts, p.name, c.name
                        ORDER BY cantidad DESC, p.name LIMIT $limit",
            "params" => [$mes]
        ];
        return db::query($query);
    }

    public static function totalSales()
    {
        $query = (object)[
            "query" => "SELECT COALESCE(SUM(total), 0) total FROM `order` WHERE status = 3",
            "params" => []
        ];
        return db::query_one($query);
    }

    public static function bestClient()
    {
        $query = (object)[
            "query" => "SELECT client, COUNT(*) compras, SUM(total) total_compras FROM `order`
                        WHERE status <> 4 GROUP BY client ORDER BY COUNT(*) DESC, SUM(total) DESC LIMIT 3",
            "params" => []
        ];
        return db::query($query);
    }

    public static function sales()
    {
        $query = (object)[
            "query" => "SELECT SUM(o.total) total, MONTH(o.date) mes FROM `order` o
                        WHERE status = 3 AND YEAR(o.date) = YEAR(NOW()) GROUP BY mes",
            "params" => []
        ];
        return db::query($query);
    }

    public static function avgTime()
    {
        $query = (object)[
            "query" => "SELECT ROUND(AVG(TIMESTAMPDIFF(MINUTE, start_order, finish_order)), 1) minutos FROM `order`",
            "params" => []
        ];
        return db::query_one($query);
    }

    // Productos más pedidos en el mes por un cliente registrado
    public static function topProductsByUser(string $iduser, int $mes, int $limit = 5)
    {
        $query = (object)[
            "query" => "SELECT p.name AS producto, c.name AS categoria, COUNT(*) AS cantidad
                        FROM order_details od
                        INNER JOIN `order` o ON o.idorder = od.order_idorder
                        INNER JOIN products p ON p.idproducts = od.products_idproducts
                        INNER JOIN category c ON c.idcategory = p.category_idcategory
                        WHERE o.users_idusers = ? AND YEAR(o.date) = YEAR(NOW()) AND MONTH(o.date) = ? AND o.status <> 4
                        GROUP BY p.idproducts, p.name, c.name
                        ORDER BY cantidad DESC, p.name LIMIT $limit",
            "params" => [$iduser, $mes]
        ];
        return db::query($query);
    }

    // Para el administrador: producto favorito del mes de cada cliente registrado
    public static function clientsTopProducts(int $mes)
    {
        $query = (object)[
            "query" => "SELECT t.cliente, t.producto, t.categoria, t.cantidad, t.total_productos FROM (
                          SELECT u.name AS cliente, p.name AS producto, c.name AS categoria, COUNT(*) AS cantidad,
                                 SUM(COUNT(*)) OVER (PARTITION BY u.idusers) AS total_productos,
                                 ROW_NUMBER() OVER (PARTITION BY u.idusers ORDER BY COUNT(*) DESC, p.name) AS pos
                          FROM order_details od
                          INNER JOIN `order` o ON o.idorder = od.order_idorder
                          INNER JOIN users u ON u.idusers = o.users_idusers AND u.rol = 3
                          INNER JOIN products p ON p.idproducts = od.products_idproducts
                          INNER JOIN category c ON c.idcategory = p.category_idcategory
                          WHERE YEAR(o.date) = YEAR(NOW()) AND MONTH(o.date) = ? AND o.status <> 4
                          GROUP BY u.idusers, u.name, p.idproducts, p.name, c.name
                        ) t WHERE t.pos = 1 ORDER BY t.total_productos DESC, t.cliente",
            "params" => [$mes]
        ];
        return db::query($query);
    }
}
