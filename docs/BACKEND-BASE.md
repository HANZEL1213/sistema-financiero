# Backend base: guía para entender lo que se agregó

Este documento explica, archivo por archivo, el backend base del sistema: los modelos, el inicio de sesión, el interruptor para apagarlo, la bitácora y las pruebas. Está escrito para poder modificarlo y depurarlo sin ayuda.

Este es el resumen. El detalle de cada pieza está en los demás documentos de esta carpeta (ver [README.md](README.md)).

Todo esto vive en la rama `fase-0-base`. **No toca la base de datos**: las tablas ya existían (ver `../base-de-datos/schema.sql` y `CONEXION-LARAVEL.md`).

## 1. Qué hay y qué todavía no

**Hay:**

- 24 modelos Eloquent, uno por tabla de la base.
- Inicio y cierre de sesión reales (`/login`, `/logout`).
- Un interruptor en el `.env` (`LOGIN_ACTIVO`) para desarrollar sin login.
- Bitácora automática de cambios.
- Un seeder para crear el primer Super admin.
- 16 pruebas automáticas.

**Todavía no hay:**

- Datos reales en las pantallas. Siguen leyendo `app/Demo/DatosDemo.php`.
- Ninguna restricción por rol. Hoy el Super admin, el socio y el ejecutivo ven exactamente lo mismo, porque aún no está definido qué debe ver cada uno. El mecanismo para restringir ya existe (sección 7), pero no se usa en ninguna ruta.

## 2. Cómo viaja una petición

Ejemplo: alguien abre `/clientes`.

1. Laravel busca la ruta en `routes/web.php`. `/clientes` está dentro de un grupo con el middleware `acceso`.
2. Un **middleware** es un filtro que se ejecuta antes de la ruta. `acceso` es la clase `app/Http/Middleware/AccesoSistema.php`.
3. `AccesoSistema` revisa:
   - Si el login está apagado (`LOGIN_ACTIVO=false`) y no es producción, deja pasar.
   - Si no hay sesión, manda a `/login`.
   - Si la cuenta fue desactivada, cierra la sesión y manda a `/login`.
   - Si todo está bien, deja pasar.
4. La ruta devuelve una vista Blade. Antes de dibujarla, `AppServiceProvider` le entrega a `layouts.header`, `layouts.sidebar` y la bienvenida del dashboard la variable `$usuario`, con nombre, correo y rol del usuario real.

## 3. Los modelos (`app/Models`)

Un **modelo** es una clase PHP que representa una tabla. `Cliente::find(1)` devuelve una fila como objeto, y `$cliente->nombre` lee la columna.

Laravel espera tablas en inglés (`users`, `created_at`). La base de este proyecto está en español, así que cada modelo declara lo que es distinto:

```php
protected $table = 'clientes';          // nombre real de la tabla
const CREATED_AT = 'creado_en';         // columna de fecha de creación
const UPDATED_AT = 'actualizado_en';    // columna de fecha de edición
```

Reglas que se repiten:

- Si la tabla solo tiene `creado_en`, se pone `const UPDATED_AT = null;`.
- Si no tiene fechas, se pone `public $timestamps = false;`.
- Si la clave primaria no se llama `id`, se declara `$primaryKey` (por ejemplo `cliente_id` en `ClientePerfil`).

### `$fillable`: qué se puede llenar

`$fillable` lista las columnas que se pueden asignar en bloque, por ejemplo `Cliente::create([...])` o `$cliente->update([...])`. Lo que no está en la lista se ignora. Sirve contra el ataque de "asignación masiva": si un formulario manda `rol=super_admin` y `rol` no está en `$fillable`, no hace nada.

**Importante:** en `$fillable` no van las columnas que calcula la base de datos. Intentar escribirlas da error. Son:

- `codigo` (CL-0001, P-0001, ENL-001)
- `version` y las fechas que mantienen triggers
- en `prestamos`: `ganancia`, `monto_entregado`, `total_rebajos`, `etapa_desde`

Después de crear un registro, usa `$modelo->refresh()` para leer esos valores.

### Relaciones

Una relación permite escribir `$cliente->prestamos` en vez de armar un `JOIN`. Ejemplos:

- `Cliente::prestamos()` es `hasMany`: un cliente tiene muchos préstamos.
- `Prestamo::cliente()` es `belongsTo`: un préstamo pertenece a un cliente.

Casos especiales:

- **Referidor del cliente.** En la base son tres columnas (`referidor_usuario_id`, `referidor_cliente_id`, `referidor_externo_id`) y solo una tiene valor. El modelo tiene tres relaciones y un atributo `$cliente->referidor` que devuelve la que exista.
- **Beneficiario de la comisión.** Igual que el referidor: `$comision->beneficiario`.

### Los 24 modelos

| Grupo | Modelos |
|---|---|
| Acceso | `Usuario`, `Bitacora`, `Configuracion` |
| Catálogos | `EstadoCliente`, `EtapaPrestamo`, `EstadoComision`, `BuroRango`, `Banco`, `ReferidorExterno` |
| Cliente | `Cliente`, `ClientePerfil`, `ClienteTelefono`, `ClienteBuro`, `ClienteColaborador`, `ClienteCarpeta`, `ClienteDocumento` |
| Préstamos y dinero | `Prestamo`, `PrestamoRebajo`, `PrestamoHistorialEtapa`, `Comision` |
| Archivos y registro | `Archivo`, `BancoDocumento`, `Machote`, `EnlaceRegistro` |

### `Cliente` y su filtro automático

`Cliente` tiene un **global scope** (`app/Models/Scopes/ClienteVisibleScope.php`): un filtro que Laravel agrega solo a toda consulta. Oculta a los clientes en estado "Por revisar" y "Corrección pedida" (aún no aprobados, viven en Solicitudes) y a los desactivados.

Cuando sí se necesitan, se usa `Cliente::sinFiltroVisible()`. Los estados reservados son constantes: `Cliente::ESTADO_POR_REVISAR`, etc.

`Cliente::buscar('texto')` busca por nombre sin importar tildes ni mayúsculas, por cédula y por teléfono. Usa la función `f_unaccent` de la base.

### `Usuario`: el modelo del login

Laravel espera una tabla `users` con `email` y `password`. Aquí es `usuarios` con `correo` y `password_hash`, así que `Usuario` extiende `Authenticatable` y se adapta:

- `getAuthPassword()` devuelve `password_hash`, para que Laravel sepa dónde está la contraseña.
- `getRememberTokenName()` devuelve `''`, porque la tabla no tiene columna para "recordarme".
- `config/auth.php` apunta a `Usuario` como modelo de usuarios.

Detalles:

- `rol` y `password_hash` **no** están en `$fillable`. Así un formulario no puede cambiar un rol. Para crear cuentas se usa `Usuario::crearCuenta($datos, 'socio', $clave)`, que cifra la contraseña con `Hash::make`.
- `setCorreoAttribute` guarda el correo siempre en minúsculas y sin espacios.
- `esSuperAdmin()`, `esSocio()` y `esEjecutivo()` evitan comparar textos por todo el código.
- `paraVista()` devuelve `['nombre', 'correo', 'rol']`, el mismo formato que usaban las vistas con los datos de ejemplo. La idea es que cada modelo tenga uno igual al migrar sus pantallas.

### `EnlaceRegistro`: el enlace que se manda al cliente

El enlace completo **nunca se guarda**. Se genera un token aleatorio de 64 caracteres, se manda al cliente, y en la base solo queda su `sha256` (`token_hash`). Si alguien leyera la base, no podría armar enlaces válidos.

```php
[$token, $hash] = EnlaceRegistro::nuevoToken();   // $token va en el enlace; $hash a la base
$enlace = EnlaceRegistro::porToken($tokenDeLaUrl); // null si no existe
$enlace->disponible();                              // activo, no vencido y sin enviar
```

### Otros métodos útiles

- `Configuracion::entero('intentos_login_max', 5)` lee un valor de la tabla `configuracion`.
- `Bitacora::registrar(...)` anota un evento (sección 6).

## 4. Inicio y cierre de sesión

Código en `app/Http/Controllers/Auth/LoginController.php` y la vista `resources/views/modulos/auth/login.blade.php`.

Rutas (en `routes/web.php`):

| Ruta | Qué hace | Protección |
|---|---|---|
| `GET /login` | Muestra el formulario | `guest` (si ya hay sesión, va al inicio) |
| `POST /login` | Procesa el intento | `guest` y `throttle:10,1` (máximo 10 por minuto por IP) |
| `POST /logout` | Cierra la sesión | `auth` |

### Qué pasa al enviar el formulario

1. Se validan los campos.
2. El correo se limpia a minúsculas y se busca el usuario.
3. Si la cuenta tiene `bloqueado_hasta` en el futuro, se rechaza sin mirar la contraseña.
4. Se compara la contraseña con `Hash::check`. **Se compara siempre, aunque el correo no exista**, usando un hash falso, para que el tiempo de respuesta no revele qué correos existen.
5. Si falla, se suma uno a `intentos_fallidos`. Al llegar al máximo (`intentos_login_max`, por defecto 5) se bloquea durante `minutos_bloqueo_login` (15). Ambos valores se editan en la tabla `configuracion`, sin tocar código.
6. Si la contraseña es correcta pero `activo` es false, se muestra "Tu cuenta está desactivada".
7. Si todo está bien, se limpian los intentos, se guarda `ultimo_acceso`, se llama a `Auth::login($usuario)` y se **regenera el id de sesión** (`session()->regenerate()`), lo que evita el ataque de "fijación de sesión".
8. Cada intento, bueno o malo, queda en la bitácora.

El mensaje de error es siempre el mismo, "Correo o contraseña incorrectos", para no revelar si falló el correo o la contraseña.

### Seguridad del formulario

- `@csrf` dentro del formulario agrega un token oculto. Sin él, otro sitio podría enviar el formulario en nombre del usuario. Laravel rechaza con error 419 los envíos sin token válido.
- Cerrar sesión es `POST`, no un enlace. Con un enlace, cualquier página podría cerrarte la sesión con una imagen oculta.
- Al salir se invalida la sesión y se regenera el token CSRF.

### Sesiones

La sesión se guarda en archivos (`SESSION_DRIVER=file` en el `.env`), no en la base, porque la base no tiene tablas de Laravel. Dura `SESSION_LIFETIME` minutos de inactividad (120 por defecto).

## 5. El interruptor `LOGIN_ACTIVO`

En el `.env`:

```
LOGIN_ACTIVO=true    # lo normal: se pide login
LOGIN_ACTIVO=false   # solo desarrollo: se entra directo sin login
```

Si cambias el `.env` y no ves efecto, corre `php artisan config:clear`.

Con `false`:

- Todas las pantallas abren sin login.
- Laravel trabaja como si hubiera entrado el **primer Super admin activo** que exista en la base. Si no existe ninguno, usa un usuario temporal que no se guarda.
- `/login` redirige al inicio.
- El menú del usuario no muestra "Cerrar sesión", sino un aviso amarillo "Modo sin inicio de sesión".

**Seguridad:** en producción (`APP_ENV=production`) el interruptor se **ignora** y el login es obligatorio. Está en `AccesoSistema::loginObligatorio()`. Así, si alguien deja `LOGIN_ACTIVO=false` por error en el servidor, no se abre el sistema. Esa condición se usa también en las vistas, desde el mismo método.

## 6. Bitácora automática

La tabla `bitacora` registra quién hizo qué y cuándo (requisito RNF-005). La base impide editar o borrar sus filas.

- `Bitacora::registrar(...)` en `app/Models/Bitacora.php` inserta una fila con usuario, correo, acción, entidad, valores anterior y nuevo, resultado (`ok` o `denegado`) e IP.
- `app/Observers/AuditoriaObserver.php` es un **observer**: una clase que Laravel llama sola cuando un modelo se crea, cambia o se elimina. Con él no hay que acordarse de anotar nada.
- Se activa en `AppServiceProvider::boot()`, en una lista de modelos. Para auditar otro modelo, agrégalo a esa lista.
- Nunca guarda `password_hash` ni `token_hash`.
- No anota los cambios que son puro ruido: si solo cambió `ultimo_acceso`, `intentos_fallidos`, `bloqueado_hasta`, `actualizado_en` o `version`, se salta.
- La nota es un `INSERT` aparte del cambio. Para que se guarden o se deshagan juntos, el código que cambia datos importantes debe envolverlos en `DB::transaction(...)`.
- Solo ve los cambios hechos a través del modelo (`$cliente->save()`), no los masivos (`Cliente::where(...)->update(...)`).

## 7. Roles: el mecanismo existe, la matriz no

Hoy ninguna ruta restringe por rol. Cuando se defina qué ve cada rol, el trabajo está en dos pasos.

**Paso 1, en la ruta:** el middleware `rol` deja pasar solo a los roles listados.

```php
Route::get('/seguridad', ...)->middleware('rol:super_admin')->name('seguridad.index');
Route::get('/comisiones', ...)->middleware('rol:super_admin,socio')->name('comisiones.index');
```

La clase es `app/Http/Middleware/VerificarRol.php`. Si el rol no está permitido, responde 403.

**Paso 2, qué pasa con el 403:** el manejador de excepciones en `bootstrap/app.php` lo anota en la bitácora como `acceso_denegado` y redirige al inicio con el mensaje "No tienes permisos para ver esta sección". El mensaje se muestra en `layouts/app.blade.php`.

**Paso 3, qué datos ve cada rol dentro de una pantalla:** esto no lo resuelve una ruta. Por ejemplo, "el socio ve solo sus clientes" se hace con un filtro en la consulta. Los datos para hacerlo ya están (`cliente_colaboradores` con `activo`, relación `Cliente::colaboradores()`), pero no hay filtro escrito. Se agregará como un método del modelo, por ejemplo `scopeVisiblesPara`, cuando se defina la regla.

Una regla que ya es segura desde ahora: un usuario no puede cambiarse el rol por formulario, porque `rol` no está en `$fillable`. Hay una prueba que lo comprueba.

Lo que dicen los documentos de requerimientos v1.9, por si ayuda a definirlo: el socio ve solo los clientes asignados y no ve teléfonos; el ejecutivo ve los teléfonos de sus clientes pero no las comisiones; el socio ve solo sus propias comisiones. Son requisitos escritos, pero hoy no están implementados.

## 8. Crear el primer Super admin

La base nueva no tiene usuarios. Con el login apagado puedes trabajar sin uno, pero para entrar con login necesitas crearlo:

1. En el `.env` agrega:
   ```
   ADMIN_CORREO=tu@correo.com
   ADMIN_CLAVE=una-clave-larga-y-unica
   ```
2. Corre:
   ```powershell
   php artisan db:seed
   ```

Si no pones `ADMIN_CLAVE`, se genera una al azar y se muestra una sola vez en la consola. Si ya existe un Super admin, no crea otro. **No escribas contraseñas en el código**: el código se sube al repositorio. El `.env` no se sube.

## 9. Pruebas

Archivo `tests/Feature/AccesoTest.php`. Para correrlas:

```powershell
php artisan test
```

Usan PostgreSQL, la misma base del `.env`, porque el esquema tiene triggers y tipos que SQLite no soporta. Cada prueba corre dentro de una transacción que se deshace al terminar (`DatabaseTransactions`), así que no deja datos. Un efecto secundario conocido: los contadores de códigos (CL-0001, etc.) pueden saltar números. Si prefieres una base aparte para pruebas, crea `si_asesoria_pruebas` con `reconstruir-base.ps1` y cambia `DB_DATABASE` en `phpunit.xml`.

Qué cubren:

- Sin sesión se redirige al login, y la pantalla de login no trae datos de ejemplo.
- Login correcto, contraseña incorrecta, cuenta desactivada y bloqueo tras 5 intentos fallidos.
- El mensaje de error es idéntico con correo existente o inexistente.
- Cerrar sesión, y cierre automático si desactivan la cuenta con la sesión abierta.
- `LOGIN_ACTIVO=false` deja entrar, y en producción se ignora.
- El middleware `rol` bloquea, anota en bitácora y redirige.
- El rol no se cambia por formulario.
- La bitácora guarda valores anterior y nuevo y no guarda contraseñas.
- Los clientes "Por revisar" no aparecen en la lista normal, y la búsqueda funciona sin tildes y por teléfono.

## 10. Mapa de archivos

Nuevos:

| Archivo | Para qué |
|---|---|
| `app/Models/*.php` (24) | Un modelo por tabla |
| `app/Models/Scopes/ClienteVisibleScope.php` | Oculta clientes no aprobados o desactivados |
| `app/Http/Controllers/Auth/LoginController.php` | Login y logout |
| `app/Http/Middleware/AccesoSistema.php` | Puerta de la zona privada y interruptor |
| `app/Http/Middleware/VerificarRol.php` | Limita rutas por rol (sin usar aún) |
| `app/Observers/AuditoriaObserver.php` | Bitácora automática |
| `tests/Feature/AccesoTest.php` | Pruebas |
| `docs/BACKEND-BASE.md` | Este documento |

Modificados:

| Archivo | Qué cambió |
|---|---|
| `routes/web.php` | Rutas de login y logout; zona privada con `acceso`; `throttle` en el registro público |
| `bootstrap/app.php` | Alias de middlewares, redirecciones de login y manejador del 403 |
| `config/auth.php` | El modelo de usuarios es `Usuario` |
| `config/sistema.php` | Clave `login_activo` |
| `app/Providers/AppServiceProvider.php` | `$usuario` real en las vistas y observers de bitácora |
| `database/seeders/DatabaseSeeder.php` | Crea el primer Super admin |
| `phpunit.xml` | Pruebas contra PostgreSQL en vez de SQLite |
| `.env.example` | `LOGIN_ACTIVO`, `ADMIN_CORREO`, `ADMIN_CLAVE` |
| `layouts/header.blade.php` | Cerrar sesión por `POST`, aviso de modo sin login |
| `layouts/app.blade.php` | Muestra mensajes de error del servidor |
| `modulos/auth/login.blade.php` | Formulario real con errores y `@csrf` |

Se borraron `tests/Feature/ExampleTest.php` y `tests/Unit/ExampleTest.php`, que probaban la página de bienvenida por defecto de Laravel.

## 11. Recetas

**Agregar una restricción de rol a una ruta:** agrega `->middleware('rol:super_admin')` a la ruta en `routes/web.php`.

**Crear un usuario por código (por ejemplo desde tinker):**

```php
Usuario::crearCuenta(['correo' => 'a@b.com', 'nombre' => 'Ana', 'apellidos' => 'Mora', 'activo' => true], 'socio', 'clave-inicial');
```

**Desbloquear una cuenta:** pon `bloqueado_hasta` en `NULL` e `intentos_fallidos` en 0 en la tabla `usuarios`.

**Cambiar cuántos intentos o cuánto dura el bloqueo:** edita las filas `intentos_login_max` y `minutos_bloqueo_login` de la tabla `configuracion`.

**Auditar otro modelo:** agrégalo a la lista del `foreach` en `AppServiceProvider::boot()`.

**Ver qué anotó la bitácora:**

```sql
select fecha, usuario_correo, accion, entidad, entidad_id, resultado from bitacora order by id desc limit 20;
```

## 12. Pendiente

- Definir qué ve y hace cada rol, y escribir la matriz (rutas con `rol:` y filtros en los modelos).
- Escribir `paraVista()` en cada modelo y cambiar las rutas de `DatosDemo` a controladores con datos reales, un módulo a la vez.
- Que el contador de solicitudes del menú salga de la base (hoy es de ejemplo).
- Servir archivos privados solo tras comprobar sesión y permiso (los bytes irán en `storage/app/private`, nunca en una carpeta pública).
- Rutas del formulario público de registro con datos reales: validar el token con `EnlaceRegistro::porToken` y marcarlo como usado al enviar.
