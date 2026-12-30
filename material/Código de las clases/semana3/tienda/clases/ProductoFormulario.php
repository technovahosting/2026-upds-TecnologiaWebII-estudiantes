<?php
declare(strict_types=1);

/**
 * Pasa los datos del formulario de productos a un objeto Producto, y al revés.
 * Las reglas del producto (código, nombre, precio, stock) siguen en la clase Producto.
 */
class ProductoFormulario
{
    public const CAMPOS = ['codigo', 'nombre', 'categoria_id', 'proveedor_id', 'precio', 'stock', 'vence'];

    public function __construct(
        private CategoriaRepositorio $categorias,
        private ProveedorRepositorio $proveedores
    ) {
    }

    /** Valores para un formulario vacío. */
    public static function vacio(): array
    {
        $valores = array_fill_keys(self::CAMPOS, '');
        $valores['stock'] = '0';
        return $valores;
    }

    /** Valores de un producto existente, para editarlo. */
    public static function desdeProducto(Producto $producto): array
    {
        return [
            'codigo'       => $producto->getCodigo(),
            'nombre'       => $producto->getNombre(),
            'categoria_id' => (string) $producto->getCategoria()->getId(),
            'proveedor_id' => (string) $producto->getProveedor()?->getId(),
            'precio'       => (string) $producto->getPrecio(),
            'stock'        => (string) $producto->getStock(),
            'vence'        => $producto instanceof ProductoPerecedero ? $producto->getVence()->format('Y-m-d') : '',
        ];
    }

    /** Toma del POST solo los campos esperados, como texto y sin espacios en los extremos. */
    public static function leer(array $post): array
    {
        $valores = [];
        foreach (self::CAMPOS as $campo) {
            $valor = $post[$campo] ?? '';
            $valores[$campo] = is_string($valor) ? trim($valor) : '';
        }
        return $valores;
    }

    /**
     * Crea el Producto con lo que escribió el usuario. Lanza InvalidArgumentException con un mensaje claro.
     * Al editar ($actual), el stock no se toma del formulario: se conserva el de la base de datos.
     */
    public function armar(array $valores, ?Producto $actual = null): Producto
    {
        $categoria = $this->categorias->buscarPorId((int) $valores['categoria_id']);
        if ($categoria === null) {
            throw new InvalidArgumentException('Elija la categoría.');
        }

        $proveedor = null;
        if ($valores['proveedor_id'] !== '') {
            $proveedor = $this->proveedores->buscarPorId((int) $valores['proveedor_id']);
            if ($proveedor === null) {
                throw new InvalidArgumentException('El proveedor elegido no existe.');
            }
        }

        $precio = filter_var($valores['precio'], FILTER_VALIDATE_FLOAT);
        if ($precio === false) {
            throw new InvalidArgumentException('El precio debe ser un número (use punto para los decimales).');
        }

        if ($actual === null) {
            $stock = filter_var($valores['stock'], FILTER_VALIDATE_INT);
            if ($stock === false) {
                throw new InvalidArgumentException('El stock debe ser un número entero.');
            }
        } else {
            $stock = $actual->getStock();
        }

        if ($valores['vence'] === '') {
            $producto = new Producto($valores['codigo'], $valores['nombre'], $categoria, $precio, $stock, $proveedor);
        } else {
            $vence = DateTimeImmutable::createFromFormat('!Y-m-d', $valores['vence']);
            if ($vence === false || $vence->format('Y-m-d') !== $valores['vence']) {
                throw new InvalidArgumentException('La fecha de vencimiento no es válida.');
            }
            $producto = new ProductoPerecedero($valores['codigo'], $valores['nombre'], $categoria, $precio, $stock, $vence, $proveedor);
        }

        if ($actual !== null) {
            $producto->setId($actual->getId());
        }
        return $producto;
    }
}
