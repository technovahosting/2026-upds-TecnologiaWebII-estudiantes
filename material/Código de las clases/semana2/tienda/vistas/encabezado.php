<?php /** @var string $titulo */ ?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titulo) ?> - Tienda Don Pepe</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand navbar-dark bg-success mb-4">
    <div class="container">
        <a class="navbar-brand" href="index.php">Tienda Don Pepe</a>
        <div class="navbar-nav">
            <a class="nav-link" href="index.php">Productos</a>
            <a class="nav-link" href="movimiento.php">Registrar movimiento</a>
            <a class="nav-link" href="movimientos.php">Historial</a>
        </div>
    </div>
</nav>
<main class="container">
<?php if ($aviso = tomarAviso()): ?>
    <div class="alert alert-success" role="alert"><?= e($aviso) ?></div>
<?php endif; ?>
<h1 class="h3 mb-3"><?= e($titulo) ?></h1>
