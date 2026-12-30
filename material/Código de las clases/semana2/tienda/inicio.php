<?php
declare(strict_types=1);

// Archivo que incluyen todas las páginas: autoload, manejo de errores, sesión y funciones de ayuda.

// 1. Autoload: cuando el código usa una clase que todavía no se cargó, PHP llama a esta función.
spl_autoload_register(function (string $clase): void {
    $archivo = __DIR__ . '/clases/' . $clase . '.php';
    if (is_file($archivo)) {
        require $archivo;
    }
});

// 2. Errores: en desarrollo se muestran; en producción se cambia a '0' y solo se registran en el log.
ini_set('display_errors', '1');
error_reporting(E_ALL);

// Última red de seguridad: una excepción que nadie capturó muestra una página amable y queda en el log.
set_exception_handler(function (Throwable $e): void {
    error_log('[Tienda] ' . $e);
    if (!headers_sent()) {
        http_response_code(500);
    }
    Vista::pagina('Error', 'error', [
        'mensaje' => 'Ocurrió un error inesperado. Intente de nuevo o avise al encargado del sistema.',
    ]);
});

// 3. Sesión: se inicia DESPUÉS de registrar el autoload, para que PHP pueda reconstruir los objetos guardados.
if (PHP_SAPI !== 'cli') {
    session_start();
}

/** Inventario guardado en la sesión del usuario (se crea con los datos de ejemplo la primera vez). */
function inventario(): Inventario
{
    if (!isset($_SESSION['inventario']) || !($_SESSION['inventario'] instanceof Inventario)) {
        $_SESSION['inventario'] = DatosEjemplo::inventario();
    }
    return $_SESSION['inventario'];
}

/** Escapa un texto antes de mostrarlo en HTML. */
function e(string|int|float|null $valor): string
{
    return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
}

/** Formatea un monto en bolivianos: 1234.5 -> "Bs 1.234,50". */
function bs(float $monto): string
{
    return 'Bs ' . number_format($monto, 2, ',', '.');
}

/** Guarda un mensaje para mostrarlo en la siguiente página (una sola vez). */
function avisar(string $mensaje): void
{
    $_SESSION['aviso'] = $mensaje;
}

function tomarAviso(): ?string
{
    $mensaje = $_SESSION['aviso'] ?? null;
    unset($_SESSION['aviso']);
    return $mensaje;
}
