<?php
/** @var array $valores lo que se muestra en cada campo */
/** @var ?string $error */
/** @var bool $esNuevo */
/** @var Categoria[] $categorias */
/** @var Proveedor[] $proveedores */
?>
<?php if ($error): ?>
    <div class="alert alert-danger" role="alert"><?= e($error) ?></div>
<?php endif; ?>
<form method="post" class="row g-3 col-lg-8">
    <?= Csrf::campo() ?>
    <div class="col-md-4">
        <label for="codigo" class="form-label">Código</label>
        <input id="codigo" name="codigo" class="form-control" maxlength="20" value="<?= e($valores['codigo']) ?>" autofocus>
    </div>
    <div class="col-md-8">
        <label for="nombre" class="form-label">Nombre</label>
        <input id="nombre" name="nombre" class="form-control" maxlength="100" value="<?= e($valores['nombre']) ?>">
    </div>
    <div class="col-md-6">
        <label for="categoria_id" class="form-label">Categoría</label>
        <select id="categoria_id" name="categoria_id" class="form-select">
            <option value="">Elija una categoría</option>
            <?php foreach ($categorias as $c): ?>
                <option value="<?= e($c->getId()) ?>" <?= $valores['categoria_id'] === (string) $c->getId() ? 'selected' : '' ?>><?= e($c->getNombre()) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-md-6">
        <label for="proveedor_id" class="form-label">Proveedor (opcional)</label>
        <select id="proveedor_id" name="proveedor_id" class="form-select">
            <option value="">Sin proveedor</option>
            <?php foreach ($proveedores as $p): ?>
                <option value="<?= e($p->getId()) ?>" <?= $valores['proveedor_id'] === (string) $p->getId() ? 'selected' : '' ?>><?= e($p->getNombre()) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-md-4">
        <label for="precio" class="form-label">Precio (Bs)</label>
        <input id="precio" name="precio" type="number" step="0.01" min="0.01" class="form-control" value="<?= e($valores['precio']) ?>">
    </div>
    <div class="col-md-4">
        <label for="stock" class="form-label">Stock</label>
        <?php if ($esNuevo): ?>
            <input id="stock" name="stock" type="number" step="1" min="0" class="form-control" value="<?= e($valores['stock']) ?>">
        <?php else: ?>
            <input id="stock" class="form-control" value="<?= e($valores['stock']) ?>" disabled>
            <div class="form-text">El stock cambia con las entradas y salidas.</div>
        <?php endif; ?>
    </div>
    <div class="col-md-4">
        <label for="vence" class="form-label">Vence (solo perecederos)</label>
        <input id="vence" name="vence" type="date" class="form-control" value="<?= e($valores['vence']) ?>">
    </div>
    <div class="col-12">
        <button type="submit" class="btn btn-success">Guardar</button>
        <a href="index.php" class="btn btn-outline-secondary">Cancelar</a>
    </div>
</form>
