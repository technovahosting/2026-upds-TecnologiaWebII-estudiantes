<?php
// Encabezado común: se incluye al inicio de cada página.
// La página define $titulo antes de incluirlo.
$titulo = $titulo ?? 'Tienda Don Pepe';
$paginaActual = basename($_SERVER['SCRIPT_NAME']);
$menu = [
    'index.php'     => 'Productos',
    'registrar.php' => 'Registrar producto',
    'precios.php'   => 'Lista de precios',
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titulo) ?> | Tienda Don Pepe</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body>
<nav class="navbar navbar-expand-md navbar-dark bg-success mb-4">
    <div class="container">
        <a class="navbar-brand" href="index.php">Tienda Don Pepe</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu"
                aria-controls="menu" aria-expanded="false" aria-label="Abrir el menú">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav">
                <?php foreach ($menu as $archivo => $texto): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= $archivo === $paginaActual ? 'active' : '' ?>"
                           href="<?= $archivo ?>"><?= $texto ?></a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</nav>
<main class="container">
