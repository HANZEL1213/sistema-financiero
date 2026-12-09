{{--
    Modal: nuevo préstamo.
    Si se incluye desde la ficha de un cliente, pasar ['clienteFijo' => $cliente].
--}}
<x-modal id="nuevoPrestamo" titulo="Nuevo préstamo" guardar="Crear préstamo" mensaje="Préstamo creado (demo)">
    @if (! empty($clienteFijo))
        <x-formulario.dato etiqueta="Cliente" :valor="$clienteFijo['nombre'] . ' · ' . $clienteFijo['cedula']" />
    @else
        <x-formulario.selector etiqueta="Cliente" nombre="cliente" vacio="— Seleccionar cliente —" requerido
            :opciones="collect($clientes)->mapWithKeys(fn ($c) => [$c['id'] => $c['nombre'] . ' · ' . $c['cedula']])->all()" />
    @endif
    <x-formulario.selector etiqueta="Banco" nombre="banco" vacio="— Seleccionar banco —" requerido :opciones="array_column($bancos, 'nombre')" />
    <x-formulario.campo etiqueta="Monto solicitado (₡)" nombre="monto" tipo="number" min="0" placeholder="8000000" />
    <x-nota color="azul">El préstamo inicia en la etapa <b>Análisis</b>. La etapa se cambia después desde la tabla.</x-nota>
</x-modal>
