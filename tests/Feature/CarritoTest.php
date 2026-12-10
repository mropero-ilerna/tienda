<?php

namespace Tests\Feature;

use App\Repositories\JsonProductoRepositorio;
use App\Repositories\ProductoRepositorio;
use Tests\TestCase;

/**
 * Pruebas del carrito almacenado en la sesión.
 */
class CarritoTest extends TestCase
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

        $this->archivo = sys_get_temp_dir().DIRECTORY_SEPARATOR.'obrador_carrito_'.uniqid().'.json';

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
     * Añadir una cantidad válida guarda la línea en la sesión.
     *
     * @return void
     */
    public function test_anadir_cantidad_valida_guarda_el_carrito_en_sesion(): void
    {
        $this->post('/carrito/anadir', [
            'producto_id' => 1,
            'cantidad' => 2,
        ])
            ->assertRedirect('/')
            ->assertSessionHas('carrito.1', 2);
    }

    /**
     * Si se piden más unidades que el stock, se muestra un error y no se
     * supera la cantidad disponible.
     *
     * @return void
     */
    public function test_pedir_mas_stock_del_disponible_devuelve_error_y_no_supera_el_stock(): void
    {
        // El producto 6 (Bombones con licor) tiene exactamente 2 unidades.
        $this->post('/carrito/anadir', [
            'producto_id' => 6,
            'cantidad' => 2,
        ])->assertSessionHas('carrito.6', 2);

        $this->from('/')
            ->post('/carrito/anadir', [
                'producto_id' => 6,
                'cantidad' => 1,
            ])
            ->assertRedirect('/')
            ->assertSessionHas('error')
            ->assertSessionHas('carrito.6', 2);
    }
}
