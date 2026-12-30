<?php
require __DIR__ . '/inicio.php';

// Solo con POST (el botón del menú, que lleva el token CSRF): un enlace o una imagen no cierran la sesión
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

Auth::salir();
header('Location: login.php?salio=1');
exit;
