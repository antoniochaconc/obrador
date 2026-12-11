<?php

namespace App\Enums;

/** Roles posibles de un usuario de la tienda. */
enum Rol: string
{
    case Admin = 'admin';
    case Cliente = 'customer';

    /** Devuelve la etiqueta legible usada en la interfaz. */
    public function etiqueta(): string
    {
        return match ($this) {
            self::Admin => 'Administrador',
            self::Cliente => 'Cliente',
        };
    }
}
