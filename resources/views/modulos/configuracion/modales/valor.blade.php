{{--
    Modal genérico para crear o editar un valor de cualquier catálogo.
    $store.modal.abrir('valorCatalogo', { titulo: 'Editar etapa', nombre: 'Análisis', color: 'azul' })
--}}
<x-modal id="valorCatalogo" titulo="Editar valor" titulo-dinamico="$store.modal.datos.titulo" guardar="Guardar" mensaje="Valor guardado (demo)" ancho="sm">
    <x-formulario.campo etiqueta="Valor" nombre="nombre" requerido x-bind:value="$store.modal.datos.nombre ?? ''" />
    <x-formulario.selector etiqueta="Color de la etiqueta" nombre="color"
        :opciones="['azul' => 'Azul', 'verde' => 'Verde', 'ambar' => 'Ámbar', 'rojo' => 'Rojo', 'morado' => 'Morado', 'gris' => 'Gris']"
        x-effect="$el.value = $store.modal.datos.color ?? 'azul'" />
    <x-formulario.campo etiqueta="Descripción (opcional)" nombre="descripcion" x-bind:value="$store.modal.datos.descripcion ?? ''" />
    <label class="flex items-center gap-2 text-sm text-gray-700 dark:text-gray-300">
        <input type="checkbox" name="activa" checked class="size-4 rounded border-gray-300 text-brand-500"> Activa
    </label>
</x-modal>
