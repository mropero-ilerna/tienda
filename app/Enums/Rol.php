<?php

namespace App\Enums;

/**
 * Roles disponibles para los usuarios del obrador.
 */
enum Rol: string
{
    case Admin = 'admin';
    case Cliente = 'customer';

    /**
     * Devuelve la etiqueta legible del rol para mostrarla en la interfaz.
     *
     * @return string
     */
    public function etiqueta(): string
    {
        return match ($this) {
            self::Admin => 'Administrador',
            self::Cliente => 'Cliente',
        };
    }
}
