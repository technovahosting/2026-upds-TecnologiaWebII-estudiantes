<?php
declare(strict_types=1);

/**
 * Inventario de la tienda: guarda los productos y registra las entradas y salidas de stock.
 */
class Inventario
{
    /** @var array<string, Producto> productos indexados por código */
    private array $productos = [];

    /** @var Movimiento[] */
    private array $movimientos = [];

    public function agregar(Producto $producto): void
    {
        $codigo = $producto->getCodigo();
        if (isset($this->productos[$codigo])) {
            throw new InvalidArgumentException("Ya existe un producto con el código $codigo.");
        }
        $this->productos[$codigo] = $producto;
    }

    public function buscar(string $codigo): ?Producto
    {
        return $this->productos[strtoupper(trim($codigo))] ?? null;
    }

    /** Igual que buscar(), pero lanza una excepción si el producto no existe. */
    public function obtener(string $codigo): Producto
    {
        $producto = $this->buscar($codigo);
        if ($producto === null) {
            throw new InvalidArgumentException("No existe un producto con el código $codigo.");
        }
        return $producto;
    }

    /** @return Producto[] */
    public function productos(): array
    {
        return array_values($this->productos);
    }

    public function valorTotal(): float
    {
        $total = 0.0;
        foreach ($this->productos as $producto) {
            $total += $producto->valorInventario();
        }
        return $total;
    }

    /** @return Producto[] productos con stock menor al mínimo */
    public function conStockBajo(): array
    {
        return array_values(array_filter(
            $this->productos,
            fn(Producto $p) => $p->getStock() < Producto::STOCK_MINIMO
        ));
    }

    // ---- Movimientos ----

    public function registrar(Movimiento $movimiento): void
    {
        $movimiento->aplicar();            // si falla, lanza la excepción y no se guarda nada
        $this->movimientos[] = $movimiento;
    }

    public function registrarEntrada(string $codigo, int $cantidad, string $usuario): Entrada
    {
        $entrada = new Entrada($this->obtener($codigo), $cantidad, $usuario);
        $this->registrar($entrada);
        return $entrada;
    }

    public function registrarSalida(string $codigo, int $cantidad, string $usuario): Salida
    {
        $salida = new Salida($this->obtener($codigo), $cantidad, $usuario);
        $this->registrar($salida);
        return $salida;
    }

    /** @return Movimiento[] del más reciente al más antiguo */
    public function movimientos(): array
    {
        return array_reverse($this->movimientos);
    }

    public function totalUnidades(string $tipo): int
    {
        $total = 0;
        foreach ($this->movimientos as $movimiento) {
            if ($movimiento->tipo() === $tipo) {
                $total += $movimiento->getCantidad();
            }
        }
        return $total;
    }
}
