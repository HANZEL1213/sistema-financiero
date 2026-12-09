{{-- ============================================================
     PRÉSTAMOS · Listado general
     ============================================================ --}}
@extends('layouts.app')

@section('titulo', 'Préstamos')

@section('contenido')
<div x-data="tablaFiltrable({ banco: '', etapa: '' })">

    <x-encabezado-modulo icono="credit-card" titulo="Préstamos"
        descripcion="Seguimiento de cada solicitud por cliente y banco.">
        <x-etiqueta color="azul"><span x-text="cantidad + ' préstamos'"></span></x-etiqueta>
        <x-ui.button @click="$store.modal.abrir('nuevoPrestamo')"><x-svg.plus class="size-5" /> Nuevo préstamo</x-ui.button>
    </x-encabezado-modulo>

    @php
        $montoAprobado = collect($prestamos)->where('etapa', 'Aprobado')->sum('monto');
    @endphp
    <div class="mb-4 grid grid-cols-2 gap-4 lg:grid-cols-4">
        <x-mini-estadistica etiqueta="Préstamos registrados" :valor="count($prestamos)" />
        <x-mini-estadistica etiqueta="En proceso" :valor="collect($prestamos)->whereIn('etapa', ['Análisis', 'Aprobación'])->count()" color="ambar" />
        <x-mini-estadistica etiqueta="Aprobados" :valor="collect($prestamos)->where('etapa', 'Aprobado')->count()" color="verde" />
        <x-mini-estadistica etiqueta="Monto aprobado" valor="₡{{ number_format($montoAprobado, 0, ',', ' ') }}" color="azul" />
    </div>

    <x-filtros buscar="Buscar por cliente, cédula o ID de préstamo…">
        <x-formulario.selector x-model="filtros.banco" vacio="Todos los bancos" :opciones="array_column($bancos, 'nombre')" />
        <x-formulario.selector x-model="filtros.etapa" vacio="Todas las etapas" :opciones="array_column($etapas, 'nombre')" />
    </x-filtros>

    <x-tarjeta :relleno="false">
        @include('modulos.prestamos.partials.tabla', ['mostrarCliente' => true, 'filtrable' => true])
    </x-tarjeta>
</div>
@endsection

@push('modales')
    @include('modulos.prestamos.modales.nuevo')
    @include('modulos.prestamos.modales.cambiar-etapa')
    @include('modulos.prestamos.modales.historial')
@endpush
