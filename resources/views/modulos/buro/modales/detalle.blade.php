{{-- Modal: detalle del buró de un cliente (los datos llegan al abrirlo) --}}
<x-modal id="detalleBuro" titulo="Detalle de buró">
    <div class="flex items-center gap-3">
        <span class="flex size-12 items-center justify-center rounded-xl bg-gray-100 text-lg font-bold dark:bg-white/10" x-text="$store.modal.datos.cic"></span>
        <div>
            <div class="font-semibold text-gray-800 dark:text-white/90" x-text="$store.modal.datos.nombre"></div>
            <div class="text-sm text-gray-500">Riesgo <span x-text="($store.modal.datos.nivel ?? '').toLowerCase()"></span></div>
        </div>
    </div>
    <div class="grid grid-cols-2 gap-4">
        <x-formulario.dato etiqueta="Referencias positivas"><span x-text="$store.modal.datos.positivas"></span></x-formulario.dato>
        <x-formulario.dato etiqueta="Referencias negativas"><span x-text="$store.modal.datos.negativas"></span></x-formulario.dato>
        <x-formulario.dato etiqueta="Juicios"><span x-text="$store.modal.datos.juicios"></span></x-formulario.dato>
        <x-formulario.dato etiqueta="Registrado"><span x-text="$store.modal.datos.registrado"></span></x-formulario.dato>
        <x-formulario.dato etiqueta="Entidades con deuda" class="col-span-2"><span x-text="$store.modal.datos.entidades"></span></x-formulario.dato>
    </div>
    <x-slot:pie>
        <x-ui.button variant="outline" @click="$store.modal.cerrar()">Cerrar</x-ui.button>
        <x-ui.button as="a" x-bind:href="$store.modal.datos.enlace">Ver cliente</x-ui.button>
    </x-slot:pie>
</x-modal>
