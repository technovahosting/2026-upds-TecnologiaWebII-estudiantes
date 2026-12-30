<?php
// Prueba de las clases en la terminal, sin navegador:  php prueba.php
require __DIR__ . '/inicio.php';

$inventario = DatosEjemplo::inventario();

echo "Productos de la Tienda Don Pepe\n";
foreach ($inventario->productos() as $p) {
    printf("%-5s %-24s %3d  %-10s %s\n", $p->getCodigo(), $p->getNombre(), $p->getStock(),
        $p->estado(), bs($p->valorInventario()));
}
echo 'Valor total: ', bs($inventario->valorTotal()), "\n\n";

// Tres movimientos: dos correctos y uno que pide más de lo que hay.
$pruebas = [
    ['entrada', 'P003', 20],
    ['salida', 'P001', 15],
    ['salida', 'P005', 2],
    ['salida', 'X999', 1],
];
foreach ($pruebas as [$tipo, $codigo, $cantidad]) {
    try {
        $m = $tipo === 'entrada'
            ? $inventario->registrarEntrada($codigo, $cantidad, 'Pepe')
            : $inventario->registrarSalida($codigo, $cantidad, 'Pepe');
        echo "OK    {$m->tipo()} de $cantidad de {$m->getProducto()->getNombre()}. Stock: {$m->getProducto()->getStock()}\n";
    } catch (StockInsuficienteException $e) {
        echo 'STOCK ', $e->getMessage(), "\n";
    } catch (InvalidArgumentException $e) {
        echo 'DATO  ', $e->getMessage(), "\n";
    }
}
echo "\nEntradas: ", $inventario->totalUnidades('entrada'), ' unidades; salidas: ', $inventario->totalUnidades('salida'), " unidades.\n";
