<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Middleware SoloInvitados.
 *
 * Impide que un usuario con sesion activa vuelva a las pantallas de Inicio de
 * Sesion o Registro. Complementa al middleware "auth" de Laravel, que hace lo
 * inverso sobre las rutas de proyectos.
 *
 * Se aplica directamente por su nombre de clase en routes/web.php, por lo que
 * no requiere registrar un alias en el kernel ni en bootstrap/app.php.
 */
class SoloInvitados
{
    public function handle(Request $request, Closure $siguiente): Response
    {
        if (Auth::check()) {
            return redirect()->route('proyectos.index');
        }

        return $siguiente($request);
    }
}
