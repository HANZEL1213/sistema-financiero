{{--
    Modal: editar un valor del sistema (guarda en la tabla configuracion).
    La sección le pasa los datos de la fila:
      $store.modal.abrir('valorSistema', { titulo, url, clave, descripcion, valor, unidad, min, max })
    Solo se envía el valor; la clave y la descripción se muestran pero no se cambian.
    Si la validación falla, configuracion/index lo vuelve a abrir con lo que se había escrito.
--}}
<x-modal id="valorSistema" titulo="Editar valor" titulo-dinamico="$store.modal.datos.titulo" guardar="Guardar valor" ancho="sm"
    servidor x-bind:action="$store.modal.datos.url">
    <input type="hidden" name="_method" value="PUT">
    {{-- Para saber qué formulario falló y poder reabrirlo --}}
    <input type="hidden" name="formulario" value="valor_sistema">
    <input type="hidden" name="clave" x-bind:value="$store.modal.datos.clave ?? ''">

    {{-- Errores de validación que devolvió el servidor --}}
    @if (($formularioConError['modal'] ?? null) === 'valorSistema')
        <div role="alert" class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700 dark:border-red-500/30 dark:bg-red-500/10 dark:text-red-400">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="rounded-lg bg-gray-50 px-4 py-3 dark:bg-white/5">
        <p class="text-sm font-medium text-gray-800 dark:text-white/90" x-text="$store.modal.datos.descripcion || $store.modal.datos.clave"></p>
        <p class="font-mono text-xs text-gray-400" x-text="$store.modal.datos.clave"></p>
    </div>

    <x-formulario.campo etiqueta="Valor" nombre="valor" tipo="number" step="1" requerido
        x-bind:value="$store.modal.datos.valor ?? ''"
        x-bind:min="$store.modal.datos.min" x-bind:max="$store.modal.datos.max" />
    <p class="-mt-2 text-xs text-gray-500 dark:text-gray-400">
        Número entero en <span x-text="$store.modal.datos.unidad || 'unidades'"></span>,
        de <span x-text="Number($store.modal.datos.min ?? 0).toLocaleString('es-CR')"></span>
        a <span x-text="Number($store.modal.datos.max ?? 0).toLocaleString('es-CR')"></span>.
    </p>
</x-modal>
