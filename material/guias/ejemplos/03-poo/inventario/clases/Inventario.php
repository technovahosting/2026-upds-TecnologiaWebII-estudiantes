<?php
// El inventario guarda los productos por código y calcula totales.
class Inventario
{
    /** @var Producto[] */
    private array $productos = [];

    public function agregar(Producto $producto): void
    {
        $codigo = $producto->getCodigo();
        if (isset($this->productos[$codigo])) {
            throw new InvalidArgumentException("Ya existe un producto con el código $codigo.");
        }
        $this->productos[$codigo] = $producto;
    }

    public function buscar(string $codigo): Producto
    {
        $codigo = strtoupper(trim($codigo));
        if (!isset($this->productos[$codigo])) {
            throw new OutOfBoundsException("No existe el producto $codigo.");
        }
        return $this->productos[$codigo];
    }

    /** @return Producto[] */
    public function todos(): array
    {
        return array_values($this->productos);
    }

    public function valorTotal(): float
    {
        $total = 0;
        foreach ($this->productos as $p) {
            $total += $p->valorEnStock();
        }
        return $total;
    }

    /** @return ProductoPerecedero[] los que vencen dentro de $dias días (o ya vencieron) */
    public function porVencer(DateTimeImmutable $hoy, int $dias): array
    {
        return array_values(array_filter(
            $this->productos,
            fn ($p) => $p instanceof ProductoPerecedero && $p->diasParaVencer($hoy) <= $dias
        ));
    }
}
