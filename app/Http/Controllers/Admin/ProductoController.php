<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ActualizarProductoRequest;
use App\Http\Requests\ProductoRequest;
use App\Repositories\ProductoRepositorio;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * CRUD de productos para el administrador del obrador.
 */
final class ProductoController extends Controller
{
    /**
     * @param  ProductoRepositorio  $productos  Repositorio de productos.
     */
    public function __construct(
        private readonly ProductoRepositorio $productos,
    ) {}

    /**
     * Lista todos los productos con sus acciones de administración.
     *
     * @return View
     */
    public function index(): View
    {
        return view('admin.productos.index', [
            'productos' => $this->productos->todos(),
        ]);
    }

    /**
     * Muestra el formulario de alta de producto.
     *
     * @return View
     */
    public function create(): View
    {
        return view('admin.productos.create');
    }

    /**
     * Guarda un producto nuevo.
     *
     * @param  ProductoRequest  $request
     * @return RedirectResponse
     */
    public function store(ProductoRequest $request): RedirectResponse
    {
        $this->productos->crear($request->validated());

        return redirect()
            ->route('admin.productos.index')
            ->with('ok', 'Producto creado correctamente.');
    }

    /**
     * Muestra la edición de precio y stock de un producto.
     *
     * @param  int  $producto
     * @return View
     */
    public function edit(int $producto): View
    {
        $producto = $this->productos->buscar($producto);

        if ($producto === null) {
            abort(404);
        }

        return view('admin.productos.edit', [
            'producto' => $producto,
        ]);
    }

    /**
     * Actualiza precio y stock sin modificar el resto de campos.
     *
     * @param  ActualizarProductoRequest  $request
     * @param  int  $producto
     * @return RedirectResponse
     */
    public function update(ActualizarProductoRequest $request, int $producto): RedirectResponse
    {
        if ($this->productos->buscar($producto) === null) {
            abort(404);
        }

        $this->productos->actualizar($producto, $request->validated());

        return redirect()
            ->route('admin.productos.index')
            ->with('ok', 'Producto actualizado correctamente.');
    }

    /**
     * Elimina un producto del catálogo.
     *
     * @param  int  $producto
     * @return RedirectResponse
     */
    public function destroy(int $producto): RedirectResponse
    {
        if ($this->productos->buscar($producto) === null) {
            abort(404);
        }

        $this->productos->eliminar($producto);

        return redirect()
            ->route('admin.productos.index')
            ->with('ok', 'Producto eliminado correctamente.');
    }
}
