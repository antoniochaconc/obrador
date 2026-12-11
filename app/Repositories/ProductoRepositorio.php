<?php

namespace App\Repositories;

use App\Models\Producto;

interface ProductoRepositorio
{
    /** @return array<int, Producto> */
    public function todos(): array;

    public function buscar(int $id): ?Producto;

    /** @return array<int, Producto> */
    public function agotados(): array;

    /** @param array<string, mixed> $datos */
    public function crear(array $datos): Producto;

    /** @param array<string, mixed> $datos */
    public function actualizar(int $id, array $datos): void;

    public function eliminar(int $id): void;
}
