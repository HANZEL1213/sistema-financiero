{{--
    Modal de confirmación para eliminar.
    Se abre pasando el nombre del registro:
        @click="$store.modal.abrir('eliminarCliente', { nombre: 'María González', detalle: 'CL-0001' })"
    Uso:
      <x-modal.eliminar id="eliminarCliente" titulo="Eliminar cliente"
          advertencia="Se eliminarán también sus carpetas." />
--}}
@props(['id', 'titulo' => 'Eliminar', 'pregunta' => '¿Seguro que deseas eliminar este registro?', 'advertencia' => null, 'mensaje' => 'Registro eliminado (demo)', 'servidor' => false, 'detalleAccion' => 'Esta acción no se puede deshacer.', 'boton' => 'Sí, eliminar', 'ocupado' => 'Eliminando…'])
<x-modal :id="$id" :titulo="$titulo" ancho="sm" :mensaje="$mensaje" :servidor="$servidor" {{ $attributes }}>
    {{ $slot }}
    <div class="text-center">
        <span class="mx-auto mb-4 flex size-14 items-center justify-center rounded-full bg-red-50 text-red-500 dark:bg-red-500/15">
            <x-svg.trash-bin class="size-7" />
        </span>
        <h4 class="text-base font-semibold text-gray-800 dark:text-white/90">{{ $pregunta }}</h4>
        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">{{ $detalleAccion }}</p>
        <div class="mt-4 inline-block rounded-xl border border-gray-200 bg-gray-50 px-4 py-2 dark:border-gray-800 dark:bg-white/5">
            <div class="text-sm font-semibold text-gray-800 dark:text-white/90" x-text="$store.modal.datos.nombre"></div>
            <div class="text-xs text-gray-500" x-text="$store.modal.datos.detalle"></div>
        </div>
    </div>
    @if ($advertencia)
        <x-nota color="ambar">{{ $advertencia }}</x-nota>
    @endif
    <x-slot:pie>
        <x-ui.button variant="outline" @click="$store.modal.cerrar()">Cancelar</x-ui.button>
        <x-ui.button type="submit" variant="destructive" data-ocupado="{{ $ocupado }}">{{ $boton }}</x-ui.button>
    </x-slot:pie>
</x-modal>
