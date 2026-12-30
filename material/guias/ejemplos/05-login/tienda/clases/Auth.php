<?php
// Inicio de sesión, cierre de sesión y control de acceso por rol.
class Auth
{
    public static function iniciarSesion(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_set_cookie_params([
                'httponly' => true,   // JavaScript no puede leer la cookie
                'samesite' => 'Lax',  // no se envía en formularios de otros sitios
            ]);
            session_start();
        }
    }

    // Devuelve true si el usuario existe, está activo y la contraseña coincide con el hash.
    public static function intentar(PDO $pdo, string $usuario, string $clave): bool
    {
        $st = $pdo->prepare('SELECT id, nombre, clave_hash, rol FROM usuarios WHERE usuario = ? AND activo = 1');
        $st->execute([$usuario]);
        $fila = $st->fetch();
        if (!$fila || !password_verify($clave, $fila['clave_hash'])) {
            return false;
        }
        session_regenerate_id(true); // identificador nuevo al entrar: evita la fijación de sesión
        $_SESSION['usuario'] = ['id' => (int) $fila['id'], 'nombre' => $fila['nombre'], 'rol' => $fila['rol']];
        return true;
    }

    public static function usuario(): ?array
    {
        return $_SESSION['usuario'] ?? null;
    }

    // Corta la página si no hay sesión o si el rol no está permitido.
    public static function exigir(array $roles = []): array
    {
        $u = self::usuario();
        if ($u === null) {
            header('Location: login.php');
            exit;
        }
        if ($roles && !in_array($u['rol'], $roles, true)) {
            http_response_code(403);
            exit('Acceso denegado: su rol (' . htmlspecialchars($u['rol']) . ') no puede ver esta página.');
        }
        return $u;
    }

    public static function salir(): void
    {
        $_SESSION = [];
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 3600, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
        session_destroy();
    }
}
