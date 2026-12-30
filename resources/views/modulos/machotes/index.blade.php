{{-- ============================================================
     MACHOTES (documentos base, con o sin banco)
     ============================================================ --}}
@extends('layouts.app')

@section('titulo', 'Machotes')

@section('contenido')
<div x-data="tablaFiltrable({ banco: '', tipo: '' })">

    <x-encabezado-modulo icono="page" color="morado" titulo="Machotes" descripcion="Documentos sueltos o de referencia para bancos.">
        <x-etiqueta color="morado"><span x-text="cantidad + (cantidad === 1 ? ' machote' : ' machotes')"></span></x-etiqueta>
        <x-ui.button @click="$store.modal.abrir('machote', {{ Js::from($nuevo) }})">
            <x-svg.plus class="size-5" /> Nuevo machote
        </x-ui.button>
    </x-encabezado-modulo>

    <x-nota color="azul" class="mb-4"><b>Machotes.</b> Cada machote lleva un documento. El banco es opcional.</x-nota>

    <div class="mb-4 grid grid-cols-1 gap-4 sm:grid-cols-3">
        <x-mini-estadistica etiqueta="Con banco" :valor="$totales['conBanco']" />
        <x-mini-estadistica etiqueta="Sin banco (generales)" :valor="$totales['sinBanco']" color="azul" />
        <x-mini-estadistica etiqueta="Actualizados este mes" :valor="$totales['esteMes']" color="verde" />
    </div>

    <x-filtros buscar="Buscar por nombre, archivo o banco…">
        <x-formulario.selector x-model="filtros.banco" vacio="Con y sin banco"
            :opciones="['con' => 'Con banco', 'sin' => 'Sin banco']" />
        <x-formulario.selector x-model="filtros.tipo" vacio="Todos los tipos" :opciones="$tipos" />
    </x-filtros>

    <x-tarjeta :relleno="false">
        <x-tabla :columnas="['Nombre', 'Banco', 'Tipo', 'Documento', 'Actualizado', 'Acciones']" filtrable vacio="No se encontraron machotes">
            @foreach ($machotes as $machote)
                <x-tabla.fila :buscar="$machote->nombre . ' ' . $machote->archivo->nombre_original . ' ' . $machote->banco?->nombre"
                    :datos="['banco' => $machote->banco_id ? 'con' : 'sin', 'tipo' => $machote->tipo]">
                    <td class="font-medium text-gray-800 dark:text-white/90">{{ $machote->nombre }}</td>
                    <td>{{ $machote->banco?->nombre ?? 'Sin asignar' }}</td>
                    <td><x-etiqueta :color="$machote->tipo === 'PDF' ? 'rojo' : 'azul'" :punto="false">{{ $machote->tipo }}</x-etiqueta></td>
                    <td><span class="inline-flex items-center gap-1.5 text-brand-500"><x-svg.paper-clip class="size-4" /> {{ $machote->archivo->nombre_original }}</span></td>
                    <td>{{ $machote->fecha->format('d/m/Y') }}</td>
                    <td>
                        <x-acciones-fila editar="machote" eliminar="eliminarMachote" :datos="['titulo' => 'Editar machote', 'url' => route('machotes.update', $machote), 'urlEliminar' => route('machotes.destroy', $machote), 'metodo' => 'PUT']
                            + $machote->datosFormulario()
                            + ['detalle' => $machote->archivo->nombre_original]">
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
        <div x-data x-init="$store.aviso.mostrar({{ Js::from(session('exito')) }})"></div>
    @endif

    {{-- Si la validación falló, se vuelve a abrir el formulario con lo que se había escrito --}}
    @if ($formularioConError)
        <div x-data x-init="$store.modal.abrir('machote', {{ Js::from($formularioConError) }})"></div>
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
