# 6. Middlewares, interruptor `LOGIN_ACTIVO` y error 403

Archivos: `app/Http/Middleware/AccesoSistema.php`, `app/Http/Middleware/VerificarRol.php` y `bootstrap/app.php`.

## 6.1 Qué es un middleware (repaso)

Un middleware es una clase con un método `handle($request, $next)`. Recibe la petición y puede:

- responder él mismo (por ejemplo, redirigir al login), con lo cual la ruta nunca se ejecuta; o
- llamar `$next($request)` para dejar que la petición continúe hacia la ruta.

## 6.2 Registro: `bootstrap/app.php`

```php
->withMiddleware(function (Middleware $middleware): void {
    $middleware->alias([
        'acceso' => \App\Http\Middleware\AccesoSistema::class,
        'rol'    => \App\Http\Middleware\VerificarRol::class,
    ]);

    $middleware->redirectGuestsTo(fn () => route('login'));
    $middleware->redirectUsersTo(fn () => route('dashboard'));
})
```

- `alias` le da un nombre corto a cada clase para usarla en las rutas: `->middleware('acceso')`.
- `redirectGuestsTo` decide a dónde manda el middleware `auth` a quien no ha entrado.
- `redirectUsersTo` decide a dónde manda el middleware `guest` a quien ya entró.

## 6.3 `AccesoSistema`: la puerta de la zona privada

Se aplica a todo el grupo de rutas privadas (`Route::middleware('acceso')->group(...)`).

### `loginObligatorio()`

```php
public static function loginObligatorio(): bool
{
    return config('sistema.login_activo') || app()->isProduction();
}
```

Es un método **estático** (se llama `AccesoSistema::loginObligatorio()`, sin crear un objeto) para poder usarlo también desde el controlador de login y desde las vistas.

Devuelve `true` si:

- `LOGIN_ACTIVO` es `true` en el `.env` (el valor por defecto), **o**
- la aplicación está en producción (`APP_ENV=production`).

El operador `||` hace que en producción la respuesta sea siempre `true`, sin importar el interruptor. Esa es la protección: un `LOGIN_ACTIVO=false` olvidado en el servidor no abre el sistema.

Cómo llega el valor: `.env` → `config/sistema.php` (`'login_activo' => env('LOGIN_ACTIVO', true)`) → `config('sistema.login_activo')`.

### `handle()`: el camino cuando el login está apagado

```php
if (! self::loginObligatorio()) {
    Auth::setUser($this->usuarioDeDesarrollo());
    return $next($request);
}
```

`Auth::setUser(...)` le dice al guard "considera que este usuario ya entró", **sin tocar la sesión**. Desde ese punto, `auth()->user()` y `$request->user()` devuelven ese usuario, que usan el encabezado, la bitácora y todo lo demás.

### `usuarioDeDesarrollo()`

```php
$real = Usuario::where('rol', 'super_admin')->where('activo', true)->orderBy('id')->first();
if ($real) { return $real; }

$falso = new Usuario(['correo' => 'desarrollo@local', 'nombre' => 'Modo', 'apellidos' => 'desarrollo']);
$falso->rol = 'super_admin';
$falso->activo = true;
return $falso;
```

1. Busca el primer Super admin activo que exista en la base. Con él, la bitácora anota acciones a un usuario real.
2. Si todavía no existe ninguno (la base está vacía), crea un usuario **en memoria**: `new Usuario(...)` sin `save()`. Existe solo durante esa petición y no se guarda en la base. Su `id` es `null`, así que la bitácora anota `usuario_id = null` con el correo `desarrollo@local`.

### `handle()`: el camino normal

```php
$usuario = $request->user();

if (! $usuario) {
    return redirect()->guest(route('login'));
}
```

Si no hay usuario con sesión, se redirige al login. `redirect()->guest()` guarda en la sesión la dirección que se quería abrir, para volver ahí tras entrar (`redirect()->intended()` en el `LoginController`).

```php
if (! $usuario->activo) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect()->route('login')->withErrors(['correo' => 'Tu cuenta está desactivada. Contacta al asesor.']);
}

return $next($request);
```

Si el Super admin desactivó la cuenta mientras la persona tenía la sesión abierta, se le cierra en su siguiente clic. Como el usuario se lee de la base en cada petición (documento 4), el cambio se ve de inmediato. Si todo está bien, se deja pasar.

## 6.4 Qué cambia en la interfaz con el login apagado

- `/login` redirige al dashboard.
- El menú del usuario (en `layouts/header.blade.php`) cambia el botón "Cerrar sesión" por un aviso amarillo. Usa `@if (\App\Http\Middleware\AccesoSistema::loginObligatorio())` para decidir.

## 6.5 `VerificarRol`: limitar una ruta a ciertos roles

```php
public function handle(Request $request, Closure $next, string ...$roles): Response
{
    $usuario = $request->user();

    if (! $usuario || ! in_array($usuario->rol, $roles, true)) {
        abort(403);
    }

    return $next($request);
}
```

- `string ...$roles` recibe todos los parámetros que lleve la ruta. Con `->middleware('rol:super_admin,socio')`, `$roles` vale `['super_admin', 'socio']`.
- `in_array($usuario->rol, $roles, true)` comprueba si el rol del usuario está en la lista. El `true` final exige igualdad estricta, de modo que no se confundan valores de distinto tipo.
- Si no hay usuario o su rol no está permitido, `abort(403)` lanza el error "prohibido".

**Hoy ninguna ruta lo usa**, porque todavía no está definido qué ve cada rol. Cuando se defina, se aplica agregando `->middleware('rol:...')` a las rutas.

**Importante:** la restricción debe estar en el **servidor** (aquí). Ocultar un enlace del menú solo lo esconde a la vista, pero cualquiera puede escribir la dirección a mano. Por eso el requisito (REQ-003) dice que el servidor valida el rol en cada petición.

## 6.6 El manejo del error 403: `bootstrap/app.php`

```php
->withExceptions(function (Exceptions $exceptions): void {
    $exceptions->render(function (HttpException $e, Request $request) {
        if ($e->getStatusCode() !== 403 || $request->expectsJson()) {
            return null;
        }

        Bitacora::registrar(
            accion: 'acceso_denegado',
            entidad: 'ruta',
            resultado: 'denegado',
            detalle: $request->method() . ' /' . $request->path(),
        );

        if ($request->routeIs('dashboard')) {
            return null;
        }

        return redirect()->route('dashboard')->with('error', 'No tienes permisos para ver esta sección');
    });
    ...
})
```

`$exceptions->render(...)` registra una función que Laravel llama cuando se lanza una excepción del tipo indicado (`HttpException`, la que produce `abort(403)`). Si devuelve `null`, Laravel sigue con su manejo normal. Si devuelve una respuesta, se usa esa.

Qué hace, paso a paso:

1. **Solo actúa en errores 403** de páginas normales. Si el código no es 403, o la petición espera JSON (una API), devuelve `null` y Laravel responde como siempre.
2. **Anota en la bitácora** `acceso_denegado` con resultado `denegado`, el método y la dirección intentada, el usuario (si lo hay) y la IP. El requisito pide registrar todo intento de forzar una dirección.
3. **Evita un ciclo:** si el 403 ocurrió en el dashboard, redirigir al dashboard nunca terminaría. En ese caso devuelve `null` y se muestra la página de error normal.
4. **Redirige al dashboard** con un mensaje flash, que el layout `layouts/app.blade.php` muestra en una caja roja.

La prueba `test_middleware_rol_bloquea_anota_y_redirige` comprueba todo el recorrido.

## 6.7 Lo que falta para completar el control de acceso

1. Definir la matriz: qué ve cada rol.
2. Aplicar `rol:` a las rutas.
3. Filtrar datos dentro de las pantallas (por ejemplo, "mis clientes"): se hará con un método en el modelo que use la relación `ClienteColaborador`.
4. Cuando una persona abra un cliente que no le corresponde, responder `abort(403)` desde el controlador, que cae en el manejo de este documento.
