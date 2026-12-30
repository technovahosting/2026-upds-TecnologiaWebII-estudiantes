<?php
require __DIR__ . '/datos.php';
require __DIR__ . '/funciones.php';

// Filtros que llegan por GET desde el formulario de búsqueda (index.php?q=leche&categoria=3)
$q = trim($_GET['q'] ?? '');
$categoriaId = (int) ($_GET['categoria'] ?? 0);

$lista = buscarProductos($productos, $q, $categoriaId);
usort($lista, fn(array $a, array $b): int => strcmp($a['nombre'], $b['nombre']));

$totalInventario = array_sum(array_map('valorInventario', $lista));
$conStockBajo = count(array_filter($lista, fn(array $p): bool => $p['stock'] <= STOCK_MINIMO));

$titulo = 'Productos';
include __DIR__ . '/vistas/encabezado.php';
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Productos</h1>
    <a href="registrar.php" class="btn btn-success">Registrar producto</a>
</div>

<form method="get" class="row g-2 mb-3">
    <div class="col-md-6">
        <label for="q" class="visually-hidden">Buscar</label>
        <input type="search" id="q" name="q" value="<?= e($q) ?>" class="form-control"
               placeholder="Buscar por código o nombre">
    </div>
    <div class="col-md-4">
        <label for="categoria" class="visually-hidden">Categoría</label>
        <select id="categoria" name="categoria" class="form-select">
            <option value="0">Todas las categorías</option>
            <?php foreach ($categorias as $id => $nombre): ?>
                <option value="<?= $id ?>" <?= $id === $categoriaId ? 'selected' : '' ?>><?= e($nombre) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-md-2 d-grid">
        <button type="submit" class="btn btn-outline-success">Buscar</button>
    </div>
</form>

<?php if (count($lista) === 0): ?>
    <p class="text-muted">
        No hay productos que coincidan con la búsqueda.
        <a href="index.php">Ver todos los productos</a>.
    </p>
<?php else: ?>
    <div class="table-responsive">
        <table class="table table-striped align-middle">
            <thead>
            <tr>
                <th>Foto</th>
                <th>Código</th>
                <th>Nombre</th>
                <th>Categoría</th>
                <th class="text-end">Precio</th>
                <th class="text-end">Stock</th>
                <th>Vence</th>
                <th class="text-end">Valor</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($lista as $p): ?>
                <?php $foto = rutaFoto($p['codigo']); ?>
                <tr>
                    <td>
                        <?php if ($foto): ?>
                            <img src="<?= e($foto) ?>?v=<?= filemtime(__DIR__ . '/' . $foto) ?>"
                                 alt="Foto de <?= e($p['nombre']) ?>" width="48" height="48"
                                 class="rounded object-fit-cover">
                        <?php else: ?>
                            <span class="text-muted small">Sin foto</span>
                        <?php endif; ?>
                    </td>
                    <td><?= e($p['codigo']) ?></td>
                    <td><a href="producto.php?codigo=<?= urlencode($p['codigo']) ?>"><?= e($p['nombre']) ?></a></td>
                    <td><?= e($categorias[$p['categoria_id']]) ?></td>
                    <td class="text-end"><?= bs($p['precio']) ?></td>
                    <td class="text-end"><?= $p['stock'] ?> <?= etiquetaStock($p['stock']) ?></td>
                    <td>
                        <?= fecha($p['vence']) ?>
                        <?php if (estaVencido($p['vence'])): ?>
                            <span class="badge text-bg-dark">Vencido</span>
                        <?php endif; ?>
                    </td>
                    <td class="text-end"><?= bs(valorInventario($p)) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
            <tfoot>
            <tr class="fw-bold">
                <td colspan="7">
                    <?= count($lista) ?> productos · <?= $conStockBajo ?> con stock bajo o sin stock
                </td>
                <td class="text-end"><?= bs($totalInventario) ?></td>
            </tr>
            </tfoot>
        </table>
    </div>
<?php endif; ?>
<?php include __DIR__ . '/vistas/pie.php'; ?>
