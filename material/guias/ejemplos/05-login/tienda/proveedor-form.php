<?php
// Registrar (C) y editar (U) un proveedor con el mismo formulario.
require __DIR__ . '/inicio.php';
Auth::exigir(['administrador', 'inventario']);

$repo = new ProveedorRepositorio(Conexion::obtener());
$id = (int) ($_GET['id'] ?? 0);
$datos = ['nombre' => '', 'telefono' => ''];
$errores = [];

if ($id > 0) {
    $fila = $repo->buscar($id);
    if ($fila === null) {
        http_response_code(404);
        exit('Proveedor no encontrado.');
    }
    $datos = ['nombre' => $fila['nombre'], 'telefono' => $fila['telefono'] ?? ''];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $datos['nombre'] = trim($_POST['nombre'] ?? '');
    $datos['telefono'] = trim($_POST['telefono'] ?? '');
    $errores = ProveedorRepositorio::validar($datos['nombre'], $datos['telefono']);
    if (!$errores) {
        $telefono = $datos['telefono'] === '' ? null : $datos['telefono'];
        if ($id > 0) {
            $repo->actualizar($id, $datos['nombre'], $telefono);
            redirigir('proveedores.php?msg=actualizado');
        }
        $repo->crear($datos['nombre'], $telefono);
        redirigir('proveedores.php?msg=creado');
    }
}

$titulo = $id > 0 ? 'Editar proveedor' : 'Nuevo proveedor';
require __DIR__ . '/vistas/encabezado.php';
?>
<h1 class="h3 mb-3"><?= e($titulo) ?></h1>
<form method="post" class="card card-body" style="max-width: 32rem" novalidate>
  <div class="mb-3">
    <label class="form-label" for="nombre">Nombre</label>
    <input class="form-control <?= isset($errores['nombre']) ? 'is-invalid' : '' ?>"
           id="nombre" name="nombre" value="<?= e($datos['nombre']) ?>" maxlength="80" required>
    <div class="invalid-feedback"><?= e($errores['nombre'] ?? '') ?></div>
  </div>
  <div class="mb-3">
    <label class="form-label" for="telefono">Teléfono (opcional)</label>
    <input class="form-control <?= isset($errores['telefono']) ? 'is-invalid' : '' ?>"
           id="telefono" name="telefono" value="<?= e($datos['telefono']) ?>" maxlength="8">
    <div class="invalid-feedback"><?= e($errores['telefono'] ?? '') ?></div>
  </div>
  <div>
    <button class="btn btn-primary">Guardar</button>
    <a class="btn btn-link" href="proveedores.php">Cancelar</a>
  </div>
</form>
<?php require __DIR__ . '/vistas/pie.php'; ?>
