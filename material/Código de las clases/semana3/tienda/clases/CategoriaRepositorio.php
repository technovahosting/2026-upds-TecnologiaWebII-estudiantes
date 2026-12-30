<?php
declare(strict_types=1);

/**
 * Acceso a la tabla categorias.
 */
class CategoriaRepositorio
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Conexion::obtener();
    }

    /** @return Categoria[] */
    public function listar(): array
    {
        $categorias = [];
        foreach ($this->pdo->query('SELECT id, nombre FROM categorias ORDER BY nombre') as $fila) {
            $categorias[] = new Categoria((int) $fila['id'], $fila['nombre']);
        }
        return $categorias;
    }

    public function buscarPorId(int $id): ?Categoria
    {
        $sentencia = $this->pdo->prepare('SELECT id, nombre FROM categorias WHERE id = :id');
        $sentencia->execute(['id' => $id]);
        $fila = $sentencia->fetch();
        return $fila ? new Categoria((int) $fila['id'], $fila['nombre']) : null;
    }
}
