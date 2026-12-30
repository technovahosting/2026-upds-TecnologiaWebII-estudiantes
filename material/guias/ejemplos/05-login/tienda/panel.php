<?php
// Página de inicio después de ingresar: cada rol ve sus opciones.
require __DIR__ . '/inicio.php';
$u = Auth::exigir();

$opciones = [
    'administrador' => ['buscar.php' => 'Buscar productos', 'proveedores.php' => 'Proveedores'],
    'inventario'    => ['buscar.php' => 'Buscar productos', 'proveedores.php' => 'Proveedores'],
    'vendedor'      => ['buscar.php' => 'Buscar productos'],
];

$titulo = 'Panel';
require __DIR__ . '/vistas/encabezado.php';
?>
<h1 class="h3">Hola, <?= e($u['nombre']) ?></h1>
<p>Su rol es <strong><?= e($u['rol']) ?></strong>. Puede usar:</p>
<div class="list-group" style="max-width: 24rem">
  <?php foreach ($opciones[$u['rol']] as $url => $texto): ?>
    <a class="list-group-item list-group-item-action" href="<?= e($url) ?>"><?= e($texto) ?></a>
  <?php endforeach; ?>
</div>
<?php require __DIR__ . '/vistas/pie.php'; ?>
