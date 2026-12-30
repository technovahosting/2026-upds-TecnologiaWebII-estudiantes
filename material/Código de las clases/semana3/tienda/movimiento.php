<?php
require __DIR__ . '/inicio.php';
$usuario = Auth::exigirRol('administrador', 'inventario');

$inventario = new Inventario();
$error = null;
$valores = ['tipo' => 'entrada', 'codigo' => '', 'cantidad' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Lo que escribió el usuario se guarda tal cual para devolverlo al formulario si hay un error.
    foreach ($valores as $campo => $valor) {
        $valores[$campo] = trim((string) ($_POST[$campo] ?? ''));
    }

    try {
        if ($valores['codigo'] === '') {
            throw new InvalidArgumentException('Elija un producto.');
        }
        $cantidad = filter_var($valores['cantidad'], FILTER_VALIDATE_INT);
        if ($cantidad === false) {
            throw new InvalidArgumentException('La cantidad debe ser un número entero.');
        }

        // Quién registra sale de la sesión: ya no se escribe en el formulario
        if ($valores['tipo'] === 'salida') {
            $movimiento = $inventario->registrarSalida($valores['codigo'], $cantidad, $usuario);
        } else {
            $movimiento = $inventario->registrarEntrada($valores['codigo'], $cantidad, $usuario);
        }

        avisar(sprintf('Se registró la %s de %d unidades de «%s». Stock actual: %d.',
            $movimiento->tipo(), $movimiento->getCantidad(),
            $movimiento->getProducto()->getNombre(), $movimiento->getProducto()->getStock()));
        header('Location: movimiento.php');   // Post/Redirect/Get: al recargar no se repite el registro
        exit;
    } catch (StockInsuficienteException $e) {
        $error = $e->getMessage() . ' Registre primero una entrada o reduzca la cantidad.';
    } catch (InvalidArgumentException $e) {
        $error = $e->getMessage();
    }
}

Vista::pagina('Registrar movimiento', 'formulario_movimiento', [
    'productos' => (new ProductoRepositorio())->listar(),
    'valores' => $valores,
    'error' => $error,
    'usuario' => $usuario,
]);
