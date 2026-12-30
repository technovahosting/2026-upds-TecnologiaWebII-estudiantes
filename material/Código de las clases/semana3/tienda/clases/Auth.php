<?php
declare(strict_types=1);

/**
 * Inicio de sesión, usuario actual y control de acceso por rol.
 */
class Auth
{
    private const MINUTOS_INACTIVIDAD = 30;

    // Hash de un texto al azar: se verifica cuando el usuario no existe, para que la respuesta tarde lo mismo
    private const HASH_FALSO = '$2y$10$nmBOLrvkU3pLpTA.YfVBi.rFvRN8xZIpbs343szCJzrl2mmM5sDQS';

    public static function iniciarSesion(): void
    {
        if (session_status() !== PHP_SESSION_NONE) {
            return;
        }
        ini_set('session.use_strict_mode', '1');      // rechaza identificadores de sesión inventados
        session_name('TIENDASESION');
        session_set_cookie_params([
            'lifetime' => 0,                           // la cookie se borra al cerrar el navegador
            'path'     => '/',
            'secure'   => !empty($_SERVER['HTTPS']),  // solo por HTTPS cuando el sitio lo tiene
            'httponly' => true,                        // JavaScript no puede leer la cookie
            'samesite' => 'Lax',                       // otros sitios no la envían en sus formularios POST
        ]);
        session_start();

        // Cierre por inactividad
        $ahora = time();
        if (isset($_SESSION['ultimo_uso']) && $ahora - $_SESSION['ultimo_uso'] > self::MINUTOS_INACTIVIDAD * 60) {
            $_SESSION = [];
            session_regenerate_id(true);
        }
        $_SESSION['ultimo_uso'] = $ahora;
    }

    /** true si el usuario existe, está activo y la contraseña coincide con su hash. */
    public static function ingresar(string $usuario, string $clave): bool
    {
        $sentencia = Conexion::obtener()->prepare(
            'SELECT id, nombre, clave_hash, rol FROM usuarios WHERE usuario = :usuario AND activo = 1'
        );
        $sentencia->execute(['usuario' => $usuario]);
        $fila = $sentencia->fetch();

        if ($fila === false) {
            password_verify($clave, self::HASH_FALSO);   // mismo tiempo de respuesta que con un usuario real
            return false;
        }
        if (!password_verify($clave, $fila['clave_hash'])) {
            return false;
        }

        // Nuevo identificador de sesión al ingresar (evita la fijación de sesión)
        session_regenerate_id(true);
        $_SESSION['usuario'] = [
            'id'     => (int) $fila['id'],
            'nombre' => $fila['nombre'],
            'rol'    => $fila['rol'],
        ];
        return true;
    }

    /** El usuario que ingresó (id, nombre y rol) o null. */
    public static function usuario(): ?array
    {
        return $_SESSION['usuario'] ?? null;
    }

    public static function tieneRol(string ...$roles): bool
    {
        $usuario = self::usuario();
        return $usuario !== null && in_array($usuario['rol'], $roles, true);
    }

    /** Para páginas que puede ver cualquier usuario que ingresó. */
    public static function exigirLogin(): array
    {
        $usuario = self::usuario();
        if ($usuario === null) {
            header('Location: login.php');
            exit;
        }
        return $usuario;
    }

    /** Para páginas de ciertos roles: se llama en la primera línea de la página, después de inicio.php. */
    public static function exigirRol(string ...$roles): array
    {
        $usuario = self::exigirLogin();
        if (!in_array($usuario['rol'], $roles, true)) {
            http_response_code(403);
            Vista::pagina('Acceso denegado', 'error', [
                'mensaje' => 'Su usuario no tiene permiso para abrir esta página.',
            ]);
            exit;
        }
        return $usuario;
    }

    public static function salir(): void
    {
        $_SESSION = [];
        // Se borra también la cookie de la sesión en el navegador
        $cookie = session_get_cookie_params();
        setcookie(session_name(), '', time() - 3600, $cookie['path'], $cookie['domain'], $cookie['secure'], $cookie['httponly']);
        session_destroy();
    }
}
