{{--
    Modal: nueva / editar etapa del préstamo (guarda en la base).
    La sección le pasa la URL y el método (POST para crear, PUT para editar):
      $store.modal.abrir('etapaPrestamo', { titulo, url, metodo, id, nombre, descripcion, orden, color, activa, reservada })
    Si la validación falla, se vuelve a abrir solo con lo que se había escrito (abajo).
--}}
@php
    // Los mismos nombres de color que usa la base (ver EtapaPrestamoRequest::COLORES)
    $colores = \App\Http\Requests\EtapaPrestamoRequest::COLORES;
    $conErrores = $errors->any() && old('formulario') === 'etapa_prestamo';
@endphp
<x-modal id="etapaPrestamo" titulo="Nueva etapa del préstamo" titulo-dinamico="$store.modal.datos.titulo" guardar="Guardar etapa" ancho="sm"
    servidor x-bind:action="$store.modal.datos.url">
    <input type="hidden" name="_method" x-bind:value="$store.modal.datos.metodo ?? 'POST'">
    {{-- Para saber qué formulario falló y poder reabrirlo --}}
    <input type="hidden" name="formulario" value="etapa_prestamo">
    <input type="hidden" name="etapa_id" x-bind:value="$store.modal.datos.id ?? ''">

    {{-- Errores de validación que devolvió el servidor --}}
    @if ($conErrores)
        <div role="alert" class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700 dark:border-red-500/30 dark:bg-red-500/10 dark:text-red-400">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <x-formulario.campo etiqueta="Nombre" nombre="nombre" placeholder="Ej. En análisis" requerido maxlength="40"
        x-bind:value="$store.modal.datos.nombre ?? ''" x-bind:readonly="!!$store.modal.datos.reservada" />
    <p x-show="!!$store.modal.datos.reservada" x-cloak class="-mt-2 text-xs text-amber-600">
        El sistema reconoce esta etapa por su nombre: se puede cambiar todo menos el nombre.
    </p>

    <x-formulario.campo etiqueta="Descripción (opcional)" nombre="descripcion" placeholder="Qué significa esta etapa" maxlength="150"
        x-bind:value="$store.modal.datos.descripcion ?? ''" />

    <x-formulario.fila>
        <x-formulario.campo etiqueta="Orden" nombre="orden" tipo="number" min="1" max="99" requerido
            ayuda="Posición en la línea de tiempo." x-bind:value="$store.modal.datos.orden ?? ''" />
        <x-formulario.selector etiqueta="Color de la etiqueta" nombre="color" :opciones="$colores"
            x-effect="$el.value = $store.modal.datos.color ?? 'azul'" />
    </x-formulario.fila>

    <x-formulario.selector etiqueta="Activa" nombre="activa" :opciones="['1' => 'Sí', '0' => 'No']"
        x-effect="$el.value = $store.modal.datos.activa ?? '1'" />
    <p class="-mt-2 text-xs text-gray-500 dark:text-gray-400">Si la desactivas, los préstamos que ya la tienen la conservan como etapa obsoleta.</p>
</x-modal>

{{-- Si la validación falló, se vuelve a abrir el formulario con lo que se había escrito --}}
@if ($conErrores)
    @php
        $editando = old('_method') === 'PUT';
        $anterior = [
            'titulo'      => $editando ? 'Editar etapa del préstamo' : 'Nueva etapa del préstamo',
            'url'         => $editando ? route('configuracion.etapas.update', (int) old('etapa_id')) : route('configuracion.etapas.store'),
            'metodo'      => old('_method', 'POST'),
            'id'          => old('etapa_id'),
            'nombre'      => old('nombre'),
            'descripcion' => old('descripcion'),
            'orden'       => old('orden'),
            'color'       => old('color'),
            'activa'      => old('activa'),
        ];
    @endphp
    <div x-data x-init="$store.modal.abrir('etapaPrestamo', {{ \Illuminate\Support\Js::from($anterior) }})"></div>
@endif
