<?php

namespace App\Repositories;

use App\Models\Usuario;

/**
 * Contrato de acceso a los usuarios de la aplicación.
 */
interface UsuarioRepositorio
{
    /**
     * Devuelve todos los usuarios disponibles.
     *
     * @return array<int, Usuario>
     */
    public function todos(): array;

    /**
     * Busca un usuario por su correo electrónico.
     *
     * @param  string  $email
     * @return Usuario|null
     */
    public function porEmail(string $email): ?Usuario;
}
