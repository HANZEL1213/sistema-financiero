# 8. Rutas, `AppServiceProvider` y los cambios en las vistas

## 8.1 `routes/web.php`

La estructura actual, de arriba hacia abajo:

```
1. Rutas de acceso: GET /login, POST /login, POST /logout
2. Rutas públicas del formulario de registro (/registro/{token} y /gracias)
3. Grupo privado  Route::middleware('acceso')->group(function () {  ...  })
      dashboard, clientes, solicitudes, préstamos, socios, referidos,
      comisiones, buró, bancos, machotes, configuración, seguridad
```

### Qué cambió

1. **Login y logout** se agregaron (documento 5).
2. **Rutas del formulario público** (`/registro/...`) siguen sin login (el cliente no tiene cuenta) y ahora llevan `throttle:30,1`: máximo 30 peticiones por minuto por IP, para frenar a quien pruebe tokens al azar.
3. **Todo lo demás** se metió en un grupo con el middleware `acceso`. Antes cualquiera podía abrir cualquier pantalla sin sesión.

Se agregó un comentario encima del grupo que dice que todavía no hay restricción por rol. Las rutas siguen devolviendo vistas con datos de `DatosDemo`; eso es lo que se cambiará módulo por módulo.

### Cómo se usa `throttle`

`throttle:30,1` significa "30 peticiones cada 1 minuto". Laravel cuenta por IP. Al superarlo responde 429 y la persona debe esperar.

### Por qué las rutas del registro no están en el grupo `acceso`

El formulario lo llena un cliente por un enlace único. No tiene cuenta ni sesión. La protección de ese enlace no es el login sino el token (64 caracteres aleatorios, de un solo uso, con fecha de vencimiento). Cuando se programe, debe validar `EnlaceRegistro::porToken($token)` y que `disponible()` sea `true`.

## 8.2 `AppServiceProvider`

Archivo `app/Providers/AppServiceProvider.php`. Un proveedor es una clase cuyo método `boot()` corre una vez al arrancar la aplicación en cada petición. Aquí se registran cosas globales.

### Forzar HTTPS en producción (ya existía)

```php
if (config('app.env') === 'production') {
    URL::forceScheme('https');
}
```

### Registrar la bitácora automática

```php
foreach ([...modelos...] as $modelo) {
    $modelo::observe(\App\Observers\AuditoriaObserver::class);
}
```

(Ver documento 7.)

### Entregar `$usuario` a las vistas: `View::composer`

Antes:

```php
View::share('usuario', DatosDemo::usuario());
```

`View::share` pone una variable en **todas** las vistas, y se ejecutaba al arrancar la aplicación. Ahora es:

```php
View::composer(['layouts.header', 'layouts.sidebar', 'modulos.dashboard.partials.bienvenida'], function ($vista) {
    $vista->with('usuario', auth()->user()?->paraVista() ?? ['nombre' => '', 'correo' => '', 'rol' => '']);
});
```

Por qué cambió:

- Al arrancar, la sesión todavía no se ha leído y `auth()->user()` daría `null`. Un **composer** se ejecuta justo antes de dibujar cada vista indicada, cuando ya hay sesión.
- Se enumeran las tres vistas que usan `$usuario`, para no ejecutar la consulta en las demás.
- `auth()->user()?->paraVista()` devuelve el arreglo `['nombre', 'correo', 'rol']`. Si no hubiera usuario, el `?->` evita un error y el `??` entrega un arreglo vacío de respaldo.
- Si una vista nueva necesita `$usuario`, hay que agregar su nombre a esa lista (o usar `auth()->user()` directamente en la vista).

### Los contadores del menú (pendiente)

```php
View::share('contadores', ['solicitudes' => count(DatosDemo::solicitudes())]);
```

Sigue siendo de ejemplo. Con datos reales sería el número de clientes en estado "Por revisar". El comentario deja anotada la consulta futura.

## 8.3 Cambios en las vistas

### `layouts/header.blade.php` — menú del usuario

- "Cerrar sesión" era un enlace a `/login`. Ahora es un formulario `POST` con `@csrf` y un botón con el mismo aspecto:

```blade
<form action="{{ route('logout') }}" method="post">
    @csrf
    <button type="submit" class="...">Cerrar sesión</button>
</form>
```

Un enlace `GET` para cerrar sesión permitiría que cualquier página o imagen ajena cierre la sesión de la persona. Con `POST` y token, solo el formulario propio lo hace.

- Todo ese bloque va dentro de `@if (AccesoSistema::loginObligatorio())`. Si el login está apagado se muestra "Modo sin inicio de sesión (LOGIN_ACTIVO=false)".

### `layouts/app.blade.php` — mensaje de error

Se agregó, antes del contenido:

```blade
@if (session('error'))
    <div role="alert" class="...caja roja...">{{ session('error') }}</div>
@endif
```

Es donde aparece "No tienes permisos para ver esta sección" tras un 403. Funciona porque `->with('error', ...)` en la redirección lo deja en la sesión una sola petición.

### `layouts/sidebar.blade.php`

No tiene ya lógica de roles (se había agregado y se quitó). Sigue mostrando todas las opciones del menú definido en `config/sistema.php`. Sigue usando `$usuario['rol']`, que le llega por el composer.

### `modulos/auth/login.blade.php`

Documento 5, sección 5.6.

## 8.4 `config/sistema.php`

Se agregó una clave:

```php
'login_activo' => env('LOGIN_ACTIVO', true),
```

Es el único lugar que lee `LOGIN_ACTIVO` del `.env`. El código usa `config('sistema.login_activo')`, nunca `env()` directo (ver documento 1, sección 1.8).

## 8.5 `config/auth.php`

Se cambió el modelo de usuarios a `Usuario` (documento 4, sección 4.2).

## 8.6 `.env.example`

Se agregaron, al final, `LOGIN_ACTIVO=true` y comentarios con `ADMIN_CORREO` y `ADMIN_CLAVE`. El `.env.example` es la plantilla que se sube a git. El `.env` real de cada máquina no se sube.
