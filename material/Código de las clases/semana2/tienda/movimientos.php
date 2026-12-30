<?php
require __DIR__ . '/inicio.php';

$inventario = inventario();

Vista::pagina('Historial de movimientos', 'movimientos', [
    'movimientos' => $inventario->movimientos(),
    'entradas' => $inventario->totalUnidades('entrada'),
    'salidas' => $inventario->totalUnidades('salida'),
]);
