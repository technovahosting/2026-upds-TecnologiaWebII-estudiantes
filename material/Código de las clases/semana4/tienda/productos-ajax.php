<?php
require __DIR__ . '/api-config.php';
// Si copia esta página en la tienda de la semana 3, puede exigir también la sesión de PHP:
// require __DIR__ . '/inicio.php';
// Auth::exigirLogin();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="api-url" content="<?= htmlspecialchars(API_URL) ?>">
    <title>Productos (AJAX) - Tienda Don Pepe</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<main class="container py-4">
    <h1 class="h3 mb-3">Tienda Don Pepe · Productos</h1>

    <div id="aviso" class="alert d-none" role="status"></div>

    <!-- Inicio de sesión en el servicio (clase 19) -->
    <section id="zonaLogin" class="card mx-auto d-none" style="max-width: 24rem;">
        <div class="card-body">
            <h2 class="h5">Iniciar sesión en el servicio</h2>
            <form id="formLogin">
                <div class="mb-3">
                    <label for="usuario" class="form-label">Usuario</label>
                    <input id="usuario" class="form-control" autocomplete="username" required>
                </div>
                <div class="mb-3">
                    <label for="clave" class="form-label">Contraseña</label>
                    <input id="clave" type="password" class="form-control" autocomplete="current-password" required>
                </div>
                <button class="btn btn-primary w-100">Ingresar</button>
            </form>
        </div>
    </section>

    <section id="zonaApp" class="d-none">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <span id="quien" class="text-muted"></span>
            <button id="btnSalir" class="btn btn-outline-secondary btn-sm">Cerrar sesión</button>
        </div>

        <div class="row g-4">
            <div class="col-lg-8">
                <label for="buscar" class="form-label">Buscar por nombre o código</label>
                <input id="buscar" class="form-control mb-3" list="sugerencias" placeholder="Ejemplo: leche" autocomplete="off">
                <datalist id="sugerencias"></datalist>

                <div class="table-responsive">
                    <table id="tabla" class="table table-striped align-middle">
                        <thead>
                        <tr>
                            <th>Código</th><th>Nombre</th><th>Categoría</th>
                            <th class="text-end">Precio (Bs)</th><th class="text-end">Stock</th><th>Vence</th>
                            <th><span class="visually-hidden">Acciones</span></th>
                        </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
                <p id="vacio" class="text-muted d-none">No hay productos que coincidan con la búsqueda.</p>
            </div>

            <div class="col-lg-4" id="zonaForm">
                <form id="formProducto" class="card card-body" novalidate>
                    <h2 id="tituloForm" class="h5">Nuevo producto</h2>
                    <input type="hidden" id="id">
                    <input type="hidden" id="proveedorId">
                    <div class="mb-2">
                        <label for="codigo" class="form-label">Código</label>
                        <input id="codigo" class="form-control" maxlength="20" required>
                        <div class="invalid-feedback" data-error="codigo"></div>
                    </div>
                    <div class="mb-2">
                        <label for="nombre" class="form-label">Nombre</label>
                        <input id="nombre" class="form-control" maxlength="100" required>
                        <div class="invalid-feedback" data-error="nombre"></div>
                    </div>
                    <div class="mb-2">
                        <label for="categoriaId" class="form-label">Categoría</label>
                        <select id="categoriaId" class="form-select" required>
                            <option value="">Elija una categoría</option>
                        </select>
                        <div class="invalid-feedback" data-error="categoriaId"></div>
                    </div>
                    <div class="row">
                        <div class="col-6 mb-2">
                            <label for="precio" class="form-label">Precio (Bs)</label>
                            <input id="precio" type="number" min="0.01" step="0.01" class="form-control" required>
                            <div class="invalid-feedback" data-error="precio"></div>
                        </div>
                        <div class="col-6 mb-2">
                            <label for="stock" class="form-label">Stock inicial</label>
                            <input id="stock" type="number" min="0" step="1" value="0" class="form-control">
                            <div class="invalid-feedback" data-error="stock"></div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="vence" class="form-label">Vence (opcional)</label>
                        <input id="vence" type="date" class="form-control">
                    </div>
                    <div class="d-flex gap-2">
                        <button class="btn btn-primary">Guardar</button>
                        <button type="button" id="btnCancelar" class="btn btn-outline-secondary">Cancelar</button>
                    </div>
                </form>
            </div>
        </div>
    </section>
</main>

<script src="js/api.js"></script>
<script src="js/productos.js"></script>
</body>
</html>
