{{-- Modal: nuevo / editar machote --}}
<x-modal id="machote" titulo="Nuevo machote" titulo-dinamico="$store.modal.datos.titulo" guardar="Guardar machote" mensaje="Machote guardado (demo)">
    <x-formulario.campo etiqueta="Nombre" nombre="nombre" placeholder="Machote BAC — Solicitud personal" requerido x-bind:value="$store.modal.datos.nombre ?? ''" />
    <x-formulario.fila>
        <x-formulario.selector etiqueta="Banco" nombre="banco" requerido :opciones="array_column($bancos, 'nombre')"
            x-effect="$el.value = $store.modal.datos.banco ?? {{ \Illuminate\Support\Js::from($bancos[0]['nombre']) }}" />
        <x-formulario.selector etiqueta="Tipo de archivo" nombre="tipo" :opciones="['PDF', 'DOCX']"
            x-effect="$el.value = $store.modal.datos.tipo ?? 'PDF'" />
    </x-formulario.fila>
    <x-formulario.seccion titulo="Documento (obligatorio)" />
    <x-zona-archivos texto="Haz clic para adjuntar el documento" ayuda="PDF o DOCX · máx 10 MB" />
    <p class="text-sm text-gray-500" x-show="$store.modal.datos.archivo">
        Actual: <span class="font-medium text-brand-500" x-text="$store.modal.datos.archivo"></span>
    </p>
</x-modal>
