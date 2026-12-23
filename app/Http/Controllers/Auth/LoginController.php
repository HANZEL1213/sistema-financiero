<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Middleware\AccesoSistema;
use App\Models\Bitacora;
use App\Models\Configuracion;
use App\Models\Usuario;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

/**
 * Inicio y cierre de sesión (REQ-001).
 *
 * Seguridad que aplica este controlador:
 *  - Mensaje único "Correo o contraseña incorrectos": no revela si el correo existe.
 *  - Bloqueo temporal tras varios intentos fallidos (valores en la tabla `configuracion`).
 *  - Cuando el correo no existe también se calcula un hash, para que el tiempo
 *    de respuesta no delate qué correos existen.
 *  - La sesión se regenera al entrar (evita "session fixation") y se destruye al salir.
 *  - Cada intento (bueno o malo) queda en la bitácora.
 */
class LoginController extends Controller
{
    public function formulario()
    {
        // Si ya hay sesión (o el login está apagado en el .env), no tiene sentido ver el login.
        if (Auth::check() || ! AccesoSistema::loginObligatorio()) {
            return redirect()->route('dashboard');
        }

        return view('modulos.auth.login');
    }

    public function entrar(Request $request): RedirectResponse
    {
        if (! AccesoSistema::loginObligatorio()) {
            return redirect()->route('dashboard');
        }

        $datos = $request->validate([
            'correo'     => ['required', 'string', 'email', 'max:254'],
            'contrasena' => ['required', 'string', 'max:200'],
        ]);

        $correo  = mb_strtolower(trim($datos['correo']));
        $usuario = Usuario::where('correo', $correo)->first();

        // 1. Cuenta bloqueada: ni se mira la contraseña.
        if ($usuario && $usuario->bloqueado_hasta && $usuario->bloqueado_hasta->isFuture()) {
            $minutos = (int) ceil(now()->diffInSeconds($usuario->bloqueado_hasta, true) / 60);
            $this->anotar('login_bloqueado', $correo, $usuario, 'denegado');

            return $this->volverConError($correo, "Demasiados intentos. Intenta de nuevo en {$minutos} minuto(s).");
        }

        // 2. Revisar contraseña (siempre, exista o no el usuario).
        if ($usuario) {
            $claveCorrecta = Hash::check($datos['contrasena'], $usuario->password_hash);
        } else {
            Hash::make($datos['contrasena']);   // gasta el mismo tiempo que revisar una contraseña
            $claveCorrecta = false;
        }
 
        if (! $claveCorrecta) {
            if ($usuario) {
                $this->sumarIntentoFallido($usuario);
            }
            $this->anotar('login_fallido', $correo, $usuario, 'denegado');

            return $this->volverConError($correo, 'Correo o contraseña incorrectos');
        }

        // 3. Contraseña buena pero cuenta desactivada.
        if (! $usuario->activo) {
            $this->anotar('login_cuenta_desactivada', $correo, $usuario, 'denegado');

            return $this->volverConError($correo, 'Tu cuenta está desactivada. Contacta al asesor.');
        }

        // 4. Todo bien: limpiar intentos, anotar acceso y abrir sesión.
        $usuario->intentos_fallidos = 0;
        $usuario->bloqueado_hasta   = null;
        $usuario->ultimo_acceso     = now();
        $usuario->save();

        Auth::login($usuario);
        $request->session()->regenerate();
        $this->anotar('login', $correo, $usuario, 'ok');

        return redirect()->intended(route('dashboard'));
    }

    public function salir(Request $request): RedirectResponse
    {
        Bitacora::registrar('logout', 'usuarios', Auth::id());

        Auth::logout();
        $request->session()->invalidate();       // borra la sesión
        $request->session()->regenerateToken();  // nuevo token CSRF

        return redirect()->route('login');
    }

    /* ---------- Ayudas internas ---------- */

    private function sumarIntentoFallido(Usuario $usuario): void
    {
        $maximo  = Configuracion::entero('intentos_login_max', 5);
        $minutos = Configuracion::entero('minutos_bloqueo_login', 15);

        $usuario->intentos_fallidos = $usuario->intentos_fallidos + 1;

        if ($usuario->intentos_fallidos >= $maximo) {
            $usuario->bloqueado_hasta   = now()->addMinutes($minutos);
            $usuario->intentos_fallidos = 0;
        }

        $usuario->save();
    }

    private function volverConError(string $correo, string $mensaje): RedirectResponse
    {
        // withInput guarda el correo para no tener que escribirlo otra vez (la contraseña nunca se devuelve).
        return back()->withInput(['correo' => $correo])->withErrors(['correo' => $mensaje]);
    }

    private function anotar(string $accion, string $correo, ?Usuario $usuario, string $resultado): void
    {
        Bitacora::registrar(
            accion: $accion,
            entidad: 'usuarios',
            entidadId: $usuario?->id,
            resultado: $resultado,
            detalle: $usuario ? null : "Correo no registrado: {$correo}",
            usuario: $usuario,
        );
    }
}
