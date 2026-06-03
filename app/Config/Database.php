<?php
namespace App\Config;

use PDO;
use PDOException;

class Database {
    private static array $instances = [];

    private static array $validSucursales = ['LL', 'LF', 'HF', 'MQ', 'MP', 'LOCAL'];

    public static function getConnection(string $sucursal): PDO {
        $sucursal = strtoupper($sucursal);

        // Validar sucursal
        if (!in_array($sucursal, self::$validSucursales)) {
            throw new \InvalidArgumentException("Sucursal '$sucursal' no válida.");
        }

        // Reusar conexión si ya existe para esa sucursal
        if (isset(self::$instances[$sucursal])) {
            return self::$instances[$sucursal];
        }

        // Obtener credenciales del .env según sucursal
        $host       = $_ENV["DB_HOST_$sucursal"];
        $port       = $_ENV["DB_PORT_$sucursal"];
        $name       = $_ENV["DB_NAME_$sucursal"];
        $user       = $_ENV["DB_USER_$sucursal"];
        $pass       = $_ENV["DB_PASS_$sucursal"];
        $charset    = $_ENV["DB_CHARSET_$sucursal"] ?? 'utf8';

        try {
            self::$instances[$sucursal] = new PDO("mysql:host=$host;port=$port;dbname=$name;charset=$charset",$user,$pass,
                [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                    PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES $charset" #Charset dinamico para migrar luego a mysql8
                ]
            );
        } catch (PDOException $e) {
            throw new PDOException("Error conexión [$sucursal]: " . $e->getMessage());
        }

        return self::$instances[$sucursal];
    }
}