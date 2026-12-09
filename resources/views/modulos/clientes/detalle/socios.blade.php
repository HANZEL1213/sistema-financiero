{{-- Tarjeta lateral: socios asignados y su historial --}}
<x-tarjeta titulo="Socios asignados">
    <div class="space-y-2">
        @forelse ($cliente['socios'] as $nombreSocio)
            <div class="flex items-center gap-3 rounded-xl bg-violet-50 p-2.5 dark:bg-violet-500/10">
                <x-avatar :nombre="$nombreSocio" color="morado" tamano="sm" />
                <div class="min-w-0 flex-1">
                    <div class="truncate text-sm font-medium text-gray-800 dark:text-white/90">{{ $nombreSocio }}</div>
                    <div class="text-xs text-gray-500">Asesor externo con cuenta</div>
                </div>
                <button type="button" class="rounded-lg p-1 text-red-500 hover:bg-red-50 dark:hover:bg-red-500/10" title="Quitar"
                    @click="$store.aviso.mostrar(@js($nombreSocio . ' removido (demo)'))">
                    <x-svg.x class="size-4" />
                </button>
            </div>
        @empty
            <div class="rounded-xl border border-dashed border-gray-300 p-4 text-center text-sm text-gray-500 dark:border-gray-700">Sin socios asignados.</div>
        @endforelse
    </div>

    <x-ui.button size="sm" class="mt-3 w-full" @click="$store.modal.abrir('asignarSocios')">
        <x-svg.plus class="size-4" /> Asignar socios
    </x-ui.button>

    <div class="mt-5 border-t border-gray-100 pt-4 dark:border-gray-800">
        <div class="mb-2 text-sm font-semibold text-gray-700 dark:text-gray-300">Historial de movimientos</div>
        <ul class="space-y-2 text-xs">
            @forelse ($historialSocios as $movimiento)
                <li class="flex items-center justify-between gap-2">
                    <span class="flex items-center gap-1.5">
                        <x-etiqueta :color="$movimiento['tipo'] === 'agregado' ? 'verde' : 'rojo'" :punto="false">{{ $movimiento['tipo'] === 'agregado' ? '+' : '−' }}</x-etiqueta>
                        <b class="text-gray-700 dark:text-gray-300">{{ $movimiento['socio'] }}</b>
                    </span>
                    <span class="text-gray-400">{{ $movimiento['fecha'] }}</span>
                </li>
            @empty
                <li class="text-gray-400">Sin movimientos.</li>
            @endforelse
        </ul>
    </div>
</x-tarjeta>
