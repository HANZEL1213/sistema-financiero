{{-- Modal: nuevo / editar machote. La tabla le pasa la URL y el método (POST o PUT). --}}
@php $maxMb = \App\Models\Archivo::maximoMb(); @endphp
<x-modal id="machote" titulo="Nuevo machote" titulo-dinamico="$store.modal.datos.titulo" guardar="Guardar machote"
    servidor enctype="multipart/form-data" x-bind:action="$store.modal.datos.url">
    <input type="hidden" name="_method" x-bind:value="$store.modal.datos.metodo ?? 'POST'">
    <input type="hidden" name="machote_id" x-bind:value="$store.modal.datos.machote_id ?? ''">
    <template x-if="$store.modal.datos.errores">
        <x-nota color="ambar">
            <template x-for="error in $store.modal.datos.errores" :key="error">
                <div x-text="error"></div>
            </template>
        </x-nota>
    </template>
    <x-formulario.campo etiqueta="Nombre" nombre="nombre" placeholder="Machote BAC — Solicitud personal" requerido
        maxlength="60" x-effect="$el.value = $store.modal.datos.nombre ?? ''" />

    <x-formulario.selector etiqueta="Banco (opcional)" nombre="banco_id" vacio="— Sin banco —"
        :opciones="$bancos->mapWithKeys(fn ($b) => [$b->id => $b->nombre . ($b->activo ? '' : ' (inactivo)')])->all()"
        x-effect="$el.value = $store.modal.datos.banco_id ?? ''" />

    <x-formulario.seccion titulo="Documento" />
    <x-zona-archivos nombre="archivo" accept=".pdf,.docx,.xlsx,.jpg,.jpeg,.png" :max-mb="$maxMb"
        requerido="! $store.modal.datos.archivo"
        texto="Haz clic para adjuntar el documento" ayuda="PDF, DOCX, XLSX, JPG o PNG · máx {{ $maxMb }} MB" />
    <p class="text-sm text-gray-500" x-show="$store.modal.datos.archivo">
        Actual: <span class="font-medium text-brand-500" x-text="$store.modal.datos.archivo"></span>.
        Adjunta otro solo si quieres reemplazarlo.
    </p>
</x-modal>
