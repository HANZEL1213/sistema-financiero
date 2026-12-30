{{-- Modal: agregar documento base a un banco. El panel le pasa la URL a la que se envía. --}}
@php $maxMb = \App\Models\Archivo::maximoMb(); @endphp
<x-modal id="documentoBanco" titulo="Agregar documento del banco" guardar="Agregar documento" ancho="sm"
    servidor enctype="multipart/form-data" x-bind:action="$store.modal.datos.url">
    <input type="hidden" name="documento_banco_id" x-bind:value="$store.modal.datos.banco_id ?? ''">
    <p class="text-sm text-gray-500">Banco: <b class="text-gray-800 dark:text-white/90" x-text="$store.modal.datos.banco"></b></p>
    <template x-if="$store.modal.datos.errores">
        <x-nota color="ambar">
            <template x-for="error in $store.modal.datos.errores" :key="error">
                <div x-text="error"></div>
            </template>
        </x-nota>
    </template>
    <x-formulario.campo etiqueta="Nombre" nombre="nombre" placeholder="Ej. Formulario de solicitud personal" requerido
        maxlength="60" x-effect="$el.value = $store.modal.datos.nombre ?? ''" />
    <x-zona-archivos nombre="archivo" accept=".pdf,.docx,.xlsx,.jpg,.jpeg,.png" :max-mb="$maxMb"
        texto="Haz clic para adjuntar el documento" ayuda="PDF, DOCX, XLSX, JPG o PNG · máx {{ $maxMb }} MB" />
</x-modal>
