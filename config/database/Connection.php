<?php

    namespace Config\database;
    //Protocolo para la conexion a la bd que nos ayuda a que no nos hagan inyecciones
    use PDO;
    use \PDOException;
    class Connection
    {
        // Valores por defecto; pueden sobrescribirse con variables de entorno (DB_HOST, DB_NAME, DB_USER, DB_PASS)
        private static $host = "localhost";
        private static $db_name = "db_restaurant";
        private static $user_name = "root";
        private static $password = "root";

        public static function conection()
        {
            try
            {
                $host = getenv('DB_HOST') ?: self::$host;
                $name = getenv('DB_NAME') ?: self::$db_name;
                $user = getenv('DB_USER') ?: self::$user_name;
                $pass = getenv('DB_PASS') !== false ? getenv('DB_PASS') : self::$password;
                return new PDO('mysql:host='.$host.';dbname='.$name.';charset=utf8mb4', $user, $pass,
                    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
            }
            catch(PDOException $e)
            {
                return null;
            }
        }
    }
?>