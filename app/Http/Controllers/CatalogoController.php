<?php

namespace App\Http\Controllers;

use App\Repositories\ProductoRepositorio;
use Illuminate\View\View;

/**
 * Muestra el catálogo público de productos.
 */
final class CatalogoController extends Controller
{
    /**
     * @param ProductoRepositorio $productos Repositorio de productos.
     */
    public function __construct(
        private readonly ProductoRepositorio $productos,
    ) {
    }

    /**
     * Muestra todos los productos disponibles en el catálogo.
     *
     * @return View
     */
    public function index(): View
    {
        return view('catalogo.index', [
            'productos' => $this->productos->todos(),
        ]);
    }

    /**
     * Muestra únicamente los productos agotados.
     *
     * @return View
     */
    public function agotados(): View
    {
        return view('catalogo.agotados', [
            'productos' => $this->productos->agotados(),
        ]);
    }
}
