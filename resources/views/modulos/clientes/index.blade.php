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
        <x-ui.button variant="outline" @click="$store.modal.abrir('generarEnlace')"><x-svg.link class="size-5" /> Enlace de registro</x-ui.button>
        <x-ui.button @click="$store.modal.abrir('nuevoCliente')"><x-svg.plus class="size-5" /> Nuevo cliente</x-ui.button>
    </x-encabezado-modulo>

    {{-- Aviso: clientes que ya llenaron su enlace y esperan revisión --}}
    @if (! empty($contadores['solicitudes']))
        <a href="{{ route('solicitudes.index') }}"
           class="mb-5 flex items-center justify-between gap-3 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800 hover:bg-amber-100 dark:border-amber-500/30 dark:bg-amber-500/10 dark:text-amber-400">
            <span class="flex items-center gap-2">
                <x-svg.envelope class="size-5" />
                <span><b>{{ $contadores['solicitudes'] }} {{ $contadores['solicitudes'] === 1 ? 'solicitud' : 'solicitudes' }}</b> de clientes por revisar</span>
            </span>
            <span class="font-medium">Revisar →</span>
        </a>
    @endif

    @include('modulos.clientes.partials.filtros')

    <x-tarjeta :relleno="false">
        @include('modulos.clientes.partials.tabla')
    </x-tarjeta>
</div>
@endsection

@push('modales')
    @include('modulos.clientes.modales.nuevo')
    @include('modulos.clientes.modales.eliminar')
    @include('modulos.solicitudes.modales.generar-enlace')
@endpush

@push('scripts')
    <script src="{{ asset('assets/js/modulos/enlaces.js') }}"></script>
@endpush
