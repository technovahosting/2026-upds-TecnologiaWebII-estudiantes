<?php
declare(strict_types=1);

/**
 * Movimiento de stock. Es abstracta: no se crea "un movimiento", se crea una Entrada o una Salida.
 */
abstract class Movimiento
{
    private DateTimeImmutable $fecha;

    public function __construct(
        protected Producto $producto,
        protected int $cantidad,
        private string $usuario,
        ?DateTimeImmutable $fecha = null
    ) {
        if ($cantidad <= 0) {
            throw new InvalidArgumentException('La cantidad debe ser mayor que cero.');
        }
        if (trim($usuario) === '') {
            throw new InvalidArgumentException('Indique quién registra el movimiento.');
        }
        $this->fecha = $fecha ?? new DateTimeImmutable();
    }

    /** Cada hija dice qué tipo de movimiento es: "entrada" o "salida". */
    abstract public function tipo(): string;

    /** Cada hija sabe cómo cambia el stock del producto. */
    abstract public function aplicar(): void;

    public function getProducto(): Producto
    {
        return $this->producto;
    }

    public function getCantidad(): int
    {
        return $this->cantidad;
    }

    public function getUsuario(): string
    {
        return $this->usuario;
    }

    public function getFecha(): DateTimeImmutable
    {
        return $this->fecha;
    }

    /** Valor del movimiento a precio de venta. */
    public function importe(): float
    {
        return $this->producto->getPrecio() * $this->cantidad;
    }
}
