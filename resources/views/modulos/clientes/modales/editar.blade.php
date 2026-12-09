{{-- Modal: editar cliente (reutiliza los mismos campos de "Nuevo cliente") --}}
<x-modal id="editarCliente" titulo="Editar cliente" guardar="Guardar cambios" mensaje="Cliente actualizado (demo)" ancho="lg">
    @include('modulos.clientes.partials.campos-cliente', ['cliente' => $cliente])
</x-modal>
