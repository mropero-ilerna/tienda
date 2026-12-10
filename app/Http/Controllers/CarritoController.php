<?php

namespace App\Http\Controllers;

use App\Repositories\ProductoRepositorio;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Gestiona el carrito de compra almacenado en la sesión.
 */
final class CarritoController extends Controller
{
    /**
     * @param  ProductoRepositorio  $productos  Repositorio de productos.
     */
    public function __construct(
        private readonly ProductoRepositorio $productos,
    ) {}

    /**
     * Muestra el contenido actual del carrito.
     *
     * @return View
     */
    public function index(): View
    {
        $carrito = session('carrito', []);
        $lineas = [];
        $total = 0.0;

        foreach ($carrito as $id => $cantidad) {
            $producto = $this->productos->buscar((int) $id);

            // Si un producto se eliminó del catálogo, se descarta la línea para
            // que la sesión no conserve identificadores huérfanos.
            if ($producto === null) {
                unset($carrito[$id]);

                continue;
            }

            $subtotal = $producto->precio * (int) $cantidad;
            $lineas[] = [
                'producto' => $producto,
                'cantidad' => (int) $cantidad,
                'subtotal' => $subtotal,
            ];
            $total += $subtotal;
        }

        session(['carrito' => $carrito]);

        return view('carrito.index', [
            'lineas' => $lineas,
            'total' => $total,
        ]);
    }

    /**
     * Añade unidades de un producto respetando el stock disponible.
     *
     * @param  Request  $request
     * @return RedirectResponse
     */
    public function anadir(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'producto_id' => ['required', 'integer'],
            'cantidad' => ['required', 'integer', 'min:1'],
        ]);

        $producto = $this->productos->buscar((int) $validated['producto_id']);

        if ($producto === null) {
            abort(404);
        }

        $carrito = session('carrito', []);
        $cantidadActual = (int) ($carrito[$producto->id] ?? 0);
        $nuevaCantidad = $cantidadActual + (int) $validated['cantidad'];

        if ($nuevaCantidad > $producto->stock) {
            return back()->with(
                'error',
                "No hay suficiente stock de {$producto->nombre}. Disponible: {$producto->stock}.",
            );
        }

        $carrito[$producto->id] = $nuevaCantidad;
        session(['carrito' => $carrito]);

        return back()->with('ok', "Se han añadido {$validated['cantidad']} unidad(es) de {$producto->nombre} al carrito.");
    }

    /**
     * Vacía por completo el carrito de la sesión.
     *
     * @return RedirectResponse
     */
    public function vaciar(): RedirectResponse
    {
        session()->forget('carrito');

        return redirect()->route('carrito')->with('ok', 'El carrito se ha vaciado.');
    }
}
