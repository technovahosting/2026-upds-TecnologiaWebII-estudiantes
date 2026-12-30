<?php
declare(strict_types=1);

/**
 * Categoría de productos (Abarrotes, Bebidas, Lácteos...).
 */
class Categoria
{
    private string $nombre;

    // $id usa promoción de propiedades del constructor (PHP 8): se declara y se asigna en una sola línea.
    public function __construct(private int $id, string $nombre)
    {
        $nombre = trim($nombre);
        if ($nombre === '') {
            throw new InvalidArgumentException('El nombre de la categoría es obligatorio.');
        }
        $this->nombre = $nombre;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getNombre(): string
    {
        return $this->nombre;
    }
}
