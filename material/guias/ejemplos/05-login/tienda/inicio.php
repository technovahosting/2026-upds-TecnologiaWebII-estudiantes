<?php
// Se incluye al principio de cada página: carga las clases y las funciones comunes.
spl_autoload_register(function (string $clase): void {
    $archivo = __DIR__ . '/clases/' . $clase . '.php';
    if (is_file($archivo)) {
        require $archivo;
    }
});

// Escapa un texto antes de mostrarlo en HTML (evita XSS).
function e(?string $texto): string
{
    return htmlspecialchars($texto ?? '', ENT_QUOTES, 'UTF-8');
}

function redirigir(string $url): void
{
    header('Location: ' . $url);
    exit;
}

Auth::iniciarSesion();
