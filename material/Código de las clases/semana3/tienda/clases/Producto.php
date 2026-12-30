<?php
declare(strict_types=1);

/**
 * Producto de la tienda. Los atributos son privados: solo se cambian con métodos que validan.
 */
class Producto
{
    public const STOCK_MINIMO = 5;

    private string $codigo;
    private string $nombre;
    private float $precio;
    private int $stock;
    private ?int $id = null;   // lo asigna la base de datos (AUTO_INCREMENT)

    public function __construct(
        string $codigo,
        string $nombre,
        private Categoria $categoria,
        float $precio,
        int $stock = 0,
        private ?Proveedor $proveedor = null
    ) {
        $this->setCodigo($codigo);
        $this->setNombre($nombre);
        $this->setPrecio($precio);
        if ($stock < 0) {
            throw new InvalidArgumentException('El stock inicial no puede ser negativo.');
        }
        $this->stock = $stock;
    }

    // ---- Lectura (getters) ----

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCodigo(): string
    {
        return $this->codigo;
    }

    public function getNombre(): string
    {
        return $this->nombre;
    }

    public function getCategoria(): Categoria
    {
        return $this->categoria;
    }

    public function getProveedor(): ?Proveedor
    {
        return $this->proveedor;
    }

    public function getPrecio(): float
    {
        return $this->precio;
    }

    public function getStock(): int
    {
        return $this->stock;
    }

    // ---- Escritura con validación (setters) ----

    public function setId(int $id): void
    {
        $this->id = $id;
    }

    private function setCodigo(string $codigo): void
    {
        $codigo = strtoupper(trim($codigo));
        if (!preg_match('/^[A-Z0-9-]{3,20}$/', $codigo)) {
            throw new InvalidArgumentException('El código debe tener de 3 a 20 letras, números o guiones.');
        }
        $this->codigo = $codigo;
    }

    public function setNombre(string $nombre): void
    {
        $nombre = trim($nombre);
        if ($nombre === '' || mb_strlen($nombre) > 100) {
            throw new InvalidArgumentException('El nombre es obligatorio y no puede pasar de 100 caracteres.');
        }
        $this->nombre = $nombre;
    }

    public function setPrecio(float $precio): void
    {
        if ($precio <= 0) {
            throw new InvalidArgumentException('El precio debe ser mayor que cero.');
        }
        $this->precio = round($precio, 2);
    }

    // ---- Movimientos de stock (los usa Inventario a través de Entrada y Salida) ----

    public function aumentarStock(int $cantidad): void
    {
        if ($cantidad <= 0) {
            throw new InvalidArgumentException('La cantidad debe ser mayor que cero.');
        }
        $this->stock += $cantidad;
    }

    public function disminuirStock(int $cantidad): void
    {
        if ($cantidad <= 0) {
            throw new InvalidArgumentException('La cantidad debe ser mayor que cero.');
        }
        if ($cantidad > $this->stock) {
            throw new StockInsuficienteException($this, $cantidad);
        }
        $this->stock -= $cantidad;
    }

    // ---- Cálculos ----

    public function valorInventario(): float
    {
        return $this->precio * $this->stock;
    }

    public function estado(?DateTimeImmutable $hoy = null): string
    {
        if ($this->stock === 0) {
            return 'Sin stock';
        }
        if ($this->stock < self::STOCK_MINIMO) {
            return 'Stock bajo';
        }
        return 'Disponible';
    }
}
