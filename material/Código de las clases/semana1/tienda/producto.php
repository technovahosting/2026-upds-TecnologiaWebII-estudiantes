<?php
require __DIR__ . '/datos.php';
require __DIR__ . '/funciones.php';

$codigo = $_GET['codigo'] ?? '';
$producto = buscarPorCodigo($productos, $codigo);

if ($producto === null) {
    http_response_code(404);
    $titulo = 'Producto no encontrado';
    include __DIR__ . '/vistas/encabezado.php';
    echo '<p class="alert alert-warning">No existe un producto con el código ' . e($codigo) . '.</p>';
    echo '<a href="index.php" class="btn btn-outline-secondary">Volver al listado</a>';
    include __DIR__ . '/vistas/pie.php';
    exit;
}

$errorFoto = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $errorFoto = validarFoto($_FILES['foto'] ?? null);
    if ($errorFoto === '') {
        if (guardarFoto($_FILES['foto'], $producto['codigo'])) {
            // Patrón PRG (Post/Redirect/Get): al recargar la página no se vuelve a enviar el archivo.
            header('Location: producto.php?codigo=' . urlencode($producto['codigo']) . '&foto=ok');
            exit;
        }
        $errorFoto = 'No se pudo guardar la imagen en la carpeta fotos.';
    }
}

$foto = rutaFoto($producto['codigo']);
$titulo = $producto['nombre'];
include __DIR__ . '/vistas/encabezado.php';
?>
<h1 class="h3"><?= e($producto['nombre']) ?></h1>

<?php if (($_GET['foto'] ?? '') === 'ok'): ?>
    <div class="alert alert-success" role="alert">Foto guardada correctamente.</div>
<?php endif; ?>

<div class="row g-4">
    <div class="col-md-4">
        <?php if ($foto): ?>
            <img src="<?= e($foto) ?>?v=<?= filemtime(__DIR__ . '/' . $foto) ?>"
                 alt="Foto de <?= e($producto['nombre']) ?>" class="img-fluid rounded border">
        <?php else: ?>
            <div class="border rounded text-muted text-center p-5">Este producto todavía no tiene foto.</div>
        <?php endif; ?>

        <form method="post" enctype="multipart/form-data" class="mt-3">
            <input type="hidden" name="MAX_FILE_SIZE" value="<?= FOTO_TAMANO_MAXIMO ?>">
            <label for="foto" class="form-label">Subir o cambiar la foto (JPG, PNG o WEBP, hasta 2 MB)</label>
            <input type="file" id="foto" name="foto" accept="image/jpeg,image/png,image/webp"
                   class="form-control <?= $errorFoto ? 'is-invalid' : '' ?>" required>
            <div class="invalid-feedback"><?= e($errorFoto) ?></div>
            <button type="submit" class="btn btn-success mt-2">Subir foto</button>
        </form>
    </div>
    <div class="col-md-8">
        <dl class="row">
            <dt class="col-sm-4">Código</dt>
            <dd class="col-sm-8"><?= e($producto['codigo']) ?></dd>
            <dt class="col-sm-4">Categoría</dt>
            <dd class="col-sm-8"><?= e($categorias[$producto['categoria_id']]) ?></dd>
            <dt class="col-sm-4">Precio</dt>
            <dd class="col-sm-8"><?= bs($producto['precio']) ?></dd>
            <dt class="col-sm-4">Stock</dt>
            <dd class="col-sm-8"><?= $producto['stock'] ?> <?= etiquetaStock($producto['stock']) ?></dd>
            <dt class="col-sm-4">Vence</dt>
            <dd class="col-sm-8">
                <?= fecha($producto['vence']) ?>
                <?php if (estaVencido($producto['vence'])): ?>
                    <span class="badge text-bg-dark">Vencido</span>
                <?php endif; ?>
            </dd>
            <dt class="col-sm-4">Valor del inventario</dt>
            <dd class="col-sm-8"><?= bs(valorInventario($producto)) ?></dd>
        </dl>
        <a href="precios.php?codigo=<?= urlencode($producto['codigo']) ?>" class="btn btn-outline-success">Ver precios por cantidad</a>
        <a href="index.php" class="btn btn-outline-secondary">Volver al listado</a>
    </div>
</div>
<?php include __DIR__ . '/vistas/pie.php'; ?>
