{{-- ============================================================
     COMISIONES
     ============================================================ --}}
@extends('layouts.app')

@section('titulo', 'Comisiones')

@php
    $suma = fn ($estado = null) => collect($comisiones)->when($estado, fn ($c) => $c->where('estado', $estado))->sum('monto');
    $formato = fn ($monto) => '₡' . number_format($monto, 0, ',', ' ');
@endphp

@section('contenido')
<div x-data="tablaFiltrable({ tipo: '', estado: '' })">

    <x-encabezado-modulo icono="coins" color="verde" titulo="Comisiones" descripcion="Controla los pagos a socios y referidores por cliente.">
        <x-etiqueta color="verde"><span x-text="cantidad + ' comisiones'"></span></x-etiqueta>
        <x-ui.button @click="$store.modal.abrir('comision', { titulo: 'Comisión manual' })"><x-svg.plus class="size-5" /> Comisión manual</x-ui.button>
    </x-encabezado-modulo>

    <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <x-kpi etiqueta="Total comisiones" :valor="$formato($suma())" icono="coins" color="azul" pie="acumulado histórico" />
        <x-kpi etiqueta="Pagadas" :valor="$formato($suma('Pagada'))" icono="check-circle" color="verde" pie="ya liquidadas" />
        <x-kpi etiqueta="Pendientes" :valor="$formato($suma('Pendiente'))" icono="time" color="ambar" pie="por pagar" />
        <x-kpi etiqueta="Canceladas" :valor="$formato($suma('Cancelada'))" icono="octagon-alert" color="rojo" pie="anuladas" />
    </div>

    <x-filtros buscar="Buscar beneficiario o cliente…">
        <x-formulario.selector x-model="filtros.tipo" vacio="Todos los tipos" :opciones="['Socio', 'Referidor (cliente)', 'Externo manual']" />
        <x-formulario.selector x-model="filtros.estado" vacio="Todos los estados" :opciones="array_keys(config('sistema.colores.comision'))" />
    </x-filtros>

    <x-tarjeta :relleno="false">
        <x-tabla :columnas="['Beneficiario', 'Tipo', 'Teléfono', 'Cliente origen', 'Base', '%', 'Monto', 'Estado', 'Acciones']" filtrable vacio="No se encontraron comisiones">
            @foreach ($comisiones as $comision)
                <x-tabla.fila :buscar="$comision['beneficiario'] . ' ' . $comision['cliente']" :datos="['tipo' => $comision['tipo'], 'estado' => $comision['estado']]">
                    <td>
                        <div class="flex items-center gap-3">
                            <x-avatar :nombre="$comision['beneficiario']" tamano="sm" :color="$comision['tipo'] === 'Socio' ? 'morado' : 'azul'" />
                            <span class="font-medium text-gray-800 dark:text-white/90">{{ $comision['beneficiario'] }}</span>
                        </div>
                    </td>
                    <td><x-etiqueta :color="$comision['tipo'] === 'Socio' ? 'morado' : 'azul'" :punto="false">{{ $comision['tipo'] }}</x-etiqueta></td>
                    <td>{{ $comision['telefono'] }}</td>
                    <td>{{ $comision['cliente'] }}</td>
                    <td><x-dinero :monto="$comision['base']" /></td>
                    <td>{{ $comision['porcentaje'] }}%</td>
                    <td><x-dinero :monto="$comision['monto']" class="font-semibold text-gray-800 dark:text-white/90" /></td>
                    <td><x-etiqueta catalogo="comision" :valor="$comision['estado']" /></td>
                    <td>
                        <x-acciones-fila editar="comision" eliminar="eliminarComision"
                            :datos="array_merge($comision, ['titulo' => 'Editar comisión', 'nombre' => $comision['beneficiario'], 'detalle' => $formato($comision['monto'])])" />
                    </td>
                </x-tabla.fila>
            @endforeach
        </x-tabla>
    </x-tarjeta>
</div>
@endsection

@push('modales')
    @include('modulos.comisiones.modales.formulario')
    <x-modal.eliminar id="eliminarComision" titulo="Eliminar comisión" pregunta="¿Eliminar esta comisión?" mensaje="Comisión eliminada (demo)"
        advertencia="⚠️ Se perderá el registro de pago y no podrá recuperarse." />
@endpush
