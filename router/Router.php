<?php

namespace Router;

use Config\utils\CustomException as exc;
use Config\utils\Session;
use Config\jwt\Jwt;
use App\controllers\AuthController;
use App\controllers\GraphicsController;
use App\controllers\MenuController;
use App\controllers\OrderController;
use App\controllers\UserController;

class Router
{
    // Roles del sistema
    const ADMIN = 0;
    const CAJERO = 1;
    const COCINERO = 2;
    const CLIENTE = 3;

    // Rutas: [controlador, método, tipo de autenticación (0 = header simple, 1 = JWT), roles permitidos (null = todos)]
    private static $routes = [
        "GET" => [
            "menu/viewIngredients"          => [MenuController::class, "viewIngredients", 1, null],
            "order/viewOrders"              => [OrderController::class, "viewOrders", 1, [self::ADMIN, self::CAJERO, self::COCINERO]],
            "order/viewOrder"               => [OrderController::class, "viewOrder", 1, null],
            "order/lastOrder"               => [OrderController::class, "lastOrder", 1, [self::COCINERO]],
            "order/myOrders"                => [OrderController::class, "myOrders", 1, [self::CLIENTE]],
            "graphics/totalSales"           => [GraphicsController::class, "totalSales", 1, [self::ADMIN]],
            "graphics/bestSeller"           => [GraphicsController::class, "bestSeller", 1, [self::ADMIN]],
            "graphics/bestClient"           => [GraphicsController::class, "bestClient", 1, [self::ADMIN]],
            "graphics/sales"                => [GraphicsController::class, "sales", 1, [self::ADMIN]],
            "graphics/avgTime"              => [GraphicsController::class, "avgTime", 1, [self::ADMIN]],
            "graphics/clientsTopProducts"   => [GraphicsController::class, "clientsTopProducts", 1, [self::ADMIN]],
            "graphics/myTopProducts"        => [GraphicsController::class, "myTopProducts", 1, [self::CLIENTE]],
            "user/viewUsers"                => [UserController::class, "viewUsers", 1, [self::ADMIN]],
            "user/viewUser"                 => [UserController::class, "viewUser", 1, [self::ADMIN]],
            "user/profile"                  => [UserController::class, "profile", 1, null],
        ],
        "POST" => [
            "auth/signin"                   => [AuthController::class, "sign_in", 0, null],
            "auth/signup"                   => [AuthController::class, "sign_up", 0, null],
            "order/createOrder"             => [OrderController::class, "createOrder", 1, [self::ADMIN, self::CAJERO, self::CLIENTE]],
            "user/createUser"               => [UserController::class, "createUser", 1, [self::ADMIN]],
        ],
        "PUT" => [
            "order/updateStatus"            => [OrderController::class, "updateStatus", 1, [self::ADMIN, self::CAJERO, self::COCINERO]],
            "user/updateUser"               => [UserController::class, "updateUser", 1, [self::ADMIN]],
            "user/updateProfile"            => [UserController::class, "updateProfile", 1, null],
        ],
        "DELETE" => [
            "user/deleteUser"               => [UserController::class, "deleteUser", 1, [self::ADMIN]],
        ]
    ];

    // Maneja una solicitud HTTP entrante
    public static function handle(string $method, string $uri, array $HEADERS)
    {
        try {
            $route = self::$routes[$method][$uri] ?? null;
            if (is_null($route)) throw new exc("001");

            [$controllerClass, $methodName, $typeAuth, $roles] = $route;

            if (!$typeAuth) {
                // Rutas públicas: header simple (md5 de la contraseña compartida)
                if (!isset($HEADERS['simple']) || $HEADERS['simple'] !== md5('Aqui va tu contraseña (Yo la encripte en MD5)')) throw new exc('006');
            } else {
                // Rutas privadas: token JWT válido y firmado por este servidor
                $token = $HEADERS['authorization'] ?? '';
                if ($token === '' || !Jwt::Check($token)) throw new exc('006');
                Session::$user = (object) Jwt::GetData($token);
                // Verificación del rol
                if (!is_null($roles) && !in_array((int) Session::$user->rol, $roles, true)) throw new exc('011');
            }

            if (!class_exists($controllerClass)) throw new exc("002");
            $controllerInstance = new $controllerClass();
            if (!method_exists($controllerInstance, $methodName)) throw new exc("003");

            $requestData = self::getRequestData($method);
            return call_user_func([$controllerInstance, $methodName], $requestData);
        } catch (exc $e) {
            echo json_encode($e->GetOptions());
        } catch (\Throwable $th) {
            echo json_encode(["error" => true, "msg" => $th->getMessage(), "error_code" => $th->getCode()]);
        }
    }

    // Obtiene y decodifica los datos de la petición (GET/PUT/DELETE por query "params", POST por body)
    private static function getRequestData(string $REQUEST_METHOD)
    {
        if ($REQUEST_METHOD === 'POST') {
            $requestData = file_get_contents("php://input");
        } else {
            $requestData = $_GET['params'] ?? file_get_contents("php://input");
        }
        $data = json_decode($requestData ?: '{}');
        return is_object($data) ? $data : (object) [];
    }
}
