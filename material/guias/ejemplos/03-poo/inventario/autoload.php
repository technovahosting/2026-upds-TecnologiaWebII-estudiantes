<?php
// Carga cada clase desde clases/<NombreDeLaClase>.php la primera vez que se usa.
spl_autoload_register(function (string $clase): void {
    $archivo = __DIR__ . '/clases/' . $clase . '.php';
    if (is_file($archivo)) {
        require $archivo;
    }
});
