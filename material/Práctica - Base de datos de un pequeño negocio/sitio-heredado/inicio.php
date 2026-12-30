<?php
session_start();
if (!isset($_SESSION['id'])) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>Inicio</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-4">
  <h1 class="h4">Bienvenido, <?= $_SESSION['nombre'] ?> (<?= $_SESSION['rol'] ?>)</h1>
  <ul>
    <li><a href="reporte.php">Reporte de ventas</a></li>
    <li><a href="salir.php">Salir</a></li>
  </ul>
</div>
</body>
</html>
