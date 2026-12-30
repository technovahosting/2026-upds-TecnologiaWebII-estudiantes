<?php
// Entrega una única conexión PDO para toda la petición.
class Conexion
{
    private static ?PDO $pdo = null;

    public static function obtener(): PDO
    {
        if (self::$pdo === null) {
            $archivo = __DIR__ . '/../config.php';
            if (!is_file($archivo)) {
                throw new RuntimeException('Falta config.php: copie config.ejemplo.php como config.php.');
            }
            $c = require $archivo;
            $dsn = "mysql:host={$c['host']};port={$c['puerto']};dbname={$c['base']};charset=utf8mb4";
            self::$pdo = new PDO($dsn, $c['usuario'], $c['clave'], [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        }
        return self::$pdo;
    }
}
