{{-- ============================================================
     CLIENTES · Listado
     ============================================================ --}}
@extends('layouts.app')

@section('titulo', 'Clientes')

@section('contenido')
<div x-data="tablaFiltrable({ etapa: '', socio: '', referidor: '' })"
     x-init="if (location.hash === '#nuevo') $store.modal.abrir('nuevoCliente')">

    <x-encabezado-modulo icono="users" titulo="Clientes" descripcion="Gestiona los clientes del sistema, sus socios y etapas.">
        <x-etiqueta color="azul"><span x-text="cantidad + ' clientes'"></span></x-etiqueta>
        <x-ui.button @click="$store.modal.abrir('nuevoCliente')"><x-svg.plus class="size-5" /> Nuevo cliente</x-ui.button>
    </x-encabezado-modulo>

    @include('modulos.clientes.partials.filtros')

    <x-tarjeta :relleno="false">
        @include('modulos.clientes.partials.tabla')
    </x-tarjeta>
</div>
@endsection

@push('modales')
    @include('modulos.clientes.modales.nuevo')
    @include('modulos.clientes.modales.eliminar')
@endpush
