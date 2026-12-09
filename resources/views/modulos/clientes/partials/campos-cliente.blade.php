{{--
    Campos del formulario de cliente.
    Se usa en "Nuevo cliente" (vacío) y en "Editar cliente" (con $cliente).
    Uso: @include('modulos.clientes.partials.campos-cliente', ['cliente' => $cliente ?? null])
--}}
@php
    $c = $cliente ?? [];
    $d = collect($c['datos'] ?? [])->collapse();
    [$nombre, $apellidos] = array_pad(explode(' ', $c['nombre'] ?? '', 2), 2, '');
@endphp

<x-formulario.seccion titulo="Datos principales" />
<x-formulario.fila>
    <x-formulario.campo etiqueta="Nombre" nombre="nombre" :valor="$nombre" placeholder="Juan" requerido />
    <x-formulario.campo etiqueta="Apellidos" nombre="apellidos" :valor="$apellidos" placeholder="Pérez Mora" requerido />
</x-formulario.fila>
<x-formulario.fila>
    <x-formulario.campo etiqueta="Cédula" nombre="cedula" :valor="$c['cedula'] ?? null" placeholder="1-1111-2222" requerido ayuda="Es la clave única del cliente." />
    <x-formulario.campo etiqueta="Teléfono" nombre="telefono" :valor="$c['telefono'] ?? null" placeholder="8888-0000" requerido />
</x-formulario.fila>
<x-formulario.campo etiqueta="Correo" nombre="correo" tipo="email" :valor="$c['correo'] ?? null" placeholder="juan@correo.com" />

<x-formulario.seccion titulo="1. Datos personales" />
<x-formulario.fila>
    <x-formulario.campo etiqueta="Fecha de nacimiento" nombre="fecha_nacimiento" tipo="date" />
    <x-formulario.selector etiqueta="Estado civil" nombre="estado_civil" vacio="—" :valor="$d['Estado civil'] ?? null"
        :opciones="['Soltero(a)', 'Casado(a)', 'Unión libre', 'Divorciado(a)', 'Viudo(a)']" />
</x-formulario.fila>
<x-formulario.campo etiqueta="Dirección de domicilio" nombre="direccion" :valor="$d['Dirección de domicilio'] ?? null" />
<x-formulario.fila columnas="3">
    <x-formulario.campo etiqueta="Provincia" nombre="provincia" :valor="$d['Provincia'] ?? null" />
    <x-formulario.campo etiqueta="Cantón" nombre="canton" :valor="$d['Cantón'] ?? null" />
    <x-formulario.campo etiqueta="Distrito" nombre="distrito" :valor="$d['Distrito'] ?? null" />
</x-formulario.fila>
<x-formulario.campo etiqueta="Otras señas" nombre="otras_senas" :valor="$d['Otras señas'] ?? null" />
<x-formulario.fila columnas="3">
    <x-formulario.selector etiqueta="¿Casa propia?" nombre="casa_propia" vacio="—" :opciones="['Sí', 'No']" :valor="$d['¿Posee casa propia?'] ?? null" />
    <x-formulario.campo etiqueta="Años en el domicilio" nombre="anos_domicilio" tipo="number" min="0" :valor="$d['Años de vivir en el domicilio'] ?? null" />
    <x-formulario.selector etiqueta="¿Vehículo propio?" nombre="vehiculo" vacio="—" :opciones="['Sí', 'No']" :valor="$d['¿Posee vehículo propio?'] ?? null" />
</x-formulario.fila>

<x-formulario.seccion titulo="2. Información académica y laboral" />
<x-formulario.fila>
    <x-formulario.campo etiqueta="Grado académico" nombre="grado_academico" :valor="$d['Grado académico'] ?? null" />
    <x-formulario.campo etiqueta="Profesión u ocupación" nombre="profesion" :valor="$d['Profesión u ocupación'] ?? null" />
</x-formulario.fila>
<x-formulario.fila>
    <x-formulario.selector etiqueta="Tipo de ingreso" nombre="tipo_ingreso" vacio="—" :opciones="['Asalariado', 'Independiente']" :valor="$d['Tipo de ingreso'] ?? null" />
    <x-formulario.campo etiqueta="Lugar de trabajo" nombre="lugar_trabajo" :valor="$d['Lugar de trabajo'] ?? null" />
</x-formulario.fila>
<x-formulario.fila>
    <x-formulario.campo etiqueta="Ingreso bruto mensual (₡)" nombre="ingreso_bruto" tipo="number" min="0" />
    <x-formulario.campo etiqueta="Ingreso neto mensual (₡)" nombre="ingreso_neto" tipo="number" min="0" />
</x-formulario.fila>

<x-formulario.seccion titulo="3. Información de contacto" />
<x-formulario.fila>
    <x-formulario.campo etiqueta="Teléfono de casa" nombre="telefono_casa" :valor="$d['Teléfono de casa'] ?? null" />
    <x-formulario.campo etiqueta="Teléfono del trabajo" nombre="telefono_trabajo" :valor="$d['Teléfono del trabajo'] ?? null" />
</x-formulario.fila>

<x-formulario.seccion titulo="4. Información bancaria" />
<x-formulario.campo etiqueta="Banco donde recibe su salario" nombre="banco_salario" :valor="$d['Banco donde recibe su salario'] ?? null" />
<x-formulario.fila>
    <x-formulario.campo etiqueta="¿Recibe su salario en el banco de la gestión?" nombre="recibe_salario" placeholder="Respuesta abierta" />
    <x-formulario.campo etiqueta="¿Puede trasladar su salario a ese banco?" nombre="traslada_salario" placeholder="Respuesta abierta" />
</x-formulario.fila>

<x-formulario.seccion titulo="5. Beneficiario de la póliza de vida" />
<x-formulario.fila>
    <x-formulario.campo etiqueta="Nombre completo" nombre="beneficiario_nombre" :valor="$d['Nombre completo'] ?? null" />
    <x-formulario.campo etiqueta="Número de identificación" nombre="beneficiario_cedula" :valor="$d['Número de identificación'] ?? null" />
</x-formulario.fila>
<x-formulario.fila>
    <x-formulario.campo etiqueta="Parentesco" nombre="beneficiario_parentesco" :valor="$d['Parentesco'] ?? null" />
    <x-formulario.campo etiqueta="Porcentaje de beneficio (%)" nombre="beneficiario_porcentaje" tipo="number" min="0" max="100" />
</x-formulario.fila>

<x-formulario.seccion titulo="Gestión" />
<x-formulario.fila>
    <x-formulario.selector etiqueta="Referido por" nombre="referido_por" vacio="Sin referidor"
        :valor="isset($c['referidoPor']) ? $c['referidoPor'] : null"
        :opciones="['María González' => 'María González (cliente)', 'Roberto Mora' => 'Roberto Mora (cliente)', 'María Jiménez' => 'María Jiménez (socio)', 'Externo temporal' => 'Externo temporal (manual)']" />
    <x-formulario.selector etiqueta="Etapa" nombre="etapa" :opciones="array_keys(config('sistema.colores.etapa'))" :valor="$c['etapa'] ?? 'Análisis'" />
</x-formulario.fila>
