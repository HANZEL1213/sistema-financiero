{{-- ============================================================
     BANCOS (y sus documentos base)
     ============================================================ --}}
@extends('layouts.app')

@section('titulo', 'Bancos')

@section('contenido')
@php
    // Al subir o eliminar un documento se vuelve con el panel de ese banco abierto.
    $abierto = session('banco_abierto') ?? ($errors->documento->any() ? (int) old('documento_banco_id') : null);
@endphp
<div x-data="{ bancoAbierto: {{ \Illuminate\Support\Js::from($abierto) }} }">
    <x-encabezado-modulo icono="bank" titulo="Bancos" descripcion="Administra las entidades bancarias y sus documentos base.">
        <x-etiqueta color="azul">{{ $bancos->count() }} bancos</x-etiqueta>
        <x-ui.button @click="$store.modal.abrir('banco', {{ \Illuminate\Support\Js::from(['titulo' => 'Nuevo banco', 'url' => route('bancos.store')]) }})">
            <x-svg.plus class="size-5" /> Nuevo banco
        </x-ui.button>
    </x-encabezado-modulo>

    <x-nota color="azul" class="mb-4">
        <b>Documentos propios del banco.</b> Aquí van los documentos base de cada banco (formularios, requisitos, políticas).
        Los documentos de cada cliente se suben en la carpeta del cliente.
    </x-nota>

    <div class="mb-4 grid grid-cols-1 gap-4 sm:grid-cols-3">
        <x-mini-estadistica etiqueta="Activos sin documentos" :valor="$bancos->where('activo', true)->where('documentos_count', 0)->count()" color="rojo" />
        <x-mini-estadistica etiqueta="Bancos activos" :valor="$bancos->where('activo', true)->count()" color="verde" />
        <x-mini-estadistica etiqueta="Documentos base" :valor="$bancos->sum('documentos_count')" />
    </div>

    {{-- Al entrar se ven solo los activos; desde el filtro se ven los inactivos o todos --}}
    <div x-data="tablaFiltrable({ estado: 'activo' })">
        <x-filtros buscar="Buscar por nombre o siglas…">
            <x-formulario.selector x-model="filtros.estado" vacio="Todos" :opciones="['activo' => 'Activos', 'inactivo' => 'Inactivos']" />
        </x-filtros>

        <x-tarjeta :relleno="false" class="mb-6">
            @include('modulos.bancos.partials.tabla-bancos')
        </x-tarjeta>
    </div>

    {{-- Documentos del banco seleccionado --}}
    @foreach ($bancos as $banco)
        <div x-show="bancoAbierto === @js($banco->id)" x-cloak x-transition>
            @include('modulos.bancos.partials.documentos')
        </div>
    @endforeach

    {{-- Mensaje después de guardar --}}
    @if (session('exito'))
        <div x-data x-init="$store.aviso.mostrar({{ \Illuminate\Support\Js::from(session('exito')) }})"></div>
    @endif

    {{-- Si la validación falló, se vuelve a abrir el formulario con lo que se había escrito --}}
    @if ($errors->any())
        @php
            $editando = old('_method') === 'PUT';
            $anterior = [
                'titulo' => $editando ? 'Editar banco' : 'Nuevo banco',
                'url'    => $editando ? route('bancos.update', (int) old('banco_id')) : route('bancos.store'),
                'banco_id' => old('banco_id'),
                'metodo' => old('_method', 'POST'),
                'nombre' => old('nombre'),
                'siglas' => old('siglas'),
                'tipo'   => old('tipo'),
                'activo' => old('activo'),
            ];
        @endphp
        <div x-data x-init="$store.modal.abrir('banco', {{ \Illuminate\Support\Js::from($anterior) }})"></div>
    @endif

    @if ($errors->documento->any())
        @php
            $conError = $bancos->firstWhere('id', (int) old('documento_banco_id'));
        @endphp
        @if ($conError)
            <div x-data x-init="$store.modal.abrir('documentoBanco', {{ \Illuminate\Support\Js::from([
                'banco' => $conError->nombre,
                'banco_id' => $conError->id,
                'url' => route('bancos.documentos.store', $conError),
                'nombre' => old('nombre'),
                'errores' => $errors->documento->all(),
            ]) }})"></div>
        @endif
    @endif
</div>
@endsection

@push('modales')
    @include('modulos.bancos.modales.banco')
    @include('modulos.bancos.modales.documento')
    <x-modal.eliminar id="eliminarDocumento" titulo="Eliminar documento" pregunta="¿Eliminar este documento?"
        advertencia="⚠️ Dejará de estar disponible para nuevas carpetas."
        servidor x-bind:action="$store.modal.datos.url">
        <input type="hidden" name="_method" value="DELETE">
    </x-modal.eliminar>
    <x-modal.eliminar id="eliminarBanco" titulo="Eliminar banco" pregunta="¿Eliminar este banco?"
        advertencia="⚠️ Se borran también sus documentos base."
        servidor x-bind:action="$store.modal.datos.urlEliminar">
        <input type="hidden" name="_method" value="DELETE">
    </x-modal.eliminar>
    <x-modal.eliminar id="desactivarBanco" titulo="Desactivar banco" pregunta="¿Desactivar este banco?"
        detalle-accion="Podrás reactivarlo desde Editar." boton="Sí, desactivar" ocupado="Desactivando…"
        servidor x-bind:action="$store.modal.datos.urlDesactivar">
        <input type="hidden" name="_method" value="DELETE">
    </x-modal.eliminar>
@endpush
