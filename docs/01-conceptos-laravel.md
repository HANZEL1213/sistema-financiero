# 1. Conceptos de Laravel que se usan en el proyecto

Este documento explica las piezas de Laravel que aparecen en el código. No es un curso completo: solo lo necesario para entender lo que hay aquí.

## 1.1 El camino de una petición

Cuando el navegador pide una dirección (por ejemplo `/clientes`), pasa esto:

1. El servidor web entrega la petición a `public/index.php`, que arranca Laravel.
2. Laravel carga la configuración (`config/`, `.env`) y los proveedores de servicios (`app/Providers`).
3. Laravel busca la ruta que coincide en `routes/web.php`.
4. Antes de ejecutar la ruta, pasa por sus **middlewares**: filtros que pueden dejar pasar o frenar la petición.
5. Se ejecuta la ruta: una función o un método de un **controlador**. Esta pide datos a los **modelos** y devuelve una **vista**.
6. La vista (Blade) se convierte en HTML y vuelve al navegador. En el camino de vuelta, los middlewares pueden modificar la respuesta.

Si algo falla, Laravel lanza una **excepción**, y el manejador de excepciones (`bootstrap/app.php`) decide qué respuesta mostrar.

## 1.2 Las carpetas del proyecto que importan aquí

| Carpeta o archivo | Para qué sirve |
|---|---|
| `routes/web.php` | Define qué dirección abre qué pantalla. |
| `app/Http/Controllers` | Controladores: reciben la petición y devuelven una respuesta. |
| `app/Http/Middleware` | Filtros que se ejecutan antes o después de la ruta. |
| `app/Models` | Un modelo por tabla de la base de datos. |
| `app/Observers` | Clases que reaccionan cuando un modelo se crea, cambia o se elimina. |
| `app/Providers` | Código que corre al arrancar la aplicación. |
| `bootstrap/app.php` | Configuración central: rutas, middlewares y manejo de excepciones. |
| `config/` | Archivos de configuración (`auth.php`, `sistema.php`, etc.). |
| `resources/views` | Vistas Blade (el HTML). |
| `database/seeders` | Código que inserta datos iniciales. |
| `tests/` | Pruebas automáticas. |
| `.env` | Valores que cambian según la máquina (claves, base de datos). No se sube a git. |

## 1.3 Rutas

Una ruta conecta un método HTTP y una dirección con el código que responde:

```php
Route::get('/login', [LoginController::class, 'formulario'])->name('login');
```

Esto significa: "cuando llegue un `GET` a `/login`, llama al método `formulario` de `LoginController`". El `->name('login')` le da un nombre, para generar la dirección con `route('login')` en vez de escribir `/login` a mano. Si mañana cambia la dirección, solo se edita la ruta.

Los métodos HTTP que se usan:

- `GET`: pedir una página (no cambia nada).
- `POST`: enviar un formulario (cambia algo, como iniciar sesión).

Una ruta también puede ser una función directa, como las que hoy devuelven vistas con datos de ejemplo:

```php
Route::get('/clientes', fn () => view('modulos.clientes.index', [...]))->name('clientes.index');
```

`fn () => ...` es una función corta de PHP (arrow function): recibe nada y devuelve el resultado de la expresión.

### Grupos de rutas

```php
Route::middleware('acceso')->group(function () {
    // todas las rutas de aquí dentro llevan el middleware 'acceso'
});
```

Evita repetir `->middleware('acceso')` en cada ruta.

## 1.4 Controladores

Un controlador es una clase con métodos, cada uno atiende una ruta. Por convención, aquí reciben `Request $request` si necesitan leer datos de la petición (campos del formulario, la IP, la sesión) y devuelven una vista o una redirección.

```php
public function formulario() { ... return view('modulos.auth.login'); }
public function entrar(Request $request): RedirectResponse { ... }
```

## 1.5 Middleware

Un middleware es una clase con un método `handle($request, $next)`. Hace dos cosas posibles:

- Frenar la petición y responder algo distinto (redirigir, error 403).
- Llamar a `$next($request)`, que significa "sigue adelante".

Los middlewares se registran con un nombre corto (alias) en `bootstrap/app.php` y se aplican a rutas con `->middleware('nombre')`. Un middleware puede recibir parámetros después de dos puntos: `rol:super_admin,socio` pasa `'super_admin'` y `'socio'` al middleware.

Middlewares de Laravel que se usan en el proyecto:

- `guest`: solo deja pasar a quien NO ha iniciado sesión.
- `auth`: solo deja pasar a quien SÍ ha iniciado sesión.
- `throttle:10,1`: limita a 10 peticiones por minuto (por IP). Si se pasa, responde error 429.

## 1.6 Vistas y Blade

Las vistas están en `resources/views` y usan **Blade**, el motor de plantillas de Laravel. Detalles que verás:

- `{{ $variable }}` imprime el valor, escapando el HTML (protege contra XSS: si alguien guarda `<script>` como nombre, se muestra como texto, no se ejecuta).
- `@if (...) ... @endif`, `@foreach`: control de flujo.
- `@extends('layouts.app')` y `@section('contenido')`: la vista se dibuja dentro de un layout.
- `@csrf`: agrega el campo oculto con el token que protege los formularios.
- `<x-formulario.campo ... />`: un componente Blade, una pieza reutilizable ubicada en `resources/views/components`.
- `$errors`: Laravel lo pone disponible en las vistas con los errores de validación.
- `old('correo')`: devuelve lo que se escribió en el intento anterior.
- `session('error')`: lee un mensaje guardado en la sesión.

## 1.7 Sesión y mensajes flash

La **sesión** es memoria del servidor sobre un visitante. El navegador solo guarda una cookie con un identificador, y los datos viven en el servidor (aquí en archivos, `storage/framework/sessions`).

Un mensaje **flash** es un dato que vive solo hasta la siguiente petición. Se usa para avisos tras una redirección:

```php
return redirect()->route('dashboard')->with('error', 'No tienes permisos para ver esta sección');
```

En la siguiente página, `session('error')` trae el texto, y después desaparece.

## 1.8 Configuración y `.env`

- El `.env` guarda valores por máquina: contraseña de la base de datos, `APP_ENV`, `LOGIN_ACTIVO`.
- Los archivos de `config/` leen el `.env` con `env('NOMBRE', valorPorDefecto)` y exponen los valores con nombre ordenado.
- El código lee la configuración con `config('sistema.login_activo')`, que significa "archivo `config/sistema.php`, clave `login_activo`".

**Regla importante:** el código nunca llama a `env()` directamente, solo los archivos de `config/`. En producción Laravel guarda la configuración en caché y `env()` dejaría de funcionar fuera de `config/`.

Si cambias el `.env`, a veces hay que correr `php artisan config:clear` para que Laravel lea de nuevo.

## 1.9 Artisan

`php artisan` es la herramienta de comandos de Laravel. Los que se usan aquí:

| Comando | Qué hace |
|---|---|
| `php artisan test` | Corre las pruebas. |
| `php artisan db:seed` | Corre los seeders (inserta datos iniciales). |
| `php artisan route:list` | Muestra todas las rutas. |
| `php artisan config:clear` | Borra la caché de configuración. |
| `php artisan tinker` | Consola para probar código PHP con la aplicación cargada. |

## 1.10 PHP moderno que se ve en el código

| Sintaxis | Significado |
|---|---|
| `?->` | "Operador nullsafe": `$usuario?->id` da `null` si `$usuario` es `null`, en vez de dar error. |
| `??` | "Si es null, usa esto": `$a ?? $b`. |
| `??=` | "Si es null, asigna esto". |
| `fn ($x) => ...` | Función flecha corta. |
| `string ...$roles` | Parámetro variádico: recibe cualquier cantidad de textos como lista. |
| `accion: 'login'` | Argumento nombrado: indica el nombre del parámetro, y se puede cambiar el orden. |
| `static::` | La clase actual (útil en métodos estáticos de un modelo). |
| `const X = '...'` | Constante de la clase, se lee con `Clase::X`. |

## 1.11 Facades y helpers

Laravel ofrece atajos globales:

- `Auth::login($usuario)`, `Auth::check()`, `Auth::logout()`: operaciones de sesión de usuario (es una *facade*).
- `auth()->user()`: el usuario con sesión (es el mismo servicio, como función).
- `request()->ip()`: la IP de quien pide.
- `route('login')`: la dirección de una ruta con nombre.
- `redirect()->route('dashboard')`: respuesta de redirección.
- `now()`: la fecha y hora actual (un objeto Carbon).
- `abort(403)`: lanza un error HTTP con ese código.
- `config('...')`, `env('...')`: configuración.
- `Hash::make($clave)` y `Hash::check($clave, $hash)`: cifrar y comparar contraseñas.
