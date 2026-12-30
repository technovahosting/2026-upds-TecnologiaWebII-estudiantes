<?php
declare(strict_types=1);

/** Entrada de mercadería: compra a un proveedor o devolución. Suma al stock. */
class Entrada extends Movimiento
{
    public function tipo(): string
    {
        return 'entrada';
    }

    public function aplicar(): void
    {
        $this->producto->aumentarStock($this->cantidad);
    }
}
