{{-- ============================================================
     SOCIOS (tabla usuarios con rol = 'socio', lo arma SocioController@index)
     Crear y editar con el modal "socio". No se borran: se desactivan (Estado = Inactiva).
     ============================================================ --}}
@extends('layouts.app')

@section('titulo', 'Socios')

@section('contenido')
{{-- Aviso cuando algo se guardó (lo envía el controlador con ->with('exito', ...)) --}}
@if (session('exito'))
    <div x-data x-init="$store.aviso.mostrar({{ \Illuminate\Support\Js::from(session('exito')) }})"></div>
@endif
<div x-data="tablaFiltrable({ estado: '' })">

    <x-encabezado-modulo icono="user-circle" color="morado" titulo="Socios" descripcion="Administra los socios del sistema, sus clientes y comisiones.">
        <x-etiqueta color="morado"><span x-text="cantidad + ' socios'"></span></x-etiqueta>
        <x-ui.button @click="$store.modal.abrir('socio', { titulo: 'Nuevo socio', url: '{{ route('socios.store') }}', metodo: 'POST', activo: '1', nuevo: true })"><x-svg.plus class="size-5" /> Nuevo socio</x-ui.button>
    </x-encabezado-modulo>

    <div class="mb-4 grid grid-cols-1 gap-4 sm:grid-cols-3">
        <x-mini-estadistica etiqueta="Socios activos" :valor="collect($socios)->where('estado', 'Activa')->count()" color="verde" />
        <x-mini-estadistica etiqueta="Clientes asignados" :valor="collect($socios)->sum('clientes')" />
        <x-mini-estadistica etiqueta="Comisión acumulada" valor="₡{{ number_format(collect($socios)->sum('comision'), 0, ',', ' ') }}" color="morado" />
    </div>

    <x-filtros buscar="Buscar por nombre, correo, cédula o teléfono…">
        <x-formulario.selector x-model="filtros.estado" vacio="Todos los estados" :opciones="['Activa', 'Inactiva']" />
    </x-filtros>

    <x-tarjeta :relleno="false">
        <x-tabla :columnas="['Socio', 'Correo', 'Teléfono', 'Clientes asignados', 'Comisión acumulada', 'Estado', 'Acciones']" filtrable vacio="No se encontraron socios">
            @foreach ($socios as $socio)
                <x-tabla.fila :class="$socio['activo'] ? '' : 'opacity-60'" :buscar="implode(' ', [$socio['nombre'], $socio['correo'], $socio['cedula'], $socio['telefono']])" :datos="['estado' => $socio['estado']]">
                    <td>
                        <div class="flex items-center gap-3">
                            <x-avatar :nombre="$socio['nombre']" color="morado" />
                            <div>
                                <div class="font-medium text-gray-800 dark:text-white/90">{{ $socio['nombre'] }}</div>
                                <div class="text-xs text-gray-500">{{ $socio['cedula'] ?: 'Sin cédula' }}</div>
                            </div>
                        </div>
                    </td>
                    <td>{{ $socio['correo'] }}</td>
                    <td>{{ $socio['telefono'] ?: '—' }}</td>
                    <td><x-etiqueta color="azul" :punto="false">{{ $socio['clientes'] }} clientes</x-etiqueta></td>
                    <td><x-dinero :monto="$socio['comision']" class="font-semibold" /></td>
                    <td><x-etiqueta catalogo="cuenta" :valor="$socio['estado']" /></td>
                    <td>
                        @php
                            $datosSocio = [
                                'titulo'    => 'Editar socio',
                                'url'       => route('socios.update', $socio['id']),
                                'metodo'    => 'PUT',
                                'id'        => $socio['id'],
                                'nombre'    => $socio['nombres'],
                                'apellidos' => $socio['apellidos'],
                                'correo'    => $socio['correo'],
                                'cedula'    => $socio['cedula'],
                                'telefono'  => $socio['telefono'],
                                'activo'    => $socio['activo'] ? '1' : '0',
                                'nuevo'     => false,
                            ];
                        @endphp
                        {{-- Sin botón de eliminar: las cuentas se desactivan desde el formulario --}}
                        <x-acciones-fila editar="socio" :datos="$datosSocio" />
                    </td>
                </x-tabla.fila>
            @endforeach
        </x-tabla>
    </x-tarjeta>
</div>
@endsection

@push('modales')
    @include('modulos.socios.modales.formulario')
@endpush
