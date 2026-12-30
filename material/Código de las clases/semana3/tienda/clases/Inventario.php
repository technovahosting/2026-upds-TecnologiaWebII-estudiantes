<?php
declare(strict_types=1);

/**
 * Inventario de la tienda: registra las entradas y salidas de stock, ahora en la base de datos.
 * Usa las clases Entrada y Salida de la semana 2 para aplicar las reglas del negocio.
 */
class Inventario
{
    private PDO $pdo;
    private ProductoRepositorio $productos;

    public function __construct()
    {
        $this->pdo = Conexion::obtener();
        $this->productos = new ProductoRepositorio();
    }

    /** $usuario es el usuario de la sesión: ['id' => ..., 'nombre' => ..., 'rol' => ...]. */
    public function registrarEntrada(string $codigo, int $cantidad, array $usuario): Movimiento
    {
        return $this->registrar('entrada', $codigo, $cantidad, $usuario);
    }

    public function registrarSalida(string $codigo, int $cantidad, array $usuario): Movimiento
    {
        return $this->registrar('salida', $codigo, $cantidad, $usuario);
    }

    /** Cambia el stock y guarda el movimiento: las dos cosas o ninguna (transacción). */
    private function registrar(string $tipo, string $codigo, int $cantidad, array $usuario): Movimiento
    {
        $this->pdo->beginTransaction();
        try {
            // true = FOR UPDATE: la fila queda bloqueada hasta el commit, así dos salidas
            // al mismo tiempo no pueden dejar el stock negativo
            $producto = $this->productos->buscarPorCodigo($codigo, true);
            if ($producto === null) {
                throw new InvalidArgumentException("No existe un producto con el código $codigo.");
            }

            // Las reglas son las de la semana 2: cantidad mayor que cero y stock suficiente
            $movimiento = $tipo === 'entrada'
                ? new Entrada($producto, $cantidad, $usuario['nombre'])
                : new Salida($producto, $cantidad, $usuario['nombre']);
            $movimiento->aplicar();   // puede lanzar StockInsuficienteException

            $sentencia = $this->pdo->prepare('UPDATE productos SET stock = :stock WHERE id = :id');
            $sentencia->execute(['stock' => $producto->getStock(), 'id' => $producto->getId()]);

            $sentencia = $this->pdo->prepare(
                'INSERT INTO movimientos (producto_id, tipo, cantidad, fecha, usuario_id)
                 VALUES (:producto_id, :tipo, :cantidad, :fecha, :usuario_id)'
            );
            $sentencia->execute([
                'producto_id' => $producto->getId(),
                'tipo'        => $movimiento->tipo(),
                'cantidad'    => $movimiento->getCantidad(),
                'fecha'       => $movimiento->getFecha()->format('Y-m-d H:i:s'),
                'usuario_id'  => $usuario['id'],   // sale de la sesión, nunca del formulario
            ]);

            $this->pdo->commit();
            return $movimiento;
        } catch (Throwable $e) {
            $this->pdo->rollBack();   // deshace el UPDATE si algo falló
            throw $e;
        }
    }
}
