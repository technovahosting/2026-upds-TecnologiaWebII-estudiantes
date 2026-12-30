<?php
// ¡VULNERABLE A PROPÓSITO! Solo para la práctica de la Guía 5 en su propio equipo.
// Concatena el texto del usuario en el SQL (inyección SQL) y lo muestra sin escapar (XSS).
// Bórrelo de su proyecto al terminar la guía.
require __DIR__ . '/../inicio.php';

if (!in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1', '::1'], true)) {
    http_response_code(403);
    exit('Solo disponible desde el propio equipo.');
}

$q = $_GET['q'] ?? '';
$sql = "SELECT codigo, nombre, precio FROM productos WHERE nombre LIKE '%$q%'";
$filas = Conexion::obtener()->query($sql)->fetchAll();
?>
<!doctype html>
<html lang="es"><head><meta charset="utf-8"><title>Búsqueda insegura</title></head>
<body>
<h1>Búsqueda insegura</h1>
<form><input name="q" size="60" value=""> <button>Buscar</button></form>
<p>Resultados para: <?= $q ?></p>
<p><small>SQL ejecutado: <code><?= htmlspecialchars($sql) ?></code></small></p>
<table border="1" cellpadding="4">
  <tr><th>Código</th><th>Nombre</th><th>Precio</th></tr>
  <?php foreach ($filas as $f): ?>
    <tr><td><?= $f['codigo'] ?></td><td><?= $f['nombre'] ?></td><td><?= $f['precio'] ?></td></tr>
  <?php endforeach; ?>
</table>
</body></html>
