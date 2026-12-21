# 7. La bitácora: modelo `Bitacora` y `AuditoriaObserver`

Archivos: `app/Models/Bitacora.php`, `app/Observers/AuditoriaObserver.php` y el registro en `app/Providers/AppServiceProvider.php`.

## 7.1 Para qué sirve

La bitácora responde "¿quién hizo qué, cuándo y desde dónde?". Es un requisito del sistema (RNF-005) y sirve para:

- Saber quién cambió un dato y cuál era el valor anterior.
- Detectar intentos de acceso indebido (resultado `denegado`).
- Revisar los inicios de sesión fallidos.

La tabla `bitacora` se protege a nivel de base de datos: un trigger (`trg_bitacora_inmutable`) rechaza cualquier `UPDATE` o `DELETE`. Solo se puede insertar. Por eso ni un error de programación puede alterar el historial.

## 7.2 La tabla

| Columna | Qué guarda |
|---|---|
| `fecha` | Cuándo (la pone la base) |
| `usuario_id` | Quién (se vuelve `NULL` si luego borran la cuenta) |
| `usuario_correo` | Copia del correo, por si la cuenta se desactiva o cambia |
| `accion` | Qué se hizo: `crear`, `editar`, `eliminar`, `login`, `login_fallido`, `acceso_denegado`... |
| `entidad` | Sobre qué: nombre de la tabla (`clientes`) o `ruta` |
| `entidad_id` | Id del registro afectado (como texto) |
| `valor_anterior` | JSON con los valores antes del cambio |
| `valor_nuevo` | JSON con los valores después |
| `resultado` | `ok` o `denegado` |
| `ip` | Dirección IP de quien lo hizo |
| `detalle` | Texto libre |

## 7.3 El modelo `Bitacora`

```php
const CREATED_AT = 'fecha';
const UPDATED_AT = null;
```

La fecha de creación se llama `fecha` y no hay fecha de edición (nunca se edita).

```php
protected function casts(): array
{
    return ['valor_anterior' => 'array', 'valor_nuevo' => 'array'];
}
```

Las columnas `jsonb` se leen y se escriben como arreglos de PHP. Eloquent convierte solo: si se asigna `['nombre' => 'Ana']`, guarda `{"nombre":"Ana"}`.

### `Bitacora::registrar(...)`

Es el método que se llama desde todas partes para anotar algo:

```php
public static function registrar(
    string $accion,
    string $entidad,
    string|int|null $entidadId = null,
    ?array $anterior = null,
    ?array $nuevo = null,
    string $resultado = 'ok',
    ?string $detalle = null,
    ?Usuario $usuario = null,
): void
```

Detalles de la firma:

- `string|int|null` acepta texto, entero o nulo (los ids llegan como números; la tabla los guarda como texto).
- `?array` significa "arreglo o nulo".
- Casi todos los parámetros tienen valor por defecto, así que se pueden omitir y se usan **argumentos nombrados** para elegir los que se necesitan:

```php
Bitacora::registrar('acceso_denegado', 'ruta', resultado: 'denegado', detalle: 'GET /seguridad');
```

El cuerpo:

```php
$usuario ??= auth()->user();

static::create([
    'usuario_id'     => $usuario?->id,
    'usuario_correo' => $usuario?->correo,
    ...
    'entidad_id'     => $entidadId === null ? null : (string) $entidadId,
    'ip'             => request()->ip(),
    ...
]);
```

- `??=` asigna solo si `$usuario` es nulo: si quien llama no pasa usuario, se usa el que tiene sesión. En el login se pasa el usuario explícitamente porque todavía no hay sesión.
- `?->` evita errores si no hay usuario (por ejemplo, un intento de login con un correo inexistente).
- `(string) $entidadId` convierte a texto.
- `request()->ip()` obtiene la IP.

## 7.4 `AuditoriaObserver`

Un **observer** es una clase cuyos métodos se llaman automáticamente cuando un modelo dispara un evento (ver documento 2, sección 2.12). Con él, la bitácora no depende de que cada programador se acuerde de anotar.

### Los tres métodos

```php
public function created(Model $modelo): void
{
    $this->anotar('crear', $modelo, null, $modelo->getAttributes());
}
```

Se llama justo después de insertar una fila. `getAttributes()` devuelve todos los valores del modelo. No hay valor anterior, solo el nuevo.

```php
public function updated(Model $modelo): void
{
    $nuevo = $modelo->getChanges();

    if (array_diff(array_keys($nuevo), self::RUIDO) === []) {
        return;
    }

    $anterior = array_intersect_key($modelo->getRawOriginal(), $nuevo);
    $this->anotar('editar', $modelo, $anterior, $nuevo);
}
```

Se llama después de actualizar. Paso a paso:

1. `getChanges()` devuelve **solo** las columnas que cambiaron, con su valor nuevo.
2. `array_keys($nuevo)` son los nombres de esas columnas. `array_diff(..., self::RUIDO)` les quita las que son "ruido". Si no queda ninguna, el cambio no merece anotarse y se sale con `return`.
3. `getRawOriginal()` devuelve los valores de **antes** del cambio. `array_intersect_key(..., $nuevo)` se queda solo con las columnas que cambiaron, para guardar un "antes y después" corto en lugar de la fila completa.

```php
public function deleted(Model $modelo): void
{
    $this->anotar('eliminar', $modelo, $modelo->getAttributes(), null);
}
```

Se llama después de borrar. Guarda los valores que tenía como valor anterior.

### Constantes

```php
private const SECRETOS = ['password_hash', 'token_hash'];
private const RUIDO = ['ultimo_acceso', 'intentos_fallidos', 'bloqueado_hasta', 'actualizado_en', 'version'];
```

- **SECRETOS:** nunca se escriben en la bitácora. Una bitácora con contraseñas o tokens sería una filtración.
- **RUIDO:** cambios que ocurren por sí solos y llenarían la tabla de datos inútiles. Por ejemplo, al iniciar sesión se actualiza `ultimo_acceso` y sin este filtro cada login generaría una nota de "editar usuario".

### `anotar()` y `limpiar()`

```php
private function anotar(string $accion, Model $modelo, ?array $anterior, ?array $nuevo): void
{
    Bitacora::registrar(
        accion: $accion,
        entidad: $modelo->getTable(),
        entidadId: $modelo->getKey(),
        anterior: $this->limpiar($anterior),
        nuevo: $this->limpiar($nuevo),
    );
}

private function limpiar(?array $datos): ?array
{
    return $datos === null ? null : array_diff_key($datos, array_flip(self::SECRETOS));
}
```

- `$modelo->getTable()` da el nombre de la tabla, que se usa como `entidad`; `getKey()` da el id.
- `array_flip(SECRETOS)` invierte el arreglo para tener los nombres como claves, y `array_diff_key` quita del arreglo de datos esas claves.

## 7.5 Cómo se activa

En `AppServiceProvider::boot()`:

```php
foreach ([Usuario::class, Cliente::class, ClientePerfil::class, ClienteColaborador::class, ClienteBuro::class,
          Prestamo::class, PrestamoRebajo::class, Comision::class, Banco::class, EnlaceRegistro::class,
          Configuracion::class] as $modelo) {
    $modelo::observe(AuditoriaObserver::class);
}
```

`$modelo::observe(...)` es lo mismo que `Usuario::observe(...)` pero con el nombre de clase en una variable. Para auditar otro modelo, se agrega a esta lista.

No se audita `Bitacora` (sería un ciclo infinito) ni los catálogos pequeños y archivos, por ahora.

## 7.6 Limitaciones que hay que conocer

1. **Solo ve lo que pasa por el modelo.** `$cliente->save()`, `Cliente::create()` y `$cliente->update()` disparan eventos. `Cliente::where(...)->update([...])` (actualización masiva) y `DB::table(...)` **no**, y no quedan anotados. Regla práctica: para cambios que deban auditarse, cargar el modelo y modificarlo.
2. **La nota y el cambio son dos inserciones.** Si el código no los envuelve en una transacción, un fallo entre ambas podría dejar un cambio sin nota. Los controladores que cambian varias tablas a la vez deben envolver todo en `DB::transaction(function () { ... })`, que además deshace todo si algo falla. Esto es especialmente importante al aprobar solicitudes y desembolsar préstamos.
3. **Las columnas que genera la base** (`codigo`, `ganancia`) aparecen en la nota de creación solo si ya se habían leído en el modelo.
4. **Los triggers de la base** (por ejemplo, `total_rebajos`) cambian filas sin pasar por Eloquent, así que esos cambios no generan nota por su cuenta.
