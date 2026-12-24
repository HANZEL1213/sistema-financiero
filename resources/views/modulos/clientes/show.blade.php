{{-- ============================================================
     CLIENTES · Ficha del cliente
     Cada pestaña y cada tarjeta lateral está en clientes/detalle.
     ============================================================ --}}
@extends('layouts.app')

@section('titulo', $cliente['nombre'])
@section('migas')
    <a href="{{ route('clientes.index') }}" class="hover:text-brand-500">Clientes</a>
@endsection

@php
    /* Préstamo que se propone para los rebajos: el PRIMERO que se aprobó (fecha más antigua).
       El asesor puede cambiar cada rebajo a otro préstamo en la pestaña Rebajos. */
    $prestamoAprobado = collect($prestamos)->where('etapa', 'Aprobado')->whereNotNull('monto')
        ->sortBy(fn ($p) => \Illuminate\Support\Carbon::createFromFormat('d/m/Y', $p['fecha']))->first();
    $totalRebajos = collect($rebajos)->sum('monto');

    /* Colores de las etiquetas que cambian con Alpine (verde, azul, ambar, rojo…) */
    $coloresSuaves = collect(config('sistema.paleta'))->map(fn ($c) => $c['suave'])->all();
@endphp

@section('contenido')
    <div class="mb-4">
        <x-ui.button as="a" variant="outline" size="sm" href="{{ route('clientes.index') }}">
            <x-svg.arrow-left class="size-4" /> Volver a clientes
        </x-ui.button>
    </div>

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">
        {{-- Columna principal --}}
        <div class="xl:col-span-2">
            <x-tarjeta>
                @include('modulos.clientes.detalle.encabezado')

                <div x-data="pestanas('datos')" @ir-pestana.window="ir($event.detail)">
                    <x-pestanas :pestanas="[
                        'datos'     => 'Datos',
                        'buro'      => 'Buró (CIC)',
                        'carpetas'  => 'Bancos y carpetas',
                        'prestamos' => 'Préstamos',
                        'rebajos'   => ['texto' => 'Rebajos', 'contador' => count($rebajos)],
                        'referidos' => 'Como referidor',
                    ]" />

                    <div x-show="actual === 'datos'">@include('modulos.clientes.detalle.tab-datos')</div>
                    <div x-show="actual === 'buro'" x-cloak>@include('modulos.clientes.detalle.tab-buro')</div>
                    <div x-show="actual === 'carpetas'" x-cloak>@include('modulos.clientes.detalle.tab-carpetas')</div>
                    <div x-show="actual === 'prestamos'" x-cloak>@include('modulos.clientes.detalle.tab-prestamos')</div>
                    <div x-show="actual === 'rebajos'" x-cloak>@include('modulos.clientes.detalle.tab-rebajos')</div>
                    <div x-show="actual === 'referidos'" x-cloak>@include('modulos.clientes.detalle.tab-referidos')</div>
                </div>
            </x-tarjeta>
        </div>

        {{-- Columna lateral --}}
        <div class="space-y-6">
            @include('modulos.clientes.detalle.socios')
            @include('modulos.clientes.detalle.resumen-rebajos')
            @include('modulos.clientes.detalle.resumen-carpetas')
        </div>
    </div>
@endsection

@push('scripts')
    {{-- Datos para el store de rebajos (public/assets/js/modulos/rebajos.js) --}}
    <script>
        window.rebajosCliente = {{ \Illuminate\Support\Js::from([
            'prestamos' => collect($prestamos)->map(fn ($p) => \Illuminate\Support\Arr::only($p, ['id', 'banco', 'etapa', 'fecha', 'monto']))->values(),
            'rebajos'   => collect($rebajos)->map(fn ($r) => \Illuminate\Support\Arr::only($r, ['id', 'acreedor', 'monto']) + ['prestamo' => $r['prestamo'] ?? null])->values(),
            'primero'   => $prestamoAprobado['id'] ?? null,
        ]) }};
    </script>
    <script src="{{ asset('assets/js/modulos/rebajos.js') }}"></script>
@endpush

@push('modales')
    @include('modulos.clientes.modales.editar')
    @include('modulos.clientes.modales.eliminar')
    @include('modulos.clientes.modales.asignar-socios')
    @include('modulos.clientes.modales.asignar-banco')
    @include('modulos.clientes.modales.nueva-carpeta')
    @include('modulos.clientes.modales.rebajo')
    @include('modulos.clientes.modales.eliminar-rebajo')
    @include('modulos.prestamos.modales.nuevo', ['clienteFijo' => $cliente])
    @include('modulos.prestamos.modales.cambiar-etapa')
    @include('modulos.prestamos.modales.historial')
    @include('modulos.referidos.modales.formulario', ['id' => 'nuevoReferido', 'titulo' => 'Registrar referido de este cliente', 'referidor' => $cliente['nombre']])
@endpush
