<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductoRequest;
use App\Repositories\ProductoRepositorio;
use Illuminate\Http\RedirectResponse;

class ProductoController extends Controller
{
    public function __construct(private ProductoRepositorio $productos) {}

    /** Lista todos los productos para la administración. */
    public function index()
    {
        return view('admin.productos.index', ['productos' => $this->productos->todos()]);
    }

    /** Muestra el formulario de creación. */
    public function create()
    {
        return view('admin.productos.create');
    }

    /** Crea un producto validado y vuelve a la lista. */
    public function store(ProductoRequest $request): RedirectResponse
    {
        $this->productos->crear($request->validated());

        return redirect()->route('admin.productos.index')
            ->with('ok', 'Producto creado correctamente.');
    }

    /** Muestra el formulario de edición. */
    public function edit(int $producto)
    {
        $registro = $this->productos->buscar($producto);
        if ($registro === null) {
            abort(404);
        }

        return view('admin.productos.edit', ['producto' => $registro]);
    }

    /** Actualiza el producto existente. */
    public function update(ProductoRequest $request, int $producto): RedirectResponse
    {
        if ($this->productos->buscar($producto) === null) {
            abort(404);
        }

        $this->productos->actualizar($producto, $request->validated());

        return redirect()->route('admin.productos.index')
            ->with('ok', 'Producto actualizado correctamente.');
    }

    /** Elimina un producto y vuelve a la lista. */
    public function destroy(int $producto): RedirectResponse
    {
        if ($this->productos->buscar($producto) === null) {
            abort(404);
        }

        $this->productos->eliminar($producto);

        return redirect()->route('admin.productos.index')
            ->with('ok', 'Producto eliminado correctamente.');
    }
}
