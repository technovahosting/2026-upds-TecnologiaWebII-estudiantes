<?php
/** @var array $filas */
/** @var int $totalProductos */
/** @var int $totalUnidades */
?>
<p class="text-muted">Stock bajo: menos de <?= e(Producto::STOCK_MINIMO) ?> unidades.</p>
<div class="table-responsive col-lg-8">
    <table class="table table-striped">
        <thead>
        <tr>
            <th>Categoría</th>
            <th class="text-end">Productos</th>
            <th class="text-end">Unidades en stock</th>
            <th class="text-end">Con stock bajo</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($filas as $fila): ?>
            <tr>
                <td><?= e($fila['categoria']) ?></td>
                <td class="text-end"><?= e($fila['productos']) ?></td>
                <td class="text-end"><?= e($fila['unidades']) ?></td>
                <td class="text-end">
                    <?php if ($fila['stock_bajo'] > 0): ?>
                        <span class="badge text-bg-warning"><?= e($fila['stock_bajo']) ?></span>
                    <?php else: ?>
                        0
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
        <tfoot>
        <tr class="fw-bold">
            <td>Total</td>
            <td class="text-end"><?= e($totalProductos) ?></td>
            <td class="text-end"><?= e($totalUnidades) ?></td>
            <td></td>
        </tr>
        </tfoot>
    </table>
</div>
