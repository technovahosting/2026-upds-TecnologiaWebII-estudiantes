<?php
// Crea los usuarios de prueba con la contraseña guardada como hash (los mismos de las clases).
// Ejecutar una sola vez desde la terminal: php crear-usuarios.php
require __DIR__ . '/inicio.php';

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Ejecute este archivo desde la terminal.');
}

// nombre, usuario, contraseña, rol, activo (0 = dado de baja: no puede ingresar)
$usuarios = [
    ['Pedro Suárez', 'admin',      'Admin2027',    'administrador', 1],
    ['Ana Rojas',    'vendedor',   'Venta2027',    'vendedor',      1],
    ['Carlos Vaca',  'inventario', 'Stock2027',    'inventario',    1],
    ['Marta Antelo', 'antiguo',    'Inactivo2027', 'vendedor',      0],
];

$pdo = Conexion::obtener();
$st = $pdo->prepare('INSERT INTO usuarios (nombre, usuario, clave_hash, rol, activo) VALUES (?, ?, ?, ?, ?)');
foreach ($usuarios as [$nombre, $usuario, $clave, $rol, $activo]) {
    $hash = password_hash($clave, PASSWORD_DEFAULT);
    $st->execute([$nombre, $usuario, $hash, $rol, $activo]);
    echo "$usuario ($rol): $hash\n";
}
