<?php
// Conexión a la base de datos del negocio (sistema heredado: así lo dejó el programador anterior)
$servidor = '127.0.0.1';
$puerto = 3306;
$bd = 'negocio1_farmacia';     // cambie aquí el nombre de la base de datos de su caso
$usuario = 'root';
$clave = '';

try {
    $pdo = new PDO("mysql:host=$servidor;port=$puerto;dbname=$bd;charset=utf8mb4", $usuario, $clave);
} catch (PDOException $e) {
    die('No se pudo conectar: ' . $e->getMessage());
}
