<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Restringe el acceso a las rutas según el rol guardado en la sesión.
 */
final class ComprobarRol
{
    /**
     * Comprueba que exista un usuario autenticado y que su rol esté permitido.
     *
     * @param  Request  $request
     * @param  Closure  $next
     * @param  string  ...$roles  Roles autorizados para la ruta.
     * @return Response
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (! $request->session()->has('usuario')) {
            return redirect()->guest(route('login'));
        }

        $rol = $request->session()->get('usuario.rol');

        if (! in_array($rol, $roles, true)) {
            abort(403);
        }

        return $next($request);
    }
}
