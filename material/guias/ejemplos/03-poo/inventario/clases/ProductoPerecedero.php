<?php
// Un producto que vence: hereda todo de Producto y agrega la fecha de vencimiento.
class ProductoPerecedero extends Producto
{
    private DateTimeImmutable $vence;

    public function __construct(string $codigo, string $nombre, float $precio, int $stock, string $vence)
    {
        parent::__construct($codigo, $nombre, $precio, $stock);
        $fecha = DateTimeImmutable::createFromFormat('!Y-m-d', $vence);
        if ($fecha === false) {
            throw new InvalidArgumentException("La fecha de vencimiento de $nombre no es válida: $vence");
        }
        $this->vence = $fecha;
    }

    public function getVence(): DateTimeImmutable { return $this->vence; }

    public function diasParaVencer(DateTimeImmutable $hoy): int
    {
        return (int) $hoy->diff($this->vence)->format('%r%a');
    }

    // Sobrescribe el método del padre y reutiliza su resultado.
    public function descripcion(): string
    {
        return parent::descripcion() . ' vence el ' . $this->vence->format('d/m/Y');
    }
}
