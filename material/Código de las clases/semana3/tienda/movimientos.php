<?php
require __DIR__ . '/inicio.php';
Auth::exigirRol('administrador', 'inventario');

/** Devuelve la fecha si tiene el formato AAAA-MM-DD y existe; si no, null. */
function fechaValida(string $texto): ?string
{
    $fecha = DateTimeImmutable::createFromFormat('!Y-m-d', $texto);
    return ($fecha !== false && $fecha->format('Y-m-d') === $texto) ? $texto : null;
}

// Filtros por GET: el reporte no cambia datos y la dirección se puede guardar
$desde = fechaValida((string) ($_GET['desde'] ?? '')) ?? date('Y-m-01');
$hasta = fechaValida((string) ($_GET['hasta'] ?? '')) ?? date('Y-m-d');
$tipo = in_array($_GET['tipo'] ?? '', ['entrada', 'salida'], true) ? $_GET['tipo'] : '';

$movimientos = (new ReporteRepositorio())->movimientos($desde, $hasta, $tipo);

$entradas = 0;
$salidas = 0;
foreach ($movimientos as $m) {
    if ($m['tipo'] === 'entrada') {
        $entradas += (int) $m['cantidad'];
    } else {
        $salidas += (int) $m['cantidad'];
    }
}

Vista::pagina('Movimientos de inventario', 'movimientos', [
    'movimientos' => $movimientos,
    'desde' => $desde,
    'hasta' => $hasta,
    'tipo' => $tipo,
    'entradas' => $entradas,
    'salidas' => $salidas,
]);
