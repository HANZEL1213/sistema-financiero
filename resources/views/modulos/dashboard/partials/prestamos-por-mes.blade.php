{{-- Gráfico de área: préstamos solicitados vs aprobados por mes --}}
<x-tarjeta titulo="Préstamos por mes" descripcion="Solicitados y aprobados en los últimos 6 meses" class="h-full">
    <x-slot:acciones>
        <div class="flex items-center gap-4 text-xs text-gray-600 dark:text-gray-400">
            <span class="flex items-center gap-1.5"><span class="size-2.5 rounded-full {{ config('sistema.paleta.azul.punto') }}"></span> Solicitados</span>
            <span class="flex items-center gap-1.5"><span class="size-2.5 rounded-full {{ config('sistema.paleta.verde.punto') }}"></span> Aprobados</span>
        </div>
    </x-slot:acciones>

    <div class="-mx-2 -mb-3 overflow-x-auto">
        <x-grafico tipo="sistema-prestamos-por-mes" class="min-w-[520px]" :config="[
            'categories' => $panel['porMes']['meses'],
            'series' => [
                ['name' => 'Solicitados', 'data' => $panel['porMes']['solicitados']],
                ['name' => 'Aprobados', 'data' => $panel['porMes']['aprobados']],
            ],
        ]" />
    </div>
</x-tarjeta>
