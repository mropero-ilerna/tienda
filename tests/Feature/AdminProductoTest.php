<?php

namespace Tests\Feature;

use App\Repositories\JsonProductoRepositorio;
use App\Repositories\ProductoRepositorio;
use Tests\TestCase;

/**
 * Pruebas del CRUD de productos del administrador (A1, A2 y A3).
 */
class AdminProductoTest extends TestCase
{
    /**
     * Ruta del archivo JSON temporal usado por esta prueba.
     *
     * @var string
     */
    private string $archivo;

    /**
     * Enlaza un repositorio JSON aislado para no tocar los datos reales.
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();

        $this->archivo = sys_get_temp_dir().DIRECTORY_SEPARATOR.'obrador_admin_'.uniqid().'.json';

        $this->app->bind(
            ProductoRepositorio::class,
            fn (): ProductoRepositorio => new JsonProductoRepositorio($this->archivo),
        );
    }

    /**
     * Elimina el archivo temporal al terminar la prueba.
     *
     * @return void
     */
    protected function tearDown(): void
    {
        @unlink($this->archivo);

        parent::tearDown();
    }

    /**
     * Inicia la petición con la sesión de un administrador.
     *
     * @return static
     */
    private function comoAdmin(): static
    {
        return $this->withSession([
            'usuario' => [
                'email' => 'admin@obrador.test',
                'nombre' => 'Admin Obrador',
                'rol' => 'admin',
            ],
        ]);
    }

    /**
     * Un administrador puede crear un producto válido.
     *
     * @return void
     */
    public function test_admin_crea_un_producto_valido(): void
    {
        $this->comoAdmin()
            ->post('/admin/productos', [
                'nombre' => 'Tarta de Navidad',
                'categoria' => 'Tarta',
                'precio' => 12.25,
                'stock' => 4,
                'peso_g' => 500,
            ])
            ->assertRedirect('/admin/productos')
            ->assertSessionHas('ok');

        $this->assertCount(9, app(ProductoRepositorio::class)->todos());
    }

    /**
     * Un precio no numérico debe fallar la validación.
     *
     * @return void
     */
    public function test_crear_producto_con_precio_no_numerico_falla_validacion(): void
    {
        $this->from('/admin/productos/create')
            ->comoAdmin()
            ->post('/admin/productos', [
                'nombre' => 'Producto inválido',
                'categoria' => 'Test',
                'precio' => 'no-es-un-numero',
                'stock' => 1,
                'peso_g' => 100,
            ])
            ->assertRedirect('/admin/productos/create')
            ->assertSessionHasErrors('precio');
    }

    /**
     * El administrador puede editar únicamente precio y stock.
     *
     * @return void
     */
    public function test_admin_edita_precio_y_stock(): void
    {
        $this->comoAdmin()
            ->put('/admin/productos/1', [
                'precio' => 9.99,
                'stock' => 3,
            ])
            ->assertRedirect('/admin/productos')
            ->assertSessionHas('ok');

        $producto = app(ProductoRepositorio::class)->buscar(1);

        $this->assertSame(9.99, $producto?->precio);
        $this->assertSame(3, $producto?->stock);
        $this->assertSame('Mantecados de canela', $producto?->nombre);
    }

    /**
     * Al eliminar un producto deja de aparecer en el catálogo.
     *
     * @return void
     */
    public function test_admin_elimina_un_producto(): void
    {
        $this->comoAdmin()
            ->delete('/admin/productos/2')
            ->assertRedirect('/admin/productos')
            ->assertSessionHas('ok');

        $this->assertNull(app(ProductoRepositorio::class)->buscar(2));

        $this->get('/')
            ->assertOk()
            ->assertDontSee('Mantecados de limón');
    }
}
