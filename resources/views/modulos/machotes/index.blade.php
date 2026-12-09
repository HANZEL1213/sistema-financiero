{{-- ============================================================
     MACHOTES (documentos base por banco)
     ============================================================ --}}
@extends('layouts.app')

@section('titulo', 'Machotes')

@section('contenido')
<div x-data="tablaFiltrable({ banco: '', tipo: '' })">

    <x-encabezado-modulo icono="page" color="morado" titulo="Machotes" descripcion="Documentos base por banco para las carpetas de clientes.">
        <x-etiqueta color="morado"><span x-text="cantidad + ' machotes'"></span></x-etiqueta>
        <x-ui.button @click="$store.modal.abrir('machote', { titulo: 'Nuevo machote' })"><x-svg.plus class="size-5" /> Nuevo machote</x-ui.button>
    </x-encabezado-modulo>

    <x-nota color="azul" class="mb-4"><b>Machotes.</b> Cada machote debe tener un documento asignado (PDF, DOCX, etc.).</x-nota>

    <div class="mb-4 grid grid-cols-1 gap-4 sm:grid-cols-3">
        <x-mini-estadistica etiqueta="Machotes totales" :valor="count($machotes)" />
        <x-mini-estadistica etiqueta="PDF" :valor="collect($machotes)->where('tipo', 'PDF')->count()" color="rojo" />
        <x-mini-estadistica etiqueta="DOCX" :valor="collect($machotes)->where('tipo', 'DOCX')->count()" color="azul" />
    </div>

    <x-filtros buscar="Buscar machote por nombre o archivo…">
        <x-formulario.selector x-model="filtros.banco" vacio="Todos los bancos" :opciones="array_column($bancos, 'nombre')" />
        <x-formulario.selector x-model="filtros.tipo" vacio="Todos los tipos" :opciones="['PDF', 'DOCX']" />
    </x-filtros>

    <x-tarjeta :relleno="false">
        <x-tabla :columnas="['Nombre', 'Banco', 'Tipo', 'Documento', 'Actualizado', 'Acciones']" filtrable vacio="No se encontraron machotes">
            @foreach ($machotes as $machote)
                <x-tabla.fila :buscar="$machote['nombre'] . ' ' . $machote['archivo']" :datos="['banco' => $machote['banco'], 'tipo' => $machote['tipo']]">
                    <td class="font-medium text-gray-800 dark:text-white/90">{{ $machote['nombre'] }}</td>
                    <td>{{ $machote['banco'] }}</td>
                    <td><x-etiqueta :color="$machote['tipo'] === 'PDF' ? 'rojo' : 'azul'" :punto="false">{{ $machote['tipo'] }}</x-etiqueta></td>
                    <td><span class="inline-flex items-center gap-1.5 text-brand-500"><x-svg.paper-clip class="size-4" /> {{ $machote['archivo'] }}</span></td>
                    <td>{{ $machote['actualizado'] }}</td>
                    <td>
                        <x-acciones-fila editar="machote" eliminar="eliminarMachote"
                            :datos="array_merge($machote, ['titulo' => 'Editar machote', 'detalle' => $machote['archivo']])">
                            <x-ui.button variant="outline" size="icon-sm" title="Descargar" @click="$store.aviso.mostrar('Descarga simulada (demo)')">
                                <x-svg.arrow-down class="size-4" />
                            </x-ui.button>
                        </x-acciones-fila>
                    </td>
                </x-tabla.fila>
            @endforeach
        </x-tabla>
    </x-tarjeta>
</div>
@endsection

@push('modales')
    @include('modulos.machotes.modales.formulario')
    <x-modal.eliminar id="eliminarMachote" titulo="Eliminar machote" pregunta="¿Eliminar este machote?" mensaje="Machote eliminado (demo)"
        advertencia="⚠️ Las carpetas que ya lo usan no se afectan, pero no estará disponible para nuevas." />
@endpush
