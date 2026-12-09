{{-- Modal: cambiar la etapa de un préstamo --}}
<x-modal id="cambiarEtapa" titulo="Cambiar etapa del préstamo" guardar="Guardar etapa" mensaje="Etapa actualizada (demo)" ancho="sm">
    <div class="rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 dark:border-gray-800 dark:bg-white/5">
        <div class="text-sm font-semibold text-gray-800 dark:text-white/90" x-text="$store.modal.datos.nombre"></div>
        <div class="text-xs text-gray-500" x-text="$store.modal.datos.detalle"></div>
    </div>
    <x-formulario.selector etiqueta="Nueva etapa" nombre="etapa" :opciones="array_keys(config('sistema.colores.etapa'))"
        x-effect="$el.value = $store.modal.datos.etapa ?? ''" />
    <x-nota color="ambar">Al pasar a <b>Aprobado</b> se aplican automáticamente los rebajos del cliente.</x-nota>
</x-modal>
