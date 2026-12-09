{{-- Medidor: monto aprobado del mes contra la meta --}}
@php
    $aprobado = collect($prestamos)->where('etapa', 'Aprobado')->sum('monto');
    $meta = $panel['metaMensual'];
    $porcentaje = round(min($aprobado / max($meta, 1) * 100, 100), 1);
    $formato = fn ($monto) => '₡' . number_format($monto, 0, ',', ' ');
@endphp
<x-tarjeta titulo="Meta del mes" descripcion="Monto aprobado contra la meta mensual" class="flex h-full flex-col">
    <div class="relative mx-auto max-h-[200px] max-w-[330px]">
        <x-grafico tipo="sistema-meta-mensual" :config="['porcentaje' => $porcentaje]" />
        <span class="absolute start-1/2 top-[86%] -translate-x-1/2 rounded-full bg-green-50 px-3 py-1 text-xs font-medium text-green-600 dark:bg-green-500/15 dark:text-green-500">
            {{ $porcentaje >= 100 ? '¡Meta cumplida!' : 'Faltan ' . $formato($meta - $aprobado) }}
        </span>
    </div>

    <div class="mt-8 grid grid-cols-3 divide-x divide-gray-100 rounded-xl bg-gray-50 py-3 text-center dark:divide-gray-800 dark:bg-white/[0.03]">
        <div>
            <div class="text-xs text-gray-500 dark:text-gray-400">Meta</div>
            <div class="mt-1 text-sm font-semibold text-gray-800 dark:text-white/90">{{ $formato($meta) }}</div>
        </div>
        <div>
            <div class="text-xs text-gray-500 dark:text-gray-400">Aprobado</div>
            <div class="mt-1 text-sm font-semibold text-green-600">{{ $formato($aprobado) }}</div>
        </div>
        <div>
            <div class="text-xs text-gray-500 dark:text-gray-400">Préstamos</div>
            <div class="mt-1 text-sm font-semibold text-gray-800 dark:text-white/90">{{ collect($prestamos)->where('etapa', 'Aprobado')->count() }}</div>
        </div>
    </div>
</x-tarjeta>
