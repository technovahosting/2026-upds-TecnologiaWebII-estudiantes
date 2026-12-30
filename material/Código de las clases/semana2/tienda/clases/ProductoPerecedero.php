<?php
declare(strict_types=1);

/**
 * Producto con fecha de vencimiento (leche, yogur, pan...). Hereda todo de Producto y agrega la fecha.
 */
class ProductoPerecedero extends Producto
{
    public const DIAS_AVISO = 30;

    public function __construct(
        string $codigo,
        string $nombre,
        Categoria $categoria,
        float $precio,
        int $stock,
        private DateTimeImmutable $vence,
        ?Proveedor $proveedor = null
    ) {
        parent::__construct($codigo, $nombre, $categoria, $precio, $stock, $proveedor);
    }

    public function getVence(): DateTimeImmutable
    {
        return $this->vence;
    }

    public function diasParaVencer(?DateTimeImmutable $hoy = null): int
    {
        $hoy = $hoy ?? new DateTimeImmutable('today');
        $dias = (int) $hoy->diff($this->vence)->days;
        return $this->vence < $hoy ? -$dias : $dias;
    }

    // Sobrescribe el método del padre: primero revisa la fecha y, si está bien, usa la regla de Producto.
    public function estado(?DateTimeImmutable $hoy = null): string
    {
        $dias = $this->diasParaVencer($hoy);
        if ($dias < 0) {
            return 'Vencido';
        }
        if ($dias <= self::DIAS_AVISO) {
            return 'Por vencer';
        }
        return parent::estado($hoy);
    }
}
