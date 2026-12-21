# 3. Los 24 modelos, uno por uno

Antes de leer este documento conviene haber leído el [2](02-modelos-conceptos.md), porque aquí se aplican esos conceptos sin volver a explicarlos.

Cada modelo está en `app/Models/NombreModelo.php`. Las columnas de cada tabla están en `../base-de-datos/schema.sql`, que es la fuente de verdad.

**Cómo leer cada ficha:** *Tabla* es la tabla real; *Fechas* es cómo maneja `creado_en` y `actualizado_en`; *Se llena* es `$fillable`; *No se escribe* son las columnas que calcula la base.

---

## Grupo 1: acceso y sistema

### `Usuario` — tabla `usuarios`

Una cuenta que puede iniciar sesión. Tiene su propio documento: [4](04-usuario-y-autenticacion.md).

### `Bitacora` — tabla `bitacora`

El registro de auditoría. Tiene su propio documento: [7](07-bitacora-y-observer.md).

### `Configuracion` — tabla `configuracion`

Valores ajustables sin tocar código: días para las alertas, intentos de login, meta mensual.

- **Clave primaria:** `clave` (texto), no `id`. Por eso lleva `$primaryKey = 'clave'`, `$incrementing = false` y `$keyType = 'string'`.
- **Fechas:** solo tiene `actualizado_en` (`CREATED_AT = null`).
- **Se llena:** `clave`, `valor`, `descripcion`, `actualizado_por`.
- **Métodos propios:**
  - `Configuracion::valor('clave', 'porDefecto')` devuelve el texto guardado (o el valor por defecto si no existe). Usa `->value('valor')`, que trae solo esa columna.
  - `Configuracion::entero('intentos_login_max', 5)` hace lo mismo pero convierte a entero. Se usa en el login.
- **Datos iniciales** (los inserta `schema.sql`): `intentos_login_max` (5), `minutos_bloqueo_login` (15), `meta_mensual`, y los días de cada alerta.

### `EstadoCliente` — tabla `estados_cliente`

Catálogo de estados internos del cliente ("Sin definir", "Rechazado", "Apto"...).

- **Fechas:** ninguna (`$timestamps = false`).
- **Se llena:** `nombre`, `descripcion`, `color`, `activo`.
- **Casts:** `activo` y `reservado` a booleano.
- **Importante:** los ids 1 a 4 están reservados y el sistema depende de ellos (1 Sin definir, 2 Rechazado, 3 Por revisar, 4 Corrección pedida). Por eso `Cliente` los tiene como constantes. Estos registros no deben borrarse ni reordenarse.

### `EtapaPrestamo` — tabla `etapas_prestamo`

Las etapas por las que pasa un préstamo (Documentos Enviados, Oferta, En Aprobación...).

- **Fechas:** ninguna.
- **Se llena:** `nombre`, `descripcion`, `orden`, `color`, `activa`.
- **Método propio:** `cierraPrestamo()` es `true` si la etapa se llama "Desembolsado" o "Finalizado" (compara el nombre en minúsculas). La base también reconoce esas dos etapas por su nombre en la vista `v_prestamos_en_proceso` y en los pendientes del día, así que **no se debe renombrar** esas dos etapas.

### `EstadoComision` — tabla `estados_comision`

Catálogo de estados de una comisión (Pendiente, Pagado).

- **Fechas:** ninguna.
- **Se llena:** `nombre`, `descripcion`, `orden`, `activo`.

### `BuroRango` — tabla `buro_rangos`

Los tres niveles de comportamiento de pago según el puntaje SUGEF (Nivel 1 hasta 2.33, Nivel 2 hasta 3.66, Nivel 3 hasta 5.00).

- **Fechas:** ninguna.
- **Se llena:** `nivel`, `nombre`, `puntaje_max`, `color`.
- **Cast:** `puntaje_max` a `decimal:2`.
- **Nota:** el nivel de un cliente no se calcula en PHP. Lo calcula la vista de base de datos `v_cliente_buro`.

---

## Grupo 2: catálogos con datos propios

### `Banco` — tabla `bancos`

Bancos y cooperativas donde se tramitan los préstamos.

- **Fechas:** `creado_en` y `actualizado_en`.
- **Se llena:** `nombre`, `siglas`, `tipo`, `activo`.
- **Cast:** `activo` a booleano.
- **Relaciones:** `documentos()` (hasMany `BancoDocumento`), `machotes()` (hasMany `Machote`), `prestamos()` (hasMany `Prestamo`).
- **Regla:** un banco con historial no se borra; se desactiva (`activo = false`).

### `ReferidorExterno` — tabla `referidores_externos`

Persona que recomienda clientes pero no tiene cuenta en el sistema. El Super admin la gestiona.

- **Fechas:** solo `creado_en` (`UPDATED_AT = null`).
- **Se llena:** `nombre`, `apellidos`, `telefono`, `correo`, `cedula`, `cliente_id`, `activo`, `creado_por`.
- **Método propio:** `nombreCompleto()` une nombre y apellidos.

---

## Grupo 3: el cliente y sus datos

### `Cliente` — tabla `clientes`

El modelo central. Tiene varias piezas, explicadas aquí.

- **Fechas:** `creado_en` y `actualizado_en`.
- **Se llena:** `nombre`, `apellidos`, `cedula`, `correo`, `estado_id`, `activo`, los tres referidores, `origen`, `secciones_a_corregir`, `mensaje_correccion`, `creado_por`.
- **No se escribe:** `codigo` (CL-0001), `version`, `estado_desde`. La base los calcula.
- **Casts:** `activo` a booleano, `estado_desde` a datetime, `version` a entero.
- **Constantes:** `ESTADO_SIN_DEFINIR` (1), `ESTADO_RECHAZADO` (2), `ESTADO_POR_REVISAR` (3), `ESTADO_CORRECCION_PEDIDA` (4).

**Scope global.** En `booted()` agrega `ClienteVisibleScope`, que en toda consulta excluye los estados 3 y 4 y los clientes con `activo = false`. El archivo `app/Models/Scopes/ClienteVisibleScope.php` contiene solo esto:

```php
$consulta
    ->whereNotIn($modelo->getTable() . '.estado_id', [Cliente::ESTADO_POR_REVISAR, Cliente::ESTADO_CORRECCION_PEDIDA])
    ->where($modelo->getTable() . '.activo', true);
```

Se escribe `$modelo->getTable() . '.estado_id'` (con el nombre de la tabla delante) para que no haya ambigüedad cuando la consulta une varias tablas que también tienen una columna `activo`.

**`sinFiltroVisible()`.** Método estático que devuelve una consulta de `Cliente` sin ese scope. Se usará en la bandeja de Solicitudes (clientes "Por revisar") y para mostrar un cliente desactivado.

**`scopeBuscar($texto)`.** Busca en una sola consulta por:

1. Nombre y apellidos: `f_unaccent(lower(nombre || ' ' || coalesce(apellidos, '')))` comparado contra el texto igualmente transformado. `f_unaccent` es una función de la base que quita las tildes, así que "jose" encuentra "José". `coalesce(apellidos, '')` evita que un apellido nulo anule todo el nombre.
2. Cédula: `like %texto%`.
3. Teléfono: se sacan solo los dígitos del texto (`preg_replace('/\D/', '', $texto)`); si hay alguno, se busca en la relación `telefonos`.

Todo dentro de un `where(function ($q) {...})` para que los `OR` queden agrupados entre paréntesis y no rompan otros filtros de la consulta.

**Pendiente:** el requisito REQ-004 dice que el socio no debe encontrar clientes buscando por teléfono. Cuando se defina la matriz de roles, este scope recibirá al usuario para saltarse ese tercer punto.

**`getReferidorAttribute()`.** Accesor: `$cliente->referidor` devuelve el referidor, sea usuario, cliente o externo. Funciona porque la base garantiza que como máximo uno de los tres campos tiene valor.

**`nombreCompleto()`.** Une nombre y apellidos.

**Relaciones:**

| Método | Tipo | Apunta a |
|---|---|---|
| `estado()` | belongsTo | `EstadoCliente` |
| `perfil()` | hasOne | `ClientePerfil` |
| `telefonos()` | hasMany | `ClienteTelefono` |
| `buro()` | hasOne | `ClienteBuro` |
| `colaboradores()` | hasMany | `ClienteColaborador` (socios y ejecutivos asignados) |
| `carpetas()` | hasMany | `ClienteCarpeta` |
| `prestamos()` | hasMany | `Prestamo` |
| `comisiones()` | hasMany | `Comision` |
| `enlaces()` | hasMany | `EnlaceRegistro` |
| `referidorUsuario()` | belongsTo | `Usuario` |
| `referidorCliente()` | belongsTo | `Cliente` (otro cliente) |
| `referidorExterno()` | belongsTo | `ReferidorExterno` |

### `ClientePerfil` — tabla `cliente_perfil`

Datos ampliados del cliente: nacimiento, estado civil, dirección, trabajo, ingresos. Uno por cliente.

- **Clave primaria:** `cliente_id` (no autoincremental).
- **Fechas:** solo `actualizado_en`.
- **Se llena:** todos los datos personales y laborales (ver `$fillable` del archivo), no la clave.
- **Casts:** `fecha_nacimiento` a date, los campos Sí/No a booleano, `ingreso_bruto` e `ingreso_neto` a `decimal:2`.
- **Relación:** `cliente()` (belongsTo).

### `ClienteTelefono` — tabla `cliente_telefonos`

Los teléfonos de un cliente. Están en una tabla aparte, a propósito: así se pueden ocultar a ciertos roles con un solo mecanismo en lugar de acordarse de ocultar una columna en cada pantalla.

- **Fechas:** ninguna.
- **Se llena:** `cliente_id`, `tipo`, `numero`.
- **Mutador:** `setNumeroAttribute` guarda solo los dígitos (`preg_replace('/\D/', '', $valor)`): `8888-7766` se guarda como `88887766`. Así la búsqueda y las comparaciones no dependen del formato.
- **Método propio:** `formateado()` devuelve `8888-7766` si el número tiene 8 dígitos, o el número tal cual si no.
- **Relación:** `cliente()`.

### `ClienteBuro` — tabla `cliente_buro`

Los datos del buró de crédito de un cliente. Uno por cliente.

- **Clave primaria:** `cliente_id` (no autoincremental). **Fechas:** solo `actualizado_en`.
- **Se llena:** `puntaje`, `referencias_positivas`, `referencias_negativas`, `cantidad_juicios`, `entidades_con_deuda`, `registrado_por`.
- **Cast:** `puntaje` a `decimal:2`.
- **Método propio:** `entidades()` convierte el texto `entidades_con_deuda` (separado por comas) en una lista limpia. Usa `explode`, `array_map('trim')` y `array_filter` para quitar espacios y vacíos.
- **Relación:** `cliente()`.

### `ClienteColaborador` — tabla `cliente_colaboradores`

Quién (socio o ejecutivo) está asignado a un cliente. Es una tabla intermedia **con historial**: no se borra para quitar a alguien, se pone `activo = false`.

- **Fechas:** ninguna (tiene `asignado_en`, que pone la base).
- **Se llena:** `cliente_id`, `usuario_id`, `asignado_por`, `activo`, `motivo`.
- **Cast:** `activo` a booleano, `asignado_en` a datetime.
- **Relaciones:** `cliente()` y `usuario()`.
- **Uso futuro:** será la base para que socios y ejecutivos vean solo sus clientes. Hoy ningún filtro la usa.

### `ClienteCarpeta` — tabla `cliente_carpetas`

Una carpeta de documentos de un cliente (por ejemplo, "Documentos Banco Nacional"). Puede ligarse a un banco. No hay subcarpetas.

- **Fechas:** `creado_en` y `actualizado_en`.
- **Se llena:** `cliente_id`, `nombre`, `banco_id`, `creado_por`.
- **Relaciones:** `cliente()`, `banco()`, `documentos()` (hasMany `ClienteDocumento`, por `carpeta_id`).

### `ClienteDocumento` — tabla `cliente_documentos`

Un documento dentro de una carpeta. Los bytes del archivo no están aquí, están en `Archivo`.

- **Fechas:** ninguna (la columna `fecha` la maneja un trigger que la actualiza cuando cambia el nombre).
- **Se llena:** `carpeta_id`, `archivo_id`, `nombre`, `tipo`, `creado_por`.
- **Cast:** `fecha` a date.
- **Relaciones:** `carpeta()` y `archivo()`.

---

## Grupo 4: préstamos y dinero

### `Prestamo` — tabla `prestamos`

Un préstamo solicitado por un cliente en un banco.

- **Fechas:** `creado_en` y `actualizado_en`.
- **Se llena:** `cliente_id`, `banco_id`, `etapa_id`, `monto`, `porcentaje_ganancia`, `fecha_desembolso`, `creado_por`.
- **No se escribe:** `codigo` (P-0001), `ganancia`, `total_rebajos`, `monto_entregado`, `etapa_desde`.
  - `ganancia` es una columna generada a partir de `monto` y `porcentaje_ganancia`.
  - `total_rebajos` la recalcula un trigger cada vez que cambia un rebajo.
  - `monto_entregado` lo calcula la base a partir del monto y los rebajos.
  - `etapa_desde` la actualiza un trigger cada vez que cambia la etapa.
- **Casts:** todos los montos a `decimal:2`, `fecha_desembolso` a date, `etapa_desde` a datetime.
- **Relaciones:** `cliente()`, `banco()`, `etapa()`, `rebajos()`, `historialEtapas()`, `comisiones()`.
- **Para guardar un préstamo y leer lo calculado:**

```php
$prestamo = Prestamo::create([...]);
$prestamo->refresh();                  // ahora ya trae codigo, ganancia, etc.
```

### `PrestamoRebajo` — tabla `prestamo_rebajos`

Una deuda del cliente que el asesor paga antes del desembolso y se descuenta del monto.

- **Fechas:** solo `creado_en`.
- **Se llena:** `prestamo_id`, `concepto`, `descripcion`, `monto`, `fecha`, `creado_por`.
- **Casts:** `monto` a `decimal:2`, `fecha` a date.
- **Efecto en la base:** al crear, cambiar o borrar un rebajo, el trigger `trg_rebajos_total` recalcula `prestamos.total_rebajos`. Si el total superara el monto, la restricción `ck_prestamos_rebajos` rechaza el cambio y se produce un error de base de datos.
- **Relación:** `prestamo()`.

### `PrestamoHistorialEtapa` — tabla `prestamo_historial_etapas`

Cada vez que un préstamo cambia de etapa, se anota aquí. **Lo escribe la aplicación, no la base.** Es historial: no se edita.

- **Fechas:** ninguna (`fecha` la pone la base).
- **Se llena:** `prestamo_id`, `etapa_anterior_id`, `etapa_nueva_id`, `usuario_id`.
- **Relaciones:** `prestamo()`, `etapaAnterior()`, `etapaNueva()`, `usuario()`.
- **Pendiente:** cuando se programe el cambio de etapa, debe escribirse esta fila en la misma transacción que actualiza el préstamo (`DB::transaction`).

### `Comision` — tabla `comisiones`

Lo que gana alguien por un préstamo desembolsado.

- **Fechas:** `fecha_creacion` como creación y `actualizado_en` como edición (por eso redefine `CREATED_AT`).
- **Se llena:** `prestamo_id`, `cliente_id`, `tipo`, los tres beneficiarios, `monto_base`, `porcentaje`, `monto`, `estado_id`, `fecha_pago`, `creado_por`.
- **Casts:** `monto_base`, `porcentaje` y `monto` a `decimal:2`; `fecha_pago` a date.
- **Reglas de la base:**
  - `monto` debe ser `monto_base × porcentaje / 100` redondeado a 2 decimales (lo verifica la base).
  - **No se puede borrar** una comisión (trigger `trg_comisiones_no_borrar`).
  - Hay un solo beneficiario de tipo "referidor" por préstamo (índice único).
  - El beneficiario es **uno** entre usuario, cliente y persona externa.
- **Accesor:** `getBeneficiarioAttribute()` devuelve el que exista.
- **Relaciones:** `prestamo()`, `cliente()`, `estado()`, `beneficiarioUsuario()`, `beneficiarioCliente()`, `beneficiarioExterno()`.

---

## Grupo 5: archivos, machotes y enlaces

### `Archivo` — tabla `archivos`

Un archivo físico subido. La tabla guarda sus datos, no su contenido.

- **Fechas:** ninguna (`subido_en` lo pone la base).
- **Se llena:** `clave_almacenamiento`, `nombre_original`, `extension`, `tipo_mime`, `tamano_bytes`, `estado`, `subido_por`.
- **Casts:** `tamano_bytes` a entero, `subido_en` a datetime.
- **Seguridad:** los bytes deben guardarse en `storage/app/private`, nunca en una carpeta pública. Para descargar se usará una ruta del sistema que revise sesión y permiso.
- **Limpieza:** cuando se borra un documento o machote, un trigger marca el archivo como `por_borrar` si nadie más lo usa. Un proceso futuro deberá borrar del disco los marcados.

### `BancoDocumento` — tabla `banco_documentos`

Documento de la carpeta de un banco (no depende de ningún cliente).

- **Fechas:** ninguna (`fecha` la maneja un trigger).
- **Se llena:** `banco_id`, `archivo_id`, `nombre`, `creado_por`.
- **Relaciones:** `banco()` y `archivo()`.

### `Machote` — tabla `machotes`

Plantilla de documento que comparten los bancos. El banco es opcional.

- **Fechas:** ninguna (`fecha` la maneja un trigger que se actualiza cuando cambia el nombre, el banco o el archivo).
- **Se llena:** `nombre`, `banco_id`, `archivo_id`, `creado_por`.
- **Relaciones:** `banco()` y `archivo()`.

### `EnlaceRegistro` — tabla `enlaces_registro`

El enlace que se envía a un cliente para que llene su formulario sin iniciar sesión.

- **Fechas:** solo `creado_en`.
- **Se llena:** `cliente_id`, `token_hash`, `para_quien`, `whatsapp`, `generado_por`, `estado`, `vence_en`, `abierto_en`, `paso_actual`, `enviado_en`.
- **No se escribe:** `codigo` (ENL-001).
- **Casts:** `vence_en`, `abierto_en` y `enviado_en` a datetime.
- **Métodos propios:**

| Método | Qué hace |
|---|---|
| `nuevoToken()` (estático) | Genera `bin2hex(random_bytes(32))`: 32 bytes aleatorios criptográficamente seguros, escritos en hexadecimal (64 caracteres). Devuelve `[$token, $hash]`. |
| `huella($token)` (estático) | Calcula `hash('sha256', $token)`. |
| `porToken($token)` (estático) | Busca el enlace cuyo `token_hash` coincide con la huella del token recibido. Devuelve el modelo o `null`. |
| `vencido()` | `true` si `vence_en` ya pasó. |
| `disponible()` | `true` si `estado === 'activo'`, no está vencido y `enviado_en` es nulo. |

- **Por qué se guarda solo el hash:** si alguien llegara a leer la tabla, no podría reconstruir los enlaces. El token real solo existe en el momento de generarlo, y solo viaja en el enlace que se manda al cliente. Es el mismo principio de las contraseñas.
- **Por qué `random_bytes`:** `rand()` o `uniqid()` son predecibles. `random_bytes` usa el generador seguro del sistema operativo.
- **Relaciones:** `cliente()` y `generadoPor()` (belongsTo `Usuario`).

---

## Tabla resumen

| Modelo | Tabla | Clave | Fechas |
|---|---|---|---|
| `Usuario` | `usuarios` | `id` | creado y actualizado |
| `Bitacora` | `bitacora` | `id` | `fecha` |
| `Configuracion` | `configuracion` | `clave` (texto) | solo actualizado |
| `EstadoCliente` | `estados_cliente` | `id` | ninguna |
| `EtapaPrestamo` | `etapas_prestamo` | `id` | ninguna |
| `EstadoComision` | `estados_comision` | `id` | ninguna |
| `BuroRango` | `buro_rangos` | `id` | ninguna |
| `Banco` | `bancos` | `id` | creado y actualizado |
| `ReferidorExterno` | `referidores_externos` | `id` | solo creado |
| `Cliente` | `clientes` | `id` | creado y actualizado |
| `ClientePerfil` | `cliente_perfil` | `cliente_id` | solo actualizado |
| `ClienteTelefono` | `cliente_telefonos` | `id` | ninguna |
| `ClienteBuro` | `cliente_buro` | `cliente_id` | solo actualizado |
| `ClienteColaborador` | `cliente_colaboradores` | `id` | ninguna |
| `ClienteCarpeta` | `cliente_carpetas` | `id` | creado y actualizado |
| `ClienteDocumento` | `cliente_documentos` | `id` | ninguna |
| `Prestamo` | `prestamos` | `id` | creado y actualizado |
| `PrestamoRebajo` | `prestamo_rebajos` | `id` | solo creado |
| `PrestamoHistorialEtapa` | `prestamo_historial_etapas` | `id` | ninguna |
| `Comision` | `comisiones` | `id` | `fecha_creacion` y actualizado |
| `Archivo` | `archivos` | `id` | ninguna |
| `BancoDocumento` | `banco_documentos` | `id` | ninguna |
| `Machote` | `machotes` | `id` | ninguna |
| `EnlaceRegistro` | `enlaces_registro` | `id` | solo creado |

El archivo `app/Models/User.php` es el modelo que trae Laravel por defecto. No se usa en este proyecto (el modelo de usuarios es `Usuario`) y se puede borrar más adelante.
