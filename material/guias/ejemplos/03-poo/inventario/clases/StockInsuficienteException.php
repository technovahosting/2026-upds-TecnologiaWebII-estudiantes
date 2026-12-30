<?php
// Excepción propia: dice qué producto no alcanzó y cuánto se pidió.
class StockInsuficienteException extends Exception
{
    public function __construct(Producto $producto, int $pedido)
    {
        parent::__construct(sprintf(
            'Stock insuficiente de %s: se pidieron %d y hay %d.',
            $producto->getNombre(), $pedido, $producto->getStock()
        ));
    }
}
