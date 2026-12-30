<?php
declare(strict_types=1);

/** Salida de mercadería: venta, merma o vencimiento. Resta del stock y falla si no alcanza. */
class Salida extends Movimiento
{
    public function tipo(): string
    {
        return 'salida';
    }

    public function aplicar(): void
    {
        $this->producto->disminuirStock($this->cantidad);   // puede lanzar StockInsuficienteException
    }
}
