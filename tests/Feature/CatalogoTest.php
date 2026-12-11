<?php

namespace Tests\Feature;

use App\Repositories\JsonProductoRepositorio;
use App\Repositories\ProductoRepositorio;
use Tests\TestCase;

class CatalogoTest extends TestCase
{
    private string $ruta;

    protected function setUp(): void
    {
        parent::setUp();
        $this->ruta = sys_get_temp_dir().'/obrador_productos_'.uniqid().'.json';
        $this->app->bind(
            ProductoRepositorio::class,
            fn () => new JsonProductoRepositorio($this->ruta)
        );
    }

    protected function tearDown(): void
    {
        @unlink($this->ruta);
        parent::tearDown();
    }

    public function test_el_catalogo_muestra_los_productos_iniciales(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Mantecados de canela')
            ->assertSee('Turrón de Jijona');
    }

    public function test_agotados_solo_lista_los_sin_stock(): void
    {
        $this->get('/agotados')
            ->assertOk()
            ->assertSee('Polvorones de almendra')
            ->assertDontSee('Roscos de vino');
    }
}
