<?php

namespace App\Http\Middleware;

use App\Models\Usuario;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Puerta de entrada de toda la zona privada (alias 'acceso' en bootstrap/app.php).
 *
 * Con login activo (lo normal):
 *   - sin sesión            → manda al login
 *   - cuenta desactivada    → cierra la sesión y manda al login
 *   - todo bien             → deja pasar
 *
 * Con LOGIN_ACTIVO=false en el .env (solo para desarrollar):
 *   - no pide login; las pantallas funcionan como si hubiera entrado un Super admin.
 *
 * SEGURIDAD: en producción el interruptor se ignora. Aunque alguien deje
 * LOGIN_ACTIVO=false en el .env del servidor, el login sigue siendo obligatorio.
 */
class AccesoSistema
{
    /** ¿Hay que pedir inicio de sesión? Úsalo también en vistas y controladores. */
    public static function loginObligatorio(): bool
    {
        return config('sistema.login_activo') || app()->isProduction();
    }

    public function handle(Request $request, Closure $next): Response
    {
        if (! self::loginObligatorio()) {
            Auth::setUser($this->usuarioDeDesarrollo());

            return $next($request);
        }

        $usuario = $request->user();

        if (! $usuario) {
            // guest() recuerda la página pedida para volver a ella después de entrar
            return redirect()->guest(route('login'));
        }

        // Desactivaron la cuenta con la sesión abierta: se cierra en su siguiente clic.
        if (! $usuario->activo) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')
                ->withErrors(['correo' => 'Tu cuenta está desactivada. Contacta al asesor.']);
        }

        return $next($request);
    }

    /**
     * Usuario que "está dentro" cuando el login está apagado: el primer Super admin real
     * (así la bitácora anota a alguien) o, si todavía no hay ninguno, uno en memoria
     * que no se guarda en la base.
     */
    private function usuarioDeDesarrollo(): Usuario
    {
        $real = Usuario::where('rol', 'super_admin')->where('activo', true)->orderBy('id')->first();
        if ($real) {
            return $real;
        }

        $falso = new Usuario(['correo' => 'desarrollo@local', 'nombre' => 'Modo', 'apellidos' => 'desarrollo']);
        $falso->rol = 'super_admin';
        $falso->activo = true;

        return $falso;
    }
}
