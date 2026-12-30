<?php
// Guía 7: página de la aplicación PHP que trabaja con el servicio TiendaApi por AJAX (fetch).
// La página no consulta la base de datos: todos los datos llegan del servicio en formato JSON.
$apiUrl = 'http://localhost:5080/api'; // dirección del servicio (Guías 6 y 7)
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Productos (AJAX) - Tienda Don Pepe</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-dark bg-primary mb-4">
  <div class="container">
    <span class="navbar-brand">Tienda Don Pepe · Productos</span>
    <span class="navbar-text text-white d-none" id="quien">
      <span id="quien-nombre"></span>
      <button class="btn btn-sm btn-light ms-2" id="btn-salir">Salir</button>
    </span>
  </div>
</nav>
<main class="container">
  <div class="alert d-none" id="mensaje"></div>

  <!-- 1. Ingreso: pide el token al servicio -->
  <form class="card card-body mx-auto" style="max-width: 22rem" id="form-login">
    <h1 class="h5 mb-3">Ingresar al servicio</h1>
    <input class="form-control mb-2" id="usuario" placeholder="Usuario" autocomplete="username" required>
    <input class="form-control mb-3" id="clave" type="password" placeholder="Contraseña" autocomplete="current-password" required>
    <button class="btn btn-primary w-100" id="btn-ingresar">Ingresar</button>
  </form>

  <!-- 2. Productos: se cargan sin recargar la página -->
  <section class="d-none" id="zona-app">
    <input class="form-control mb-3" id="buscar" placeholder="Escriba para buscar por nombre o código..." style="max-width: 28rem">
    <table class="table table-striped bg-white">
      <thead><tr><th>Código</th><th>Nombre</th><th>Categoría</th><th class="text-end">Precio</th><th class="text-end">Stock</th><th></th></tr></thead>
      <tbody id="filas"></tbody>
    </table>

    <form class="card card-body d-none" id="form-nuevo">
      <h2 class="h6">Nuevo producto</h2>
      <div class="row g-2">
        <div class="col-md-2"><input class="form-control" id="n-codigo" placeholder="Código" required></div>
        <div class="col-md-3"><input class="form-control" id="n-nombre" placeholder="Nombre" required></div>
        <div class="col-md-2"><select class="form-select" id="n-categoria"></select></div>
        <div class="col-md-2"><input class="form-control" id="n-precio" type="number" step="0.01" min="0.01" placeholder="Precio" required></div>
        <div class="col-md-1"><input class="form-control" id="n-stock" type="number" min="0" placeholder="Stock" required></div>
        <div class="col-md-2"><button class="btn btn-success w-100" id="btn-guardar">Guardar</button></div>
      </div>
    </form>
  </section>
</main>
<script>const API_URL = <?= json_encode($apiUrl) ?>;</script>
<script src="js/productos-api.js"></script>
</body>
</html>
