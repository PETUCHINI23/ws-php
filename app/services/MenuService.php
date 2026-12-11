<?php

namespace App\services;

use Config\database\Methods as db;

class MenuService
{
    public static function viewIngredients()
    {
        $query = (object)[
            "query" => "SELECT p.idproducts, p.name, p.price, p.description, p.category_idcategory, c.name as name_category FROM products as p JOIN category c ON c.idcategory = p.category_idcategory WHERE p.active = 1 ORDER BY p.category_idcategory, p.name",
            "params" => []
        ];
        $res = db::query($query);
        if ($res->error) return $res;
        $msg = $res->msg;
        foreach ($msg as $key => $value) {
            $query = (object)[
                "query" => "SELECT i.idingredients, i.name, i.extra, i.cost, i.stock, i.required FROM products_ingredients pi JOIN ingredients i ON i.idingredients = pi.ingredients_idingredients WHERE pi.products_idProducts = ? ORDER BY i.name",
                "params" => [$value->idproducts]
            ];
            $msg[$key]->ingredients = db::query($query)->msg;
        }
        return (object)["error" => false, "msg" => $msg];
    }
}
