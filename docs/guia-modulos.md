# Cómo está hecho un módulo (ejemplo: Bancos)

Guía para construir otros módulos (Referidos, Buró, Comisiones…) siguiendo la misma estructura que Bancos.

## 1. El recorrido de una petición

```
Navegador → Ruta → Middleware 'acceso' → (Validación) → Controlador → Modelo → Base de datos
                                                             ↓
                                                           Vista → HTML
```

| Capa | Qué hace | Qué NO hace |
|------|----------|-------------|
| Ruta | Une una URL con un método del controlador | Lógica |
| Request | Valida lo que llega del formulario | Guardar |
| Controlador | Consulta, guarda, calcula totales y elige la vista | HTML |
| Modelo | Representa una tabla: relaciones, reglas y datos derivados | Armar URLs |
| Vista | Muestra, da formato y arma las URLs | Consultar la base |

## 2. Archivos del módulo Bancos

```
routes/modulos/bancos.php                  Rutas
app/Http/Requests/BancoRequest.php         Validación
app/Http/Controllers/BancoController.php   Controlador
app/Models/Banco.php                       Modelo
resources/views/modulos/bancos/
├── index.blade.php                        Pantalla principal
├── partials/tabla-bancos.blade.php        Tabla
├── partials/documentos.blade.php          Panel de documentos
└── modales/banco.blade.php                Formulario de crear y editar
tests/Feature/BancoCrudTest.php            Pruebas
```

## 3. Antes de programar: la base de datos

El esquema está en `base-de-datos/schema.sql` (carpeta hermana de `sistema-financiero`). **No usamos migraciones de Laravel.** Antes de escribir código, lee la tabla del módulo y anota:

- Columnas obligatorias (`not null`) y valores por defecto.
- Restricciones: `unique`, `check` y tipos `enum`.
- Quién apunta a la tabla (`references`). Eso decide si un registro se puede eliminar o solo desactivar.

La validación de Laravel debe repetir esas reglas para mostrar un mensaje claro en lugar de un error de la base.

## 4. Paso a paso

### 4.1 Modelo

```php
class Banco extends Model
{
    protected $table = 'bancos';               // nombre real de la tabla

    const CREATED_AT = 'creado_en';            // las columnas están en español
    const UPDATED_AT = 'actualizado_en';       // null si la tabla no la tiene

    protected $fillable = ['nombre', 'siglas', 'tipo', 'activo'];   // lo único que se puede asignar en masa

    protected function casts(): array
    {
        return ['activo' => 'boolean'];
    }

    public function machotes()                 // relación: un banco tiene muchos machotes
    {
        return $this->hasMany(Machote::class, 'banco_id');
    }

    public function datosFormulario(): array   // valores para llenar "Editar"
    {
        return ['banco_id' => $this->id, 'nombre' => $this->nombre /* … */];
    }
}
```

Después agrega el modelo a la lista de `app/Providers/AppServiceProvider.php` para que cada cambio quede en la bitácora. Sin ese paso no se registra nada.

### 4.2 Rutas

Crea `routes/modulos/bancos.php`:

```php
Route::resource('bancos', BancoController::class)
    ->only(['index', 'store', 'update', 'destroy'])
    ->whereNumber('banco');                    // /bancos/abc responde 404
```

| Método y URL | Método del controlador |
|--------------|------------------------|
| `GET /bancos` | `index` |
| `POST /bancos` | `store` |
| `PUT /bancos/{banco}` | `update` |
| `DELETE /bancos/{banco}` | `destroy` (desactiva) |

Cárgala en `routes/web.php` **dentro** del grupo `Route::middleware('acceso')`, y borra la ruta de ejemplo del módulo que usa `DatosDemo`:

```php
require __DIR__ . '/modulos/bancos.php';
```

Una ruta fuera de ese grupo queda pública, sin inicio de sesión.

### 4.3 Validación

```bash
php artisan make:request BancoRequest
```

```php
public function authorize(): bool
{
    return true;   // generado viene en false: con false responde 403
}

public function rules(): array
{
    return [
        'nombre' => ['required', 'string', 'max:30'],
        'tipo'   => ['required', 'in:banco,cooperativa'],
        'activo' => ['required', 'boolean'],
    ];
}
```

Agrega `messages()` con los textos en español.

### 4.4 Controlador

```php
public function index()
{
    $bancos = Banco::withCount('documentos')->orderBy('nombre')->get();

    return view('modulos.bancos.index', [
        'bancos'  => $bancos,
        'totales' => ['activos' => $bancos->where('activo', true)->count()],
        'nuevo'   => ['titulo' => 'Nuevo banco', 'url' => route('bancos.store')],
    ]);
}

public function store(BancoRequest $request)   // la validación corre antes de entrar
{
    DB::transaction(fn () => Banco::create($request->validated()));

    return redirect()->route('bancos.index')->with('exito', 'Banco creado');
}
```

Reglas:

- Guarda siempre `$request->validated()`, nunca `$request->all()`.
- Usa `DB::transaction` al escribir, para que el dato y su nota en la bitácora se guarden juntos.
- Carga las relaciones con `with()` o `withCount()`. Si no, la vista hace una consulta por cada fila.
- `{banco}` en la ruta y `Banco $banco` en el método deben llamarse igual: Laravel busca el registro solo y responde 404 si no existe.

### 4.5 Vista

```blade
@extends('layouts.app')
@section('titulo', 'Bancos')

@section('contenido')
    <x-ui.button @click="$store.modal.abrir('banco', {{ Js::from($nuevo) }})">Nuevo banco</x-ui.button>

    @foreach ($bancos as $banco)
        {{ $banco->nombre }}
    @endforeach
@endsection

@push('modales')
    @include('modulos.bancos.modales.banco')
@endpush
```

- `{{ }}` escapa el texto y protege contra inyección. No uses `{!! !!}` con datos de usuarios.
- Para pasar datos a JavaScript usa `Js::from()`.
- Las piezas `<x-...>` ya existen en `resources/views/components/`. Reutilízalas: `x-tabla`, `x-filtros`, `x-modal`, `x-acciones-fila`, `x-mini-estadistica`, `x-etiqueta`, `x-formulario.*`.

### 4.6 Formulario (modal)

```blade
<x-modal id="banco" titulo="Nuevo banco" guardar="Guardar banco"
    servidor x-bind:action="$store.modal.datos.url">
    <input type="hidden" name="_method" x-bind:value="$store.modal.datos.metodo ?? 'POST'">
    <input type="hidden" name="banco_id" x-bind:value="$store.modal.datos.banco_id ?? ''">

    <x-formulario.campo etiqueta="Nombre" nombre="nombre" requerido x-bind:value="$store.modal.datos.nombre ?? ''" />
</x-modal>
```

- El `id` del modal es el texto que se usa en `$store.modal.abrir('banco', …)`.
- `servidor` es obligatorio: sin él el guardado es **simulado**. Con él se envía por `POST` y se agrega el token `@csrf`.
- El mismo formulario crea y edita. La URL y `_method` (`PUT`) llegan con los datos al abrirlo.
- Si la validación falla, el controlador arma `formularioConError` con `old()` y la vista vuelve a abrir el modal. Copia ese método de `BancoController`.

## 5. Eliminar o desactivar

- Lo que tiene historial **no se borra**: se desactiva (`activo = false`).
- Solo se elimina lo que ninguna otra tabla usa. En Bancos: `Banco::USOS` y `enUso()`.
- El controlador vuelve a revisarlo aunque la vista oculte el botón, porque alguien puede enviar la petición a mano.
- Si el módulo sube archivos, usa `App\Models\Archivo` (`reglas()`, `guardar()`, `descargar()`, `borrarTodo()`). Quedan fuera de `public/`.

## 6. Pruebas

Copia `tests/Feature/BancoCrudTest.php`. Usa `DatabaseTransactions`, así que no deja datos en la base.

```bash
php artisan test
```

Cubre como mínimo: crear, editar, desactivar, datos inválidos y el caso que no se debe permitir.

## 7. Seguridad: pendiente importante

Hoy todas las rutas privadas exigen sesión, pero **todos los roles pueden hacer todo**. Cuando se definan los permisos se aplican en la ruta (`->middleware('rol:super_admin')`) o en `authorize()`. Ocultar un botón en la vista no protege nada.

## 8. Lista para un módulo nuevo

- [ ] Leí la tabla en `schema.sql`.
- [ ] Modelo con `$table`, fechas, `$fillable`, `casts` y relaciones.
- [ ] Modelo agregado a la bitácora en `AppServiceProvider`.
- [ ] Archivo de rutas cargado dentro del grupo `acceso`; ruta de ejemplo eliminada.
- [ ] Request con reglas y mensajes.
- [ ] Controlador con transacciones.
- [ ] Vista con datos reales, sin `DatosDemo` y sin `(demo)` en los mensajes.
- [ ] Modales con `servidor`.
- [ ] Pruebas en verde.

## 9. Archivos modificados y creados al hacer bancos (como referencia)

Archivo ---	Qué es
routes/modulos/bancos.php ---	Rutas
app/Http/Controllers/BancoController.php ---	Controlador de bancos
app/Http/Controllers/BancoDocumentoController.php ---	Controlador de documentos
app/Http/Requests/BancoRequest.php ---	Validación del banco
app/Http/Requests/BancoDocumentoRequest.php ---	Validación de documentos
database/seeders/BancosSeeder.php ---	Bancos iniciales
tests/Feature/BancoCrudTest.php	 --- Pruebas del CRUD
tests/Feature/BancosSeederTest.php ---	Pruebas del seeder
tests/Feature/BancoDocumentoTest.php ---	Pruebas de documentos

Modificados (ya existían)

app/Models/Banco.php 
resources/views/modulos/bancos/index.blade.php
resources/views/modulos/bancos/partials/tabla-bancos.blade.php
resources/views/modulos/bancos/partials/documentos.blade.php
resources/views/modulos/bancos/modales/banco.blade.php
resources/views/modulos/bancos/modales/documento.blade.php

Compartidos que se tocaron por bancos

routes/web.php
database/seeders/DatabaseSeeder.php
app/Providers/AppServiceProvider.php
resources/views/components/modal/index.blade.php
resources/views/components/modal/eliminar.blade.php
resources/views/components/zona-archivos.blade.php