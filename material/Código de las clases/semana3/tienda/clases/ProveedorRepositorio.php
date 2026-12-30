<?php
declare(strict_types=1);

/**
 * Acceso a la tabla proveedores.
 */
class ProveedorRepositorio
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Conexion::obtener();
    }

    /** @return Proveedor[] */
    public function listar(): array
    {
        $proveedores = [];
        foreach ($this->pdo->query('SELECT id, nombre, telefono FROM proveedores ORDER BY nombre') as $fila) {
            $proveedores[] = new Proveedor((int) $fila['id'], $fila['nombre'], $fila['telefono']);
        }
        return $proveedores;
    }

    public function buscarPorId(int $id): ?Proveedor
    {
        $sentencia = $this->pdo->prepare('SELECT id, nombre, telefono FROM proveedores WHERE id = :id');
        $sentencia->execute(['id' => $id]);
        $fila = $sentencia->fetch();
        return $fila ? new Proveedor((int) $fila['id'], $fila['nombre'], $fila['telefono']) : null;
    }
}
