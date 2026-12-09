<?php

namespace App\Models;

use App\Enums\Rol;
use Illuminate\Support\Facades\Hash;

/**
 * Usuario de la aplicación almacenado en memoria.
 *
 * La contraseña nunca se guarda en claro: solo se conserva su hash y se
 * comprueba mediante el facade Hash de Laravel.
 */
final class Usuario
{
    /**
     * Crea un usuario con su rol y el hash de su contraseña.
     *
     * @param  string  $email  Correo electrónico de acceso.
     * @param  string  $nombre  Nombre visible.
     * @param  Rol  $rol  Rol que determina los permisos.
     * @param  string  $hash  Hash bcrypt de la contraseña.
     */
    public function __construct(
        public readonly string $email,
        public readonly string $nombre,
        public readonly Rol $rol,
        private readonly string $hash,
    ) {}

    /**
     * Comprueba si la contraseña indicada corresponde con el hash guardado.
     *
     * @param  string  $clave  Contraseña en claro introducida por el usuario.
     * @return bool
     */
    public function claveCorrecta(string $clave): bool
    {
        return Hash::check($clave, $this->hash);
    }

    /**
     * Indica si el usuario tiene rol de administrador.
     *
     * @return bool
     */
    public function esAdmin(): bool
    {
        return $this->rol === Rol::Admin;
    }
}
