-- =====================================================================
-- SI Asesoría Financiera · Propuesta de base de datos (versión 1.6)
-- Motor propuesto: PostgreSQL 16
-- Base: Especificación de Requerimientos (REQ-001 a REQ-050, RNF-001 a RNF-008)
--
-- Convenciones
--   · Tablas y columnas en español, snake_case. Tablas en plural.
--   · Llaves primarias bigint con identidad. Los códigos legibles (CL-0001,
--     P-0001) son columnas generadas, no llaves.
--   · Dinero en numeric(14,2) (colones). Porcentajes en numeric(5,2).
--   · Listas que el asesor puede cambiar sin reprogramar (etapas, estados,
--     rangos de buró) son tablas, no enumeraciones.
--   · Los archivos NO se guardan en la base: solo sus datos (tabla archivos).
--   · Nada con historial se borra: clientes, bancos, referidores externos y
--     usuarios se desactivan (activo = false). La base lo hace cumplir con
--     llaves foráneas que impiden borrar lo que ya tiene movimientos.
--   · Lo marcado "por definir" sigue abierto en el documento de requerimientos.
--
-- Cómo leer los comentarios especiales:
--   -- @ módulo | requerimientos | descripción     (antes de cada CREATE TABLE)
-- =====================================================================

create extension if not exists unaccent;   -- búsqueda sin tildes (REQ-008)
create extension if not exists pg_trgm;    -- búsqueda por coincidencia parcial

-- ---------------------------------------------------------------------
-- 1. Funciones auxiliares y tipos
-- ---------------------------------------------------------------------

-- unaccent no es "immutable"; esta envoltura permite usarla en índices.
create function f_unaccent(text) returns text
language sql immutable parallel safe strict
as $$ select public.unaccent('public.unaccent'::regdictionary, $1) $$;

create function trg_actualizado_en() returns trigger
language plpgsql as $$
begin
  new.actualizado_en = now();
  return new;
end $$;

create type rol_usuario        as enum ('super_admin', 'socio', 'ejecutivo');          -- REQ-003
create type origen_cliente     as enum ('directo', 'enlace_externo');                  -- REQ-018; si lo refirieron lo dicen las columnas referidor_*
create type tipo_beneficiario  as enum ('socio', 'referidor', 'ejecutivo');            -- REQ-032 a REQ-035
create type tipo_telefono      as enum ('celular', 'casa', 'trabajo');                 -- REQ-005
create type tipo_ingreso       as enum ('asalariado', 'independiente');                -- REQ-005
create type tipo_entidad       as enum ('banco', 'cooperativa');                       -- REQ-023
create type estado_enlace      as enum ('activo', 'reemplazado', 'cancelado');          -- REQ-018; "vencido" se deduce de vence_en
create type estado_archivo     as enum ('activo', 'por_borrar');                       -- REQ-006
create type resultado_bitacora as enum ('ok', 'denegado');                             -- RNF-005
create type estado_registro    as enum ('por_revisar', 'correccion_pedida', 'aprobado', 'rechazado');  -- REQ-013, REQ-018


-- ---------------------------------------------------------------------
-- 2. Seguridad y configuración
-- ---------------------------------------------------------------------

--@ Seguridad y acceso | REQ-001, REQ-002, REQ-003 | Cuentas con inicio de sesión: Super admin, Socio y Ejecutivo. Las cuentas se desactivan, no se borran.
create table usuarios (
  id                 bigint generated always as identity primary key,
  correo             text not null,                              -- único sin distinguir mayúsculas
  password_hash      text not null,                              -- cifrada, nunca en texto plano (REQ-001)
  rol                rol_usuario not null,
  nombre             text not null,
  apellidos          text not null,
  telefono           text,
  cedula             text,
  activo             boolean not null default true,              -- desactivar conserva clientes y comisiones
  intentos_fallidos  smallint not null default 0,                -- bloqueo temporal (REQ-001, valores por definir)
  bloqueado_hasta    timestamptz,
  ultimo_acceso      timestamptz,
  creado_en          timestamptz not null default now(),
  actualizado_en     timestamptz not null default now()
);
create unique index ux_usuarios_correo on usuarios (lower(correo));
create unique index ux_usuarios_cedula on usuarios (cedula) where cedula is not null;

--@ Seguridad y acceso | REQ-001, REQ-045, REQ-047 | Valores ajustables sin reprogramar: lapsos de los pendientes, horas de la alerta de inactividad y reglas de bloqueo de acceso.
create table configuracion (
  clave              text primary key,
  valor              text not null,
  descripcion        text,
  actualizado_en     timestamptz not null default now(),
  actualizado_por    bigint references usuarios(id) on delete set null
);

-- ---------------------------------------------------------------------
-- 3. Catálogos que el asesor puede cambiar
-- ---------------------------------------------------------------------

--@ Préstamos | REQ-010, REQ-012 | Etapas del préstamo (siete por ahora), todas guardadas en la columna nombre. Una etapa en desuso se desactiva y los préstamos la conservan como "obsoleta". El sistema reconoce por su nombre las etapas que mueven su lógica, como "Desembolsado" (cierra el préstamo y dispara el recordatorio de comisión) y "Finalizado" (significado exacto por definir).
create table etapas_prestamo (
  id                 smallint generated always as identity primary key,
  nombre             text not null,
  descripcion        text,                                       -- opcional; qué significa la etapa
  orden              smallint not null,                          -- posición en la línea de tiempo
  color              text not null default 'gris',
  activa             boolean not null default true
);
create unique index ux_etapas_nombre on etapas_prestamo (lower(nombre));

--@ Clientes | REQ-013 | Clasificación que el asesor le da al cliente. "Sin definir" es el valor por defecto y está reservado; los demás valores están por definir. El avance del registro (por revisar, aprobado, rechazado) no va aquí: va en clientes.registro.
create table estados_cliente (
  id                 smallint generated always as identity primary key,
  nombre             text not null,
  descripcion        text,                                       -- opcional; qué significa el estado
  color              text not null default 'gris',
  activo             boolean not null default true,
  reservado          boolean not null default false              -- no se puede borrar ni renombrar
);
create unique index ux_estados_cliente_nombre on estados_cliente (lower(nombre));

--@ Comisiones | REQ-037 | Estados de la comisión, guardados en la columna nombre. Los valores están por definir; el estado final (por ejemplo Pagado) indica que ya se le pagó a quien recibe la comisión y es cuando se llena la fecha de pago. El estado con el que nace una comisión se reconocerá por su nombre.
create table estados_comision (
  id                 smallint generated always as identity primary key,
  nombre             text not null,
  descripcion        text,                                       -- opcional; qué significa el estado
  orden              smallint not null,
  activo             boolean not null default true
);
create unique index ux_estados_comision_nombre on estados_comision (lower(nombre));

--@ Buró | REQ-022 | Niveles de comportamiento de pago histórico (CPH) y el puntaje máximo de cada uno. Se pueden ajustar sin reprogramar si SUGEF cambia los rangos.
create table buro_rangos (
  id                 smallint generated always as identity primary key,
  nivel              smallint not null unique check (nivel between 1 and 3),
  nombre             text not null,
  puntaje_max        numeric(4,2) not null,                      -- el nivel aplica hasta este puntaje, inclusive
  color              text not null default 'gris'
);

--@ Bancos | REQ-023, REQ-024, REQ-025, REQ-026 | Entidades financieras (bancos y cooperativas). Cada una tiene una sola carpeta de documentos, que es el conjunto de sus documentos.
create table bancos (
  id                 bigint generated always as identity primary key,
  nombre             text not null,
  siglas             text,                                       -- opcional; nombre corto, por ejemplo BAC o BCR
  tipo               tipo_entidad not null default 'banco',
  activo             boolean not null default true,              -- un banco con historial se desactiva, no se borra
  creado_en          timestamptz not null default now(),
  actualizado_en     timestamptz not null default now(),
  constraint ck_bancos_nombre check (char_length(nombre) <= 30),
  constraint ck_bancos_siglas check (char_length(siglas) <= 5)
);
create unique index ux_bancos_nombre on bancos (lower(nombre));

-- ---------------------------------------------------------------------
-- 4. Archivos (los bytes viven en disco o en almacenamiento de objetos)
-- ---------------------------------------------------------------------

--@ Documentos | REQ-015, REQ-018, REQ-039 | Un registro por archivo físico. No hay enlaces públicos: el acceso siempre pasa por el sistema con sesión y permiso.
create table archivos (
  id                 bigint generated always as identity primary key,
  clave_almacenamiento text not null unique,                     -- ruta o clave en el almacenamiento; nunca pública
  nombre_original    text not null,
  extension          text,                                       -- el tipo del machote se deduce de aquí
  tipo_mime          text,
  tamano_bytes       bigint not null check (tamano_bytes > 0),
  estado             estado_archivo not null default 'activo',   -- 'por_borrar': un proceso lo elimina del disco
  subido_por         bigint references usuarios(id) on delete set null,  -- null si lo subió un cliente por enlace
  subido_en          timestamptz not null default now()
);
create index ix_archivos_por_borrar on archivos (estado) where estado = 'por_borrar';

-- ---------------------------------------------------------------------
-- 5. Clientes y personas relacionadas
-- ---------------------------------------------------------------------

--@ Referidos | REQ-029 | Personas externas que recomiendan clientes. No tienen cuenta ni inician sesión.
create table referidores_externos (
  id                 bigint generated always as identity primary key,
  nombre             text not null,
  apellidos          text,
  telefono           text,
  correo             text,
  cedula             text,
  cliente_id         bigint,                                     -- si luego se vuelve cliente (clave foránea más abajo)
  activo             boolean not null default true,              -- con comisiones se desactiva, no se elimina
  creado_por         bigint references usuarios(id) on delete set null,
  creado_en          timestamptz not null default now()
);
create unique index ux_ref_externos_cedula on referidores_externos (cedula) where cedula is not null;

--@ Clientes | REQ-005, REQ-006, REQ-007, REQ-013 | Datos principales del cliente. Guarda quién lo refirió, si alguien lo refirió, con una columna por tipo de referidor. También sostiene el registro por enlace: el cliente se crea al enviar el formulario, con registro "por_revisar". Los datos ampliados y los teléfonos van en tablas aparte.
create table clientes (
  id                 bigint generated always as identity primary key,
  codigo             text generated always as ('CL-' || case when id < 10000 then lpad(id::text, 4, '0') else id::text end) stored,
  nombre             text not null,
  apellidos          text,                                       -- obligatorio al registrar directo
  cedula             text,                                       -- única una vez aprobado el cliente; en revisión puede repetirse
  correo             text,
  estado_id          smallint not null default 1 references estados_cliente(id),  -- clasificación del asesor; 1 = "Sin definir"
  estado_desde       timestamptz not null default now(),         -- desde cuándo tiene esta clasificación
  registro           estado_registro not null default 'aprobado',  -- por enlace nace en 'por_revisar'
  registro_desde     timestamptz not null default now(),         -- desde cuándo está en este paso del registro
  activo             boolean not null default true,              -- false = desactivado; con préstamos o comisiones no se puede borrar
  referidor_usuario_id bigint references usuarios(id) on delete restrict,              -- quién refirió: usuario (socio, ejecutivo o Super admin)
  referidor_cliente_id bigint references clientes(id) on delete restrict,              -- o bien otro cliente
  referidor_externo_id bigint references referidores_externos(id) on delete restrict,  -- o bien una persona externa
  origen             origen_cliente not null default 'directo',
  version            integer not null default 1,                 -- aviso "este cliente cambió mientras lo editabas" (REQ-006)
  creado_por         bigint references usuarios(id) on delete set null,
  creado_en          timestamptz not null default now(),
  actualizado_en     timestamptz not null default now(),
  constraint ck_clientes_nombre check (btrim(nombre) <> ''),
  constraint ck_clientes_referidor check (num_nonnulls(referidor_usuario_id, referidor_cliente_id, referidor_externo_id) <= 1),
  constraint ck_clientes_no_autoreferido check (referidor_cliente_id <> id)
);
-- Cédula única una vez aprobado: las solicitudes (por revisar o con corrección pedida) quedan fuera.
create unique index ux_clientes_cedula on clientes (cedula) where cedula is not null and cedula <> '' and registro in ('aprobado', 'rechazado');
create index ix_clientes_estado on clientes (estado_id);
create index ix_clientes_registro on clientes (registro, registro_desde) where registro <> 'aprobado';   -- solicitudes y pendientes 5 y 7
create index ix_clientes_recientes on clientes (creado_en desc) where activo;   -- lista de clientes, más recientes primero
create index ix_clientes_por_asignar on clientes (creado_en) where origen = 'enlace_externo' or num_nonnulls(referidor_usuario_id, referidor_cliente_id, referidor_externo_id) = 1;   -- pendiente 4 del dashboard
create index ix_clientes_referidor_usuario on clientes (referidor_usuario_id) where referidor_usuario_id is not null;
create index ix_clientes_referidor_cliente on clientes (referidor_cliente_id) where referidor_cliente_id is not null;
create index ix_clientes_referidor_externo on clientes (referidor_externo_id) where referidor_externo_id is not null;
create index ix_clientes_busqueda on clientes using gin (f_unaccent(lower(nombre || ' ' || coalesce(apellidos, ''))) gin_trgm_ops);

alter table referidores_externos add constraint fk_ref_externos_cliente
  foreign key (cliente_id) references clientes(id) on delete set null;

--@ Clientes | REQ-005 | Datos ampliados del cliente (1 a 1): personales, laborales y bancarios, y la nota libre del asesor.
create table cliente_perfil (
  cliente_id         bigint primary key references clientes(id) on delete cascade,
  fecha_nacimiento   date,
  estado_civil       text,
  direccion          text,
  provincia          text,
  canton             text,
  distrito           text,
  otras_senas        text,
  casa_propia        boolean,
  anos_en_domicilio  smallint check (anos_en_domicilio >= 0),
  vehiculo_propio    boolean,
  grado_academico    text,
  profesion          text,
  tipo_ingreso       tipo_ingreso,
  lugar_trabajo      text,
  actividad_empresa  text,
  direccion_trabajo  text,
  ingreso_bruto      numeric(14,2) check (ingreso_bruto >= 0),
  ingreso_neto       numeric(14,2) check (ingreso_neto >= 0),
  banco_salario      text,
  recibe_salario     boolean,
  traslada_salario   boolean,                                    -- posibilidad de trasladar el salario
  nota               text,                                       -- nota libre del asesor sobre el cliente
  actualizado_en     timestamptz not null default now()
);

--@ Clientes | REQ-004, REQ-005 | Teléfonos del cliente. Van aparte para ocultarlos al Socio con un solo mecanismo y para detectar duplicados.
create table cliente_telefonos (
  id                 bigint generated always as identity primary key,
  cliente_id         bigint not null references clientes(id) on delete cascade,
  tipo               tipo_telefono not null default 'celular',
  numero             text not null,                              -- solo dígitos; la aplicación lo limpia al guardar y le da formato al mostrarlo
  constraint uq_cliente_telefono unique (cliente_id, tipo, numero)
);
create index ix_cliente_telefonos_numero on cliente_telefonos (numero);   -- detectar teléfonos duplicados

--@ Buró | REQ-022 | Datos de buró del cliente (1 a 1): puntaje SUGEF (0.00 si no tiene historial reportado, o un valor de 1.00 a 5.00), referencias positivas y negativas, cantidad de juicios o cobros judiciales y un texto con las entidades donde tiene deudas vigentes. Reemplaza a las tablas cliente_juicios y cliente_entidades_deuda.
create table cliente_buro (
  cliente_id         bigint primary key references clientes(id) on delete cascade,
  puntaje            numeric(4,2) check (puntaje = 0 or (puntaje >= 1 and puntaje <= 5)),   -- 0.00 = sin historial reportado en SUGEF
  referencias_positivas integer not null default 0 check (referencias_positivas >= 0),
  referencias_negativas integer not null default 0 check (referencias_negativas >= 0),      -- independiente de las positivas
  cantidad_juicios   integer not null default 0 check (cantidad_juicios >= 0),              -- un solo número, sin detalle por juicio
  entidades_con_deuda text,                                      -- texto libre separado por comas (por ejemplo BAC, Coopealianza)
  registrado_por     bigint references usuarios(id) on delete set null,
  actualizado_en     timestamptz not null default now()
);

--@ Clientes | REQ-019, REQ-020, REQ-021 | Colaboradores (socios y ejecutivos) asignados a un cliente. Pueden ser varios, de ambos roles y sin límite. La asignación se desactiva a mano (activo = false) cuando el colaborador ya no debe ver al cliente.
create table cliente_colaboradores (
  id                 bigint generated always as identity primary key,
  cliente_id         bigint not null references clientes(id) on delete cascade,
  usuario_id         bigint not null references usuarios(id) on delete restrict,   -- debe ser un socio o ejecutivo activo: lo valida la aplicación
  asignado_por       bigint references usuarios(id) on delete set null,
  asignado_en        timestamptz not null default now(),         -- fecha y hora de la asignación
  activo             boolean not null default true,              -- false = el colaborador ya no ve al cliente
  motivo             text
);
create unique index ux_colaborador_vigente on cliente_colaboradores (cliente_id, usuario_id) where activo;
create index ix_colaborador_usuario on cliente_colaboradores (usuario_id) where activo;
create index ix_colaborador_cliente on cliente_colaboradores (cliente_id);

-- ---------------------------------------------------------------------
-- 6. Carpetas, documentos y machotes
-- ---------------------------------------------------------------------

--@ Documentos | REQ-014 | Carpetas del cliente: un cliente puede tener cero, una o varias. Nombre propio y banco opcional (solo una asociación). Sin subcarpetas.
create table cliente_carpetas (
  id                 bigint generated always as identity primary key,
  cliente_id         bigint not null references clientes(id) on delete cascade,
  nombre             text not null,
  banco_id           bigint references bancos(id) on delete restrict,
  creado_por         bigint references usuarios(id) on delete set null,
  creado_en          timestamptz not null default now(),
  actualizado_en     timestamptz not null default now(),
  constraint ck_cliente_carpetas_nombre check (btrim(nombre) <> '')
);
create unique index ux_cliente_carpetas_nombre on cliente_carpetas (cliente_id, lower(nombre));
create index ix_cliente_carpetas_banco on cliente_carpetas (banco_id) where banco_id is not null;

--@ Documentos | REQ-015, REQ-016, REQ-017 | Documento dentro de una carpeta de cliente. Solo se muestran y editan el nombre y la fecha. Los documentos que el cliente sube en el formulario de enlace caen aquí, en una carpeta que se crea junto con el cliente.
create table cliente_documentos (
  id                 bigint generated always as identity primary key,
  carpeta_id         bigint not null references cliente_carpetas(id) on delete cascade,
  archivo_id         bigint not null unique references archivos(id),
  nombre             text not null,
  tipo               text not null default 'otro' check (tipo in ('cedula_frente', 'cedula_dorso', 'otro')),
  fecha              date not null default current_date,         -- inicia al subirlo y se actualiza al editar el nombre
  creado_por         bigint references usuarios(id) on delete set null,
  constraint ck_cliente_documentos_nombre check (btrim(nombre) <> '')
);
create unique index ux_cliente_documentos_nombre on cliente_documentos (carpeta_id, lower(nombre));
create unique index ux_cliente_documentos_cedula on cliente_documentos (carpeta_id, tipo) where tipo in ('cedula_frente', 'cedula_dorso');

--@ Documentos | REQ-024, REQ-025, REQ-026 | Documento de la carpeta única de un banco. La carpeta es el banco mismo, por eso no hay tabla de carpetas de banco. No depende de ningún cliente.
create table banco_documentos (
  id                 bigint generated always as identity primary key,
  banco_id           bigint not null references bancos(id) on delete restrict,
  archivo_id         bigint not null unique references archivos(id),
  nombre             text not null,
  fecha              date not null default current_date,         -- inicia al subirlo y se actualiza al editar el nombre
  creado_por         bigint references usuarios(id) on delete set null,
  constraint ck_banco_documentos_nombre check (btrim(nombre) <> '')
);
create unique index ux_banco_documentos_nombre on banco_documentos (banco_id, lower(nombre));

--@ Machotes | REQ-039 a REQ-044 | Archivos sueltos de uso general. El banco es opcional y el tipo se deduce del archivo. No llevan descripción ni versiones.
create table machotes (
  id                 bigint generated always as identity primary key,
  nombre             text not null,
  banco_id           bigint references bancos(id) on delete restrict,
  archivo_id         bigint not null unique references archivos(id),
  fecha              date not null default current_date,         -- subida; se actualiza al editar
  creado_por         bigint references usuarios(id) on delete set null,
  constraint ck_machotes_nombre check (btrim(nombre) <> '')
);
create index ix_machotes_banco on machotes (banco_id);

-- ---------------------------------------------------------------------
-- 7. Préstamos y comisiones
-- ---------------------------------------------------------------------

--@ Préstamos | REQ-009, REQ-011, REQ-031 | Una solicitud del cliente en una entidad. Un cliente puede tener varias a la vez. Guarda también el porcentaje que se queda el asesor y la ganancia que resulta, que es la base de las comisiones, y el total de los rebajos con el monto que realmente se entrega. Los documentos son del cliente, no del préstamo.
create table prestamos (
  id                 bigint generated always as identity primary key,
  codigo             text generated always as ('P-' || case when id < 10000 then lpad(id::text, 4, '0') else id::text end) stored,
  cliente_id         bigint not null references clientes(id) on delete restrict,
  banco_id           bigint not null references bancos(id) on delete restrict,
  etapa_id           smallint not null references etapas_prestamo(id),
  etapa_desde        timestamptz not null default now(),         -- desde cuándo está en la etapa actual
  monto              numeric(14,2) check (monto > 0),            -- monto del préstamo; base para calcular la ganancia
  porcentaje_ganancia numeric(5,2) check (porcentaje_ganancia > 0 and porcentaje_ganancia <= 100),  -- lo que se queda el asesor; cambia en cada préstamo
  ganancia           numeric(14,2) generated always as (round(monto * porcentaje_ganancia / 100, 2)) stored,   -- base de las comisiones
  total_rebajos      numeric(14,2) not null default 0,           -- suma de prestamo_rebajos; la mantiene un trigger
  monto_entregado    numeric(14,2) generated always as (monto - total_rebajos) stored,   -- lo que realmente se entrega al cliente
  fecha_desembolso   date,
  creado_por         bigint references usuarios(id) on delete set null,
  creado_en          timestamptz not null default now(),
  actualizado_en     timestamptz not null default now(),
  constraint ck_prestamos_rebajos check (total_rebajos >= 0 and (monto is null or total_rebajos <= monto)),
  constraint uq_prestamos_cliente unique (id, cliente_id)        -- lo usa la comisión para validar su cliente
);
create index ix_prestamos_cliente on prestamos (cliente_id);
create index ix_prestamos_etapa on prestamos (etapa_id);
create index ix_prestamos_etapa_desde on prestamos (etapa_desde);   -- detectar préstamos estancados
create index ix_prestamos_desembolso on prestamos (fecha_desembolso) where fecha_desembolso is not null;   -- reportes por fechas
create index ix_prestamos_banco on prestamos (banco_id);

--@ Préstamos | REQ-009, REQ-031 | Deudas del cliente que el asesor paga antes del desembolso para poder otorgarle el préstamo. Un préstamo puede tener varios. Cada rebajo se resta del monto para obtener lo que realmente se entrega, y el asesor lo recupera junto con su ganancia cuando el cliente recibe el préstamo.
create table prestamo_rebajos (
  id                 bigint generated always as identity primary key,
  prestamo_id        bigint not null references prestamos(id) on delete cascade,
  concepto           text not null,                              -- a quién o qué deuda se pagó
  descripcion        text,                                       -- opcional; explica de qué era la deuda
  monto              numeric(14,2) not null check (monto > 0),   -- monto que pagó el asesor
  fecha              date not null default current_date,         -- cuándo lo pagó el asesor
  creado_por         bigint references usuarios(id) on delete set null,
  creado_en          timestamptz not null default now(),
  constraint ck_rebajos_concepto check (btrim(concepto) <> '')
);
create index ix_rebajos_prestamo on prestamo_rebajos (prestamo_id);

--@ Préstamos | REQ-010, REQ-012 | Cada cambio de etapa: quién, cuándo y de cuál a cuál. Alimenta la línea de tiempo.
create table prestamo_historial_etapas (
  id                 bigint generated always as identity primary key,
  prestamo_id        bigint not null references prestamos(id) on delete cascade,
  etapa_anterior_id  smallint references etapas_prestamo(id),   -- null en la creación
  etapa_nueva_id     smallint not null references etapas_prestamo(id),
  usuario_id         bigint references usuarios(id) on delete set null,
  fecha              timestamptz not null default now()
);
create index ix_historial_prestamo on prestamo_historial_etapas (prestamo_id, fecha);

--@ Comisiones | REQ-031, REQ-032, REQ-033, REQ-034, REQ-035, REQ-036, REQ-037 | Comisión creada por el Super admin, a mano o desde un cliente y su préstamo; se crea una por cada beneficiario (cada colaborador y el referidor), sobre la ganancia del préstamo. El porcentaje se define en cada comisión. No se eliminan, y como un cliente, un banco o una persona con comisiones no se puede eliminar (solo desactivar), no se guardan copias de sus nombres.
create table comisiones (
  id                 bigint generated always as identity primary key,
  prestamo_id        bigint references prestamos(id) on delete restrict,
  cliente_id         bigint references clientes(id) on delete restrict,
  tipo               tipo_beneficiario not null,                 -- rol con el que cobra: socio, ejecutivo o referidor
  beneficiario_usuario_id bigint references usuarios(id) on delete restrict,             -- quien cobra: un usuario (socio, ejecutivo o Super admin)
  beneficiario_cliente_id bigint references clientes(id) on delete restrict,             -- o un cliente (solo como referidor)
  beneficiario_externo_id bigint references referidores_externos(id) on delete restrict, -- o una persona externa (solo como referidor)
  monto_base         numeric(14,2) not null check (monto_base > 0),           -- ganancia del préstamo usada como base (copia, para el historial)
  porcentaje         numeric(5,2) not null check (porcentaje > 0 and porcentaje <= 100),  -- queda fijo en la comisión; tope y suma máxima: por confirmar
  monto              numeric(14,2) not null check (monto > 0),
  estado_id          smallint not null references estados_comision(id),
  fecha_creacion     timestamptz not null default now(),
  fecha_pago         date,                                       -- se llena al llegar al estado final: cuándo se pagó a quien la recibe
  creado_por         bigint references usuarios(id) on delete set null,
  actualizado_en     timestamptz not null default now(),
  constraint fk_comision_prestamo_cliente foreign key (prestamo_id, cliente_id) references prestamos (id, cliente_id),
  constraint ck_comision_con_cliente check (prestamo_id is null or cliente_id is not null),
  constraint ck_comision_beneficiario check (num_nonnulls(beneficiario_usuario_id, beneficiario_cliente_id, beneficiario_externo_id) = 1),
  constraint ck_comision_rol check (tipo = 'referidor' or beneficiario_usuario_id is not null),   -- socio y ejecutivo son siempre usuarios
  constraint ck_comision_monto check (monto = round(monto_base * porcentaje / 100, 2))  -- redondeo hacia arriba desde 0.5: por confirmar
);
create index ix_comisiones_estado on comisiones (estado_id, fecha_creacion);
create index ix_comisiones_fecha on comisiones (fecha_creacion);   -- filtros y reportes por período
create index ix_comisiones_prestamo on comisiones (prestamo_id);
create index ix_comisiones_cliente on comisiones (cliente_id);
create index ix_comisiones_usuario on comisiones (beneficiario_usuario_id) where beneficiario_usuario_id is not null;   -- pantalla de ingresos de cada usuario
create index ix_comisiones_cliente_benef on comisiones (beneficiario_cliente_id) where beneficiario_cliente_id is not null;
create index ix_comisiones_externo on comisiones (beneficiario_externo_id) where beneficiario_externo_id is not null;
-- cada beneficiario una vez por préstamo y rol
create unique index ux_comision_usuario on comisiones (prestamo_id, tipo, beneficiario_usuario_id) where prestamo_id is not null and beneficiario_usuario_id is not null;
create unique index ux_comision_cliente on comisiones (prestamo_id, tipo, beneficiario_cliente_id) where prestamo_id is not null and beneficiario_cliente_id is not null;
create unique index ux_comision_externo on comisiones (prestamo_id, tipo, beneficiario_externo_id) where prestamo_id is not null and beneficiario_externo_id is not null;
create unique index ux_comision_referidor on comisiones (prestamo_id) where prestamo_id is not null and tipo = 'referidor';   -- un solo referidor por préstamo

-- ---------------------------------------------------------------------
-- 8. Enlaces externos y bitácora
-- ---------------------------------------------------------------------

--@ Documentos | REQ-018 | Enlace de un solo uso que abre el formulario de registro, sin iniciar sesión. Se genera antes de que exista el cliente: solo lleva para quién es, el WhatsApp opcional y su vigencia. Cuando el cliente envía el formulario completo se crea el cliente y el enlace queda unido a él. Si el asesor pide una corrección, se crea otro enlace del mismo cliente y el anterior deja de servir. Solo se guarda un resumen (hash) del enlace.
create table enlaces_registro (
  id                 bigint generated always as identity primary key,
  codigo             text generated always as ('ENL-' || case when id < 1000 then lpad(id::text, 3, '0') else id::text end) stored,
  cliente_id         bigint references clientes(id) on delete cascade,   -- sin valor hasta que el cliente envía el formulario; en un enlace de corrección ya viene lleno
  token_hash         text not null unique,                       -- nunca el enlace completo
  para_quien         text not null,                              -- etiqueta para que el asesor lo identifique
  whatsapp           text,                                       -- opcional, para abrir el chat directo
  generado_por       bigint references usuarios(id) on delete set null,
  estado             estado_enlace not null default 'activo',    -- "vencido" se deduce de vence_en
  creado_en          timestamptz not null default now(),
  vence_en           timestamptz not null,                       -- 24 horas, 3 días o 7 días desde que se genera
  abierto_en         timestamptz,                                -- primera vez que el cliente lo abrió; sin valor = "Pendiente"
  paso_actual        smallint not null default 1 check (paso_actual >= 1),   -- paso del formulario en que va el cliente; solo el número, no los datos
  enviado_en         timestamptz,                                -- cuando el cliente envió el formulario completo; el enlace no se vuelve a usar
  secciones_a_corregir text,                                     -- solo en enlaces de corrección: secciones marcadas, separadas por comas
  mensaje_correccion text,                                       -- solo en enlaces de corrección: lo que ve el cliente al abrirlo
  constraint ck_enlace_para_quien check (btrim(para_quien) <> '')
);
create index ix_enlaces_cliente on enlaces_registro (cliente_id) where cliente_id is not null;
create index ix_enlaces_creado on enlaces_registro (creado_en desc);   -- lista de enlaces
create unique index ux_enlace_activo on enlaces_registro (cliente_id) where estado = 'activo' and cliente_id is not null;   -- un solo enlace activo por cliente (al pedir correcciones)

--@ Auditoría | RNF-005, REQ-003 | Bitácora: quién hizo qué y cuándo, con valor anterior y nuevo. Incluye los accesos denegados (403). No se edita ni se borra.
create table bitacora (
  id                 bigint generated always as identity primary key,
  fecha              timestamptz not null default now(),
  usuario_id         bigint references usuarios(id) on delete set null,
  usuario_correo     text,                                       -- copia, por si se desactiva la cuenta
  accion             text not null,
  entidad            text not null,
  entidad_id         text,
  valor_anterior     jsonb,
  valor_nuevo        jsonb,
  resultado          resultado_bitacora not null default 'ok',
  ip                 inet,
  detalle            text
);
create index ix_bitacora_entidad on bitacora (entidad, entidad_id);
create index ix_bitacora_fecha on bitacora (fecha);
create index ix_bitacora_usuario on bitacora (usuario_id, fecha desc) where usuario_id is not null;
create index ix_bitacora_denegados on bitacora (fecha) where resultado = 'denegado';   -- revisión de accesos denegados

-- ---------------------------------------------------------------------
-- 9. Reglas automáticas (triggers)
-- ---------------------------------------------------------------------

-- Fecha de última actualización
create trigger trg_usuarios_act       before update on usuarios       for each row execute function trg_actualizado_en();
create trigger trg_bancos_act         before update on bancos         for each row execute function trg_actualizado_en();
create trigger trg_clientes_act       before update on clientes       for each row execute function trg_actualizado_en();
create trigger trg_cliente_carpetas_act before update on cliente_carpetas for each row execute function trg_actualizado_en();
create trigger trg_prestamos_act      before update on prestamos      for each row execute function trg_actualizado_en();
create trigger trg_comisiones_act     before update on comisiones     for each row execute function trg_actualizado_en();
create trigger trg_cliente_perfil_act before update on cliente_perfil for each row execute function trg_actualizado_en();
create trigger trg_cliente_buro_act   before update on cliente_buro   for each row execute function trg_actualizado_en();

-- Cliente: sube la versión (edición concurrente) y recuerda desde cuándo está en el estado actual
create function trg_clientes_cambio() returns trigger
language plpgsql as $$
begin
  new.version = old.version + 1;
  if new.estado_id is distinct from old.estado_id then
    new.estado_desde = now();
  end if;
  if new.registro is distinct from old.registro then
    new.registro_desde = now();
  end if;
  return new;
end $$;
create trigger trg_clientes_cambio before update on clientes for each row execute function trg_clientes_cambio();

-- Préstamo: recuerda desde cuándo está en la etapa actual (alerta de inactividad y pendientes)
create function trg_prestamos_cambio() returns trigger
language plpgsql as $$
begin
  if new.etapa_id is distinct from old.etapa_id then
    new.etapa_desde = now();
  end if;
  return new;
end $$;
create trigger trg_prestamos_cambio before update on prestamos for each row execute function trg_prestamos_cambio();

-- Rebajos: al agregar, cambiar o borrar uno, se recalcula el total del préstamo.
-- Si el total supera el monto, la restricción ck_prestamos_rebajos rechaza el cambio.
create function trg_rebajos_total() returns trigger
language plpgsql as $$
begin
  if tg_op in ('UPDATE', 'DELETE') then
    update prestamos
       set total_rebajos = (select coalesce(sum(monto), 0) from prestamo_rebajos where prestamo_id = old.prestamo_id)
     where id = old.prestamo_id;
  end if;
  if tg_op = 'INSERT' or (tg_op = 'UPDATE' and new.prestamo_id is distinct from old.prestamo_id) then
    update prestamos
       set total_rebajos = (select coalesce(sum(monto), 0) from prestamo_rebajos where prestamo_id = new.prestamo_id)
     where id = new.prestamo_id;
  end if;
  return null;
end $$;
create trigger trg_rebajos_total after insert or update or delete on prestamo_rebajos for each row execute function trg_rebajos_total();

-- Documento: al editar el nombre, la fecha se actualiza
create function trg_documentos_cambio() returns trigger
language plpgsql as $$
begin
  if new.nombre is distinct from old.nombre then
    new.fecha = current_date;
  end if;
  return new;
end $$;
create trigger trg_cliente_documentos_cambio before update on cliente_documentos for each row execute function trg_documentos_cambio();
create trigger trg_banco_documentos_cambio   before update on banco_documentos   for each row execute function trg_documentos_cambio();

-- Machote: lo mismo al editar nombre, banco o archivo
create function trg_machotes_cambio() returns trigger
language plpgsql as $$
begin
  if new.nombre is distinct from old.nombre
     or new.banco_id is distinct from old.banco_id
     or new.archivo_id is distinct from old.archivo_id then
    new.fecha = current_date;
  end if;
  return new;
end $$;
create trigger trg_machotes_cambio before update on machotes for each row execute function trg_machotes_cambio();

-- Al borrar un documento o machote (también en cascada al eliminar un cliente o un banco),
-- su archivo queda marcado para que un proceso lo elimine del disco, salvo que otro registro lo siga usando.
create function trg_archivo_por_borrar() returns trigger
language plpgsql as $$
begin
  if not exists (select 1 from cliente_documentos where archivo_id = old.archivo_id)
     and not exists (select 1 from banco_documentos   where archivo_id = old.archivo_id)
     and not exists (select 1 from machotes           where archivo_id = old.archivo_id) then
    update archivos set estado = 'por_borrar' where id = old.archivo_id;
  end if;
  return old;
end $$;
create trigger trg_cliente_documentos_borrado after delete on cliente_documentos for each row execute function trg_archivo_por_borrar();
create trigger trg_banco_documentos_borrado   after delete on banco_documentos   for each row execute function trg_archivo_por_borrar();
create trigger trg_machotes_borrado           after delete on machotes           for each row execute function trg_archivo_por_borrar();

-- Bitácora y comisiones: no se borran; la bitácora tampoco se edita
create function trg_bloquear() returns trigger
language plpgsql as $$
begin
  raise exception 'La tabla % no admite % (RNF-005 / REQ-037)', tg_table_name, lower(tg_op);
end $$;
create trigger trg_bitacora_inmutable before update or delete on bitacora  for each row execute function trg_bloquear();
create trigger trg_comisiones_no_borrar before delete on comisiones         for each row execute function trg_bloquear();

-- Nombres que el sistema reconoce (las vistas y la aplicación buscan por ellos): no se renombran ni se borran.
-- El resto de la fila (color, descripción, orden) sí se puede editar.
create function trg_nombre_reservado() returns trigger
language plpgsql as $$
begin
  if tg_op = 'UPDATE' and lower(new.nombre) = lower(old.nombre) then
    if tg_table_name = 'estados_cliente' then
      new.reservado = old.reservado;                             -- la marca de reservado no se quita
    end if;
    return new;
  end if;
  raise exception '"%" es un nombre reservado de %: no se puede renombrar ni borrar', old.nombre, tg_table_name;
end $$;
create trigger trg_etapas_reservadas before update or delete on etapas_prestamo
  for each row when (lower(old.nombre) in ('desembolsado', 'finalizado')) execute function trg_nombre_reservado();
create trigger trg_estados_cliente_reservados before update or delete on estados_cliente
  for each row when (old.reservado) execute function trg_nombre_reservado();
create trigger trg_estados_comision_reservados before update or delete on estados_comision
  for each row when (lower(old.nombre) in ('pendiente', 'pagado')) execute function trg_nombre_reservado();

-- ---------------------------------------------------------------------
-- 10. Vistas
-- ---------------------------------------------------------------------

create function cfg_int(p_clave text) returns integer
language sql stable as $$ select valor::integer from configuracion where clave = p_clave $$;

-- Buró con su nivel de comportamiento de pago (CPH), deducido del puntaje
create view v_cliente_buro as
select b.cliente_id, b.puntaje, r.nivel, r.nombre as nivel_nombre, r.color
from cliente_buro b
left join lateral (
  select x.*
  from buro_rangos x
  where b.puntaje is not null and b.puntaje <= x.puntaje_max
  order by x.nivel
  limit 1
) r on true;

-- Préstamos en proceso: los que no están en una etapa que cierra (Desembolsado o Finalizado, por nombre)
create view v_prestamos_en_proceso as
select p.*
from prestamos p
join etapas_prestamo e on e.id = p.etapa_id
where lower(e.nombre) not in ('desembolsado', 'finalizado');

-- Pendientes del día y alertas (REQ-045, REQ-046, REQ-047): consultas fijas que se calculan al leerlas; no se guardan.
-- Un caso desaparece solo cuando deja de cumplirse. Los lapsos salen de la tabla configuracion.
create view v_pendientes_del_dia as
select 1 as consulta, 'Préstamo desembolsado sin comisión creada'::text as motivo,
       p.cliente_id, p.id as prestamo_id, p.etapa_desde as desde
from prestamos p
join etapas_prestamo e on e.id = p.etapa_id
where lower(e.nombre) = 'desembolsado'
  and p.etapa_desde <= now() - make_interval(days => (select cfg_int('dias_desembolso_sin_comision')))
  and not exists (select 1 from comisiones c where c.prestamo_id = p.id)
union all
select 2, 'Préstamo desembolsado sin datos económicos'::text,
       p.cliente_id, p.id, p.etapa_desde
from prestamos p
join etapas_prestamo e on e.id = p.etapa_id
where lower(e.nombre) = 'desembolsado'
  and (p.monto is null or p.porcentaje_ganancia is null or p.fecha_desembolso is null)
  and p.etapa_desde <= now() - make_interval(days => (select cfg_int('dias_desembolso_sin_datos')))
union all
select 3, 'Comisión sin cobrar'::text,
       c.cliente_id, c.prestamo_id, c.fecha_creacion
from comisiones c
join estados_comision s on s.id = c.estado_id
where lower(s.nombre) = 'pendiente'
  and c.fecha_creacion <= now() - make_interval(days => (select cfg_int('dias_comision_sin_cobrar')))
union all
select 4, 'Cliente referido o por enlace sin asignar'::text,
       cl.id, null::bigint, cl.creado_en
from clientes cl
where (cl.origen = 'enlace_externo' or num_nonnulls(cl.referidor_usuario_id, cl.referidor_cliente_id, cl.referidor_externo_id) = 1)
  and cl.registro in ('aprobado', 'rechazado')      -- los clientes en revisión todavía no se asignan
  and cl.activo
  and not exists (select 1 from cliente_colaboradores a where a.cliente_id = cl.id and a.activo)
  and cl.creado_en <= now() - make_interval(days => (select cfg_int('dias_cliente_sin_asignar')))
union all
select 5, 'Cliente rechazado sin eliminar'::text,
       cl.id, null::bigint, cl.registro_desde
from clientes cl
where cl.registro = 'rechazado'
  and cl.activo
  and cl.registro_desde <= now() - make_interval(days => (select cfg_int('dias_rechazado_sin_eliminar')))
union all
select 6, 'Préstamo en proceso sin movimiento'::text,
       p.cliente_id, p.id, greatest(p.etapa_desde, p.actualizado_en)
from prestamos p
join etapas_prestamo e on e.id = p.etapa_id
join clientes cl on cl.id = p.cliente_id and cl.activo
where lower(e.nombre) not in ('desembolsado', 'finalizado')
  and greatest(p.etapa_desde, p.actualizado_en) <= now() - make_interval(hours => (select cfg_int('horas_alerta_inactividad')))
union all
select 7, 'Cliente por revisar'::text,
       cl.id, null::bigint, cl.registro_desde
from clientes cl
where cl.registro = 'por_revisar'
  and cl.activo;

-- ---------------------------------------------------------------------
-- 11. Datos iniciales (provisionales donde el documento dice "por definir")
-- ---------------------------------------------------------------------

-- Las siete etapas confirmadas por ahora (REQ-010). El sistema reconoce "Desembolsado" y "Finalizado" por su nombre.
insert into etapas_prestamo (nombre, orden, color) values
  ('Documentos Enviados', 1, 'azul'),
  ('Oferta',              2, 'celeste'),
  ('En Aprobación',       3, 'ámbar'),
  ('Aprobado',            4, 'verde'),
  ('En Formalización',    5, 'morado'),
  ('Desembolsado',        6, 'verde'),    -- cierra el préstamo y dispara el recordatorio de comisión
  ('Finalizado',          7, 'gris');     -- cierra el préstamo; significado exacto: por definir

-- Clasificación del cliente. "Sin definir" va primero: su id 1 es el valor por defecto.
insert into estados_cliente (nombre, descripcion, color, reservado) values
  ('Sin definir',       'Cliente nuevo o recién aprobado, todavía sin clasificar', 'gris',    true);
insert into estados_cliente (nombre, color) values      -- provisionales (por definir)
  ('Apto', 'verde'), ('En revisión', 'ámbar'), ('No apto', 'rojo');

-- Estados de la comisión (provisionales, por definir). El estado con el que nace una comisión es "Pendiente".
insert into estados_comision (nombre, orden) values
  ('Pendiente', 1), ('Pagado', 2);

-- Niveles de comportamiento de pago histórico (CPH) según el puntaje SUGEF
insert into buro_rangos (nivel, nombre, puntaje_max, color) values
  (1, 'Nivel 1', 2.33, 'verde'),    -- hasta 2.33 (o 0.00 sin historial)
  (2, 'Nivel 2', 3.66, 'ámbar'),    -- más de 2.33 y hasta 3.66
  (3, 'Nivel 3', 5.00, 'rojo');     -- más de 3.66: alto riesgo

-- Valores ajustables (todos por definir; estos son puntos de partida)
insert into configuracion (clave, valor, descripcion) values
  ('dias_desembolso_sin_comision', '7', 'Pendiente 1: días en Desembolsado sin comisión creada'),
  ('dias_desembolso_sin_datos',    '7', 'Pendiente 2: días en Desembolsado sin datos económicos'),
  ('dias_comision_sin_cobrar',     '7', 'Pendiente 3: días con la comisión sin pagar'),
  ('dias_cliente_sin_asignar',     '3', 'Pendiente 4: días de un cliente referido o por enlace sin asignar'),
  ('dias_rechazado_sin_eliminar',  '7', 'Pendiente 5: días de un cliente rechazado sin eliminar'),
  ('horas_alerta_inactividad',     '48','Pendiente 6: horas sin cambio de etapa ni edición del préstamo (alerta de inactividad)'),
  ('intentos_login_max',           '5', 'Intentos fallidos antes del bloqueo temporal'),
  ('minutos_bloqueo_login',        '15','Duración del bloqueo temporal'),
  ('meta_mensual',                 '20000000','Meta mensual de monto aprobado del dashboard (una sola para todo el negocio)');
