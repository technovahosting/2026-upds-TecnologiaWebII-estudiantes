<?php
session_start();
require 'conexion.php';

$mensaje = '';
$negocio = $pdo->query('SELECT nombre FROM negocio LIMIT 1')->fetchColumn();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $u = $_POST['usuario'];
    $c = $_POST['clave'];

    $sql = "SELECT id, nombre, usuario, clave_hash, rol FROM usuarios WHERE usuario = '$u'";
    $fila = $pdo->query($sql)->fetch(PDO::FETCH_ASSOC);

    // algunas claves antiguas se guardaron sin cifrar: por eso también se comparan tal cual
    if ($fila && (password_verify($c, $fila['clave_hash']) || $c == $fila['clave_hash'])) {
        $_SESSION['id'] = $fila['id'];
        $_SESSION['nombre'] = $fila['nombre'];
        $_SESSION['rol'] = $fila['rol'];
        header('Location: inicio.php');
        exit;
    }
    $mensaje = 'Usuario o clave incorrectos para ' . $u;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>Ingreso - <?= $negocio ?></title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
<div class="container" style="max-width: 420px; margin-top: 60px;">
  <h1 class="h4 mb-3"><?= $negocio ?></h1>
  <form method="post" class="card card-body">
    <label class="form-label">Usuario</label>
    <input class="form-control mb-2" name="usuario">
    <label class="form-label">Clave</label>
    <input class="form-control mb-3" name="clave" type="password">
    <button class="btn btn-primary">Ingresar</button>
  </form>
  <p class="text-danger mt-3"><?= $mensaje ?></p>
</div>
</body>
</html>
