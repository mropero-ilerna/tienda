<?php

namespace App\Repositories;

use App\Enums\Rol;
use App\Models\Usuario;

/**
 * Repositorio de usuarios en memoria.
 *
 * Se mantienen hashes bcrypt precalculados para no pagar el coste de generar
 * dos hashes en cada petición; ambos se verifican con Hash::check.
 */
final class ArrayUsuarioRepositorio implements UsuarioRepositorio
{
    private const HASH_ADMIN = '$2y$12$qDNTZJMHIP8Yv6pOv3R5EuT1mlQJfNIxMm0JQBvcnZhERmUxg9hr2';

    private const HASH_CLIENTE = '$2y$12$ChNn5qOTgMIVMFZvUvem5O6f74q5P9LSd5RKrXVJjubsJEI45vaTe';

    /**
     * @var array<int, Usuario>
     */
    private readonly array $usuarios;

    /**
     * Carga los dos usuarios de demostración de la aplicación.
     */
    public function __construct()
    {
        $this->usuarios = [
            new Usuario('admin@obrador.test', 'Admin Obrador', Rol::Admin, self::HASH_ADMIN),
            new Usuario('cliente@obrador.test', 'Lucía Cliente', Rol::Cliente, self::HASH_CLIENTE),
        ];
    }

    /**
     * Devuelve los usuarios en memoria.
     *
     * @return array<int, Usuario>
     */
    public function todos(): array
    {
        return $this->usuarios;
    }

    /**
     * Busca un usuario por correo electrónico sin distinguir mayúsculas.
     *
     * @param  string  $email
     * @return Usuario|null
     */
    public function porEmail(string $email): ?Usuario
    {
        $buscado = mb_strtolower(trim($email));

        foreach ($this->usuarios as $usuario) {
            if (mb_strtolower($usuario->email) === $buscado) {
                return $usuario;
            }
        }

        return null;
    }
}
