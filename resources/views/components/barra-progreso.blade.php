{{--
    Barra horizontal con etiqueta (ej. carpetas por banco).
    Uso: <x-barra-progreso etiqueta="BAC" detalle="2 carpetas" :porcentaje="100" color="azul" />
--}}
@props(['etiqueta', 'detalle' => null, 'porcentaje' => 0, 'color' => 'azul'])
<div {{ $attributes }}>
    <div class="mb-1.5 flex justify-between text-sm">
        <span class="font-medium text-gray-700 dark:text-gray-300">{{ $etiqueta }}</span>
        <span class="text-gray-500 dark:text-gray-400">{{ $detalle }}</span>
    </div>
    <div class="h-2 overflow-hidden rounded-full bg-gray-100 dark:bg-white/5">
        <div class="h-full rounded-full {{ config("sistema.paleta.$color.solido") }}" style="width: {{ $porcentaje }}%"></div>
    </div>
</div>
