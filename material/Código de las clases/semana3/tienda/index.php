<?php
require __DIR__ . '/inicio.php';
Auth::exigirLogin();   // los tres roles pueden consultar los productos

$productos = (new ProductoRepositorio())->listar();

$valorTotal = 0.0;
foreach ($productos as $producto) {
    $valorTotal += $producto->valorInventario();
}

Vista::pagina('Productos', 'productos', [
    'productos' => $productos,
    'valorTotal' => $valorTotal,
]);
