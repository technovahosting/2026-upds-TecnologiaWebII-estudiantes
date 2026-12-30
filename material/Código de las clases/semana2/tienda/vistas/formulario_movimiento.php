<?php
/** @var Producto[] $productos */
/** @var array $valores lo que escribió el usuario */
/** @var ?string $error */
?>
<?php if ($error): ?>
    <div class="alert alert-danger" role="alert"><?= e($error) ?></div>
<?php endif; ?>
<div class="row">
    <div class="col-md-6">
        <form method="post" action="movimiento.php">
            <div class="mb-3">
                <label for="tipo" class="form-label">Tipo de movimiento</label>
                <select id="tipo" name="tipo" class="form-select">
                    <option value="entrada" <?= $valores['tipo'] === 'entrada' ? 'selected' : '' ?>>Entrada (compra o devolución)</option>
                    <option value="salida" <?= $valores['tipo'] === 'salida' ? 'selected' : '' ?>>Salida (venta, merma o vencimiento)</option>
                </select>
            </div>
            <div class="mb-3">
                <label for="codigo" class="form-label">Producto</label>
                <select id="codigo" name="codigo" class="form-select">
                    <option value="">Elija un producto</option>
                    <?php foreach ($productos as $p): ?>
                        <option value="<?= e($p->getCodigo()) ?>" <?= $valores['codigo'] === $p->getCodigo() ? 'selected' : '' ?>>
                            <?= e($p->getCodigo() . ' - ' . $p->getNombre() . ' (stock: ' . $p->getStock() . ')') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="mb-3">
                <label for="cantidad" class="form-label">Cantidad</label>
                <input id="cantidad" name="cantidad" type="number" min="1" class="form-control" value="<?= e($valores['cantidad']) ?>">
            </div>
            <div class="mb-3">
                <label for="usuario" class="form-label">Registrado por</label>
                <input id="usuario" name="usuario" class="form-control" maxlength="50" value="<?= e($valores['usuario']) ?>">
            </div>
            <button type="submit" class="btn btn-success">Registrar</button>
            <a href="index.php" class="btn btn-outline-secondary">Cancelar</a>
        </form>
    </div>
</div>
