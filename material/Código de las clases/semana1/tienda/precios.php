<?php
require __DIR__ . '/datos.php';
require __DIR__ . '/funciones.php';

// Descuento por cantidad: de 6 a 11 unidades 5 %; desde 12 unidades (una docena) 10 %.
function porcentajeDescuento(int $cantidad): int
{
    if ($cantidad >= 12) {
        return 10;
    } elseif ($cantidad >= 6) {
        return 5;
    }
    return 0;
}

$codigo = $_GET['codigo'] ?? $productos[0]['codigo'];
$producto = buscarPorCodigo($productos, $codigo) ?? $productos[0];

$titulo = 'Lista de precios';
include __DIR__ . '/vistas/encabezado.php';
?>
<h1 class="h3">Lista de precios por cantidad</h1>

<form method="get" class="row g-2 mb-3">
    <div class="col-md-8">
        <label for="codigo" class="visually-hidden">Producto</label>
        <select id="codigo" name="codigo" class="form-select">
            <?php foreach ($productos as $p): ?>
                <option value="<?= e($p['codigo']) ?>" <?= $p['codigo'] === $producto['codigo'] ? 'selected' : '' ?>>
                    <?= e($p['nombre']) ?> (<?= bs($p['precio']) ?>)
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-md-4 d-grid">
        <button type="submit" class="btn btn-outline-success">Ver precios</button>
    </div>
</form>

<div class="table-responsive">
    <table class="table table-sm table-striped w-auto">
        <thead>
        <tr>
            <th class="text-end">Cantidad</th>
            <th class="text-end">Subtotal</th>
            <th class="text-end">Descuento</th>
            <th class="text-end">Total a pagar</th>
        </tr>
        </thead>
        <tbody>
        <?php for ($cantidad = 1; $cantidad <= 12; $cantidad++): ?>
            <?php
            $subtotal = $producto['precio'] * $cantidad;
            $porcentaje = porcentajeDescuento($cantidad);
            $descuento = $subtotal * $porcentaje / 100;
            ?>
            <tr>
                <td class="text-end"><?= $cantidad ?></td>
                <td class="text-end"><?= bs($subtotal) ?></td>
                <td class="text-end"><?= $porcentaje ?> %</td>
                <td class="text-end"><?= bs($subtotal - $descuento) ?></td>
            </tr>
        <?php endfor; ?>
        </tbody>
    </table>
</div>
<?php include __DIR__ . '/vistas/pie.php'; ?>
