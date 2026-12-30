<?php
require __DIR__ . '/inicio.php';

// Si ya ingresó, no tiene sentido mostrar el formulario
if (Auth::usuario() !== null) {
    header('Location: index.php');
    exit;
}

$usuario = '';
$error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = trim((string) ($_POST['usuario'] ?? ''));
    $clave = (string) ($_POST['clave'] ?? '');

    if (Auth::ingresar($usuario, $clave)) {
        header('Location: index.php');
        exit;
    }
    // El mismo mensaje si falla el usuario o la contraseña: no se dan pistas
    $error = 'Usuario o contraseña incorrectos.';
}

Vista::pagina('Ingresar', 'login', [
    'usuario' => $usuario,
    'error' => $error,
    'salio' => isset($_GET['salio']),
]);
