<?php
// Datos de ejemplo de la Tienda Don Pepe.
// Por ahora viven en arreglos; en la clase 10 pasan a la base de datos «tienda».

$categorias = [
    1 => 'Abarrotes',
    2 => 'Bebidas',
    3 => 'Lácteos',
    4 => 'Limpieza',
];

$productos = [
    ['codigo' => 'P001', 'nombre' => 'Arroz grano de oro 1 kg', 'categoria_id' => 1, 'precio' => 9.50,  'stock' => 40, 'vence' => '2027-09-30'],
    ['codigo' => 'P002', 'nombre' => 'Aceite de girasol 900 ml', 'categoria_id' => 1, 'precio' => 16.00, 'stock' => 4,  'vence' => '2027-06-15'],
    ['codigo' => 'P003', 'nombre' => 'Azúcar morena 1 kg',       'categoria_id' => 1, 'precio' => 7.00,  'stock' => 25, 'vence' => null],
    ['codigo' => 'P004', 'nombre' => 'Refresco de cola 2 l',     'categoria_id' => 2, 'precio' => 12.50, 'stock' => 18, 'vence' => '2027-03-01'],
    ['codigo' => 'P005', 'nombre' => 'Agua sin gas 2 l',         'categoria_id' => 2, 'precio' => 6.00,  'stock' => 0,  'vence' => '2027-12-31'],
    ['codigo' => 'P006', 'nombre' => 'Leche entera 1 l',         'categoria_id' => 3, 'precio' => 7.50,  'stock' => 3,  'vence' => '2027-01-20'],
    ['codigo' => 'P007', 'nombre' => 'Yogur de frutilla 1 l',    'categoria_id' => 3, 'precio' => 13.00, 'stock' => 10, 'vence' => '2026-12-28'],
    ['codigo' => 'P008', 'nombre' => 'Detergente en polvo 1 kg', 'categoria_id' => 4, 'precio' => 22.00, 'stock' => 15, 'vence' => null],
];
