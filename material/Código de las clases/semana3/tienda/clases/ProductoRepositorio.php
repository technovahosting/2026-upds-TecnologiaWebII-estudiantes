<?php
declare(strict_types=1);

/**
 * Acceso a la tabla productos. Todo el SQL de productos está aquí: las páginas no escriben SQL.
 * Recibe y devuelve objetos Producto (o ProductoPerecedero), las mismas clases de la semana 2.
 */
class ProductoRepositorio
{
    // Columnas comunes a todas las consultas: cada producto con su categoría y su proveedor.
    // LEFT JOIN con proveedores porque proveedor_id puede ser NULL (se explica en la clase 12).
    private const SELECT = 'SELECT p.id, p.codigo, p.nombre, p.precio, p.stock, p.vence,
                                   c.id AS categoria_id, c.nombre AS categoria,
                                   pr.id AS proveedor_id, pr.nombre AS proveedor, pr.telefono AS proveedor_telefono
                            FROM productos p
                            INNER JOIN categorias c ON c.id = p.categoria_id
                            LEFT JOIN proveedores pr ON pr.id = p.proveedor_id';

    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Conexion::obtener();
    }

    /** @return Producto[] */
    public function listar(): array
    {
        $productos = [];
        foreach ($this->pdo->query(self::SELECT . ' ORDER BY p.nombre') as $fila) {
            $productos[] = $this->aObjeto($fila);
        }
        return $productos;
    }

    public function buscarPorId(int $id): ?Producto
    {
        $sentencia = $this->pdo->prepare(self::SELECT . ' WHERE p.id = :id');
        $sentencia->execute(['id' => $id]);
        $fila = $sentencia->fetch();
        return $fila ? $this->aObjeto($fila) : null;
    }

    /** Con $bloquear = true agrega FOR UPDATE: solo dentro de una transacción (clase Inventario). */
    public function buscarPorCodigo(string $codigo, bool $bloquear = false): ?Producto
    {
        $sentencia = $this->pdo->prepare(self::SELECT . ' WHERE p.codigo = :codigo' . ($bloquear ? ' FOR UPDATE' : ''));
        $sentencia->execute(['codigo' => $codigo]);
        $fila = $sentencia->fetch();
        return $fila ? $this->aObjeto($fila) : null;
    }

    public function crear(Producto $producto): int
    {
        $sentencia = $this->pdo->prepare(
            'INSERT INTO productos (codigo, nombre, categoria_id, proveedor_id, precio, stock, vence)
             VALUES (:codigo, :nombre, :categoria_id, :proveedor_id, :precio, :stock, :vence)'
        );
        $parametros = $this->parametros($producto);
        $parametros['stock'] = $producto->getStock();
        $sentencia->execute($parametros);

        $id = (int) $this->pdo->lastInsertId();
        $producto->setId($id);
        return $id;
    }

    // El stock no se cambia aquí: cambia con las entradas y salidas (clase Inventario).
    public function actualizar(Producto $producto): void
    {
        $sentencia = $this->pdo->prepare(
            'UPDATE productos
             SET codigo = :codigo, nombre = :nombre, categoria_id = :categoria_id,
                 proveedor_id = :proveedor_id, precio = :precio, vence = :vence
             WHERE id = :id'
        );
        $parametros = $this->parametros($producto);
        $parametros['id'] = $producto->getId();
        $sentencia->execute($parametros);
    }

    public function eliminar(int $id): bool
    {
        $sentencia = $this->pdo->prepare('DELETE FROM productos WHERE id = :id');
        $sentencia->execute(['id' => $id]);
        return $sentencia->rowCount() === 1;
    }

    /** Valores para los marcadores :codigo, :nombre... (sin los dos puntos). */
    private function parametros(Producto $producto): array
    {
        return [
            'codigo'       => $producto->getCodigo(),
            'nombre'       => $producto->getNombre(),
            'categoria_id' => $producto->getCategoria()->getId(),
            'proveedor_id' => $producto->getProveedor()?->getId(),
            'precio'       => $producto->getPrecio(),
            'vence'        => $producto instanceof ProductoPerecedero ? $producto->getVence()->format('Y-m-d') : null,
        ];
    }

    /** Convierte una fila de la consulta en objetos de la semana 2. */
    private function aObjeto(array $fila): Producto
    {
        $categoria = new Categoria((int) $fila['categoria_id'], $fila['categoria']);
        $proveedor = $fila['proveedor_id'] === null
            ? null
            : new Proveedor((int) $fila['proveedor_id'], $fila['proveedor'], $fila['proveedor_telefono']);

        if ($fila['vence'] === null) {
            $producto = new Producto($fila['codigo'], $fila['nombre'], $categoria,
                (float) $fila['precio'], (int) $fila['stock'], $proveedor);
        } else {
            $producto = new ProductoPerecedero($fila['codigo'], $fila['nombre'], $categoria,
                (float) $fila['precio'], (int) $fila['stock'], new DateTimeImmutable($fila['vence']), $proveedor);
        }
        $producto->setId((int) $fila['id']);
        return $producto;
    }
}
