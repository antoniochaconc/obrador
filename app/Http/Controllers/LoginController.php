<?php

namespace App\Http\Controllers;

use App\Repositories\UsuarioRepositorio;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class LoginController extends Controller
{
    public function __construct(private UsuarioRepositorio $usuarios) {}

    /** Muestra el formulario de inicio de sesión. */
    public function mostrar()
    {
        return view('auth.login');
    }

    /** Valida las credenciales y conserva el usuario en la sesión. */
    public function entrar(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $usuario = $this->usuarios->porEmail($datos['email']);

        if ($usuario === null || ! $usuario->claveCorrecta($datos['password'])) {
            return back()
                ->withErrors(['email' => 'Correo o contraseña incorrectos.'])
                ->onlyInput('email');
        }

        $request->session()->regenerate();
        session(['usuario' => [
            'email' => $usuario->email,
            'nombre' => $usuario->nombre,
            'rol' => $usuario->rol->value,
        ]]);

        return redirect()->intended(route('catalogo'))->with('ok', 'Has iniciado sesión.');
    }

    /** Invalida la sesión y vuelve al catálogo. */
    public function salir(Request $request): RedirectResponse
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('catalogo')->with('ok', 'Sesión cerrada.');
    }
}
