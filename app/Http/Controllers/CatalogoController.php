<?php

namespace App\Http\Controllers;

use App\Repositories\ProductoRepositorio;

class CatalogoController extends Controller
{
    public function __construct(private ProductoRepositorio $productos) {}

    /** Muestra el catálogo completo. */
    public function index()
    {
        return view('catalogo.index', ['productos' => $this->productos->todos()]);
    }

    /** Muestra únicamente los productos sin stock. */
    public function agotados()
    {
        return view('catalogo.agotados', ['productos' => $this->productos->agotados()]);
    }
}
