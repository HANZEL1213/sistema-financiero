{{-- Pestaña: préstamos del cliente --}}
<div class="mb-4 flex justify-between gap-2">
    <p class="text-sm text-gray-500 dark:text-gray-400">Cada rebajo se descuenta del préstamo que se elija en la pestaña <b>Rebajos</b> (si no se elige, del primero que se aprobó).</p>
    <x-ui.button size="sm" @click="$store.modal.abrir('nuevoPrestamo')"><x-svg.plus class="size-4" /> Nuevo préstamo</x-ui.button>
</div>

<div class="-mx-5 border-t border-gray-100 dark:border-gray-800">
    @include('modulos.prestamos.partials.tabla', [
        'prestamos' => $prestamos,
        'mostrarCliente' => false,
        'rebajoAplicado' => count($rebajos) ? 'store' : null,   // columnas Rebajos / Le queda desde $store.rebajos
    ])
</div>
