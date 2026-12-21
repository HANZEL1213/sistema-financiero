# 2. Cómo funciona un modelo Eloquent

Este documento explica cada característica que usan los modelos de `app/Models`. El siguiente documento recorre los modelos uno por uno aplicando estas ideas.

## 2.1 Qué es un modelo

**Eloquent** es el "ORM" de Laravel: traduce entre tablas y objetos PHP. Un modelo es una clase que representa **una tabla**. Cada objeto de esa clase es **una fila**.

```php
$cliente = Cliente::find(5);       // busca la fila con id 5
echo $cliente->nombre;             // lee la columna "nombre"
$cliente->nombre = 'Ana';
$cliente->save();                  // UPDATE clientes SET nombre = 'Ana' WHERE id = 5
```

No hay que escribir SQL, aunque Eloquent lo genera por debajo.

## 2.2 Los modelos no se conectan a ninguna parte "por defecto"

Eloquent deduce el nombre de la tabla a partir de la clase (`Cliente` → `clientes`). Funcionaría por casualidad con algunos modelos, pero este proyecto lo declara siempre, para que no dependa de adivinanzas:

```php
protected $table = 'clientes';
```

## 2.3 Las columnas de fecha

Eloquent espera dos columnas, `created_at` y `updated_at`, y las llena sola. Aquí se llaman `creado_en` y `actualizado_en`, así que se le dice:

```php
const CREATED_AT = 'creado_en';
const UPDATED_AT = 'actualizado_en';
```

Variantes:

- La tabla solo tiene fecha de creación: `const UPDATED_AT = null;`
- La tabla tiene otro nombre para la creación (en `comisiones` es `fecha_creacion`, en `bitacora` es `fecha`): se cambia el valor de `CREATED_AT`.
- La tabla no tiene fechas: `public $timestamps = false;`

En este proyecto, la base de datos también tiene un trigger (`trg_actualizado_en`) que actualiza `actualizado_en` por su cuenta. Los dos funcionan juntos sin problema.

## 2.4 La clave primaria

Por defecto es una columna `id` entera que se autoincrementa. Si es distinta:

```php
protected $primaryKey = 'cliente_id';   // la columna se llama distinto
public $incrementing = false;           // no se autoincrementa (la asigna quien crea la fila)
protected $keyType = 'string';          // no es un número (en `Configuracion` es el texto `clave`)
```

Ejemplos: `ClientePerfil` y `ClienteBuro` usan `cliente_id` como clave primaria (una fila por cliente), y `Configuracion` usa `clave`.

## 2.5 `$fillable`: qué se puede llenar en bloque

```php
protected $fillable = ['nombre', 'apellidos', 'cedula'];

Cliente::create(['nombre' => 'Ana', 'rol' => 'admin']);   // 'rol' se ignora
```

Cuando se asignan datos en bloque con `create()`, `update()` o `fill()`, Eloquent copia solo las columnas que están en `$fillable`. Las demás se ignoran en silencio.

**Para qué sirve:** evita la asignación masiva. Si un atacante agrega un campo extra a un formulario (por ejemplo `rol=super_admin`) y el código hace `$usuario->update($request->all())`, ese campo no se aplica porque no está permitido.

**Qué NO va en `$fillable` en este proyecto:**

1. Columnas que **calcula la base** (`codigo`, `version`, `ganancia`, `total_rebajos`, `monto_entregado`, `etapa_desde`). Escribirlas da error en PostgreSQL.
2. Columnas **sensibles**: `rol` y `password_hash` de `Usuario`. Para cambiarlas se hace asignación directa, a propósito, en un código que ya comprobó permisos:

```php
$usuario->rol = 'socio';
$usuario->save();
```

La asignación directa (`$modelo->columna = valor`) no pasa por `$fillable`.

## 2.6 Casts: convertir tipos

La base entrega todo como texto. Un `cast` le dice a Eloquent cómo convertir cada columna al leerla y al guardarla:

```php
protected function casts(): array
{
    return [
        'activo'      => 'boolean',        // 't' / 'f' de PostgreSQL → true / false
        'fecha_desembolso' => 'date',      // texto → objeto Carbon (fecha)
        'vence_en'    => 'datetime',       // texto → objeto Carbon (fecha y hora)
        'monto'       => 'decimal:2',      // número con 2 decimales, entregado como texto "1500000.00"
        'valor_nuevo' => 'array',          // columna jsonb ↔ arreglo PHP
    ];
}
```

Detalles útiles:

- **Carbon** es la librería de fechas de Laravel. Con un objeto Carbon se puede hacer `$fecha->isPast()`, `$fecha->format('d/m/Y')`, `$fecha->diffInDays(...)`.
- **`decimal:2`** devuelve un **texto**, no un número, para no perder precisión en dinero (los números decimales en coma flotante dan errores como `0.1 + 0.2 = 0.30000000000000004`). Para sumar dinero se usa la base de datos o la extensión `bcmath`, no `+` con decimales.
- **`array`** sirve para columnas `jsonb`: lee el JSON y lo convierte en arreglo, y al guardar hace lo contrario.

## 2.7 Relaciones

Una relación expresa cómo se conectan dos tablas. Se define como un método que devuelve el tipo de relación.

### `belongsTo` — "pertenece a" (el lado que tiene la clave foránea)

```php
// Prestamo tiene la columna cliente_id
public function cliente()
{
    return $this->belongsTo(Cliente::class, 'cliente_id');
}
```

Uso: `$prestamo->cliente` devuelve el cliente al que pertenece. El segundo argumento es la columna de **esta** tabla que apunta a la otra.

### `hasMany` — "tiene muchos" (el lado contrario)

```php
public function prestamos()
{
    return $this->hasMany(Prestamo::class, 'cliente_id');
}
```

Uso: `$cliente->prestamos` devuelve una colección de préstamos. Aquí el segundo argumento es la columna de la **otra** tabla que apunta a esta.

### `hasOne` — "tiene uno"

Igual que `hasMany` pero devuelve un solo registro. Se usa para `Cliente::perfil()` y `Cliente::buro()` (un perfil y un buró por cliente).

### Propiedad contra método

- `$cliente->prestamos` (sin paréntesis) ejecuta la consulta y devuelve los resultados. Se carga la primera vez que se lee y se guarda en el objeto.
- `$cliente->prestamos()` (con paréntesis) devuelve la relación sin ejecutar, para seguir construyendo la consulta: `$cliente->prestamos()->where('monto', '>', 1000000)->get()`.

### Restricciones dentro de una relación

```php
return $this->hasMany(ClienteColaborador::class, 'usuario_id')->where('activo', true);
```

La relación `Usuario::asignaciones()` solo trae las asignaciones vigentes.

## 2.8 Accesores y mutadores

Son métodos que transforman un valor al **leerlo** (accesor) o al **guardarlo** (mutador). Se nombran con un patrón fijo.

```php
// Mutador: se ejecuta al asignar $usuario->correo = '...'
public function setCorreoAttribute(string $valor): void
{
    $this->attributes['correo'] = mb_strtolower(trim($valor));
}

// Accesor: se ejecuta al leer $cliente->referidor
public function getReferidorAttribute()
{
    return $this->referidorUsuario ?? $this->referidorCliente ?? $this->referidorExterno;
}
```

- `setXxxAttribute` es el mutador de la columna `xxx`.
- `getXxxAttribute` es el accesor del atributo `xxx` (que puede ni existir como columna; `referidor` no es columna, es un valor calculado).
- `$this->attributes` es el arreglo interno con los valores crudos del modelo.

En el proyecto: `Usuario::setCorreoAttribute` (correo en minúsculas), `ClienteTelefono::setNumeroAttribute` (solo dígitos), `Cliente::getReferidorAttribute` y `Comision::getBeneficiarioAttribute` (el que exista de tres posibles).

## 2.9 Consultas más usadas

```php
Cliente::find(5);                         // por id, o null
Cliente::where('activo', true)->get();    // colección de resultados
Cliente::where('cedula', $c)->first();    // primer resultado o null
Cliente::whereKey(5)->exists();           // ¿existe la clave primaria 5? (true/false)
Cliente::whereNotIn('estado_id', [3, 4]); // NOT IN
Cliente::latest('id')->first();           // el de id más alto (orden descendente)
Cliente::pluck('id');                     // solo una columna, como lista
Cliente::create([...]);                   // inserta y devuelve el modelo
$cliente->update([...]);                  // actualiza y guarda
$cliente->refresh();                      // vuelve a leer la fila de la base (útil para las columnas calculadas)
$cliente->fresh();                        // devuelve una copia nueva leída de la base
```

Para filtrar por una relación:

```php
Cliente::whereHas('telefonos', fn ($t) => $t->where('numero', 'like', '%8888%'));
// clientes que tengan al menos un teléfono que cumpla la condición
```

Y para SQL que Eloquent no expresa:

```php
->whereRaw("f_unaccent(lower(nombre)) like f_unaccent(lower(?))", ['%José%'])
```

Los `?` se reemplazan por los valores del arreglo de forma segura (consulta parametrizada), lo que evita la inyección SQL. **Nunca** se pega una variable directamente dentro del texto SQL.

## 2.10 Scopes

Un scope es un filtro reutilizable con nombre.

### Scope local (se llama a propósito)

```php
public function scopeBuscar(Builder $consulta, string $texto): Builder { ... }

Cliente::buscar('ana')->get();
```

El método se llama `scopeBuscar`, y se usa como `buscar` (sin el prefijo `scope`). El primer parámetro, `$consulta`, lo entrega Eloquent.

### Scope global (se aplica solo, siempre)

```php
protected static function booted(): void
{
    static::addGlobalScope(new ClienteVisibleScope());
}
```

`ClienteVisibleScope` implementa `apply()`, que agrega condiciones a **toda** consulta de `Cliente`. Para saltárselo hay que pedirlo:

```php
Cliente::withoutGlobalScope(ClienteVisibleScope::class)->get();
```

En el proyecto esto está envuelto en `Cliente::sinFiltroVisible()` para que el código sea fácil de leer.

**Cuidado:** un scope global puede sorprender. Si una consulta "no encuentra" un cliente que sí está en la base, lo primero que se revisa es si está en estado "Por revisar" o desactivado.

## 2.11 Constantes del modelo

```php
const ESTADO_POR_REVISAR = 3;
```

Se leen como `Cliente::ESTADO_POR_REVISAR`. Se usan para no escribir el "número mágico" 3 por todo el código. Si se lee `where('estado_id', 3)` nadie sabe qué significa; `Cliente::ESTADO_POR_REVISAR` se explica solo.

## 2.12 Eventos del modelo

Un modelo avisa cuando pasa algo importante: `creating`, `created`, `updating`, `updated`, `deleting`, `deleted`. Un **observer** es una clase con métodos de esos nombres, registrada con `Modelo::observe(Clase::class)`. Es lo que usa la bitácora (ver documento 7).

Importante: los eventos solo se disparan cuando se usa el modelo (`$cliente->save()`, `Cliente::create()`). Un `Cliente::where(...)->update([...])` masivo, o `DB::table('clientes')->update(...)`, **no** dispara eventos y por lo tanto no queda en bitácora.

## 2.13 Cuando la base de datos hace parte del trabajo

Este proyecto reparte el trabajo entre Laravel y PostgreSQL. La base se encarga de:

- Generar `codigo` (CL-0001, P-0001...).
- Subir `version` del cliente en cada edición (control de ediciones concurrentes).
- Recalcular `prestamos.total_rebajos` cuando cambia un rebajo.
- Calcular `prestamos.ganancia` y `monto_entregado`.
- Impedir editar o borrar la bitácora, y borrar comisiones.
- Impedir borrar filas que otras tablas usan (`ON DELETE RESTRICT`).

Consecuencias para quien programa:

- No hay que (ni se puede) escribir esas columnas.
- Después de insertar, usar `->refresh()` para leer lo que la base calculó.
- Un error de la base (por ejemplo, borrar un cliente con préstamos) llega como `QueryException` con código `23503`. Se debe capturar y ofrecer "desactivar" en lugar de borrar.
