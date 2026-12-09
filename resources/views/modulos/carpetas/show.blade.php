{{-- ============================================================
     CARPETA DE UN CLIENTE (documentos del trámite con un banco)
     ============================================================ --}}
@extends('layouts.app')

@section('titulo', $carpeta['nombre'])
@section('migas')
    <a href="{{ route('clientes.index') }}" class="hover:text-brand-500">Clientes</a>
    <span>/</span>
    <a href="{{ route('clientes.show', $cliente['id']) }}#carpetas" class="hover:text-brand-500">{{ $cliente['nombre'] }}</a>
@endsection

@section('contenido')
    <div class="mb-4">
        <x-ui.button as="a" variant="outline" size="sm" href="{{ route('clientes.show', $cliente['id']) }}#carpetas">
            <x-svg.arrow-left class="size-4" /> Volver al cliente
        </x-ui.button>
    </div>

    {{-- Encabezado de la carpeta --}}
    <div class="mb-6 rounded-2xl bg-gradient-to-br from-brand-500 to-brand-700 p-6 text-white">
        <h1 class="text-2xl font-semibold">{{ $carpeta['nombre'] }}</h1>
        <p class="mt-1 text-sm text-white/80">{{ $cliente['nombre'] }} · ID {{ $cliente['id'] }} · {{ $carpeta['banco'] ?: 'carpeta libre' }}</p>
        <div class="mt-5 flex flex-wrap gap-8">
            <div><div class="text-2xl font-bold">{{ count($archivos) }}</div><div class="text-xs text-white/70">Documentos</div></div>
            <div><div class="text-2xl font-bold">{{ $carpeta['monto'] }}</div><div class="text-xs text-white/70">Monto</div></div>
            <div><div class="text-2xl font-bold">{{ $carpeta['etapa'] }}</div><div class="text-xs text-white/70">Etapa</div></div>
        </div>
    </div>

    <x-zona-archivos class="mb-6" ayuda="PDF, Word o imágenes · máx 10 MB" />

    <x-tarjeta>
        <x-slot:acciones>
            <x-ui.button variant="outline" size="sm" @click="$store.aviso.mostrar('Subcarpeta creada (demo)')">
                <x-svg.plus class="size-4" /> Nueva subcarpeta
            </x-ui.button>
        </x-slot:acciones>

        <p class="-mt-1 mb-4 text-sm text-gray-500">📁 Clientes / <b>{{ $cliente['nombre'] }}</b> / <b>{{ $carpeta['nombre'] }}</b></p>

        <div class="space-y-2">
            @forelse ($archivos as $archivo)
                @include('modulos.carpetas.partials.archivo')
            @empty
                <x-vacio icono="file" texto="Carpeta vacía." />
            @endforelse
        </div>
    </x-tarjeta>
@endsection

@push('modales')
    <x-modal.eliminar id="eliminarArchivo" titulo="Eliminar documento" pregunta="¿Eliminar este documento?" mensaje="Documento eliminado (demo)" />
@endpush
