<?php
declare(strict_types=1);

/**
 * Proveedor que entrega mercadería a la tienda.
 */
class Proveedor
{
    private string $nombre;
    private string $telefono;

    public function __construct(private int $id, string $nombre, string $telefono)
    {
        $nombre = trim($nombre);
        if ($nombre === '') {
            throw new InvalidArgumentException('El nombre del proveedor es obligatorio.');
        }
        $this->nombre = $nombre;
        $this->setTelefono($telefono);
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getNombre(): string
    {
        return $this->nombre;
    }

    public function getTelefono(): string
    {
        return $this->telefono;
    }

    public function setTelefono(string $telefono): void
    {
        $telefono = trim($telefono);
        if (!preg_match('/^\d{7,8}$/', $telefono)) {
            throw new InvalidArgumentException('El teléfono debe tener 7 u 8 dígitos, sin espacios.');
        }
        $this->telefono = $telefono;
    }
}
