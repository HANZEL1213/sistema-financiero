# 4. El modelo `Usuario` y cómo Laravel autentica

## 4.1 Cómo funciona la autenticación en Laravel

Autenticar es responder "¿quién eres?". Laravel lo separa en tres piezas, que se configuran en `config/auth.php`:

1. **Guard** ("guardia"): decide *cómo* se recuerda a quien ya entró. Aquí es el guard `web`, que usa la **sesión**: al entrar se guarda el id del usuario en la sesión, y en cada petición siguiente Laravel lo recupera.
2. **Provider** ("proveedor"): decide *de dónde* se obtienen los usuarios. Aquí es `eloquent`, que usa un modelo.
3. **Modelo**: la clase que representa a un usuario. Aquí es `App\Models\Usuario`.

El flujo es:

```
Auth::login($usuario)
  → el guard guarda $usuario->id en la sesión
Petición siguiente
  → el guard lee el id de la sesión
  → el provider carga Usuario::find($id) de la base
  → auth()->user() y $request->user() devuelven ese objeto
```

**Consecuencia importante:** el usuario se lee de la base **en cada petición**. Si el Super admin cambia el rol de alguien o lo desactiva, el cambio aplica en su siguiente clic, sin esperar a que cierre sesión.

## 4.2 El cambio en `config/auth.php`

Laravel viene configurado para su modelo `User` y tabla `users`. Se cambió una línea:

```php
use App\Models\Usuario;
...
'providers' => [
    'users' => [
        'driver' => 'eloquent',
        'model' => env('AUTH_MODEL', Usuario::class),
    ],
],
```

Esto le dice al provider "usa `Usuario` para buscar y cargar usuarios". El resto del archivo no se tocó.

## 4.3 El modelo `Usuario`, bloque por bloque

Archivo: `app/Models/Usuario.php`.

### La clase base

```php
class Usuario extends Authenticatable
```

`Authenticatable` es una clase de Laravel que ya sabe cómo ser un "usuario con sesión": maneja el id para el guard, el método `getAuthPassword()`, etc. Se extiende de ella, no de `Model` directamente.

### Tabla y fechas

```php
protected $table = 'usuarios';
const CREATED_AT = 'creado_en';
const UPDATED_AT = 'actualizado_en';
```

(Ver documento 2.)

### Roles

```php
const ROLES = [
    'super_admin' => 'Super admin',
    'socio'       => 'Socio',
    'ejecutivo'   => 'Ejecutivo',
];
```

Es el diccionario "valor guardado en la base → texto para mostrar". El valor guardado (`super_admin`) es un tipo `enum` de PostgreSQL llamado `rol_usuario`. Desde Laravel llega y se escribe como texto simple.

### `$fillable`

```php
protected $fillable = ['correo', 'nombre', 'apellidos', 'telefono', 'cedula', 'activo'];
```

Faltan `rol` y `password_hash` **a propósito**. Si estuvieran:

```php
$usuario->update($request->all());   // un atacante manda rol=super_admin en el formulario
```

se volvería Super admin. Sin ellos en la lista, ese campo se ignora. Es una garantía del requisito "un usuario no puede cambiarse el rol a sí mismo". La prueba `test_un_usuario_no_puede_cambiarse_el_rol_por_formulario` la verifica.

### `$hidden`

```php
protected $hidden = ['password_hash'];
```

Cuando un modelo se convierte a JSON o arreglo (`$usuario->toArray()`, `toJson()`, o se devuelve en una API), las columnas de `$hidden` no salen. Es una red de seguridad para no filtrar el hash por accidente.

### `casts()`

```php
'activo' => 'boolean',
'bloqueado_hasta' => 'datetime',
'ultimo_acceso' => 'datetime',
```

`bloqueado_hasta` se vuelve un objeto Carbon, lo que permite `->isFuture()` en el login.

### Adaptar el login a una tabla con otros nombres

```php
public function getAuthPassword()
{
    return $this->password_hash;
}
```

Laravel, al comprobar una contraseña, pide `getAuthPassword()`. Por defecto devuelve la columna `password`. Aquí la columna es `password_hash`, así que se redefine.

```php
public function getRememberTokenName()
{
    return '';
}
```

Laravel soporta "recordarme" guardando un token en la columna `remember_token`. Esta tabla no la tiene. Devolver una cadena vacía le indica que no existe, para que no intente escribirla. Por eso el formulario de login no tiene casilla "Recordarme".

### `crearCuenta()`

```php
public static function crearCuenta(array $datos, string $rol, string $clave): self
{
    $usuario = new self($datos);
    $usuario->rol = $rol;
    $usuario->password_hash = Hash::make($clave);
    $usuario->save();
    return $usuario;
}
```

Paso por paso:

1. `new self($datos)` crea el usuario con los datos permitidos por `$fillable`.
2. `$usuario->rol = $rol` y `$usuario->password_hash = ...` se asignan directo, saltando `$fillable`, porque quien llama a este método es código que ya comprobó permisos (por ejemplo, un controlador que verificó que el usuario actual es Super admin).
3. `Hash::make($clave)` cifra la contraseña con bcrypt (por defecto en este proyecto). El resultado incluye una "sal" aleatoria, así que cifrar dos veces la misma clave da textos distintos. Nunca se guarda la contraseña real.
4. `save()` inserta la fila. Devuelve el modelo para usarlo después.

Uso: `Usuario::crearCuenta(['correo' => 'a@b.com', 'nombre' => 'Ana', 'apellidos' => 'Mora', 'activo' => true], 'socio', 'clave-inicial')`.

### Mutador del correo

```php
public function setCorreoAttribute(string $valor): void
{
    $this->attributes['correo'] = mb_strtolower(trim($valor));
}
```

Cada vez que se asigna el correo, se limpia: sin espacios en los extremos y en minúsculas. `mb_strtolower` es la versión de `strtolower` que respeta tildes y letras como la ñ. Así `Ana@Correo.COM ` y `ana@correo.com` son el mismo correo. La base lo trata como único (`ux_usuarios_correo`).

En el login, el correo escrito por la persona se normaliza igual antes de buscar.

### Preguntas de rol

```php
public function esSuperAdmin(): bool { return $this->rol === 'super_admin'; }
public function esSocio(): bool { ... }
public function esEjecutivo(): bool { ... }
```

Sirven para escribir `if ($usuario->esSocio())` en vez de `if ($usuario->rol === 'socio')`. Si el texto del rol cambiara, solo se edita aquí. Se compara con `===` (igualdad estricta, mismo tipo y valor).

### `nombreCompleto()` y `etiquetaRol()`

- `nombreCompleto()` une nombre y apellidos y recorta sobrantes con `trim`.
- `etiquetaRol()` devuelve el texto legible (`'Super admin'`). Si el rol no estuviera en `ROLES`, devuelve el valor crudo (`?? $this->rol`).

### `paraVista()`

```php
public function paraVista(): array
{
    return ['nombre' => $this->nombreCompleto(), 'correo' => $this->correo, 'rol' => $this->etiquetaRol()];
}
```

Antes, las vistas recibían `$usuario` desde `DatosDemo::usuario()` con esas tres claves. Este método devuelve exactamente el mismo formato, así las vistas (`$usuario['nombre']`) no tuvieron que cambiar. Es el patrón que se repetirá con los demás modelos al reemplazar los datos de ejemplo.

### `asignaciones()`

```php
public function asignaciones()
{
    return $this->hasMany(ClienteColaborador::class, 'usuario_id')->where('activo', true);
}
```

Las asignaciones vigentes de este usuario a clientes. Hoy nada la usa; está lista para filtrar "mis clientes".

## 4.4 Por qué `Hash` y no `md5` ni `sha256`

`md5` y `sha256` son rápidos, y eso es un defecto para contraseñas: un atacante con la base robada puede probar miles de millones de combinaciones por segundo. `bcrypt` (lo que usa `Hash::make`) es **lento a propósito** y lleva una sal aleatoria. Laravel además permite aumentar el costo con el tiempo. `Hash::check($clave, $hash)` compara de forma segura.

En las pruebas, `phpunit.xml` pone `BCRYPT_ROUNDS=4` para que sean rápidas. En producción se usa el valor normal del `.env`.
