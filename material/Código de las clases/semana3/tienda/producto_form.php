<?php
require __DIR__ . '/inicio.php';
Auth::exigirRol('administrador');

$repositorio = new ProductoRepositorio();
$categorias = new CategoriaRepositorio();
$proveedores = new ProveedorRepositorio();
$formulario = new ProductoFormulario($categorias, $proveedores);

// Sin id: registrar. Con ?id=5: editar el producto 5.
$actual = null;
if (isset($_GET['id'])) {
    $actual = $repositorio->buscarPorId((int) $_GET['id']);
    if ($actual === null) {
        http_response_code(404);
        Vista::pagina('Producto no encontrado', 'error', ['mensaje' => 'El producto no existe o fue eliminado.']);
        exit;
    }
}

$valores = $actual === null ? ProductoFormulario::vacio() : ProductoFormulario::desdeProducto($actual);
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $valores = ProductoFormulario::leer($_POST);   // si hay un error, se devuelve lo que escribió
    try {
        $producto = $formulario->armar($valores, $actual);
        if ($actual === null) {
            $repositorio->crear($producto);
            avisar("Se registró «{$producto->getNombre()}».");
        } else {
            $repositorio->actualizar($producto);
            avisar("Se actualizó «{$producto->getNombre()}».");
        }
        header('Location: index.php');   // Post/Redirect/Get
        exit;
    } catch (InvalidArgumentException $e) {
        $error = $e->getMessage();
    } catch (PDOException $e) {
        // Por ejemplo, un código repetido (UNIQUE). El detalle técnico va al log.
        error_log('[Tienda] ' . $e->getMessage());
        $error = 'No se pudo guardar el producto. Revise los datos e intente de nuevo.';
    }
}

Vista::pagina($actual === null ? 'Nuevo producto' : 'Editar producto', 'producto_form', [
    'valores' => $valores,
    'error' => $error,
    'esNuevo' => $actual === null,
    'categorias' => $categorias->listar(),
    'proveedores' => $proveedores->listar(),
]);
