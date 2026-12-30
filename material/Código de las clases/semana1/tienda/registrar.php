<?php
require __DIR__ . '/datos.php';
require __DIR__ . '/funciones.php';

$datos = ['codigo' => '', 'nombre' => '', 'categoria_id' => '', 'precio' => '', 'stock' => '', 'vence' => ''];
$errores = [];
$nuevo = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($datos as $campo => $valor) {
        $datos[$campo] = trim($_POST[$campo] ?? '');
    }
    $datos['codigo'] = strtoupper($datos['codigo']);

    $errores = validarProducto($datos, $categorias, $productos);

    if (count($errores) === 0) {
        $nuevo = [
            'codigo'       => $datos['codigo'],
            'nombre'       => $datos['nombre'],
            'categoria_id' => (int) $datos['categoria_id'],
            'precio'       => (float) $datos['precio'],
            'stock'        => (int) $datos['stock'],
            'vence'        => $datos['vence'] === '' ? null : $datos['vence'],
        ];
        // Sin base de datos el producto no queda guardado: en la clase 10 aquí irá el INSERT.
    }
}

// Clase de Bootstrap para marcar un campo con error.
function claseCampo(array $errores, string $campo): string
{
    return isset($errores[$campo]) ? 'is-invalid' : '';
}

$titulo = 'Registrar producto';
include __DIR__ . '/vistas/encabezado.php';
?>
<h1 class="h3">Registrar producto</h1>

<?php if ($nuevo !== null): ?>
    <div class="alert alert-success" role="alert">
        Producto <strong><?= e($nuevo['nombre']) ?></strong> registrado correctamente:
        código <?= e($nuevo['codigo']) ?>, <?= e($categorias[$nuevo['categoria_id']]) ?>,
        <?= bs($nuevo['precio']) ?>, stock <?= $nuevo['stock'] ?>,
        valor del inventario <?= bs(valorInventario($nuevo)) ?>.
    </div>
    <p class="text-muted">
        Todavía no hay base de datos: el producto no aparece en el listado. Eso se resuelve en la clase 10.
    </p>
    <a href="registrar.php" class="btn btn-success">Registrar otro producto</a>
    <a href="index.php" class="btn btn-outline-secondary">Volver al listado</a>
<?php else: ?>
    <p class="text-muted">Los campos marcados con * son obligatorios.</p>

    <?php if (count($errores) > 0): ?>
        <div class="alert alert-danger" role="alert">Revise los <?= count($errores) ?> datos marcados en rojo.</div>
    <?php endif; ?>

    <form method="post" class="row g-3 col-lg-8" novalidate>
        <div class="col-md-4">
            <label for="codigo" class="form-label">Código *</label>
            <input type="text" id="codigo" name="codigo" value="<?= e($datos['codigo']) ?>"
                   class="form-control <?= claseCampo($errores, 'codigo') ?>" maxlength="10" required autofocus>
            <div class="invalid-feedback"><?= e($errores['codigo'] ?? '') ?></div>
        </div>
        <div class="col-md-8">
            <label for="nombre" class="form-label">Nombre *</label>
            <input type="text" id="nombre" name="nombre" value="<?= e($datos['nombre']) ?>"
                   class="form-control <?= claseCampo($errores, 'nombre') ?>" maxlength="60" required>
            <div class="invalid-feedback"><?= e($errores['nombre'] ?? '') ?></div>
        </div>
        <div class="col-md-6">
            <label for="categoria_id" class="form-label">Categoría *</label>
            <select id="categoria_id" name="categoria_id"
                    class="form-select <?= claseCampo($errores, 'categoria_id') ?>" required>
                <option value="">Elija una categoría</option>
                <?php foreach ($categorias as $id => $nombre): ?>
                    <option value="<?= $id ?>" <?= (string) $id === $datos['categoria_id'] ? 'selected' : '' ?>>
                        <?= e($nombre) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <div class="invalid-feedback"><?= e($errores['categoria_id'] ?? '') ?></div>
        </div>
        <div class="col-md-6">
            <label for="vence" class="form-label">Fecha de vencimiento</label>
            <input type="date" id="vence" name="vence" value="<?= e($datos['vence']) ?>"
                   class="form-control <?= claseCampo($errores, 'vence') ?>">
            <div class="invalid-feedback"><?= e($errores['vence'] ?? '') ?></div>
        </div>
        <div class="col-md-6">
            <label for="precio" class="form-label">Precio (Bs) *</label>
            <input type="number" id="precio" name="precio" value="<?= e($datos['precio']) ?>" step="0.01" min="0.01"
                   class="form-control <?= claseCampo($errores, 'precio') ?>" required>
            <div class="invalid-feedback"><?= e($errores['precio'] ?? '') ?></div>
        </div>
        <div class="col-md-6">
            <label for="stock" class="form-label">Stock inicial *</label>
            <input type="number" id="stock" name="stock" value="<?= e($datos['stock']) ?>" step="1" min="0"
                   class="form-control <?= claseCampo($errores, 'stock') ?>" required>
            <div class="invalid-feedback"><?= e($errores['stock'] ?? '') ?></div>
        </div>
        <div class="col-12">
            <button type="submit" class="btn btn-success">Guardar</button>
            <a href="index.php" class="btn btn-outline-secondary">Cancelar</a>
        </div>
    </form>
<?php endif; ?>
<?php include __DIR__ . '/vistas/pie.php'; ?>
