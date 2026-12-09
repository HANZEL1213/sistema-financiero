{{--
    Muestra un dato de solo lectura (etiqueta arriba, valor abajo).
    Uso: <x-formulario.dato etiqueta="Cédula">1-1234-5678</x-formulario.dato>
--}}
@props(['etiqueta', 'valor' => null])
<div {{ $attributes->merge(['class' => 'border-b border-dashed border-gray-200 pb-2.5 dark:border-gray-800']) }}>
    <div class="text-xs text-gray-500 dark:text-gray-400">{{ $etiqueta }}</div>
    <div class="mt-1 text-sm font-medium text-gray-800 dark:text-white/90">
        @if ($slot->isNotEmpty()) {{ $slot }} @else {{ filled($valor) ? $valor : '—' }} @endif
    </div>
</div>
