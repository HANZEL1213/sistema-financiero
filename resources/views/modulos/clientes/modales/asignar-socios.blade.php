{{-- Modal: asignar uno o varios socios al cliente --}}
<x-modal id="asignarSocios" titulo="Asignar socios al cliente" guardar="Guardar asignaciones" mensaje="Socios actualizados (demo)">
    <x-nota color="azul">Un cliente puede tener <b>varios socios</b> a la vez. Marca los que correspondan.</x-nota>
    @include('modulos.socios.partials.lista-seleccion', ['seleccionados' => $cliente['socios']])
    <x-formulario.area etiqueta="Motivo (opcional)" nombre="motivo" filas="2" placeholder="Ej. Se sumó a Pedro para cubrir el trámite del BCR" />
</x-modal>
