<?php

namespace App\Repositories;

use App\Models\Usuario;

interface UsuarioRepositorio
{
    /** @return array<int, Usuario> */
    public function todos(): array;

    public function porEmail(string $email): ?Usuario;
}
