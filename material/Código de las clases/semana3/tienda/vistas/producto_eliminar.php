<?php
/** @var Producto $producto */
/** @var ?string $error */
?>
<?php if ($error): ?>
    <div class="alert alert-danger" role="alert"><?= e($error) ?></div>
<?php endif; ?>
<div class="card col-md-6">
    <div class="card-body">
        <p>¿Seguro que desea eliminar <strong><?= e($producto->getCodigo() . ' - ' . $producto->getNombre()) ?></strong>?
            Esta acción no se puede deshacer.</p>
        <form method="post">
            <?= Csrf::campo() ?>
            <button type="submit" class="btn btn-danger">Sí, eliminar</button>
            <a href="index.php" class="btn btn-outline-secondary">Cancelar</a>
        </form>
    </div>
</div>
