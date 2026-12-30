<?php
// Todas las consultas a la tabla proveedores. Siempre con consultas preparadas.
class ProveedorRepositorio
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function todos(): array
    {
        $sql = 'SELECT p.id, p.nombre, p.telefono, COUNT(pr.id) AS productos
                FROM proveedores p LEFT JOIN productos pr ON pr.proveedor_id = p.id
                GROUP BY p.id, p.nombre, p.telefono ORDER BY p.nombre';
        return $this->pdo->query($sql)->fetchAll();
    }

    public function buscar(int $id): ?array
    {
        $st = $this->pdo->prepare('SELECT id, nombre, telefono FROM proveedores WHERE id = ?');
        $st->execute([$id]);
        return $st->fetch() ?: null;
    }

    public function crear(string $nombre, ?string $telefono): int
    {
        $st = $this->pdo->prepare('INSERT INTO proveedores (nombre, telefono) VALUES (?, ?)');
        $st->execute([$nombre, $telefono]);
        return (int) $this->pdo->lastInsertId();
    }

    public function actualizar(int $id, string $nombre, ?string $telefono): void
    {
        $st = $this->pdo->prepare('UPDATE proveedores SET nombre = ?, telefono = ? WHERE id = ?');
        $st->execute([$nombre, $telefono, $id]);
    }

    public function eliminar(int $id): void
    {
        $st = $this->pdo->prepare('DELETE FROM proveedores WHERE id = ?');
        $st->execute([$id]);
    }

    // Devuelve la lista de errores; vacía si los datos son válidos.
    public static function validar(string $nombre, string $telefono): array
    {
        $errores = [];
        $largo = mb_strlen($nombre);
        if ($largo < 3 || $largo > 80) {
            $errores['nombre'] = 'El nombre es obligatorio y debe tener entre 3 y 80 caracteres.';
        }
        if ($telefono !== '' && !preg_match('/^[0-9]{7,8}$/', $telefono)) {
            $errores['telefono'] = 'El teléfono debe tener 7 u 8 dígitos, sin espacios.';
        }
        return $errores;
    }
}
