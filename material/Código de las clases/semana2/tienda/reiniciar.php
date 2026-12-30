<?php
require __DIR__ . '/inicio.php';

unset($_SESSION['inventario']);
avisar('Se cargaron de nuevo los datos de ejemplo.');
header('Location: index.php');
exit;
