<?php
// Búsqueda SEGURA de productos: consulta preparada y salida escapada.
require __DIR__ . '/inicio.php';
Auth::exigir();

$q = trim($_GET['q'] ?? '');
$st = Conexion::obtener()->prepare(
    'SELECT codigo, nombre, precio FROM productos WHERE nombre LIKE ? OR codigo = ? ORDER BY nombre'
);
$st->execute(['%' . $q . '%', $q]);
$filas = $st->fetchAll();

$titulo = 'Buscar productos';
require __DIR__ . '/vistas/encabezado.php';
?>
<form class="d-flex gap-2 mb-3" style="max-width: 30rem">
  <input class="form-control" name="q" value="<?= e($q) ?>" placeholder="Nombre o código">
  <button class="btn btn-primary">Buscar</button>
</form>
<p>Resultados para: <strong><?= e($q) ?></strong></p>
<table class="table bg-white">
  <thead><tr><th>Código</th><th>Nombre</th><th class="text-end">Precio</th></tr></thead>
  <tbody>
  <?php foreach ($filas as $f): ?>
    <tr><td><?= e($f['codigo']) ?></td><td><?= e($f['nombre']) ?></td><td class="text-end"><?= e($f['precio']) ?></td></tr>
  <?php endforeach; ?>
  </tbody>
</table>
<?php require __DIR__ . '/vistas/pie.php'; ?>
