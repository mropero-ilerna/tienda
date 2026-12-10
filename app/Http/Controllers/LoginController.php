<?php

namespace App\Http\Controllers;

use App\Repositories\UsuarioRepositorio;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Gestiona el inicio y el cierre de sesión sin el sistema de autenticación
 * de base de datos de Laravel, ya que los usuarios viven en memoria.
 */
final class LoginController extends Controller
{
    /**
     * @param  UsuarioRepositorio  $usuarios  Repositorio de usuarios.
     */
    public function __construct(
        private readonly UsuarioRepositorio $usuarios,
    ) {}

    /**
     * Muestra el formulario de acceso.
     *
     * @return View
     */
    public function mostrar(): View
    {
        return view('auth.login');
    }

    /**
     * Valida las credenciales y guarda el usuario en la sesión.
     *
     * @param  Request  $request
     * @return RedirectResponse
     */
    public function entrar(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $usuario = $this->usuarios->porEmail($validated['email']);

        if ($usuario === null || ! $usuario->claveCorrecta($validated['password'])) {
            return back()
                ->withErrors(['email' => 'El correo o la contraseña no son correctos.'])
                ->onlyInput('email');
        }

        // Se renueva el identificador de sesión al autenticar para evitar
        // fijación de sesión.
        $request->session()->regenerate();

        $request->session()->put('usuario', [
            'email' => $usuario->email,
            'nombre' => $usuario->nombre,
            'rol' => $usuario->rol->value,
        ]);

        return redirect()
            ->intended(route('catalogo'))
            ->with('ok', "Bienvenido/a, {$usuario->nombre}.");
    }

    /**
     * Cierra la sesión actual y regenera el token CSRF.
     *
     * @param  Request  $request
     * @return RedirectResponse
     */
    public function salir(Request $request): RedirectResponse
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('catalogo')->with('ok', 'Has cerrado sesión.');
    }
}
