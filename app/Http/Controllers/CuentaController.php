<?php

namespace App\Http\Controllers;

class CuentaController extends Controller
{
    /** Muestra los datos del usuario guardados en la sesión. */
    public function index()
    {
        return view('cuenta.index', ['usuario' => session('usuario')]);
    }
}
