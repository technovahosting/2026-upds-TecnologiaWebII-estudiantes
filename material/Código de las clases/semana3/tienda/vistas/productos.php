<?php
/** @var Producto[] $productos */
/** @var float $valorTotal */
$colores = ['Disponible' => 'success', 'Stock bajo' => 'warning', 'Sin stock' => 'secondary',
            'Por vencer' => 'warning', 'Vencido' => 'danger'];
?>
<?php if (Auth::tieneRol('administrador')): ?>
    <p><a class="btn btn-success" href="producto_form.php">Nuevo producto</a></p>
<?php endif; ?>
<?php if (count($productos) === 0): ?>
    <p class="text-muted">Todavía no hay productos registrados. Use «Nuevo producto» para registrar el primero.</p>
<?php else: ?>
<div class="table-responsive">
    <table class="table table-striped align-middle">
        <thead>
        <tr>
            <th>Código</th><th>Producto</th><th>Categoría</th><th>Proveedor</th>
            <th class="text-end">Precio</th><th class="text-end">Stock</th><th class="text-end">Valor</th>
            <th>Vence</th><th>Estado</th><th><span class="visually-hidden">Acciones</span></th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($productos as $p): ?>
            <?php $estado = $p->estado(); ?>
            <tr>
                <td><?= e($p->getCodigo()) ?></td>
                <td><?= e($p->getNombre()) ?></td>
                <td><?= e($p->getCategoria()->getNombre()) ?></td>
                <td><?= e($p->getProveedor()?->getNombre() ?? '-') ?></td>
                <td class="text-end"><?= bs($p->getPrecio()) ?></td>
                <td class="text-end"><?= e($p->getStock()) ?></td>
                <td class="text-end"><?= bs($p->valorInventario()) ?></td>
                <td><?= $p instanceof ProductoPerecedero ? e($p->getVence()->format('d/m/Y')) : '-' ?></td>
                <td><span class="badge text-bg-<?= $colores[$estado] ?>"><?= e($estado) ?></span></td>
                <td class="text-nowrap">
                    <?php if (Auth::tieneRol('administrador')): ?>
                        <a class="btn btn-sm btn-outline-primary" href="producto_form.php?id=<?= e($p->getId()) ?>">Editar</a>
                        <a class="btn btn-sm btn-outline-danger" href="producto_eliminar.php?id=<?= e($p->getId()) ?>">Eliminar</a>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
        <tfoot>
        <tr class="fw-bold">
            <td colspan="6">Valor total del inventario</td>
            <td class="text-end"><?= bs($valorTotal) ?></td>
            <td colspan="3"></td>
        </tr>
        </tfoot>
    </table>
</div>
<?php endif; ?>
