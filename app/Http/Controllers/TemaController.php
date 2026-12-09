<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;

/**
 * Gestiona la preferencia visual del usuario mediante una cookie.
 */
final class TemaController extends Controller
{
    /**
     * Guarda el tema elegido, lo restablece o ignora un valor desconocido.
     *
     * @param  string  $valor  Tema solicitado: light, dark o reset.
     * @return RedirectResponse
     */
    public function cambiar(string $valor): RedirectResponse
    {
        $respuesta = redirect()->route('catalogo');

        return match ($valor) {
            // La duración se expresa en minutos: 30 días.
            'light', 'dark' => $respuesta->withCookie(
                cookie('theme', $valor, 60 * 24 * 30),
            ),
            'reset' => $respuesta->withCookie(cookie()->forget('theme')),
            default => $respuesta,
        };
    }
}
