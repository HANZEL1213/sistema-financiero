{{-- Gráfico de dona: distribución de la cartera por etapa --}}
@php
    $etapas = config('sistema.colores.etapa');
    $cantidades = collect($etapas)->keys()->map(fn ($etapa) => collect($clientes)->where('etapa', $etapa)->count())->all();
    $coloresHex = collect($etapas)->values()->map(fn ($color) => config("sistema.hex.$color"))->all();
@endphp
<x-tarjeta titulo="Distribución de cartera" class="h-full">
    <x-grafico tipo="sistema-cartera" :config="[
        'labels' => array_keys($etapas),
        'series' => $cantidades,
        'colors' => $coloresHex,
    ]" />
</x-tarjeta>
