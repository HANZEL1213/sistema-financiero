{{-- Modal: asignar banco (crea una carpeta asociada a ese banco) --}}
<x-modal id="asignarBanco" titulo="Asignar banco al cliente" guardar="Asignar banco" mensaje="Banco asignado (demo)">
    <x-nota color="azul">Se creará una carpeta del cliente asociada a ese banco.</x-nota>
    <x-formulario.selector etiqueta="Banco" nombre="banco" vacio="— Seleccionar banco —" requerido
        :opciones="array_column(array_filter($bancos, fn ($b) => $b['activo']), 'nombre')" />
    <x-formulario.fila>
        <x-formulario.selector etiqueta="Etapa del trámite" nombre="etapa" :opciones="array_keys(config('sistema.colores.etapa'))" />
        <x-formulario.campo etiqueta="Monto (opcional)" nombre="monto" tipo="number" placeholder="8000000" />
    </x-formulario.fila>
</x-modal>
