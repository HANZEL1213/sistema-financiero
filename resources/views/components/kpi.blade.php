{{--
    Tarjeta de indicador (KPI).
    Uso: <x-kpi etiqueta="Clientes totales" valor="5" icono="users" color="azul" pie="vs. mes anterior" tendencia="+2" />
    Con :sube="false" la tendencia se pinta en rojo.
--}}
@props(['etiqueta', 'valor', 'icono' => 'bar-chart', 'color' => 'azul', 'pie' => null, 'tendencia' => null, 'sube' => true])
<div {{ $attributes->merge(['class' => 'rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03]']) }}>
    <div class="mb-4 flex items-center justify-between">
        <span class="text-xs font-medium uppercase tracking-wide text-gray-500 dark:text-gray-400">{{ $etiqueta }}</span>
        <span class="flex size-10 items-center justify-center rounded-xl {{ config("sistema.paleta.$color.suave") }}">
            <x-dynamic-component :component="'svg.' . $icono" class="size-5" />
        </span>
    </div>
    <div class="text-2xl font-bold text-gray-800 dark:text-white/90">{{ $valor }}</div>
    @if ($pie || $tendencia)
        <div class="mt-2 flex items-center gap-2 text-xs text-gray-500 dark:text-gray-400">
            @if ($tendencia)
                <span @class(['font-semibold', 'text-green-600' => $sube, 'text-red-600' => ! $sube])>{{ $sube ? '▲' : '▼' }} {{ $tendencia }}</span>
            @endif
            <span>{{ $pie }}</span>
        </div>
    @endif
</div>
