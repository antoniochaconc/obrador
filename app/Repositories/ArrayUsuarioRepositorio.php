<?php

namespace App\Repositories;

use App\Enums\Rol;
use App\Models\Usuario;

/** Proporciona los usuarios de prueba definidos por la aplicación. */
class ArrayUsuarioRepositorio implements UsuarioRepositorio
{
    /** @return array<int, Usuario> */
    public function todos(): array
    {
        return [
            new Usuario(
                'admin@obrador.test',
                'Admin Obrador',
                Rol::Admin,
                '$2y$10$y7EbJreE6jpa/H8BvcKNXOBbR4drusbxqFdwRDHaxIMUSFuFgOmRK'
            ),
            new Usuario(
                'cliente@obrador.test',
                'Lucía Cliente',
                Rol::Cliente,
                '$2y$10$FCAInQDXrpTfR5aOYjDXP.wRdqOZXS0yph810RJ5k5ocJhG8te5Zq'
            ),
        ];
    }

    /** Busca un usuario por correo electrónico. */
    public function porEmail(string $email): ?Usuario
    {
        foreach ($this->todos() as $usuario) {
            if ($usuario->email === $email) {
                return $usuario;
            }
        }

        return null;
    }
}
