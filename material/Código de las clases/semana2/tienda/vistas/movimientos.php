<?php
/** @var Movimiento[] $movimientos */
/** @var int $entradas */
/** @var int $salidas */
?>
<p>Unidades que entraron: <strong><?= e($entradas) ?></strong>. Unidades que salieron: <strong><?= e($salidas) ?></strong>.</p>
<?php if (count($movimientos) === 0): ?>
    <p class="text-muted">Todavía no hay movimientos. Use «Registrar movimiento» para agregar el primero.</p>
<?php else: ?>
<div class="table-responsive">
    <table class="table table-sm table-striped">
        <thead>
        <tr><th>Fecha</th><th>Tipo</th><th>Producto</th><th class="text-end">Cantidad</th><th class="text-end">Importe</th><th>Registrado por</th></tr>
        </thead>
        <tbody>
        <?php foreach ($movimientos as $m): ?>
            <tr>
                <td><?= e($m->getFecha()->format('d/m/Y H:i')) ?></td>
                <td><?= $m->tipo() === 'entrada' ? 'Entrada' : 'Salida' ?></td>
                <td><?= e($m->getProducto()->getNombre()) ?></td>
                <td class="text-end"><?= e($m->getCantidad()) ?></td>
                <td class="text-end"><?= bs($m->importe()) ?></td>
                <td><?= e($m->getUsuario()) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php endif; ?>
