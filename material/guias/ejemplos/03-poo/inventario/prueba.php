<?php
// Guía 3: prueba del inventario de la Tienda Don Pepe. Ejecutar con: php prueba.php
require __DIR__ . '/autoload.php';

if (PHP_SAPI !== 'cli') {
    header('Content-Type: text/plain; charset=utf-8');
}

$inv = new Inventario();
$inv->agregar(new Producto('aba-001', 'Arroz grano largo 1 kg', 9.50, 40));
$inv->agregar(new Producto('ABA-002', 'Aceite vegetal 900 ml', 16.00, 25));
$inv->agregar(new ProductoPerecedero('LAC-001', 'Leche entera 1 L', 7.50, 18, '2027-01-20'));
$inv->agregar(new ProductoPerecedero('BEB-001', 'Refresco de naranja 2 L', 12.00, 30, '2027-06-30'));

echo "== Productos ==\n";
foreach ($inv->todos() as $p) {
    echo $p->descripcion(), "\n";
}
printf("Valor del inventario: Bs %.2f\n", $inv->valorTotal());

echo "\n== Movimientos ==\n";
$arroz = $inv->buscar('ABA-001');
$arroz->salida(15);
$arroz->entrada(5);
echo 'Después de vender 15 y reponer 5: ', $arroz->descripcion(), "\n";

echo "\n== Errores controlados ==\n";
$pruebas = [
    fn () => $inv->buscar('LAC-001')->salida(50),
    fn () => new Producto('LIM-001', 'Detergente', -3, 5),
    fn () => $inv->agregar(new Producto('ABA-002', 'Aceite repetido', 16, 1)),
    fn () => $inv->buscar('XYZ-999'),
];
foreach ($pruebas as $prueba) {
    try {
        $prueba();
    } catch (StockInsuficienteException $e) {
        echo 'Stock: ', $e->getMessage(), "\n";
    } catch (Exception $e) {
        echo get_class($e), ': ', $e->getMessage(), "\n";
    }
}

echo "\n== Por vencer en 30 días (al 4/1/2027) ==\n";
$hoy = new DateTimeImmutable('2027-01-04');
foreach ($inv->porVencer($hoy, 30) as $p) {
    echo $p->getNombre(), ': faltan ', $p->diasParaVencer($hoy), " días\n";
}
