{{--
    Modal: nuevo / editar estado interno del cliente (guarda en la base).
    La sección le pasa la URL y el método (POST para crear, PUT para editar):
      $store.modal.abrir('estadoCliente', { titulo, url, metodo, id, nombre, descripcion, color, activo, reservado })
    Los reservados solo permiten cambiar color y descripción.
    Si la validación falla, se vuelve a abrir solo con lo que se había escrito (abajo).
--}}
@php
    // Los mismos nombres de color que usa la base (ver App\Support\ColoresCatalogo)
    $colores = \App\Support\ColoresCatalogo::OPCIONES;
    $conErrores = $errors->any() && old('formulario') === 'estado_cliente';
@endphp
<x-modal id="estadoCliente" titulo="Nuevo estado" titulo-dinamico="$store.modal.datos.titulo" guardar="Guardar estado" ancho="sm"
    servidor x-bind:action="$store.modal.datos.url">
    <input type="hidden" name="_method" x-bind:value="$store.modal.datos.metodo ?? 'POST'">
    {{-- Para saber qué formulario falló y poder reabrirlo --}}
    <input type="hidden" name="formulario" value="estado_cliente">
    <input type="hidden" name="estado_id" x-bind:value="$store.modal.datos.id ?? ''">

    {{-- Errores de validación que devolvió el servidor --}}
    @if ($conErrores)
        <div role="alert" class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700 dark:border-red-500/30 dark:bg-red-500/10 dark:text-red-400">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <x-formulario.campo etiqueta="Nombre" nombre="nombre" placeholder="Ej. Apto" requerido maxlength="40"
        x-bind:value="$store.modal.datos.nombre ?? ''" x-bind:readonly="!!$store.modal.datos.reservado" />
    <p x-show="!!$store.modal.datos.reservado" x-cloak class="-mt-2 text-xs text-amber-600">
        Estado reservado: el sistema lo usa por su número. Se puede cambiar el color y la descripción.
    </p>

    <x-formulario.campo etiqueta="Descripción (opcional)" nombre="descripcion" placeholder="Qué significa este estado" maxlength="150"
        x-bind:value="$store.modal.datos.descripcion ?? ''" />

    <x-formulario.fila>
        <x-formulario.selector etiqueta="Color de la etiqueta" nombre="color" :opciones="$colores"
            x-effect="$el.value = $store.modal.datos.color ?? 'azul'" />
        {{-- Los reservados no se desactivan: el selector queda fijo en "Sí" --}}
        <x-formulario.selector etiqueta="Activo" nombre="activo" :opciones="['1' => 'Sí', '0' => 'No']"
            x-effect="$el.value = $store.modal.datos.activo ?? '1'"
            x-bind:class="$store.modal.datos.reservado ? 'pointer-events-none opacity-60' : ''"
            x-bind:tabindex="$store.modal.datos.reservado ? -1 : 0" />
    </x-formulario.fila>
    <p class="-mt-2 text-xs text-gray-500 dark:text-gray-400">Si lo desactivas, ya no se ofrece para clientes nuevos; los que lo tienen lo conservan.</p>
</x-modal>

{{-- Si la validación falló, se vuelve a abrir el formulario con lo que se había escrito --}}
@if ($conErrores)
    @php
        $editando = old('_method') === 'PUT';
        $actual = $editando ? collect($estados)->firstWhere('id', (int) old('estado_id')) : null;
        $anterior = [
            'titulo'      => $editando ? 'Editar estado' : 'Nuevo estado',
            'url'         => $editando ? route('configuracion.estados.update', (int) old('estado_id')) : route('configuracion.estados.store'),
            'metodo'      => old('_method', 'POST'),
            'id'          => old('estado_id'),
            'nombre'      => old('nombre'),
            'descripcion' => old('descripcion'),
            'color'       => old('color'),
            'activo'      => old('activo'),
            'reservado'   => (bool) ($actual['reservado'] ?? false),
        ];
    @endphp
    <div x-data x-init="$store.modal.abrir('estadoCliente', {{ \Illuminate\Support\Js::from($anterior) }})"></div>
@endif
