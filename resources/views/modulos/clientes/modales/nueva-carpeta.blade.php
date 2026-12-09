{{-- Modal: nueva carpeta (libre o de un banco) --}}
<x-modal id="nuevaCarpeta" titulo="Nueva carpeta" guardar="Crear carpeta" mensaje="Carpeta creada (demo)">
    <x-nota color="azul">Puedes crear una carpeta <b>libre</b> o asociarla a un banco.</x-nota>
    <x-formulario.campo etiqueta="Nombre de la carpeta" nombre="nombre" placeholder="Ej. Documentos personales" requerido />
    <x-formulario.selector etiqueta="Banco asociado (opcional)" nombre="banco" vacio="— Sin banco (carpeta libre) —"
        :opciones="array_column($bancos, 'nombre')" />
    <x-formulario.fila>
        <x-formulario.selector etiqueta="Etapa del trámite" nombre="etapa" :opciones="array_keys(config('sistema.colores.etapa'))" />
        <x-formulario.campo etiqueta="Monto (opcional)" nombre="monto" tipo="number" placeholder="5000000" />
    </x-formulario.fila>
</x-modal>
