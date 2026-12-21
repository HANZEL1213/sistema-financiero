# 5. `LoginController` y la pantalla de login

Archivos: `app/Http/Controllers/Auth/LoginController.php`, `resources/views/modulos/auth/login.blade.php` y las tres rutas de acceso en `routes/web.php`.

## 5.1 Las rutas

```php
Route::get('/login', [LoginController::class, 'formulario'])->middleware('guest')->name('login');
Route::post('/login', [LoginController::class, 'entrar'])->middleware(['guest', 'throttle:10,1'])->name('login.entrar');
Route::post('/logout', [LoginController::class, 'salir'])->middleware('auth')->name('logout');
```

- **Dos rutas con la misma dirección `/login`**: una `GET` que muestra el formulario y una `POST` que lo procesa. Es el patrón normal de Laravel.
- **`guest`**: solo deja pasar a quien NO tiene sesión. Quien ya entró y abre `/login` es redirigido al inicio (el destino está definido con `redirectUsersTo` en `bootstrap/app.php`).
- **`throttle:10,1`**: máximo 10 intentos por minuto desde la misma IP. Pasado eso, Laravel responde error 429 "Too Many Requests". Es una defensa extra contra adivinar contraseñas, además del bloqueo por cuenta.
- **`auth`** en el logout: tiene sentido solo cerrar la sesión de quien la tiene.

## 5.2 `formulario()`

```php
public function formulario()
{
    if (Auth::check() || ! AccesoSistema::loginObligatorio()) {
        return redirect()->route('dashboard');
    }
    return view('modulos.auth.login');
}
```

- `Auth::check()` es `true` si hay un usuario con sesión.
- `AccesoSistema::loginObligatorio()` es `false` si en el `.env` el login está apagado (ver documento 6).
- En cualquiera de los dos casos no tiene sentido ver el login: se manda al dashboard.

## 5.3 `entrar()`, línea por línea

### Si el login está apagado

```php
if (! AccesoSistema::loginObligatorio()) {
    return redirect()->route('dashboard');
}
```

Si alguien envía el formulario con el login apagado, no se hace nada.

### Validar los campos

```php
$datos = $request->validate([
    'correo'     => ['required', 'string', 'email', 'max:254'],
    'contrasena' => ['required', 'string', 'max:200'],
]);
```

`validate()` comprueba las reglas. Si falla, Laravel redirige solo a la página anterior con los errores y los valores escritos (accesibles con `$errors` y `old()`), y el código siguiente no se ejecuta. Los `max` impiden enviar textos enormes: una contraseña de 5 MB haría que `bcrypt` gaste CPU de más. El nombre del campo es `contrasena` (sin ñ) para evitar problemas de codificación.

### Normalizar el correo y buscar

```php
$correo  = mb_strtolower(trim($datos['correo']));
$usuario = Usuario::where('correo', $correo)->first();
```

`first()` devuelve el usuario o `null`. Esto no da error si no existe: se maneja más abajo con el mismo mensaje.

### Paso 1: cuenta bloqueada

```php
if ($usuario && $usuario->bloqueado_hasta && $usuario->bloqueado_hasta->isFuture()) {
    $minutos = (int) ceil(now()->diffInSeconds($usuario->bloqueado_hasta, true) / 60);
    $this->anotar('login_bloqueado', $correo, $usuario, 'denegado');
    return $this->volverConError($correo, "Demasiados intentos. Intenta de nuevo en {$minutos} minuto(s).");
}
```

- Se comprueban, en orden, que exista el usuario, que tenga `bloqueado_hasta` y que esa fecha esté en el futuro. El `&&` se detiene en la primera condición falsa, así que no se llama a `->isFuture()` sobre `null`.
- `diffInSeconds(..., true)` da la diferencia en segundos (el `true` pide valor absoluto). Se divide entre 60 y se redondea hacia arriba con `ceil`, para mostrar minutos.
- No se mira la contraseña: una cuenta bloqueada no debe poder entrar ni con la clave correcta, o el bloqueo no serviría contra quien ya la adivinó.
- **Nota de diseño:** este mensaje revela que la cuenta existe. Se aceptó porque el documento de requerimientos pide avisar del bloqueo. Lo que no se revela nunca es si el error fue del correo o de la contraseña.

### Paso 2: revisar la contraseña

```php
$hash = $usuario?->password_hash ?? Hash::make('relleno-para-igualar-tiempos');
$claveCorrecta = Hash::check($datos['contrasena'], $hash) && $usuario !== null;
```

- Si el usuario no existe, se compara contra un hash falso. Así **siempre** se ejecuta `Hash::check`, que es lento, y la respuesta tarda lo mismo exista o no el correo. Sin esto, un atacante mediría los milisegundos y sabría qué correos son reales ("ataque de temporización").
- `&& $usuario !== null` asegura que, aunque por casualidad coincidiera con el hash falso, un correo inexistente nunca entre.

```php
if (! $claveCorrecta) {
    if ($usuario) {
        $this->sumarIntentoFallido($usuario);
    }
    $this->anotar('login_fallido', $correo, $usuario, 'denegado');
    return $this->volverConError($correo, 'Correo o contraseña incorrectos');
}
```

Si falla, se suma un intento (solo si el usuario existe), se anota en la bitácora y se vuelve con el mensaje genérico.

### Paso 3: cuenta desactivada

```php
if (! $usuario->activo) {
    $this->anotar('login_cuenta_desactivada', ...);
    return $this->volverConError($correo, 'Tu cuenta está desactivada. Contacta al asesor.');
}
```

Se revisa **después** de comprobar la contraseña. Así el mensaje de "desactivada" solo lo ve quien conoce la clave; un desconocido no puede usarlo para saber qué correos están desactivados.

### Paso 4: entrar

```php
$usuario->intentos_fallidos = 0;
$usuario->bloqueado_hasta   = null;
$usuario->ultimo_acceso     = now();
$usuario->save();

Auth::login($usuario);
$request->session()->regenerate();
$this->anotar('login', $correo, $usuario, 'ok');

return redirect()->intended(route('dashboard'));
```

- Se limpian los intentos y el bloqueo, y se guarda la fecha de último acceso.
- `Auth::login($usuario)` marca al usuario como autenticado en la sesión.
- `session()->regenerate()` cambia el identificador de la sesión. Evita la "fijación de sesión": un atacante que le hubiera dado a la víctima un id de sesión conocido ya no puede usarlo tras el login.
- `redirect()->intended(...)` lleva a la página que la persona quería abrir antes de ser mandada al login. Si no había ninguna, va al dashboard. Ese recuerdo lo guarda `redirect()->guest(...)` en `AccesoSistema`.

## 5.4 `salir()`

```php
Bitacora::registrar('logout', 'usuarios', Auth::id());
Auth::logout();
$request->session()->invalidate();
$request->session()->regenerateToken();
return redirect()->route('login');
```

El orden importa: primero se anota (mientras todavía se sabe quién es), luego se cierra. `invalidate()` borra todos los datos de la sesión y `regenerateToken()` cambia el token CSRF.

## 5.5 Los métodos privados

### `sumarIntentoFallido()`

```php
$maximo  = Configuracion::entero('intentos_login_max', 5);
$minutos = Configuracion::entero('minutos_bloqueo_login', 15);

$usuario->intentos_fallidos = $usuario->intentos_fallidos + 1;
if ($usuario->intentos_fallidos >= $maximo) {
    $usuario->bloqueado_hasta   = now()->addMinutes($minutos);
    $usuario->intentos_fallidos = 0;
}
$usuario->save();
```

Lee los límites de la tabla `configuracion` (con valores por defecto si faltaran). Al llegar al máximo, bloquea durante X minutos y reinicia el contador, para que al terminar el bloqueo la persona tenga intentos nuevos.

### `volverConError()`

```php
return back()->withInput(['correo' => $correo])->withErrors(['correo' => $mensaje]);
```

- `back()` regresa a la página anterior (el login).
- `withInput([...])` guarda el correo para que `old('correo')` lo rellene. **La contraseña nunca se devuelve.**
- `withErrors([...])` pone el mensaje en `$errors`, que la vista muestra.

### `anotar()`

Envuelve `Bitacora::registrar(...)` con los datos fijos del login: entidad `usuarios`, el id del usuario si existe, y, si el correo no existe, en el detalle: `"Correo no registrado: ..."`. Así el equipo puede ver ataques contra correos inexistentes.

## 5.6 La vista

Cambios en `resources/views/modulos/auth/login.blade.php`:

```blade
@if ($errors->any())
    <div role="alert" class="...rojo...">{{ $errors->first() }}</div>
@endif

<form action="{{ route('login.entrar') }}" method="post" class="space-y-4">
    @csrf
    <x-formulario.campo etiqueta="Correo" nombre="correo" tipo="email" :valor="old('correo')" requerido autocomplete="username" autofocus />
    <x-formulario.campo etiqueta="Contraseña" nombre="contrasena" tipo="password" requerido autocomplete="current-password" />
    ...
</form>
```

- Se quitó el formulario de ejemplo que traía `admin@si.cr` y `12345678` ya escritos y que entraba con cualquier dato.
- `$errors->first()` muestra el primer error. `role="alert"` hace que los lectores de pantalla lo anuncien.
- `@csrf` agrega `<input type="hidden" name="_token" value="...">`. El servidor compara ese valor con el de la sesión. Si el formulario viniera de otro sitio (un ataque CSRF), no tendría el token correcto y Laravel respondería 419.
- `:valor="old('correo')"` (con dos puntos) pasa una expresión PHP en vez de un texto fijo. Rellena el correo tras un error.
- `autocomplete="username"` y `"current-password"` ayudan a los gestores de contraseñas.
- `autofocus` pone el cursor en el correo al abrir.
- El texto de "¿Olvidaste tu contraseña?" ahora indica pedirle al asesor que la restablezca, porque la recuperación por correo no existe todavía y el enlace antiguo apuntaba a `#`.
- Se quitó la casilla "Recordarme": la tabla no tiene dónde guardar ese token.
