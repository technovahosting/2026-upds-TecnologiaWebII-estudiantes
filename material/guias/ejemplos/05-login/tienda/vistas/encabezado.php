<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($titulo ?? 'Tienda Don Pepe') ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-dark bg-primary mb-4">
  <div class="container">
    <a class="navbar-brand" href="panel.php">Tienda Don Pepe</a>
    <?php if ($usuarioActual = Auth::usuario()): ?>
      <span class="navbar-text text-white">
        <?= e($usuarioActual['nombre']) ?> (<?= e($usuarioActual['rol']) ?>)
        <a class="btn btn-sm btn-light ms-2" href="salir.php">Salir</a>
      </span>
    <?php endif; ?>
  </div>
</nav>
<main class="container">
