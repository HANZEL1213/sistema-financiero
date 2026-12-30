# Conectar la base de datos de SI Asesoría Financiera con Laravel

Este documento explica cómo crear la base en PostgreSQL y cómo conectarla a la aplicación Laravel.

La base de datos se define en un solo archivo, `schema.sql`. Es la fuente de verdad: si cambia el diseño, se edita ese archivo y se reconstruye la base completa con `reconstruir-base.ps1`. Laravel usa la base, pero no la crea ni la modifica con migraciones.

## 1. Crear la base (o reconstruirla desde cero)

Requisitos: PostgreSQL en marcha y la contraseña del usuario administrador (`postgres`) que se definió al instalarlo.

Abrir PowerShell en la carpeta `base-de-datos` y ejecutar:

```powershell
.\reconstruir-base.ps1
```

Si PowerShell bloquea el script por la política de ejecución, usar:

```powershell
powershell -ExecutionPolicy Bypass -File .\reconstruir-base.ps1
```

El script pide tres cosas: la contraseña del administrador, la contraseña que tendrá el usuario de la aplicación (`si_app`) y, antes de borrar, que se escriba el nombre de la base para confirmar. Luego:

1. Borra la base `si_asesoria` si existe (con todos sus datos).
2. Crea el usuario `si_app` y la base nueva, con `si_app` como dueño.
3. Carga `schema.sql`: 24 tablas, 22 reglas automáticas (triggers), 3 vistas y los datos iniciales (etapas, estados, rangos de buró y configuración).
4. Verifica el resultado e imprime los datos para el `.env`.

Opciones útiles:

```powershell
.\reconstruir-base.ps1 -Base si_asesoria_pruebas   # una base distinta, por ejemplo para pruebas
.\reconstruir-base.ps1 -Puerto 5433                # PostgreSQL en otro puerto
.\reconstruir-base.ps1 -Si                         # no pide confirmación (ya sabe que borra)
```

Para modificar algo del diseño: editar `schema.sql`, volver a ejecutar el script y listo. Como el script borra todo antes de crear, no hay que preocuparse por lo que existía.

Advertencia: el script borra los datos. Si la base ya tiene información real, hay que respaldarla antes (`pg_dump`).

## 2. Configurar `.env` en Laravel

```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=si_asesoria
DB_USERNAME=si_app
DB_PASSWORD=la_contraseña_que_escribió_en_el_script
```

Notas:

- La extensión `pdo_pgsql` de PHP ya está activa en esta máquina (`C:\PHP\php.ini`). En otro equipo hay que activar `extension=pdo_pgsql` en `php.ini`.
- No guardar el `.env` en Git. Ya viene excluido en un proyecto Laravel nuevo.
- En `config/database.php`, la conexión `pgsql` ya trae lo necesario (`charset => utf8`, `search_path => public`). No hay que cambiar nada más.

Como las migraciones no crean las tablas, conviene que Laravel no use la base para sesiones, caché ni colas (esas necesitan tablas propias). En `.env`:

```env
SESSION_DRIVER=file
CACHE_STORE=file
QUEUE_CONNECTION=sync
```

Se puede cambiar más adelante (por ejemplo a Redis) cuando haga falta.

## 3. Probar la conexión

```powershell
php artisan db:show
php artisan db:table usuarios
```

Debe listar la base `si_asesoria` con sus 24 tablas. Otra prueba rápida:

```powershell
php artisan tinker
>>> DB::select('select nombre from etapas_prestamo order by orden');
```

## 4. Qué debe saber Laravel sobre esta base

Las tablas y columnas están en español y no siguen las convenciones de Laravel, así que cada modelo debe indicarlo.

**Tabla y fechas.** Ejemplo para clientes:

```php
class Cliente extends Model
{
    protected $table = 'clientes';
    const CREATED_AT = 'creado_en';
    const UPDATED_AT = 'actualizado_en';
}
```

Las tablas que solo tienen `creado_en` (por ejemplo `bitacora`) llevan `const UPDATED_AT = null;`. Las tablas sin fechas llevan `public $timestamps = false;`. El trigger de la base ya actualiza `actualizado_en`, así que Laravel no necesita hacerlo, pero no estorba.

**Columnas que calcula la base: nunca se escriben desde Laravel.** Los códigos legibles (`codigo`: CL-0001, P-0001, ENL-001) son columnas generadas. Hay que excluirlas del `$fillable` y no enviarlas en un insert o update. También se leen pero no se escriben `version` (la sube un trigger), `creado_en`, y en `prestamos` las columnas `ganancia` (monto × porcentaje_ganancia / 100), `monto_entregado` (monto − rebajos) y `total_rebajos` (la mantiene un trigger a partir de `prestamo_rebajos`).

**Control de ediciones simultáneas.** `clientes.version` sirve para que dos personas no se pisen. Al guardar, la aplicación envía la versión que leyó:

```php
$filas = Cliente::where('id', $id)->where('version', $versionLeida)->update($datos);
if ($filas === 0) { /* alguien más lo cambió: avisar y recargar */ }
```

**JSON y listas.**

- `jsonb` solo se usa en la bitácora (`valor_anterior`, `valor_nuevo`): `protected $casts = [...=> 'array'];`.
- Las listas (`cliente_buro.entidades_con_deuda`, `enlaces_registro.secciones_a_corregir`) son texto separado por comas, no arreglos de PostgreSQL: no hace falta ningún cast especial. La aplicación las separa y las junta con `explode(',')` / `implode(',')`.

**Valores enumerados.** Los tipos como `rol_usuario`, `tipo_beneficiario` o `estado_enlace` llegan a PHP como texto simple (`'super_admin'`, `'usuario'`). Se pueden mapear a `enum` de PHP con `$casts` si se desea.

**Referidor y beneficiario (llaves foráneas reales).** `clientes` tiene tres columnas, `referidor_usuario_id`, `referidor_cliente_id` y `referidor_externo_id`, de las cuales a lo sumo una puede tener valor (un cliente tiene un solo referidor). `comisiones` tiene `beneficiario_usuario_id`, `beneficiario_cliente_id` y `beneficiario_externo_id`, de las cuales exactamente una tiene valor. Son llaves foráneas de verdad, así que la base verifica que la persona exista. En Laravel conviene definir tres relaciones `belongsTo` y un accesor `referidor` / `beneficiario` que devuelva la que no sea nula.

**Registro y clasificación del cliente.** `clientes.registro` dice en qué paso va (`por_revisar`, `correccion_pedida`, `aprobado`, `rechazado`); un cliente directo nace `aprobado` y uno por enlace debe crearse con `por_revisar`. `clientes.estado_id` es solo la clasificación del asesor (`estados_cliente`, donde el id 1 «Sin definir» es el único reservado). Una solicitud (`por_revisar` o `correccion_pedida`) no tiene cédula única y no debe verse en la lista normal: lo resuelve el *global scope* del modelo `Cliente`, y la bandeja de Solicitudes lo quita de forma explícita. Lo mismo para `activo = false`.

**Desactivar en vez de borrar.** Nada con historial se borra: las llaves foráneas son `ON DELETE RESTRICT`. Clientes, usuarios, bancos y referidores externos tienen la columna `activo`. Un cliente con préstamos o comisiones solo se desactiva; uno sin movimientos sí se puede eliminar. Si se intenta borrar algo con historial, Laravel recibe un `QueryException` (código `23503`): capturarlo y ofrecer desactivar.

**Registro por enlace.** `enlaces_registro.cliente_id` es opcional hasta que la persona envía el formulario completo; ahí la aplicación crea el cliente en estado «Por revisar» y vincula el enlace. El enlace de corrección sí lleva `cliente_id`. El token no se guarda: solo su hash (`token_hash`). `paso_actual` guarda únicamente el número del paso. Si se rechaza a un cliente en revisión, la aplicación guarda el motivo en la bitácora y elimina al cliente (los enlaces y documentos del cliente se van con él).

**Pendientes del día y alertas.** No hay tabla de avisos. La vista `v_pendientes_del_dia` calcula siete consultas (columnas `consulta`, `motivo`, `cliente_id`, `prestamo_id`, `desde`) y el dashboard la lee como una tabla: `DB::table('v_pendientes_del_dia')->orderBy('desde')->get()`. Un caso desaparece solo cuando deja de cumplirse; los plazos salen de la tabla `configuracion`.

**Bitácora e historial de etapas: los escribe la aplicación.** La base no llena `bitacora` ni `prestamo_historial_etapas` por sí sola: ningún trigger lo hace, porque la base no sabe qué usuario del sistema hizo el cambio (Laravel entra siempre como `si_app`). Lo único que la base garantiza es que lo ya escrito no se puede editar ni borrar.

Cada acción importante (etapa, estado, porcentaje, monto, comisión, referidor, asignación de colaboradores, documentos, accesos denegados) debe dejar una fila, **en la misma transacción** que el cambio. Si la bitácora no puede escribirse, el cambio se cancela (RNF-005). Lo más simple es centralizarlo en un observador del modelo, en vez de repetirlo en cada pantalla:

```php
// App\Observers\AuditoriaObserver, registrado para Cliente, Prestamo, Comision, etc.
public function updated(Model $m): void
{
    DB::table('bitacora')->insert([
        'usuario_id'     => auth()->id(),
        'usuario_correo' => auth()->user()?->correo,
        'accion'         => 'editar',
        'entidad'        => $m->getTable(),
        'entidad_id'     => (string) $m->getKey(),
        'valor_anterior' => json_encode(array_intersect_key($m->getOriginal(), $m->getChanges())),
        'valor_nuevo'    => json_encode($m->getChanges()),
        'resultado'      => 'ok',
        'ip'             => request()->ip(),
    ]);
}
```

Como el observador corre dentro de la transacción del guardado, si falla la bitácora se deshace todo. Los accesos denegados (403) se registran con `resultado = 'denegado'` desde el manejador de errores de autorización. Al cambiar la etapa de un préstamo, la aplicación también inserta la fila en `prestamo_historial_etapas` (etapa anterior, etapa nueva, usuario); ahí se apoya la línea de tiempo.

**Reglas que defiende la base.** Aunque la aplicación se equivoque, la base rechaza: cédulas duplicadas, borrar comisiones, modificar la bitácora, comisiones duplicadas por préstamo, más de un enlace de corrección activo por cliente, la misma cédula en dos clientes aprobados, eliminar un cliente, préstamo, banco o referidor con historial, y puntajes de buró fuera de rango. Laravel verá estos casos como un `QueryException`: conviene capturarlos y mostrar un mensaje claro.

## 5. Inicio de sesión con la tabla `usuarios`

Laravel espera una tabla `users` con `email` y `password`. Aquí es `usuarios`, con `correo` y `password_hash`. Se adapta en el modelo:

```php
use Illuminate\Foundation\Auth\User as Authenticatable;

class Usuario extends Authenticatable
{
    protected $table = 'usuarios';
    const CREATED_AT = 'creado_en';
    const UPDATED_AT = 'actualizado_en';

    protected $hidden = ['password_hash'];

    public function getAuthPassword()      { return $this->password_hash; }
    public function getRememberTokenName() { return ''; }   // no hay columna remember_token
}
```

En `config/auth.php`, apuntar el proveedor a `App\Models\Usuario::class`. Al iniciar sesión se usa el campo `correo`:

```php
Auth::attempt(['correo' => $correo, 'password' => $clave, 'activo' => true]);
```

El bloqueo por intentos fallidos (`intentos_fallidos`, `bloqueado_hasta`) y los valores que lo gobiernan (tabla `configuracion`) los aplica la aplicación; la base solo guarda los datos.

## 6. Crear el primer usuario administrador

La base nueva no trae usuarios. Se crea el primer Super admin con `tinker` para que la contraseña se cifre con el mismo método que usará Laravel:

```powershell
php artisan tinker
```

```php
DB::table('usuarios')->insert([
    'correo'        => 'admin@ejemplo.com',
    'password_hash' => Hash::make('CambieEstaClave'),
    'rol'           => 'super_admin',
    'nombre'        => 'Nombre',
    'apellidos'     => 'Apellidos',
]);
```

Cambiar los datos de ejemplo por los reales y no reutilizar esa contraseña.

## 7. Si se prefiere usar migraciones de Laravel

No es necesario, pero se puede hacer que `php artisan migrate` cargue el mismo `schema.sql` en una base vacía:

```php
public function up(): void
{
    DB::unprepared(file_get_contents(base_path('../base-de-datos/schema.sql')));
}
```

Limitación: `migrate:fresh` no borra todas las funciones de la base, y `schema.sql` no está escrito para ejecutarse dos veces sobre la misma base. Por eso, para reconstruir, es más seguro `reconstruir-base.ps1`.

## 8. Respaldos y producción

- Respaldo: `pg_dump -h 127.0.0.1 -U si_app -d si_asesoria -Fc -f respaldo.dump`. Restaurar con `pg_restore`.
- En un servidor real, el usuario `si_app` debe tener una contraseña larga y única, y PostgreSQL no debe aceptar conexiones desde fuera de la máquina de la aplicación (RNF-006 pide respaldos periódicos).
- El script `reconstruir-base.ps1` es solo para desarrollo y pruebas: nunca ejecutarlo sobre la base de producción.
