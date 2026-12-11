<?php

namespace App\Models;

use App\Enums\Rol;
use Illuminate\Support\Facades\Hash;

/** Representa un usuario registrado y protege su hash de contraseña. */
final class Usuario
{
    public function __construct(
        public readonly string $email,
        public readonly string $nombre,
        public readonly Rol $rol,
        private readonly string $hash,
    ) {}

    /** Comprueba una contraseña en claro contra su hash. */
    public function claveCorrecta(string $clave): bool
    {
        return Hash::check($clave, $this->hash);
    }

    /** Indica si el usuario tiene permisos administrativos. */
    public function esAdmin(): bool
    {
        return $this->rol === Rol::Admin;
    }
}
