{{-- ============================================================
     MACHOTES (documentos base, con o sin banco)
     ============================================================ --}}
@extends('layouts.app')

@section('titulo', 'Machotes')

@section('contenido')
@php
    $tipos = $machotes->map(fn ($m) => strtoupper($m->archivo->extension))->unique()->sort()->values()->all();
@endphp
<div x-data="tablaFiltrable({ banco: '', tipo: '' })">

    <x-encabezado-modulo icono="page" color="morado" titulo="Machotes" descripcion="Documentos sueltos o de referencia para bancos.">
        <x-etiqueta color="morado"><span x-text="cantidad + (cantidad === 1 ? ' machote' : ' machotes')"></span></x-etiqueta>
        <x-ui.button @click="$store.modal.abrir('machote', {{ \Illuminate\Support\Js::from(['titulo' => 'Nuevo machote', 'url' => route('machotes.store')]) }})">
            <x-svg.plus class="size-5" /> Nuevo machote
        </x-ui.button>
    </x-encabezado-modulo>

    <x-nota color="azul" class="mb-4"><b>Machotes.</b> Cada machote lleva un documento. El banco es opcional.</x-nota>

    <div class="mb-4 grid grid-cols-1 gap-4 sm:grid-cols-3">
        <x-mini-estadistica etiqueta="Con banco" :valor="$machotes->whereNotNull('banco_id')->count()" />
        <x-mini-estadistica etiqueta="Sin banco (generales)" :valor="$machotes->whereNull('banco_id')->count()" color="azul" />
        <x-mini-estadistica etiqueta="Actualizados este mes" :valor="$machotes->filter(fn ($m) => $m->fecha->isCurrentMonth())->count()" color="verde" />
    </div>

    <x-filtros buscar="Buscar por nombre, archivo o banco…">
        <x-formulario.selector x-model="filtros.banco" vacio="Con y sin banco"
            :opciones="['con' => 'Con banco', 'sin' => 'Sin banco']" />
        <x-formulario.selector x-model="filtros.tipo" vacio="Todos los tipos" :opciones="$tipos" />
    </x-filtros>

    <x-tarjeta :relleno="false">
        <x-tabla :columnas="['Nombre', 'Banco', 'Tipo', 'Documento', 'Actualizado', 'Acciones']" filtrable vacio="No se encontraron machotes">
            @foreach ($machotes as $machote)
                @php
                    $tipo = strtoupper($machote->archivo->extension);
                    $datos = [
                        'titulo'     => 'Editar machote',
                        'url'        => route('machotes.update', $machote),
                        'urlEliminar' => route('machotes.destroy', $machote),
                        'metodo'     => 'PUT',
                        'machote_id' => $machote->id,
                        'nombre'     => $machote->nombre,
                        'banco_id'   => $machote->banco_id,
                        'archivo'    => $machote->archivo->nombre_original,
                        'detalle'    => $machote->archivo->nombre_original,
                    ];
                @endphp
                <x-tabla.fila :buscar="$machote->nombre . ' ' . $machote->archivo->nombre_original . ' ' . $machote->banco?->nombre"
                    :datos="['banco' => $machote->banco_id ? 'con' : 'sin', 'tipo' => $tipo]">
                    <td class="font-medium text-gray-800 dark:text-white/90">{{ $machote->nombre }}</td>
                    <td>{{ $machote->banco?->nombre ?? 'Sin asignar' }}</td>
                    <td><x-etiqueta :color="$tipo === 'PDF' ? 'rojo' : 'azul'" :punto="false">{{ $tipo }}</x-etiqueta></td>
                    <td><span class="inline-flex items-center gap-1.5 text-brand-500"><x-svg.paper-clip class="size-4" /> {{ $machote->archivo->nombre_original }}</span></td>
                    <td>{{ $machote->fecha->format('d/m/Y') }}</td>
                    <td>
                        <x-acciones-fila editar="machote" eliminar="eliminarMachote" :datos="$datos">
                            <x-ui.button as="a" variant="outline" size="icon-sm" title="Descargar" :href="route('machotes.show', $machote)">
                                <x-svg.arrow-down class="size-4" />
                            </x-ui.button>
                        </x-acciones-fila>
                    </td>
                </x-tabla.fila>
            @endforeach
        </x-tabla>
    </x-tarjeta>

    {{-- Mensaje después de guardar --}}
    @if (session('exito'))
        <div x-data x-init="$store.aviso.mostrar({{ \Illuminate\Support\Js::from(session('exito')) }})"></div>
    @endif

    {{-- Si la validación falló, se vuelve a abrir el formulario con lo que se había escrito --}}
    @if ($errors->any())
        @php
            $editado = $machotes->firstWhere('id', (int) old('machote_id'));
            $anterior = [
                'titulo'     => $editado ? 'Editar machote' : 'Nuevo machote',
                'url'        => $editado ? route('machotes.update', $editado) : route('machotes.store'),
                'metodo'     => $editado ? 'PUT' : 'POST',
                'machote_id' => $editado?->id,
                'nombre'     => old('nombre'),
                'banco_id'   => old('banco_id'),
                'archivo'    => $editado?->archivo->nombre_original,
                'errores'    => $errors->all(),
            ];
        @endphp
        <div x-data x-init="$store.modal.abrir('machote', {{ \Illuminate\Support\Js::from($anterior) }})"></div>
    @endif
</div>
@endsection

@push('modales')
    @include('modulos.machotes.modales.formulario')
    <x-modal.eliminar id="eliminarMachote" titulo="Eliminar machote" pregunta="¿Eliminar este machote?"
        advertencia="⚠️ Se borra el documento por completo."
        servidor x-bind:action="$store.modal.datos.urlEliminar">
        <input type="hidden" name="_method" value="DELETE">
    </x-modal.eliminar>
@endpush
