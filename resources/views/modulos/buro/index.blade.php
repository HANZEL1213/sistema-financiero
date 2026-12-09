{{-- ============================================================
     BURÓ DE CRÉDITO
     ============================================================ --}}
@extends('layouts.app')

@section('titulo', 'Buró de crédito')

@section('contenido')
<div x-data="tablaFiltrable({ nivel: '', juicios: '' })">

    <x-encabezado-modulo icono="bar-chart" color="ambar" titulo="Buró de crédito" descripcion="Consulta el historial crediticio de los clientes.">
        <x-etiqueta color="ambar"><span x-text="cantidad + ' registros'"></span></x-etiqueta>
    </x-encabezado-modulo>

    <div class="mb-4 grid grid-cols-2 gap-4 lg:grid-cols-4">
        <x-mini-estadistica etiqueta="Clientes en buró" :valor="count($registros)" />
        <x-mini-estadistica etiqueta="Riesgo alto" :valor="collect($registros)->where('nivel', 'Alto')->count()" color="rojo" />
        <x-mini-estadistica etiqueta="Riesgo medio" :valor="collect($registros)->where('nivel', 'Medio')->count()" color="ambar" />
        <x-mini-estadistica etiqueta="Con juicios" :valor="collect($registros)->where('juicios', '>', 0)->count()" color="rojo" />
    </div>

    <x-filtros buscar="Buscar por nombre de cliente…">
        <x-formulario.selector x-model="filtros.nivel" vacio="Todos los niveles" :opciones="array_keys(config('sistema.colores.nivel'))" />
        <x-formulario.selector x-model="filtros.juicios" vacio="Con o sin juicios" :opciones="['si' => 'Con juicios', 'no' => 'Sin juicios']" />
    </x-filtros>

    <x-tarjeta :relleno="false">
        <x-tabla :columnas="['Cliente', 'Código CIC', 'Nivel', 'Ref. negativas', 'Juicios', 'Entidades con deuda', 'Registrado', 'Acciones']" filtrable vacio="No se encontraron registros">
            @foreach ($registros as $registro)
                <x-tabla.fila :buscar="$registro['nombre']" :datos="['nivel' => $registro['nivel'], 'juicios' => $registro['juicios'] ? 'si' : 'no']">
                    <td>
                        <div class="flex items-center gap-3">
                            <x-avatar :nombre="$registro['nombre']" tamano="sm" />
                            <span class="font-medium text-gray-800 dark:text-white/90">{{ $registro['nombre'] }}</span>
                        </div>
                    </td>
                    <td><span class="inline-flex size-8 items-center justify-center rounded-lg bg-gray-100 font-bold dark:bg-white/10">{{ $registro['cic'] }}</span></td>
                    <td><x-etiqueta catalogo="nivel" :valor="$registro['nivel']" /></td>
                    <td @class(['font-semibold text-red-600' => $registro['negativas'] > 0])>{{ $registro['negativas'] }}</td>
                    <td @class(['font-semibold text-red-600' => $registro['juicios'] > 0])>{{ $registro['juicios'] }}</td>
                    <td>{{ $registro['entidades'] }}</td>
                    <td>{{ $registro['registrado'] }}</td>
                    <td>
                        <x-acciones-fila>
                            <x-ui.button variant="outline" size="sm"
                                @click="$store.modal.abrir('detalleBuro', {{ \Illuminate\Support\Js::from($registro + ['enlace' => route('clientes.show', $registro['clienteId']) . '#buro']) }})">
                                <x-svg.eye class="size-4" /> Detalle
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
    @include('modulos.buro.modales.detalle')
@endpush
