<?php
// Lista de proveedores (la R de CRUD).
require __DIR__ . '/inicio.php';
$u = Auth::exigir(['administrador', 'inventario']);

$repo = new ProveedorRepositorio(Conexion::obtener());
$proveedores = $repo->todos();
$mensajes = [
    'creado'      => ['success', 'Proveedor registrado.'],
    'actualizado' => ['success', 'Proveedor actualizado.'],
    'eliminado'   => ['success', 'Proveedor eliminado.'],
    'en-uso'      => ['warning', 'No se puede eliminar: el proveedor tiene productos registrados.'],
];
$msg = $mensajes[$_GET['msg'] ?? ''] ?? null;

$titulo = 'Proveedores';
require __DIR__ . '/vistas/encabezado.php';
?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="h3">Proveedores</h1>
  <a class="btn btn-primary" href="proveedor-form.php">Nuevo proveedor</a>
</div>
<?php if ($msg): ?>
  <div class="alert alert-<?= $msg[0] ?>"><?= e($msg[1]) ?></div>
<?php endif; ?>
<table class="table table-striped bg-white">
  <thead><tr><th>Nombre</th><th>Teléfono</th><th class="text-end">Productos</th><th></th></tr></thead>
  <tbody>
  <?php foreach ($proveedores as $p): ?>
    <tr>
      <td><?= e($p['nombre']) ?></td>
      <td><?= e($p['telefono'] ?? '—') ?></td>
      <td class="text-end"><?= (int) $p['productos'] ?></td>
      <td class="text-end">
        <a class="btn btn-sm btn-outline-secondary" href="proveedor-form.php?id=<?= (int) $p['id'] ?>">Editar</a>
        <?php if ($u['rol'] === 'administrador'): ?>
        <form class="d-inline" method="post" action="proveedor-eliminar.php"
              data-pregunta="¿Eliminar a <?= e($p['nombre']) ?>?" onsubmit="return confirm(this.dataset.pregunta)">
          <input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
          <button class="btn btn-sm btn-outline-danger">Eliminar</button>
        </form>
        <?php endif; ?>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
<p class="text-muted">Total: <?= count($proveedores) ?> proveedores.</p>
<?php require __DIR__ . '/vistas/pie.php'; ?>
