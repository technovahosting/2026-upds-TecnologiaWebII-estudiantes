<?php
declare(strict_types=1);

/**
 * Protección contra CSRF: cada formulario POST lleva un token secreto guardado en la sesión.
 */
class Csrf
{
    public static function token(): string
    {
        if (empty($_SESSION['csrf'])) {
            $_SESSION['csrf'] = bin2hex(random_bytes(32));   // 64 caracteres al azar
        }
        return $_SESSION['csrf'];
    }

    /** Campo oculto para poner dentro de cada <form method="post">. */
    public static function campo(): string
    {
        return '<input type="hidden" name="csrf" value="' . self::token() . '">';
    }

    /** Se llama en cada POST: si el token no coincide, la solicitud se rechaza. */
    public static function verificar(): void
    {
        $enviado = $_POST['csrf'] ?? '';
        if (!is_string($enviado) || !hash_equals(self::token(), $enviado)) {
            http_response_code(400);
            Vista::pagina('Solicitud no válida', 'error', [
                'mensaje' => 'La solicitud no es válida o la página caducó. Vuelva atrás, recargue la página e intente de nuevo.',
            ]);
            exit;
        }
    }
}
