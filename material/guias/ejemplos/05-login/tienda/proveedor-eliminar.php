<?php
// Eliminar (D). Solo por POST: un enlace GET podría borrar datos por accidente.
require __DIR__ . '/inicio.php';
Auth::exigir(['administrador']); // solo el administrador elimina

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Use el botón Eliminar de la lista.');
}

$repo = new ProveedorRepositorio(Conexion::obtener());
try {
    $repo->eliminar((int) ($_POST['id'] ?? 0));
    redirigir('proveedores.php?msg=eliminado');
} catch (PDOException $e) {
    // 1451: la clave foránea de productos impide borrar un proveedor en uso.
    if (($e->errorInfo[1] ?? 0) === 1451) {
        redirigir('proveedores.php?msg=en-uso');
    }
    throw $e;
}
