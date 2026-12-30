{{-- Modal: nuevo / editar banco. La tabla le pasa la URL y el método (POST o PUT). --}}
<x-modal id="banco" titulo="Nuevo banco" titulo-dinamico="$store.modal.datos.titulo" guardar="Guardar banco" ancho="sm"
    servidor x-bind:action="$store.modal.datos.url">
    <input type="hidden" name="_method" x-bind:value="$store.modal.datos.metodo ?? 'POST'">
    {{-- Sirve para reabrir el formulario de edición si la validación falla --}}
    <input type="hidden" name="banco_id" x-bind:value="$store.modal.datos.banco_id ?? ''">

    {{-- Errores de validación que devolvió el servidor --}}
    @if ($errors->any())
        <div role="alert" class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700 dark:border-red-500/30 dark:bg-red-500/10 dark:text-red-400">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <x-formulario.campo etiqueta="Nombre" nombre="nombre" placeholder="BAC Credomatic" requerido maxlength="30" x-bind:value="$store.modal.datos.nombre ?? ''" />
    <x-formulario.campo etiqueta="Siglas" nombre="siglas" placeholder="BAC" maxlength="5" x-bind:value="$store.modal.datos.siglas ?? ''" />
    <x-formulario.fila>
        <x-formulario.selector etiqueta="Tipo" nombre="tipo" :opciones="['banco' => 'Banco', 'cooperativa' => 'Cooperativa']" x-effect="$el.value = $store.modal.datos.tipo ?? 'banco'" />
        <x-formulario.selector etiqueta="Activo" nombre="activo" :opciones="['1' => 'Sí', '0' => 'No']" x-effect="$el.value = $store.modal.datos.activo ?? '1'" />
    </x-formulario.fila>
</x-modal>
