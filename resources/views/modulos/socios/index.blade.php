{{-- ============================================================
     SOCIOS
     ============================================================ --}}
@extends('layouts.app')

@section('titulo', 'Socios')

@section('contenido')
<div x-data="tablaFiltrable({ estado: '' })">

    <x-encabezado-modulo icono="user-circle" color="morado" titulo="Socios" descripcion="Administra los socios del sistema, sus clientes y comisiones.">
        <x-etiqueta color="morado"><span x-text="cantidad + ' socios'"></span></x-etiqueta>
        <x-ui.button @click="$store.modal.abrir('socio', { titulo: 'Nuevo socio' })"><x-svg.plus class="size-5" /> Nuevo socio</x-ui.button>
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
                <x-tabla.fila :buscar="implode(' ', [$socio['nombre'], $socio['correo'], $socio['cedula'], $socio['telefono']])" :datos="['estado' => $socio['estado']]">
                    <td>
                        <div class="flex items-center gap-3">
                            <x-avatar :nombre="$socio['nombre']" color="morado" />
                            <div>
                                <div class="font-medium text-gray-800 dark:text-white/90">{{ $socio['nombre'] }}</div>
                                <div class="text-xs text-gray-500">{{ $socio['cedula'] }}</div>
                            </div>
                        </div>
                    </td>
                    <td>{{ $socio['correo'] }}</td>
                    <td>{{ $socio['telefono'] }}</td>
                    <td><x-etiqueta color="azul" :punto="false">{{ $socio['clientes'] }} clientes</x-etiqueta></td>
                    <td><x-dinero :monto="$socio['comision']" class="font-semibold" /></td>
                    <td><x-etiqueta catalogo="cuenta" :valor="$socio['estado']" /></td>
                    <td>
                        <x-acciones-fila editar="socio" eliminar="eliminarSocio" :datos="array_merge($socio, ['titulo' => 'Editar socio', 'detalle' => $socio['correo']])" />
                    </td>
                </x-tabla.fila>
            @endforeach
        </x-tabla>
    </x-tarjeta>
</div>
@endsection

@push('modales')
    @include('modulos.socios.modales.formulario')
    <x-modal.eliminar id="eliminarSocio" titulo="Eliminar socio" pregunta="¿Eliminar este socio?" mensaje="Socio eliminado (demo)"
        advertencia="⚠️ Los clientes asignados a este socio quedarán sin asignar." />
@endpush
