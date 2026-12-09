{{--
    Modal: comisión manual / editar comisión.
    Nueva:  $store.modal.abrir('comision', { titulo: 'Comisión manual' })
    Editar: $store.modal.abrir('comision', { titulo: 'Editar comisión', beneficiario: …, monto: … })
--}}
<x-modal id="comision" titulo="Comisión manual" titulo-dinamico="$store.modal.datos.titulo" guardar="Guardar comisión" mensaje="Comisión guardada (demo)">
    <x-formulario.seccion titulo="Datos de la comisión" />
    <x-formulario.fila>
        <x-formulario.campo etiqueta="Beneficiario" nombre="beneficiario" placeholder="María Jiménez" requerido x-bind:value="$store.modal.datos.beneficiario ?? ''" />
        <x-formulario.selector etiqueta="Tipo" nombre="tipo" requerido :opciones="['Socio', 'Referidor (cliente)', 'Externo manual']"
            x-effect="$el.value = $store.modal.datos.tipo ?? 'Socio'" />
    </x-formulario.fila>
    <x-formulario.fila>
        <x-formulario.campo etiqueta="Cliente origen" nombre="cliente" placeholder="María González" requerido x-bind:value="$store.modal.datos.cliente ?? ''" />
        <x-formulario.campo etiqueta="Teléfono del beneficiario" nombre="telefono" placeholder="8888-0000" x-bind:value="$store.modal.datos.telefono ?? ''" />
    </x-formulario.fila>
    <x-formulario.fila columnas="3">
        <x-formulario.campo etiqueta="Base (₡)" nombre="base" tipo="number" step="1000" placeholder="8000000" x-bind:value="$store.modal.datos.base ?? ''" />
        <x-formulario.campo etiqueta="% comisión" nombre="porcentaje" tipo="number" step="0.1" placeholder="1.5" x-bind:value="$store.modal.datos.porcentaje ?? ''" />
        <x-formulario.campo etiqueta="Monto (₡)" nombre="monto" tipo="number" step="1000" placeholder="120000" requerido x-bind:value="$store.modal.datos.monto ?? ''" />
    </x-formulario.fila>
    <x-formulario.selector etiqueta="Estado" nombre="estado" :opciones="array_keys(config('sistema.colores.comision'))"
        x-effect="$el.value = $store.modal.datos.estado ?? 'Pendiente'" />
</x-modal>
