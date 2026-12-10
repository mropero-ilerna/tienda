<?php

namespace Tests\Feature;

use Tests\TestCase;

/**
 * Pruebas del acceso manual y del middleware de roles.
 */
class AccesoTest extends TestCase
{
    /**
     * Devuelve una sesión con un usuario administrador.
     *
     * @return array<string, array<string, string>>
     */
    private function sesionAdmin(): array
    {
        return [
            'usuario' => [
                'email' => 'admin@obrador.test',
                'nombre' => 'Admin Obrador',
                'rol' => 'admin',
            ],
        ];
    }

    /**
     * Un visitante sin sesión debe ser enviado al formulario de acceso.
     *
     * @return void
     */
    public function test_visitante_redirige_al_login(): void
    {
        $this->get('/admin')->assertRedirect('/login');
    }

    /**
     * Un cliente autenticado no puede entrar en el panel de administración.
     *
     * @return void
     */
    public function test_cliente_recibe_403(): void
    {
        $this->withSession([
            'usuario' => [
                'email' => 'cliente@obrador.test',
                'nombre' => 'Lucía Cliente',
                'rol' => 'customer',
            ],
        ])->get('/admin')->assertForbidden();
    }

    /**
     * Un administrador puede ver el panel y sus usuarios.
     *
     * @return void
     */
    public function test_admin_recibe_200(): void
    {
        $this->withSession($this->sesionAdmin())
            ->get('/admin')
            ->assertOk()
            ->assertSee('Admin Obrador')
            ->assertSee('Gestionar productos');
    }

    /**
     * Un login correcto guarda el rol y redirige al catálogo.
     *
     * @return void
     */
    public function test_login_valido_guarda_el_rol_y_redirige_al_catalogo(): void
    {
        $this->post('/login', [
            'email' => 'admin@obrador.test',
            'password' => 'Admin123!',
        ])
            ->assertRedirect('/')
            ->assertSessionHas('usuario.rol', 'admin')
            ->assertSessionHas('usuario.email', 'admin@obrador.test');
    }

    /**
     * Un login incorrecto vuelve con un error de validación en el correo.
     *
     * @return void
     */
    public function test_login_incorrecto_falla_con_error_en_email(): void
    {
        $this->from('/login')
            ->post('/login', [
                'email' => 'admin@obrador.test',
                'password' => 'contraseña-incorrecta',
            ])
            ->assertRedirect('/login')
            ->assertSessionHasErrors('email');
    }
}
