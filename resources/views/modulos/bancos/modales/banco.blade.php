{{-- Modal: nuevo / editar banco --}}
<x-modal id="banco" titulo="Nuevo banco" titulo-dinamico="$store.modal.datos.titulo" guardar="Guardar banco" mensaje="Banco guardado (demo)" ancho="sm">
    <x-formulario.campo etiqueta="Nombre" nombre="nombre" placeholder="BAC Credomatic" requerido x-bind:value="$store.modal.datos.nombre ?? ''" />
    <x-formulario.fila>
        <x-formulario.campo etiqueta="Siglas / ID" nombre="sigla" placeholder="BAC" x-bind:value="$store.modal.datos.sigla ?? ''" />
        <x-formulario.selector etiqueta="Activo" nombre="activo" :opciones="['Sí', 'No']" x-effect="$el.value = $store.modal.datos.activo ?? 'Sí'" />
    </x-formulario.fila>
</x-modal>
