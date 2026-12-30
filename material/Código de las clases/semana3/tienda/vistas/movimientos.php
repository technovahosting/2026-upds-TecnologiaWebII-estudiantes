<?php
/** @var array $movimientos filas del reporte */
/** @var string $desde */
/** @var string $hasta */
/** @var string $tipo */
/** @var int $entradas */
/** @var int $salidas */
?>
<form method="get" class="row g-2 align-items-end mb-3">
    <div class="col-auto">
        <label for="desde" class="form-label">Desde</label>
        <input id="desde" name="desde" type="date" class="form-control" value="<?= e($desde) ?>">
    </div>
    <div class="col-auto">
        <label for="hasta" class="form-label">Hasta</label>
        <input id="hasta" name="hasta" type="date" class="form-control" value="<?= e($hasta) ?>">
    </div>
    <div class="col-auto">
        <label for="tipo" class="form-label">Tipo</label>
        <select id="tipo" name="tipo" class="form-select">
            <option value="">Entradas y salidas</option>
            <option value="entrada" <?= $tipo === 'entrada' ? 'selected' : '' ?>>Solo entradas</option>
            <option value="salida" <?= $tipo === 'salida' ? 'selected' : '' ?>>Solo salidas</option>
        </select>
    </div>
    <div class="col-auto">
        <button type="submit" class="btn btn-success">Filtrar</button>
    </div>
</form>

<?php if (count($movimientos) === 0): ?>
    <p class="text-muted">No hay movimientos entre <?= e($desde) ?> y <?= e($hasta) ?>.</p>
<?php else: ?>
<div class="table-responsive">
    <table class="table table-sm table-striped">
        <thead>
        <tr><th>Fecha</th><th>Tipo</th><th>Producto</th><th class="text-end">Cantidad</th><th>Registrado por</th></tr>
        </thead>
        <tbody>
        <?php foreach ($movimientos as $m): ?>
            <tr>
                <td><?= e((new DateTimeImmutable($m['fecha']))->format('d/m/Y H:i')) ?></td>
                <td><?= $m['tipo'] === 'entrada' ? 'Entrada' : 'Salida' ?></td>
                <td><?= e($m['codigo'] . ' - ' . $m['producto']) ?></td>
                <td class="text-end"><?= e($m['cantidad']) ?></td>
                <td><?= e($m['usuario']) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
<p class="fw-bold">
    Movimientos: <?= e(count($movimientos)) ?>.
    Unidades que entraron: <?= e($entradas) ?>.
    Unidades que salieron: <?= e($salidas) ?>.
</p>
<?php endif; ?>
