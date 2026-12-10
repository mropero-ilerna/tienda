<?php

namespace Tests\Feature;

use App\Repositories\JsonProductoRepositorio;
use App\Repositories\ProductoRepositorio;
use Tests\TestCase;

/**
 * Pruebas del catálogo público y de la página de productos agotados.
 */
class CatalogoTest extends TestCase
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

        $this->archivo = sys_get_temp_dir().DIRECTORY_SEPARATOR.'obrador_catalogo_'.uniqid().'.json';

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
     * Comprueba que el catálogo muestra productos del archivo inicial.
     *
     * @return void
     */
    public function test_catalogo_muestra_los_productos_iniciales(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Mantecados de canela')
            ->assertSee('Turrón de Jijona');
    }

    /**
     * Comprueba que la página de agotados solo lista productos sin stock.
     *
     * @return void
     */
    public function test_agotados_muestra_solo_los_productos_sin_stock(): void
    {
        $this->get('/agotados')
            ->assertOk()
            ->assertSee('Polvorones de almendra')
            ->assertDontSee('Roscos de vino')
            ->assertDontSee('Mantecados de canela');
    }
}
