{{-- ============================================================
     SOLICITUDES · Revisar una solicitud
     ------------------------------------------------------------
     El asesor revisa lo que envió el cliente, completa lo que falta
     (puede escribirlo él mismo), pone los datos de gestión
     (referido, socios, etapa, estado) y decide:
       Aprobar y crear cliente | Pedir corrección | Rechazar
     ============================================================ --}}
@extends('layouts.app')

@php
    $s = $solicitud;
    $nombreCompleto = $s['nombre'] . ' ' . $s['apellidos'];
    $vacios = collect($s['secciones'])->flatten()->filter(fn ($v) => blank($v))->count();
    $fotosFaltan = array_keys(array_filter($s['fotos'], fn ($f) => blank($f)));
@endphp

@section('titulo', 'Solicitud de ' . $nombreCompleto)

@section('migas')
    <a href="{{ route('solicitudes.index') }}" class="hover:text-brand-500">Solicitudes</a>
@endsection

@section('contenido')
    @include('modulos.solicitudes.detalle.encabezado')
    @include('modulos.solicitudes.detalle.alertas')

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">
        <div class="space-y-6 xl:col-span-2">
            @include('modulos.solicitudes.detalle.datos')
        </div>
        <div class="space-y-6">
            @include('modulos.solicitudes.detalle.fotos')
            @include('modulos.solicitudes.detalle.gestion')
        </div>
    </div>
@endsection

@push('modales')
    @include('modulos.solicitudes.modales.aprobar')
    @include('modulos.solicitudes.modales.correccion')
    @include('modulos.solicitudes.modales.rechazar')
@endpush
