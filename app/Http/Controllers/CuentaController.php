<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

/**
 * Muestra los datos de la cuenta del usuario autenticado.
 */
final class CuentaController extends Controller
{
    /**
     * Renderiza la cuenta a partir de los datos guardados en sesión.
     *
     * @return View
     */
    public function index(): View
    {
        return view('cuenta.index', [
            'usuario' => session('usuario'),
        ]);
    }
}
