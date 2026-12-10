<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Repositories\UsuarioRepositorio;
use Illuminate\View\View;

/**
 * Panel principal de administración.
 */
final class PanelController extends Controller
{
    /**
     * @param  UsuarioRepositorio  $usuarios  Repositorio de usuarios.
     */
    public function __construct(
        private readonly UsuarioRepositorio $usuarios,
    ) {}

    /**
     * Muestra el listado de usuarios y los accesos de administración.
     *
     * @return View
     */
    public function index(): View
    {
        return view('admin.panel', [
            'usuarios' => $this->usuarios->todos(),
        ]);
    }
}
