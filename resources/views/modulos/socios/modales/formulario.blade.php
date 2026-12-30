{{--
    Modal: nuevo / editar socio (guarda en la tabla usuarios con rol = 'socio').
    La vista le pasa la URL y el método (POST para crear, PUT para editar):
      $store.modal.abrir('socio', { titulo, url, metodo, id, nombre, apellidos, correo, cedula, telefono, activo, nuevo })
    La contraseña inicial solo se pide al crear. Cambiarla después es parte de Seguridad.
    Si la validación falla, se vuelve a abrir con lo que se había escrito (abajo).
--}}
@php
    $conErrores = $errors->any() && old('formulario') === 'socio';
@endphp
<x-modal id="socio" titulo="Nuevo socio" titulo-dinamico="$store.modal.datos.titulo" guardar="Guardar socio"
    servidor x-bind:action="$store.modal.datos.url">
    <input type="hidden" name="_method" x-bind:value="$store.modal.datos.metodo ?? 'POST'">
    {{-- Para saber qué formulario falló y poder reabrirlo --}}
    <input type="hidden" name="formulario" value="socio">
    <input type="hidden" name="socio_id" x-bind:value="$store.modal.datos.id ?? ''">

    {{-- Errores de validación que devolvió el servidor --}}
    @if ($conErrores)
        <div role="alert" class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700 dark:border-red-500/30 dark:bg-red-500/10 dark:text-red-400">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <x-formulario.seccion titulo="Datos personales" />
    <x-formulario.fila>
        <x-formulario.campo etiqueta="Nombre" nombre="nombre" placeholder="María" requerido maxlength="60"
            x-bind:value="$store.modal.datos.nombre ?? ''" />
        <x-formulario.campo etiqueta="Apellidos" nombre="apellidos" placeholder="Jiménez Rojas" requerido maxlength="80"
            x-bind:value="$store.modal.datos.apellidos ?? ''" />
    </x-formulario.fila>
    <x-formulario.fila>
        <x-formulario.campo etiqueta="Cédula (opcional)" nombre="cedula" placeholder="3-0456-0789" maxlength="20"
            x-bind:value="$store.modal.datos.cedula ?? ''" />
        <x-formulario.campo etiqueta="Teléfono (opcional)" nombre="telefono" placeholder="8888-0000" maxlength="20"
            x-bind:value="$store.modal.datos.telefono ?? ''" />
    </x-formulario.fila>
    <x-formulario.campo etiqueta="Correo" nombre="correo" tipo="email" placeholder="maria@si.cr" requerido maxlength="120"
        x-bind:value="$store.modal.datos.correo ?? ''" />

    <x-formulario.seccion titulo="Acceso" />
    <x-formulario.fila>
        {{-- Solo al crear: al editar el campo no se muestra ni se envía --}}
        <template x-if="!!$store.modal.datos.nuevo">
            <x-formulario.campo etiqueta="Contraseña inicial" nombre="contrasena" tipo="password" placeholder="Mínimo 8 caracteres"
                requerido minlength="8" maxlength="72" autocomplete="new-password" ayuda="Solo al crear el socio." />
        </template>
        <x-formulario.selector etiqueta="Estado" nombre="activo" :opciones="['1' => 'Activa', '0' => 'Inactiva']"
            x-effect="$el.value = $store.modal.datos.activo ?? '1'" />
    </x-formulario.fila>
    <x-nota color="azul">💡 Cambiar el estado a <b>Inactiva</b> no elimina al socio: ya no puede iniciar sesión y deja de asignarse a nuevos clientes, pero conserva sus clientes y comisiones.</x-nota>
</x-modal>

{{-- Si la validación falló, se vuelve a abrir el formulario con lo que se había escrito (nunca la contraseña) --}}
@if ($conErrores)
    @php
        $editando = old('_method') === 'PUT';
        $anterior = [
            'titulo'    => $editando ? 'Editar socio' : 'Nuevo socio',
            'url'       => $editando ? route('socios.update', (int) old('socio_id')) : route('socios.store'),
            'metodo'    => old('_method', 'POST'),
            'id'        => old('socio_id'),
            'nombre'    => old('nombre'),
            'apellidos' => old('apellidos'),
            'correo'    => old('correo'),
            'cedula'    => old('cedula'),
            'telefono'  => old('telefono'),
            'activo'    => old('activo', '1'),
            'nuevo'     => ! $editando,
        ];
    @endphp
    <div x-data x-init="$store.modal.abrir('socio', {{ \Illuminate\Support\Js::from($anterior) }})"></div>
@endif
