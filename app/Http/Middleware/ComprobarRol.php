<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ComprobarRol
{
    /** Comprueba la sesión y permite solo los roles indicados. */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $usuario = $request->session()->get('usuario');

        if ($usuario === null) {
            return redirect()->guest(route('login'));
        }

        if (! in_array($usuario['rol'], $roles, true)) {
            abort(403);
        }

        return $next($request);
    }
}
