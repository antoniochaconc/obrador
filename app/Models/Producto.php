<?php

namespace App\Models;

/** Representa un producto del catálogo y sus reglas básicas. */
final class Producto
{
    public function __construct(
        public readonly int $id,
        public readonly string $nombre,
        public readonly string $categoria,
        public readonly float $precio,
        public readonly int $stock,
        public readonly int $pesoG,
    ) {}

    /** Crea un producto a partir de una fila del repositorio. */
    public static function desdeArray(array $fila): self
    {
        return new self(
            (int) $fila['id'],
            (string) $fila['nombre'],
            (string) $fila['categoria'],
            (float) $fila['precio'],
            (int) $fila['stock'],
            (int) $fila['peso_g'],
        );
    }

    /** Devuelve la imagen del producto o una imagen por defecto. */
    public function imagen(): string
    {
        return file_exists(public_path("img/product-{$this->id}.svg"))
            ? "img/product-{$this->id}.svg"
            : 'img/product-1.svg';
    }

    /** Devuelve el precio con formato localizado. */
    public function precioFormateado(): string
    {
        return number_format($this->precio, 2, ',', '.').' €';
    }

    /** Indica si el producto no dispone de unidades. */
    public function estaAgotado(): bool
    {
        return $this->stock <= 0;
    }
}
