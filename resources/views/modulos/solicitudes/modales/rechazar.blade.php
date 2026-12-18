{{-- Rechazar la solicitud (no se crea el cliente) --}}
<x-modal id="rechazarSolicitud" titulo="Rechazar solicitud" ancho="sm" mensaje="Solicitud rechazada (demo)">
    <p class="text-sm text-gray-600 dark:text-gray-400">
        La solicitud de <b>{{ $nombreCompleto }}</b> se marca como rechazada y no se crea el cliente.
    </p>
    <x-formulario.area etiqueta="Motivo" nombre="motivo" requerido placeholder="Ej.: No cumple con los ingresos mínimos." />
    <x-slot:pie>
        <x-ui.button variant="outline" @click="$store.modal.cerrar()">Cancelar</x-ui.button>
        <x-ui.button type="submit" variant="destructive" data-ocupado="Rechazando…">Rechazar</x-ui.button>
    </x-slot:pie>
</x-modal>
