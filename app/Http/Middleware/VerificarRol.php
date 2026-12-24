<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Deja pasar solo a los roles indicados en la ruta:
 *     Route::get(...)->middleware('rol:super_admin,socio');
 *
 * Funciona porque el usuario se lee de la base en CADA petición: si el Super admin
 * le cambia el rol o lo desactiva a alguien con sesión abierta, la restricción
 * aplica desde su siguiente acción (REQ-003).
 *
 * Si el rol no está permitido responde 403; el manejador de excepciones
 * (bootstrap/app.php) lo anota en la bitácora y lo manda al inicio con un mensaje.
 */
class VerificarRol
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $usuario = $request->user();

        if (! $usuario || ! in_array($usuario->rol, $roles, true)) {
            abort(403);
        }

        return $next($request);
    }
}
