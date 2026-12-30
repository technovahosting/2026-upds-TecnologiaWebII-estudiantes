<?php
require __DIR__ . '/inicio.php';
Auth::exigirRol('administrador');

$repositorio = new ProductoRepositorio();
$producto = $repositorio->buscarPorId((int) ($_GET['id'] ?? 0));
if ($producto === null) {
    http_response_code(404);
    Vista::pagina('Producto no encontrado', 'error', ['mensaje' => 'El producto no existe o fue eliminado.']);
    exit;
}

$error = null;
// Solo se elimina con POST (el botón del formulario), nunca con un enlace
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $repositorio->eliminar($producto->getId());
        avisar("Se eliminó «{$producto->getNombre()}».");
        header('Location: index.php');
        exit;
    } catch (PDOException $e) {
        // 1451: otra tabla tiene filas que apuntan a este producto (clave foránea)
        if (($e->errorInfo[1] ?? 0) === 1451) {
            $error = 'No se puede eliminar: el producto tiene movimientos de inventario registrados.';
        } else {
            error_log('[Tienda] ' . $e->getMessage());
            $error = 'No se pudo eliminar el producto.';
        }
    }
}

Vista::pagina('Eliminar producto', 'producto_eliminar', ['producto' => $producto, 'error' => $error]);
