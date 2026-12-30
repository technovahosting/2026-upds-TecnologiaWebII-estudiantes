<?php
declare(strict_types=1);

/**
 * Se lanza cuando se quiere sacar más unidades de las que hay en stock.
 */
class StockInsuficienteException extends RuntimeException
{
    public function __construct(private Producto $producto, private int $solicitado)
    {
        parent::__construct(sprintf(
            'Stock insuficiente de «%s»: hay %d y se pidieron %d.',
            $producto->getNombre(),
            $producto->getStock(),
            $solicitado
        ));
    }

    public function getProducto(): Producto
    {
        return $this->producto;
    }

    public function getSolicitado(): int
    {
        return $this->solicitado;
    }
}
