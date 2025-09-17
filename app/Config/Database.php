<?php
// app/Config/Database.php
namespace Config;

class Database {
    private static ?\PDO $pdo = null;

    public static function get(): \PDO {
        if (self::$pdo !== null) return self::$pdo;

        $host = getenv('DB_HOST') ?: 'localhost';
        $port = getenv('DB_PORT') ?: '8889';
        $name = getenv('DB_NAME') ?: 'tp_vulnerable';
        $user = getenv('DB_USER') ?: 'root';
        $pass = getenv('DB_PASS') ?: 'root';

        $dsn = "mysql:host={$host};port={$port};dbname={$name};charset=utf8mb4";
        $opts = [
            \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION,
            \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC,
            \PDO::ATTR_EMULATE_PREPARES => false,
        ];

        self::$pdo = new \PDO($dsn, $user, $pass, $opts);
        return self::$pdo;
    }
}
