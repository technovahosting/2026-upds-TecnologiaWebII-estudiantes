<?php
// Guía 1: primer script PHP de la Tienda Don Pepe.
date_default_timezone_set('America/La_Paz');

$negocio = 'Tienda Don Pepe';
$productos = [
    'Arroz grano largo 1 kg' => 9.50,
    'Aceite vegetal 900 ml'  => 16.00,
    'Leche entera 1 L'       => 7.50,
];
$total = array_sum($productos);
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title><?= htmlspecialchars($negocio) ?></title>
</head>
<body>
  <h1>Bienvenido a <?= htmlspecialchars($negocio) ?></h1>
  <p>Hora del servidor: <?= date('d/m/Y H:i') ?> · PHP <?= PHP_VERSION ?></p>
  <ul>
    <?php foreach ($productos as $nombre => $precio): ?>
      <li><?= htmlspecialchars($nombre) ?>: Bs <?= number_format($precio, 2) ?></li>
    <?php endforeach; ?>
  </ul>
  <p><strong>Una unidad de cada uno cuesta Bs <?= number_format($total, 2) ?></strong></p>
</body>
</html>
