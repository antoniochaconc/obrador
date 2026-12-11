<?php

namespace Tests\Feature;

use App\Repositories\JsonProductoRepositorio;
use App\Repositories\ProductoRepositorio;
use Tests\TestCase;

class CarritoTest extends TestCase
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

    private function conAdmin(): static
    {
        return $this->withSession(['usuario' => [
            'email' => 'admin@obrador.test',
            'nombre' => 'Admin Obrador',
            'rol' => 'admin',
        ]]);
    }

    public function test_añadir_al_carrito_guarda_la_cantidad(): void
    {
        $this->post('/carrito/anadir', [
            'producto_id' => 1,
            'cantidad' => 2,
        ])
            ->assertSessionHas('carrito.1', 2);
    }

    public function test_no_permite_superar_el_stock(): void
    {
        $this->post('/carrito/anadir', [
            'producto_id' => 6,
            'cantidad' => 3,
        ])
            ->assertSessionHas('error');
    }

    public function test_un_admin_puede_crear_un_producto_valido(): void
    {
        $this->conAdmin()->post('/admin/productos', [
            'nombre' => 'Tarta de trufa',
            'categoria' => 'Tarta',
            'precio' => 12.50,
            'stock' => 4,
            'peso_g' => 500,
        ])->assertSessionHasNoErrors();

        $productos = app(ProductoRepositorio::class)->todos();
        $this->assertCount(9, $productos);
    }

    public function test_un_precio_no_numerico_falla_la_validacion(): void
    {
        $this->conAdmin()->post('/admin/productos', [
            'nombre' => 'Producto inválido',
            'categoria' => 'Prueba',
            'precio' => 'texto',
            'stock' => 2,
            'peso_g' => 300,
        ])
            ->assertSessionHasErrors('precio');
    }

    public function test_eliminar_un_producto_lo_saca_del_catalogo(): void
    {
        $this->conAdmin()->delete('/admin/productos/1')
            ->assertRedirect(route('admin.productos.index'));

        $this->get('/')
            ->assertDontSee('Mantecados de canela');
    }
}
