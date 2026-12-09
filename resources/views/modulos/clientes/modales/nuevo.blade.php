{{-- Modal: nuevo cliente (escrito a mano por el asesor, o se le envía un enlace al cliente) --}}
<x-modal id="nuevoCliente" titulo="Nuevo cliente" guardar="Guardar cliente" mensaje="Cliente creado (demo)" ancho="lg">
    {{-- Atajo: que el cliente llene sus datos él mismo desde el celular --}}
    <div class="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-brand-200 bg-brand-50 px-4 py-3 dark:border-brand-500/30 dark:bg-brand-500/10">
        <p class="text-sm text-brand-800 dark:text-brand-300">
            <b>¿Prefiere que el cliente llene sus datos?</b> Envíele un enlace y él mismo los completa desde el celular, con fotos de la cédula.
        </p>
        <x-ui.button type="button" size="sm" @click="$store.modal.abrir('generarEnlace')">
            <x-svg.link class="size-4" /> Generar enlace
        </x-ui.button>
    </div>

    @include('modulos.clientes.partials.campos-cliente')

    <div>
        <x-ui.label class="mb-1.5">Socios asignados (puedes marcar varios)</x-ui.label>
        @include('modulos.socios.partials.lista-seleccion', ['seleccionados' => []])
    </div>
</x-modal>
