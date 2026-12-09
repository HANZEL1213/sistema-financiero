{{-- Gráfico de barras: clientes por etapa (cada barra con el color de su etapa) --}}
@php
    $etapas = config('sistema.colores.etapa');
    $datos = collect($etapas)->keys()->map(fn ($etapa) => collect($clientes)->where('etapa', $etapa)->count());
    $colores = collect($etapas)->values()->map(fn ($color) => config("sistema.hex.$color"));
@endphp
<x-tarjeta titulo="Clientes por etapa" class="h-full">
    <x-slot:acciones><x-etiqueta color="azul">{{ count($clientes) }} clientes</x-etiqueta></x-slot:acciones>

    <x-grafico tipo="sistema-clientes-por-etapa" :config="[
        'categories' => array_keys($etapas),
        'data' => $datos->all(),
        'colors' => $colores->all(),
    ]" />
</x-tarjeta>
