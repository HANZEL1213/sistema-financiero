{{--
    Dato pequeño para la fila de resumen de cada módulo.
    Uso: <x-mini-estadistica etiqueta="Socios activos" valor="2" color="verde" />
--}}
@props(['etiqueta', 'valor', 'color' => null])
<div {{ $attributes->merge(['class' => 'rounded-xl border border-gray-200 bg-white px-4 py-3 dark:border-gray-800 dark:bg-white/[0.03]']) }}>
    <div class="text-xs text-gray-500 dark:text-gray-400">{{ $etiqueta }}</div>
    <div class="mt-1 text-xl font-bold {{ $color ? config("sistema.paleta.$color.texto") : 'text-gray-800 dark:text-white/90' }}">{{ $valor }}</div>
</div>
