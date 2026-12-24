{{-- ============================================================
     BURÓ DE CRÉDITO
     ============================================================ --}}
@extends('layouts.app')

@section('titulo', 'Buró de crédito')

@php
    /* Riesgo según el nivel CIC de la SUGEF (1 bajo, 2 medio, 3 alto). Igual que <x-nivel-cic>.
       Códigos viejos de los datos de ejemplo: 0 = nivel 3, 10 = sin historial. */
    $riesgoCic = ['1' => 'Bajo', '2' => 'Medio', '3' => 'Alto', '0' => 'Alto'];
    $numeroCic = ['1' => '1', '2' => '2', '3' => '3', '0' => '3'];
    $registros = collect($registros)->map(fn ($r) => $r + [
        'riesgoSugef' => $riesgoCic[(string) $r['cic']] ?? 'Sin historial',
        'nivelSugef'  => $numeroCic[(string) $r['cic']] ?? '—',
    ])->all();
@endphp

@section('contenido')
<div x-data="tablaFiltrable({ nivel: '', juicios: '' })">

    <x-encabezado-modulo icono="bar-chart" color="ambar" titulo="Buró de crédito" descripcion="Consulta el historial crediticio de los clientes.">
        <x-etiqueta color="ambar"><span x-text="cantidad + ' registros'"></span></x-etiqueta>
    </x-encabezado-modulo>

    <div class="mb-4 grid grid-cols-2 gap-4 lg:grid-cols-4">
        <x-mini-estadistica etiqueta="Clientes en buró" :valor="count($registros)" />
        <x-mini-estadistica etiqueta="Nivel 3 · riesgo alto" :valor="collect($registros)->where('riesgoSugef', 'Alto')->count()" color="rojo" />
        <x-mini-estadistica etiqueta="Nivel 2 · riesgo medio" :valor="collect($registros)->where('riesgoSugef', 'Medio')->count()" color="ambar" />
        <x-mini-estadistica etiqueta="Con juicios" :valor="collect($registros)->where('juicios', '>', 0)->count()" color="rojo" />
    </div>

    <x-filtros buscar="Buscar por nombre de cliente…">
        <x-formulario.selector x-model="filtros.nivel" vacio="Todos los niveles" :opciones="['Bajo' => 'Nivel 1 · Bueno', 'Medio' => 'Nivel 2 · Aceptable', 'Alto' => 'Nivel 3 · Deficiente', 'Sin historial' => 'Sin historial']" />
        <x-formulario.selector x-model="filtros.juicios" vacio="Con o sin juicios" :opciones="['si' => 'Con juicios', 'no' => 'Sin juicios']" />
    </x-filtros>

    <x-tarjeta :relleno="false">
        <x-tabla :columnas="['Cliente', 'Nivel CIC (SUGEF)', 'Riesgo', 'Ref. negativas', 'Juicios', 'Entidades con deuda', 'Registrado', 'Acciones']" filtrable vacio="No se encontraron registros">
            @foreach ($registros as $registro)
                <x-tabla.fila :buscar="$registro['nombre']" :datos="['nivel' => $registro['riesgoSugef'], 'juicios' => $registro['juicios'] ? 'si' : 'no']">
                    <td>
                        <div class="flex items-center gap-3">
                            <x-avatar :nombre="$registro['nombre']" tamano="sm" />
                            <span class="font-medium text-gray-800 dark:text-white/90">{{ $registro['nombre'] }}</span>
                        </div>
                    </td>
                    <td><x-nivel-cic :codigo="$registro['cic']" /></td>
                    <td>
                        @if ($registro['riesgoSugef'] !== 'Sin historial')
                            <x-etiqueta catalogo="nivel" :valor="$registro['riesgoSugef']" />
                        @else
                            <span class="text-gray-400">—</span>
                        @endif
                    </td>
                    <td @class(['font-semibold text-red-600' => $registro['negativas'] > 0])>{{ $registro['negativas'] }}</td>
                    <td @class(['font-semibold text-red-600' => $registro['juicios'] > 0])>{{ $registro['juicios'] }}</td>
                    <td>{{ $registro['entidades'] }}</td>
                    <td>{{ $registro['registrado'] }}</td>
                    <td>
                        <x-acciones-fila>
                            <x-ui.button variant="outline" size="sm"
                                @click="$store.modal.abrir('detalleBuro', {{ \Illuminate\Support\Js::from(array_merge($registro, ['cic' => $registro['nivelSugef'], 'nivel' => $registro['riesgoSugef'], 'enlace' => route('clientes.show', $registro['clienteId']) . '#buro'])) }})">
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
