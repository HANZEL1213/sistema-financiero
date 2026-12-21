# 9. El seeder y las pruebas

## 9.1 `DatabaseSeeder`: crear el primer Super admin

Archivo `database/seeders/DatabaseSeeder.php`. Un **seeder** es una clase que inserta datos iniciales. Se ejecuta con `php artisan db:seed`.

La base nueva no tiene ningún usuario, así que sin esto no habría forma de entrar con login. El seeder que traía Laravel creaba un usuario de prueba en la tabla `users`, que aquí no existe, y se reemplazó.

### El código

```php
public function run(): void
{
    if (Usuario::where('rol', 'super_admin')->exists()) {
        $this->command->info('Ya existe un Super admin. No se crea otro.');
        return;
    }

    $correo = env('ADMIN_CORREO');
    if (! $correo) {
        $this->command->error('Falta ADMIN_CORREO en el .env.');
        return;
    }

    $clave = env('ADMIN_CLAVE') ?: Str::password(16, symbols: false);

    Usuario::crearCuenta([
        'correo' => $correo, 'nombre' => 'Administrador', 'apellidos' => 'Principal', 'activo' => true,
    ], 'super_admin', $clave);

    $this->command->info("Super admin creado: {$correo}");
    if (! env('ADMIN_CLAVE')) {
        $this->command->warn("Contraseña generada (guárdala, no se vuelve a mostrar): {$clave}");
    }
}
```

Paso a paso:

1. **Es seguro correrlo varias veces:** si ya existe un Super admin, no hace nada. Así nadie crea administradores duplicados por error.
2. **El correo viene del `.env`**, no del código. El código se sube a git; los datos reales no.
3. **La contraseña** viene de `ADMIN_CLAVE` o, si no se definió, se genera con `Str::password(16, symbols: false)`: 16 caracteres aleatorios sin símbolos. En ese caso se muestra una sola vez en la consola. Se usa `?:` (operador "elvis"): "si el valor es falso o vacío, usa lo otro".
4. `Usuario::crearCuenta(...)` cifra la contraseña y guarda la cuenta (documento 4).
5. `$this->command` es la salida de consola del seeder (`info` en verde, `warn` en amarillo, `error` en rojo).

**Aquí `env()` sí se usa en un seeder**, y es correcto porque el seeder corre en consola y no depende de la caché de configuración.

### Cómo usarlo

En el `.env`:

```
ADMIN_CORREO=tu@correo.com
ADMIN_CLAVE=una-clave-larga-y-unica
```

```powershell
php artisan db:seed
```

Después de crearlo, se puede borrar `ADMIN_CLAVE` del `.env`.

## 9.2 `phpunit.xml`: contra qué base corren las pruebas

Laravel viene configurado para correr las pruebas con SQLite en memoria. Eso **no sirve** aquí: el esquema usa tipos `enum`, columnas generadas, triggers y funciones de PostgreSQL. Además la extensión `pdo_sqlite` está desactivada en esta máquina.

Se cambió esto en `phpunit.xml`:

```xml
<env name="DB_CONNECTION" value="pgsql"/>
```

Se agregó también `LOGIN_ACTIVO=true`, para que las pruebas no dependan del valor que cada persona tenga en su `.env` (si estuviera en `false`, las pruebas de login fallarían). Se quitó la línea `DB_DATABASE=:memory:`, así que las pruebas usan el `DB_DATABASE` del `.env`, es decir, la base de desarrollo `si_asesoria`. Los demás valores de prueba se mantienen: `CACHE_STORE=array`, `SESSION_DRIVER=array` (sesión en memoria, sin archivos), `BCRYPT_ROUNDS=4` (cifrado rápido) y `QUEUE_CONNECTION=sync`.

Riesgo y cómo se controla: probar contra la base de desarrollo parece peligroso, pero cada prueba usa `DatabaseTransactions` (sección siguiente), que deshace todo al terminar, así que no queda ningún dato. Un efecto secundario: los contadores de ids avanzan aunque se deshaga la transacción, así que luego el primer cliente real podría ser `CL-0012` en vez de `CL-0001`. Para evitarlo, crear una base `si_asesoria_pruebas` con `reconstruir-base.ps1` y apuntar `DB_DATABASE` a ella en `phpunit.xml`.

## 9.3 Cómo está armada la clase de pruebas

Archivo `tests/Feature/AccesoTest.php`.

```php
class AccesoTest extends TestCase
{
    use DatabaseTransactions;
```

- `TestCase` (de `tests/TestCase.php`) arranca la aplicación Laravel para cada prueba, lo que permite hacer peticiones como `$this->get('/login')`.
- `use DatabaseTransactions;` es un **trait** (un paquete de métodos que se "pega" a la clase). Abre una transacción antes de cada prueba y la deshace al terminar.

### Ayudantes

```php
private function crearUsuario(string $rol, array $extra = []): Usuario
{
    return Usuario::crearCuenta(array_merge([
        'correo' => $rol . '-' . uniqid() . '@prueba.test',
        'nombre' => 'Prueba', 'apellidos' => ucfirst($rol), 'activo' => true,
    ], $extra), $rol, 'clave-de-prueba-123');
}

private function crearCliente(string $nombre): Cliente
{
    return Cliente::create(['nombre' => $nombre, 'apellidos' => 'Prueba'])->refresh();
}
```

- `uniqid()` hace único el correo, para que las pruebas no choquen entre sí.
- `array_merge(base, $extra)` combina los datos por defecto con los que la prueba quiera cambiar (por ejemplo, `['activo' => false]`).
- La contraseña de prueba es siempre `clave-de-prueba-123`. Es un valor falso que solo existe dentro de la transacción de cada prueba.
- `->refresh()` en `crearCliente` trae de la base lo que ella calculó (`codigo`, `version`...).

### Funciones útiles de las pruebas

| Código | Qué hace |
|---|---|
| `$this->get('/ruta')` | Hace una petición GET como lo haría un navegador. |
| `$this->post('/ruta', [...])` | Hace una petición POST con datos. |
| `$this->actingAs($usuario)` | Hace la petición como si ese usuario tuviera sesión. |
| `->assertOk()` | Comprueba que la respuesta sea 200. |
| `->assertRedirect('/login')` | Comprueba que redirija a esa dirección. |
| `->assertSessionHasErrors(...)` | Comprueba errores de validación en la sesión. |
| `->assertSessionHas('error', '...')` | Comprueba un mensaje flash. |
| `$this->assertAuthenticatedAs($u)` | Comprueba que ese usuario quedó con sesión. |
| `$this->assertGuest()` | Comprueba que NO hay sesión. |
| `$this->assertTrue / assertFalse / assertSame / assertNull...` | Aserciones comunes. |
| `config(['sistema.login_activo' => false])` | Cambia una configuración solo durante esta prueba. |

## 9.4 Las 16 pruebas

### Acceso

| Prueba | Qué comprueba |
|---|---|
| `test_sin_sesion_redirige_al_login` | Abrir `/clientes` sin sesión manda a `/login`. |
| `test_pantalla_de_login_se_muestra_sin_datos_de_ejemplo` | `/login` abre bien, no contiene `admin@si.cr` y trae el campo `_token` del formulario. |
| `test_login_correcto_entra_al_inicio` | Con credenciales correctas, redirige a `/` y queda con sesión. |
| `test_login_incorrecto_da_mensaje_generico` | Una clave mala y un correo inexistente dan **el mismo** mensaje y no hay sesión. |
| `test_cuenta_desactivada_no_entra` | Con clave correcta pero cuenta inactiva, da el mensaje de cuenta desactivada. |
| `test_bloqueo_tras_varios_intentos_fallidos` | Tras 5 fallos, ni con la clave correcta entra y se guarda `bloqueado_hasta`. |
| `test_cerrar_sesion` | `POST /logout` cierra la sesión y redirige a `/login`. |
| `test_cuenta_desactivada_con_sesion_abierta_se_cierra` | Se desactiva la cuenta con la sesión abierta y el siguiente clic la cierra. |

### Interruptor

| Prueba | Qué comprueba |
|---|---|
| `test_con_login_apagado_entra_sin_sesion` | Con `login_activo = false`, `/clientes` abre sin sesión y `/login` redirige al inicio. |
| `test_en_produccion_el_interruptor_se_ignora` | Con el interruptor apagado pero entorno `production`, sigue exigiendo login. |

### Roles

| Prueba | Qué comprueba |
|---|---|
| `test_middleware_rol_bloquea_anota_y_redirige` | Crea una ruta temporal con `rol:super_admin`; un socio es redirigido con el mensaje, queda en bitácora, y un Super admin sí entra. |
| `test_todos_los_roles_ven_todo_por_ahora` | Los tres roles abren las siete pantallas principales sin bloqueo. |
| `test_un_usuario_no_puede_cambiarse_el_rol_por_formulario` | `fill(['rol' => 'super_admin'])` no cambia el rol. |

### Bitácora y clientes

| Prueba | Qué comprueba |
|---|---|
| `test_los_cambios_quedan_en_bitacora_sin_secretos` | Al crear y editar un cliente queda la nota con valor anterior y nuevo; la nota de crear usuario no trae `password_hash`. |
| `test_clientes_por_revisar_no_salen_en_la_lista_normal` | Un cliente en estado "Por revisar" no sale en `Cliente::...` pero sí con `sinFiltroVisible()`. |
| `test_buscar_por_nombre_sin_tildes_y_por_telefono` | Buscar `jose` encuentra a "José", buscar el teléfono sin guion lo encuentra, y un texto raro no encuentra nada. |

## 9.5 Cómo correrlas

```powershell
php artisan test
```

Para una sola prueba:

```powershell
php artisan test --filter=test_cerrar_sesion
```

## 9.6 Escribir una prueba nueva

Receta mínima:

```php
public function test_algo_que_quiero_comprobar(): void
{
    $usuario = $this->crearUsuario('super_admin');

    $this->actingAs($usuario)
         ->get('/clientes')
         ->assertOk();
}
```

Reglas prácticas:

- El nombre empieza con `test_` y describe lo que se espera, en español.
- Cada prueba prepara sus propios datos; no depende de otra.
- Una prueba debe poder fallar: si la lógica que prueba se rompe, ella debe ponerse en rojo. Para comprobarlo, rompe el código a propósito, mira que falle, y vuelve a dejarlo bien.
- Si una ruta o lógica de seguridad cambia, su prueba cambia en el mismo commit.
