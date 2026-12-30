<?php
/** @var string $titulo */
$usuarioActual = Auth::usuario();
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titulo) ?> - Tienda Don Pepe</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-success mb-4">
    <div class="container">
        <a class="navbar-brand" href="index.php">Tienda Don Pepe</a>
        <?php if ($usuarioActual !== null): ?>
            <div class="navbar-nav me-auto">
                <a class="nav-link" href="index.php">Productos</a>
                <?php if (Auth::tieneRol('administrador')): ?>
                    <a class="nav-link" href="producto_form.php">Nuevo producto</a>
                <?php endif; ?>
                <?php if (Auth::tieneRol('administrador', 'inventario')): ?>
                    <a class="nav-link" href="movimiento.php">Registrar movimiento</a>
                    <a class="nav-link" href="movimientos.php">Movimientos</a>
                    <a class="nav-link" href="reporte_stock.php">Stock por categoría</a>
                <?php endif; ?>
            </div>
            <span class="navbar-text text-white me-3"><?= e($usuarioActual['nombre']) ?> (<?= e($usuarioActual['rol']) ?>)</span>
            <form method="post" action="salir.php">
                <?= Csrf::campo() ?>
                <button type="submit" class="btn btn-sm btn-light">Salir</button>
            </form>
        <?php endif; ?>
    </div>
</nav>
<main class="container">
<?php if ($aviso = tomarAviso()): ?>
    <div class="alert alert-success" role="alert"><?= e($aviso) ?></div>
<?php endif; ?>
<h1 class="h3 mb-3"><?= e($titulo) ?></h1>
