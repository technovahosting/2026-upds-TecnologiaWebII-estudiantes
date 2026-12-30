<?php
require __DIR__ . '/inicio.php';

$inventario = inventario();

Vista::pagina('Productos', 'productos', [
    'productos' => $inventario->productos(),
    'valorTotal' => $inventario->valorTotal(),
]);
