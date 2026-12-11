<?php

namespace App\Repositories;

use App\Models\Producto;

/** Guarda el catálogo en un archivo JSON mediante el contrato de repositorio. */
class JsonProductoRepositorio implements ProductoRepositorio
{
    private const INICIALES = [
        ['id' => 1, 'nombre' => 'Mantecados de canela', 'categoria' => 'Mantecado', 'precio' => 4.50, 'stock' => 12, 'peso_g' => 300],
        ['id' => 2, 'nombre' => 'Mantecados de limón', 'categoria' => 'Mantecado', 'precio' => 4.50, 'stock' => 9, 'peso_g' => 300],
        ['id' => 3, 'nombre' => 'Hojaldrinas de cabello de ángel', 'categoria' => 'Hojaldrina', 'precio' => 3.90, 'stock' => 6, 'peso_g' => 250],
        ['id' => 4, 'nombre' => 'Polvorones de almendra', 'categoria' => 'Polvorón', 'precio' => 5.20, 'stock' => 0, 'peso_g' => 350],
        ['id' => 5, 'nombre' => 'Bombones de chocolate negro', 'categoria' => 'Bombón', 'precio' => 8.50, 'stock' => 5, 'peso_g' => 200],
        ['id' => 6, 'nombre' => 'Bombones con licor', 'categoria' => 'Bombón', 'precio' => 11.90, 'stock' => 2, 'peso_g' => 200],
        ['id' => 7, 'nombre' => 'Turrón de Jijona', 'categoria' => 'Turrón', 'precio' => 6.90, 'stock' => 10, 'peso_g' => 250],
        ['id' => 8, 'nombre' => 'Roscos de vino', 'categoria' => 'Rosco', 'precio' => 3.50, 'stock' => 15, 'peso_g' => 400],
    ];

    private string $ruta;

    public function __construct(?string $ruta = null)
    {
        $this->ruta = $ruta ?? storage_path('app/productos.json');
    }

    /** @return array<int, array<string, mixed>> */
    private function cargar(): array
    {
        if (! file_exists($this->ruta)) {
            $directorio = dirname($this->ruta);
            if (! is_dir($directorio)) {
                mkdir($directorio, 0775, true);
            }
            $this->guardar(self::INICIALES);
        }

        return json_decode(file_get_contents($this->ruta), true, 512, JSON_THROW_ON_ERROR);
    }

    /** @param array<int, array<string, mixed>> $filas */
    private function guardar(array $filas): void
    {
        file_put_contents(
            $this->ruta,
            json_encode(array_values($filas), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR),
            LOCK_EX
        );
    }

    /**
     * Ejecuta una modificación bajo un bloqueo exclusivo entre procesos.
     *
     * @param  callable(array<int, array<string, mixed>>): array<int, array<string, mixed>>  $modificacion
     */
    private function modificarConBloqueo(callable $modificacion): array
    {
        $directorio = dirname($this->ruta);
        if (! is_dir($directorio)) {
            mkdir($directorio, 0775, true);
        }

        $bloqueo = fopen($this->ruta.'.lock', 'c');
        if ($bloqueo === false) {
            throw new \RuntimeException('No se pudo abrir el bloqueo del catálogo.');
        }

        try {
            flock($bloqueo, LOCK_EX);
            $filas = $this->cargar();
            $filas = $modificacion($filas);
            $this->guardar($filas);

            return $filas;
        } finally {
            flock($bloqueo, LOCK_UN);
            fclose($bloqueo);
        }
    }

    /** @return array<int, Producto> */
    public function todos(): array
    {
        return array_map(fn (array $fila) => Producto::desdeArray($fila), $this->cargar());
    }

    /** Busca un producto por su identificador. */
    public function buscar(int $id): ?Producto
    {
        foreach ($this->todos() as $producto) {
            if ($producto->id === $id) {
                return $producto;
            }
        }

        return null;
    }

    /** @return array<int, Producto> */
    public function agotados(): array
    {
        return array_values(array_filter(
            $this->todos(),
            fn (Producto $producto) => $producto->estaAgotado()
        ));
    }

    /** Crea una fila nueva y devuelve el producto construido. */
    public function crear(array $datos): Producto
    {
        $filaCreada = null;
        $this->modificarConBloqueo(function (array $filas) use ($datos, &$filaCreada): array {
            $ids = array_column($filas, 'id');
            $id = $ids === [] ? 1 : max($ids) + 1;
            $filaCreada = [
                'id' => $id,
                'nombre' => $datos['nombre'],
                'categoria' => $datos['categoria'],
                'precio' => (float) $datos['precio'],
                'stock' => (int) $datos['stock'],
                'peso_g' => (int) $datos['peso_g'],
            ];
            $filas[] = $filaCreada;

            return $filas;
        });

        return Producto::desdeArray($filaCreada);
    }

    /** Actualiza precio y stock u otros datos de una fila existente. */
    public function actualizar(int $id, array $datos): void
    {
        $this->modificarConBloqueo(function (array $filas) use ($id, $datos): array {
            return array_map(function (array $fila) use ($id, $datos): array {
                if ((int) $fila['id'] !== $id) {
                    return $fila;
                }

                $fila['nombre'] = $datos['nombre'];
                $fila['categoria'] = $datos['categoria'];
                $fila['precio'] = (float) $datos['precio'];
                $fila['stock'] = (int) $datos['stock'];
                $fila['peso_g'] = (int) $datos['peso_g'];

                return $fila;
            }, $filas);
        });
    }

    /** Elimina la fila con el identificador indicado. */
    public function eliminar(int $id): void
    {
        $this->modificarConBloqueo(function (array $filas) use ($id): array {
            $filas = array_filter(
                $filas,
                fn (array $fila): bool => (int) $fila['id'] !== $id
            );

            return array_values($filas);
        });
    }
}
