<?php
declare(strict_types=1);

// Una sola conexión PDO para toda la página (se crea la primera vez que se pide).
class Conexion
{
    private static ?PDO $pdo = null;

    public static function obtener(): PDO
    {
        if (self::$pdo !== null) {
            return self::$pdo;
        }

        $archivo = __DIR__ . '/../config.php';
        if (!is_file($archivo)) {
            throw new RuntimeException('Falta config.php: copie config.ejemplo.php como config.php y complete sus datos.');
        }
        $db = (require $archivo)['db'];

        $dsn = "mysql:host={$db['host']};port={$db['puerto']};dbname={$db['nombre']};charset=utf8mb4";
        try {
            self::$pdo = new PDO($dsn, $db['usuario'], $db['clave'], [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // los errores lanzan PDOException
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // filas como arreglos asociativos
                PDO::ATTR_EMULATE_PREPARES   => false,                  // consultas preparadas reales
            ]);
        } catch (PDOException $e) {
            // El detalle técnico va al registro de errores, no a la pantalla.
            error_log('Error de conexión: ' . $e->getMessage());
            throw new RuntimeException('No se pudo conectar con la base de datos. Revise que MySQL esté encendido y los datos de config.php.');
        }
        return self::$pdo;
    }
}
