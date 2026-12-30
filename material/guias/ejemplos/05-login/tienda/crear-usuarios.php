<?php
// Crea los tres usuarios de prueba con la contraseña guardada como hash.
// Ejecutar una sola vez desde la terminal: php crear-usuarios.php
require __DIR__ . '/inicio.php';

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Ejecute este archivo desde la terminal.');
}

$usuarios = [
    ['Pedro Rojas',  'admin',      'Admin2027*',      'administrador'],
    ['Lucía Vaca',   'vendedor1',  'Vende2027*',      'vendedor'],
    ['Marcos Peña',  'almacen1',   'Almacen2027*',    'inventario'],
];

$pdo = Conexion::obtener();
$st = $pdo->prepare('INSERT INTO usuarios (nombre, usuario, clave_hash, rol) VALUES (?, ?, ?, ?)');
foreach ($usuarios as [$nombre, $usuario, $clave, $rol]) {
    $hash = password_hash($clave, PASSWORD_DEFAULT);
    $st->execute([$nombre, $usuario, $hash, $rol]);
    echo "$usuario ($rol): $hash\n";
}
