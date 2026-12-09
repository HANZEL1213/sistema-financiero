{{-- Confirmar: la solicitud pasa a ser un cliente --}}
<x-modal id="aprobarSolicitud" titulo="Aprobar y crear cliente" ancho="sm" mensaje="Cliente creado (demo)">
    <div class="text-center">
        <span class="mx-auto mb-4 flex size-14 items-center justify-center rounded-full bg-green-50 text-green-600 dark:bg-green-500/15">
            <x-svg.check class="size-7" />
        </span>
        <h4 class="text-base font-semibold text-gray-800 dark:text-white/90">¿Crear a {{ $nombreCompleto }} como cliente?</h4>
        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
            Se crea con los datos de esta pantalla (incluyendo lo que usted completó), las fotos de la cédula
            y los datos de gestión. El enlace queda cerrado.
        </p>
    </div>
    @if ($fotosFaltan || $vacios)
        <x-nota color="ambar">Ojo: todavía hay datos o fotos sin completar. Puede aprobar igual y completarlos después en la ficha del cliente.</x-nota>
    @endif
    <x-slot:pie>
        <x-ui.button variant="outline" @click="$store.modal.cerrar()">Cancelar</x-ui.button>
        <x-ui.button type="submit">Sí, crear cliente</x-ui.button>
    </x-slot:pie>
</x-modal>
