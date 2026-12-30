{{-- ============================================================
     CONFIGURACIÓN (catálogos del sistema)
     Cada sección está en configuracion/secciones.
     ============================================================ --}}
@extends('layouts.app')

@section('titulo', 'Configuración')

@php
    $secciones = [
        'etapas-proceso'  => 'Etapas del proceso',
        'etapas-prestamo' => 'Etapas del préstamo',
        'estados'         => 'Estados internos',
        'cic'             => 'Niveles CIC (SUGEF)',
        'referidor'       => 'Tipos de referidor',
        'comision'        => '% de comisión',
        'valores'         => 'Valores del sistema',
    ];
@endphp

@section('contenido')
    <x-encabezado-modulo icono="gear" color="gris" titulo="Configuración" descripcion="Valores que usa el sistema en listas y etiquetas." />

    {{-- Aviso cuando algo se guardó (lo envía el controlador con ->with('exito', ...)) --}}
    @if (session('exito'))
        <div x-data x-init="$store.aviso.mostrar({{ \Illuminate\Support\Js::from(session('exito')) }})"></div>
    @endif

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-4" x-data="pestanas('etapas-proceso')">
        {{-- Menú de secciones --}}
        <nav class="h-fit rounded-2xl border border-gray-200 bg-white p-2 dark:border-gray-800 dark:bg-white/[0.03]">
            @foreach ($secciones as $clave => $texto)
                <button type="button" @click="ir('{{ $clave }}')"
                    :class="actual === '{{ $clave }}' ? 'bg-brand-50 text-brand-600 dark:bg-brand-500/15 dark:text-brand-400' : 'text-gray-600 hover:bg-gray-50 dark:text-gray-400 dark:hover:bg-white/5'"
                    class="block w-full rounded-lg px-3 py-2.5 text-start text-sm font-medium">{{ $texto }}</button>
            @endforeach
        </nav>

        {{-- Contenido de cada sección --}}
        <div class="lg:col-span-3">
            @foreach (array_keys($secciones) as $clave)
                <div x-show="actual === '{{ $clave }}'" @if (! $loop->first) x-cloak @endif>
                    @include('modulos.configuracion.secciones.' . $clave)
                </div>
            @endforeach
        </div>
    </div>
@endsection

@push('modales')
    @include('modulos.configuracion.modales.valor')
    @include('modulos.configuracion.modales.etapa-prestamo')
    @include('modulos.configuracion.modales.estado-cliente')
    @include('modulos.configuracion.modales.valor-sistema')
@endpush
