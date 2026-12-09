{{-- ============================================================
     SOLICITUDES · Lo que envían los clientes desde su enlace
     ------------------------------------------------------------
     Pestaña 1: solicitudes por revisar.
     Pestaña 2: enlaces generados (para ver si ya lo abrieron,
                copiarlo otra vez, renovarlo o anularlo).
     ============================================================ --}}
@extends('layouts.app')

@section('titulo', 'Solicitudes')

@section('contenido')
<x-encabezado-modulo icono="envelope" titulo="Solicitudes de registro"
    descripcion="Clientes que llenaron sus datos desde el enlace. Revíselos antes de crearlos como clientes.">
    <x-ui.button @click="$store.modal.abrir('generarEnlace')"><x-svg.link class="size-5" /> Generar enlace</x-ui.button>
</x-encabezado-modulo>

<div x-data="pestanas('revisar')">
    <x-pestanas :pestanas="[
        'revisar' => ['texto' => 'Por revisar', 'contador' => count($solicitudes)],
        'enlaces' => 'Enlaces generados',
    ]" />

    <div x-show="actual === 'revisar'">
        @include('modulos.solicitudes.partials.tabla-solicitudes')
    </div>
    <div x-show="actual === 'enlaces'" x-cloak>
        @include('modulos.solicitudes.partials.tabla-enlaces')
    </div>
</div>
@endsection

@push('modales')
    @include('modulos.solicitudes.modales.generar-enlace')
    <x-modal.eliminar id="anularEnlace" titulo="Anular enlace" pregunta="¿Anular este enlace?"
        advertencia="El cliente ya no podrá abrirlo. Si lo necesita, puede generarle uno nuevo." mensaje="Enlace anulado (demo)" />
@endpush

@push('scripts')
    <script src="{{ asset('assets/js/modulos/enlaces.js') }}"></script>
@endpush
