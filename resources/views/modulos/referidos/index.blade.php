{{-- ============================================================
     REFERIDOS
     ============================================================ --}}
@extends('layouts.app')

@section('titulo', 'Referidos')

@section('contenido')
<div x-data="tablaFiltrable({ estado: '', tipo: '' })">

    <x-encabezado-modulo icono="link" color="morado" titulo="Referidos" descripcion="Personas recomendadas por clientes, socios o externos.">
        <x-etiqueta color="morado"><span x-text="cantidad + ' referidos'"></span></x-etiqueta>
        <x-ui.button @click="$store.modal.abrir('referido', { titulo: 'Registrar referido' })"><x-svg.plus class="size-5" /> Nuevo referido</x-ui.button>
    </x-encabezado-modulo>

    <x-nota color="azul" class="mb-4">
        <b>Referidos ≠ Referidores.</b> Un referido es una persona recomendada. Un referidor es quien la recomendó
        (un cliente, un socio o un externo).
    </x-nota>

    <div class="mb-4 grid grid-cols-1 gap-4 sm:grid-cols-3">
        <x-mini-estadistica etiqueta="Total referidos" :valor="count($referidos)" />
        <x-mini-estadistica etiqueta="En gestión" :valor="collect($referidos)->where('estado', 'En gestión')->count()" color="ambar" />
        <x-mini-estadistica etiqueta="Convertidos" :valor="collect($referidos)->where('estado', 'Convertido')->count()" color="verde" />
    </div>

    <x-filtros buscar="Buscar referido o referidor…">
        <x-formulario.selector x-model="filtros.estado" vacio="Todos los estados" :opciones="array_keys(config('sistema.colores.referido'))" />
        <x-formulario.selector x-model="filtros.tipo" vacio="Todos los referidores" :opciones="array_keys(config('sistema.colores.tipoReferidor'))" />
    </x-filtros>

    <x-tarjeta :relleno="false">
        <x-tabla :columnas="['Persona referida', 'Cédula', 'Referido por', 'Tipo', 'Fecha', 'Estado', 'Comisión', 'Acciones']" filtrable vacio="No se encontraron referidos">
            @foreach ($referidos as $referido)
                <x-tabla.fila :buscar="$referido['nombre'] . ' ' . $referido['referidor'] . ' ' . $referido['cedula']"
                    :datos="['estado' => $referido['estado'], 'tipo' => $referido['tipo']]">
                    <td>
                        <div class="font-medium text-gray-800 dark:text-white/90">{{ $referido['nombre'] }}</div>
                        <div class="text-xs text-gray-500">{{ $referido['telefono'] }}</div>
                    </td>
                    <td>{{ $referido['cedula'] }}</td>
                    <td>{{ $referido['referidor'] }}</td>
                    <td><x-etiqueta catalogo="tipoReferidor" :valor="$referido['tipo']" /></td>
                    <td>{{ $referido['fecha'] }}</td>
                    <td><x-etiqueta catalogo="referido" :valor="$referido['estado']" /></td>
                    <td><x-dinero :monto="$referido['comision']" /></td>
                    <td>
                        <x-acciones-fila editar="referido" eliminar="eliminarReferido"
                            :datos="array_merge($referido, ['titulo' => 'Editar referido', 'detalle' => $referido['cedula']])">
                            @if ($referido['clienteId'])
                                <x-ui.button as="a" variant="outline" size="icon-sm" title="Ver cliente" href="{{ route('clientes.show', $referido['clienteId']) }}">
                                    <x-svg.eye class="size-4" />
                                </x-ui.button>
                            @endif
                        </x-acciones-fila>
                    </td>
                </x-tabla.fila>
            @endforeach
        </x-tabla>
    </x-tarjeta>
</div>
@endsection

@push('modales')
    @include('modulos.referidos.modales.formulario', ['id' => 'referido', 'titulo' => 'Registrar referido'])
    <x-modal.eliminar id="eliminarReferido" titulo="Eliminar referido" pregunta="¿Eliminar este referido?" mensaje="Referido eliminado (demo)"
        advertencia="⚠️ Se perderá el seguimiento y la posible comisión asociada." />
@endpush
