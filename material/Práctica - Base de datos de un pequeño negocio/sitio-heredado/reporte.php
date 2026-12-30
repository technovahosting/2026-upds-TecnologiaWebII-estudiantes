<?php
// Reporte de ventas por fechas y por vendedor
require 'conexion.php';

$desde = $_GET['desde'] ?? '2027-01-01';
$hasta = $_GET['hasta'] ?? '2027-01-20';
$vendedor = $_GET['vendedor'] ?? '';

$sql = "SELECT v.id, v.fecha, c.nombre AS cliente, u.nombre AS vendedor, v.total
        FROM ventas v
        JOIN usuarios u ON u.id = v.usuario_id
        LEFT JOIN clientes c ON c.id = v.cliente_id
        WHERE v.fecha BETWEEN '$desde' AND '$hasta 23:59:59'";
if ($vendedor != '') {
    $sql .= " AND v.usuario_id = $vendedor";
}
$sql .= " ORDER BY v.fecha";

$filas = $pdo->query($sql)->fetchAll();
$vendedores = $pdo->query("SELECT id, nombre FROM usuarios WHERE rol = 'vendedor'")->fetchAll();
$total = 0;
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>Reporte de ventas</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-4">
  <h1 class="h4">Reporte de ventas del <?= $desde ?> al <?= $hasta ?></h1>
  <form class="row g-2 mb-3">
    <div class="col"><input class="form-control" type="date" name="desde" value="<?= $desde ?>"></div>
    <div class="col"><input class="form-control" type="date" name="hasta" value="<?= $hasta ?>"></div>
    <div class="col">
      <select class="form-select" name="vendedor">
        <option value="">Todos los vendedores</option>
        <?php foreach ($vendedores as $ve) { ?>
          <option value="<?= $ve['id'] ?>"><?= $ve['nombre'] ?></option>
        <?php } ?>
      </select>
    </div>
    <div class="col"><button class="btn btn-primary">Ver</button></div>
  </form>
  <table class="table table-sm table-striped">
    <tr><th>N.º</th><th>Fecha</th><th>Cliente</th><th>Vendedor</th><th class="text-end">Total (Bs)</th></tr>
    <?php foreach ($filas as $f) { $total = $total + $f['total']; ?>
      <tr>
        <td><?= $f['id'] ?></td>
        <td><?= $f['fecha'] ?></td>
        <td><?= $f['cliente'] ?></td>
        <td><?= $f['vendedor'] ?></td>
        <td class="text-end"><?= $f['total'] ?></td>
      </tr>
    <?php } ?>
    <tr><th colspan="4">Total vendido (<?= count($filas) ?> ventas)</th><th class="text-end"><?= $total ?></th></tr>
  </table>
  <a href="inicio.php">Volver</a>
</div>
</body>
</html>
