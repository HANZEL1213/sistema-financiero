{{-- Modal: historial de cambios de etapa de un préstamo --}}
<x-modal id="historialPrestamo" titulo="Historial del préstamo" ancho="sm">
    <p class="text-sm text-gray-500">Préstamo <b class="text-gray-800 dark:text-white/90" x-text="$store.modal.datos.nombre"></b></p>
    <ol class="relative space-y-4 border-s border-gray-200 ps-5 dark:border-gray-800">
        <li class="relative">
            <span class="absolute -start-[26px] top-1 size-2.5 rounded-full bg-brand-500 ring-4 ring-white dark:ring-gray-900"></span>
            <p class="text-sm text-gray-700 dark:text-gray-300">Etapa actual: <b x-text="$store.modal.datos.etapa"></b></p>
            <span class="text-xs text-gray-400">Carlos Rodríguez · <span x-text="$store.modal.datos.fecha"></span></span>
        </li>
        <li class="relative">
            <span class="absolute -start-[26px] top-1 size-2.5 rounded-full bg-gray-300 ring-4 ring-white dark:ring-gray-900"></span>
            <p class="text-sm text-gray-700 dark:text-gray-300">Préstamo creado en <b>Análisis</b></p>
            <span class="text-xs text-gray-400">Carlos Rodríguez · <span x-text="$store.modal.datos.fecha"></span></span>
        </li>
    </ol>
    <x-slot:pie>
        <x-ui.button variant="outline" @click="$store.modal.cerrar()">Cerrar</x-ui.button>
    </x-slot:pie>
</x-modal>
