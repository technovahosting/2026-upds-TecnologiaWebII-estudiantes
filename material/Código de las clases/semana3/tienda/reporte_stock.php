<?php
require __DIR__ . '/inicio.php';
Auth::exigirRol('administrador', 'inventario');

$filas = (new ReporteRepositorio())->stockPorCategoria();

Vista::pagina('Stock por categoría', 'reporte_stock', [
    'filas' => $filas,
    // Los totales se calculan con las mismas filas que se muestran
    'totalProductos' => array_sum(array_column($filas, 'productos')),
    'totalUnidades' => array_sum(array_column($filas, 'unidades')),
]);
