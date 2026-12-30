<?php
// Un producto de la tienda: sus datos están encapsulados y se validan al crearlo.
class Producto
{
    private string $codigo;
    private string $nombre;
    private float $precio;
    protected int $stock;

    public function __construct(string $codigo, string $nombre, float $precio, int $stock = 0)
    {
        if (trim($codigo) === '') {
            throw new InvalidArgumentException('El código es obligatorio.');
        }
        if ($precio <= 0) {
            throw new InvalidArgumentException("El precio de $nombre debe ser mayor a cero.");
        }
        if ($stock < 0) {
            throw new InvalidArgumentException('El stock no puede ser negativo.');
        }
        $this->codigo = strtoupper(trim($codigo));
        $this->nombre = trim($nombre);
        $this->precio = $precio;
        $this->stock = $stock;
    }

    public function getCodigo(): string { return $this->codigo; }
    public function getNombre(): string { return $this->nombre; }
    public function getPrecio(): float { return $this->precio; }
    public function getStock(): int { return $this->stock; }

    public function entrada(int $cantidad): void
    {
        if ($cantidad <= 0) {
            throw new InvalidArgumentException('La cantidad de entrada debe ser mayor a cero.');
        }
        $this->stock += $cantidad;
    }

    public function salida(int $cantidad): void
    {
        if ($cantidad <= 0) {
            throw new InvalidArgumentException('La cantidad de salida debe ser mayor a cero.');
        }
        if ($cantidad > $this->stock) {
            throw new StockInsuficienteException($this, $cantidad);
        }
        $this->stock -= $cantidad;
    }

    public function valorEnStock(): float
    {
        return $this->precio * $this->stock;
    }

    public function descripcion(): string
    {
        return sprintf('%s %s (Bs %.2f, stock %d)', $this->codigo, $this->nombre, $this->precio, $this->stock);
    }
}
