<?php
// Carga automática de clases (ruta absoluta para que funcione en XAMPP y con php -S)
require_once __DIR__ . '/../vendor/autoload.php';

use Router\Router;

// Los warnings de PHP no deben mezclarse con la respuesta JSON
ini_set('display_errors', '0');

// Headers CORS. "authorization" debe declararse explícitamente: el comodín * no lo cubre.
header("Access-Control-Allow-Origin: *");
header("Content-type: application/json; charset=utf-8");
header("Access-Control-Allow-Headers: simple, authorization, content-type");
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');

// Respuesta inmediata a la petición previa (preflight) del navegador
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

// Normaliza los nombres de los headers a minúsculas (Apache y php -S los entregan distinto)
$HEADERS = array_change_key_case(getallheaders(), CASE_LOWER);

$requestUri = rute(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
$httpMethod = $_SERVER['REQUEST_METHOD'];

Router::handle($httpMethod, $requestUri, $HEADERS);

// Devuelve la parte de la URL posterior a "public" (ej. "auth/signin")
function rute(string $url)
{
    $parts = explode('/', $url);
    $publicIndex = array_search('public', $parts);
    if ($publicIndex !== false && isset($parts[$publicIndex + 1])) {
        return implode('/', array_slice($parts, $publicIndex + 1));
    }
    return "";
}
