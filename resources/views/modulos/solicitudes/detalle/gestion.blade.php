{{-- Datos que NO llena el cliente: los pone el asesor al aprobar --}}
<x-tarjeta titulo="Lo completa usted" descripcion="Esto no se le pregunta al cliente.">
    <div class="space-y-4">
        <x-formulario.selector etiqueta="Referido por" nombre="referido_por" vacio="Sin referidor"
            :opciones="['María González' => 'María González (cliente)', 'Roberto Mora' => 'Roberto Mora (cliente)', 'María Jiménez' => 'María Jiménez (socio)', 'Externo temporal' => 'Externo temporal (manual)']" />
        <div>
            <x-ui.label class="mb-1.5">Socios</x-ui.label>
            @include('modulos.socios.partials.lista-seleccion', ['seleccionados' => []])
        </div>
        <x-formulario.fila columnas="2">
            <x-formulario.selector etiqueta="Etapa" nombre="etapa" :opciones="array_keys(config('sistema.colores.etapa'))" valor="Análisis" />
            <x-formulario.selector etiqueta="Estado" nombre="estado" :opciones="array_keys(config('sistema.colores.estado'))" />
        </x-formulario.fila>
    </div>
</x-tarjeta>
