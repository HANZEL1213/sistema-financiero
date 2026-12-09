{{-- ============================================================
     BANCOS (y sus documentos base)
     ============================================================ --}}
@extends('layouts.app')

@section('titulo', 'Bancos')

@section('contenido')
<div x-data="{ bancoAbierto: null }">

    <x-encabezado-modulo icono="bank" titulo="Bancos" descripcion="Administra las entidades bancarias y sus documentos base.">
        <x-etiqueta color="azul">{{ count($bancos) }} bancos</x-etiqueta>
        <x-ui.button @click="$store.modal.abrir('banco', { titulo: 'Nuevo banco' })"><x-svg.plus class="size-5" /> Nuevo banco</x-ui.button>
    </x-encabezado-modulo>

    <x-nota color="azul" class="mb-4">
        <b>Documentos propios del banco.</b> Aquí van los documentos base de cada banco (formularios, requisitos, políticas).
        Los documentos de cada cliente se suben en la carpeta del cliente.
    </x-nota>

    <div class="mb-4 grid grid-cols-1 gap-4 sm:grid-cols-3">
        <x-mini-estadistica etiqueta="Bancos registrados" :valor="count($bancos)" />
        <x-mini-estadistica etiqueta="Bancos activos" :valor="collect($bancos)->where('activo', true)->count()" color="verde" />
        <x-mini-estadistica etiqueta="Documentos base" :valor="collect($bancos)->sum(fn ($b) => count($b['documentos']))" />
    </div>

    <x-tarjeta :relleno="false" class="mb-6">
        @include('modulos.bancos.partials.tabla-bancos')
    </x-tarjeta>

    {{-- Documentos del banco seleccionado --}}
    @foreach ($bancos as $banco)
        <div x-show="bancoAbierto === @js($banco['id'])" x-cloak x-transition>
            @include('modulos.bancos.partials.documentos')
        </div>
    @endforeach
</div>
@endsection

@push('modales')
    @include('modulos.bancos.modales.banco')
    @include('modulos.bancos.modales.documento')
    <x-modal.eliminar id="eliminarBanco" titulo="Eliminar banco" pregunta="¿Eliminar este banco?" mensaje="Banco eliminado (demo)"
        advertencia="⚠️ Se eliminarán también sus documentos base." />
    <x-modal.eliminar id="eliminarDocumento" titulo="Eliminar documento" pregunta="¿Eliminar este documento?" mensaje="Documento eliminado (demo)"
        advertencia="⚠️ Dejará de estar disponible para nuevas carpetas." />
@endpush
