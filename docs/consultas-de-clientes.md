# Cómo consultar clientes y solicitudes

Los clientes aprobados y las solicitudes viven en la **misma tabla** (`clientes`). Lo que las separa es la columna `registro` (y `activo`). `estado_id` es otra cosa: la clasificación que el asesor le da al cliente.

## 1. El filtro automático (Global Scope)

Un *Global Scope* es un `where` que Laravel agrega solo a **todas** las consultas de un modelo. El de `Cliente` está en `app/Models/Scopes/ClienteVisibleScope.php` y se activa en el método `booted()` de `app/Models/Cliente.php`.

Oculta:

- los clientes con `registro` en `por_revisar` o `correccion_pedida`;
- los clientes desactivados (`activo = false`).

Los rechazados (`registro = 'rechazado'`) que sigan activos **sí aparecen** en la lista normal.

```php
Cliente::all();
// SQL aproximado:
// select * from clientes where registro in ('aprobado', 'rechazado') and activo = true
```

## 2. Qué consulta usar

| Pantalla | Consulta |
|---|---|
| Lista de clientes | `Cliente::...` (filtro puesto, no hay que hacer nada) |
| Bandeja de solicitudes | `Cliente::sinFiltroVisible()->...` más el estado que se busca |
| Administrar desactivados o ver todo | `Cliente::sinFiltroVisible()` |

### Clientes

```php
// Todos los clientes visibles, con su estado y teléfonos
$clientes = Cliente::with(['estado', 'telefonos'])->orderBy('nombre')->paginate(20);

// Buscar por nombre, cédula o teléfono
$clientes = Cliente::buscar($texto)->get();

// Un cliente; responde 404 si no existe o está oculto
$cliente = Cliente::findOrFail($id);
```

### Solicitudes

`sinFiltroVisible()` quita **todo** el filtro, así que hay que escribir las condiciones que se quieran:

```php
// Bandeja: por revisar y con corrección pedida
$solicitudes = Cliente::sinFiltroVisible()
    ->whereIn('registro', [Cliente::POR_REVISAR, Cliente::CORRECCION_PEDIDA])
    ->where('activo', true)
    ->get();

// Número rojo del menú
$cantidad = Cliente::sinFiltroVisible()
    ->where('registro', Cliente::POR_REVISAR)
    ->where('activo', true)
    ->count();

// Detalle de una solicitud: se exige que de verdad sea una solicitud
$solicitud = Cliente::sinFiltroVisible()
    ->whereIn('registro', [Cliente::POR_REVISAR, Cliente::CORRECCION_PEDIDA])
    ->findOrFail($id);
```

Al aprobar una solicitud basta con cambiarle `registro`; desde ese momento aparece en la lista de clientes:

```php
$solicitud->registro = Cliente::APROBADO;
$solicitud->save();
```

## 3. Situaciones que suelen confundir

### Una relación devuelve `null`

El filtro también se aplica al llegar a un cliente desde otro modelo. Si el cliente está desactivado o en revisión, `$prestamo->cliente` devuelve `null`. Lo mismo pasa con `$cliente->referidorCliente`.

Cuando una pantalla deba mostrarlo aunque esté oculto (por ejemplo, un historial):

```php
use App\Models\Scopes\ClienteVisibleScope;

$cliente = $prestamo->cliente()->withoutGlobalScope(ClienteVisibleScope::class)->first();
```

### Las rutas con `{cliente}`

Si una ruta recibe el modelo directamente (`function (Cliente $cliente)`), una solicitud responderá **404**. En las rutas de solicitudes conviene recibir el `$id` y buscar con `sinFiltroVisible()`.

### `DB::table('clientes')` no tiene filtro

El Global Scope solo existe en Eloquent. Una consulta con `DB::table` o SQL escrito a mano devuelve también lo oculto.

### Validar datos repetidos

La regla `unique:clientes,cedula` consulta la tabla directamente, así que también encuentra clientes ocultos. Si en cambio se revisa con `Cliente::where('cedula', $cedula)->exists()`, hay que usar `sinFiltroVisible()`, o no se detectará una cédula que está en una solicitud.

### Actualizaciones masivas

`Cliente::where(...)->update([...])` respeta el filtro (no toca lo oculto) y **no anota en la bitácora**. Para que quede anotado, se cambia modelo por modelo con `save()`.

## 4. Regla práctica

1. Empieza con `Cliente::`.
2. Usa `sinFiltroVisible()` solo si la pantalla necesita ver lo oculto, y agrega en la misma consulta las condiciones de `registro` y `activo`.
3. No uses `sinFiltroVisible()` "para que funcione": puede mostrar solicitudes o clientes desactivados donde no corresponde.

## 5. Pendiente

El filtro **no depende del rol**. Todavía no está definido qué clientes puede ver un socio o un ejecutivo, así que hoy todos ven los mismos. Cuando se defina, habrá que aplicarlo también a las consultas que usan `sinFiltroVisible()`.
