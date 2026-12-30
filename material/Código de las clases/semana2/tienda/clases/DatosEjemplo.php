<?php
declare(strict_types=1);

/**
 * Datos de prueba de la Tienda Don Pepe (ficticios). En la semana 3 vendrán de la base de datos.
 */
class DatosEjemplo
{
    public static function inventario(): Inventario
    {
        $abarrotes = new Categoria(1, 'Abarrotes');
        $bebidas = new Categoria(2, 'Bebidas');
        $lacteos = new Categoria(3, 'Lácteos');
        $limpieza = new Categoria(4, 'Limpieza');

        $trigal = new Proveedor(1, 'Distribuidora El Trigal', '33456789');
        $pradera = new Proveedor(2, 'Lácteos La Pradera', '71234567');

        $hoy = new DateTimeImmutable('today');

        $inventario = new Inventario();
        $inventario->agregar(new Producto('P001', 'Arroz 1 kg', $abarrotes, 9.50, 40, $trigal));
        $inventario->agregar(new Producto('P002', 'Azúcar 1 kg', $abarrotes, 7.00, 25, $trigal));
        $inventario->agregar(new Producto('P003', 'Aceite 900 ml', $abarrotes, 16.00, 3, $trigal));
        $inventario->agregar(new Producto('P004', 'Gaseosa 2 L', $bebidas, 12.00, 18));
        $inventario->agregar(new Producto('P005', 'Detergente 1 kg', $limpieza, 22.50, 0));
        $inventario->agregar(new ProductoPerecedero('P006', 'Leche entera 1 L', $lacteos, 7.50, 30, $hoy->modify('+90 days'), $pradera));
        $inventario->agregar(new ProductoPerecedero('P007', 'Yogur de frutilla 1 L', $lacteos, 14.00, 12, $hoy->modify('+10 days'), $pradera));
        $inventario->agregar(new ProductoPerecedero('P008', 'Queso fresco 500 g', $lacteos, 25.00, 6, $hoy->modify('-2 days'), $pradera));

        return $inventario;
    }
}
