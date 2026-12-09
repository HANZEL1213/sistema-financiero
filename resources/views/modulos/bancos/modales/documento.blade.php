{{-- Modal: agregar documento base a un banco --}}
<x-modal id="documentoBanco" titulo="Agregar documento del banco" guardar="Agregar documento" mensaje="Documento agregado (demo)">
    <p class="text-sm text-gray-500">Banco: <b class="text-gray-800 dark:text-white/90" x-text="$store.modal.datos.banco"></b></p>
    <x-formulario.campo etiqueta="Nombre" nombre="nombre" placeholder="Ej. Formulario de solicitud personal" requerido />
    <x-formulario.fila>
        <x-formulario.selector etiqueta="Tipo" nombre="tipo" :opciones="['PDF', 'DOCX', 'XLSX', 'Imagen']" />
        <x-formulario.selector etiqueta="¿Obligatorio?" nombre="obligatorio" :opciones="['Sí', 'No']" />
    </x-formulario.fila>
    <x-zona-archivos texto="Haz clic para adjuntar el documento" ayuda="PDF, DOCX o XLSX · máx 10 MB" />
</x-modal>
