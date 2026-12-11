<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;

class TemaController extends Controller
{
    /** Cambia, restablece o ignora la preferencia de tema. */
    public function cambiar(string $valor): RedirectResponse
    {
        $respuesta = redirect()->route('catalogo');

        if (in_array($valor, ['light', 'dark'], true)) {
            return $respuesta->withCookie(cookie('theme', $valor, 60 * 24 * 30));
        }

        if ($valor === 'reset') {
            return $respuesta->withCookie(cookie()->forget('theme'));
        }

        return $respuesta;
    }
}
