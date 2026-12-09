{{-- Modal: nuevo / editar usuario --}}
<x-modal id="usuario" titulo="Nuevo usuario" titulo-dinamico="$store.modal.datos.titulo" guardar="Guardar usuario" mensaje="Usuario guardado (demo)">
    <x-formulario.campo etiqueta="Nombre completo" nombre="nombre" requerido x-bind:value="$store.modal.datos.nombre ?? ''" />
    <x-formulario.campo etiqueta="Correo" nombre="correo" tipo="email" requerido x-bind:value="$store.modal.datos.correo ?? ''" />
    <x-formulario.fila>
        <x-formulario.selector etiqueta="Rol" nombre="rol" :opciones="['Super admin', 'Socio']" x-effect="$el.value = $store.modal.datos.rol ?? 'Socio'" />
        <x-formulario.selector etiqueta="Estado" nombre="estado" :opciones="['Activa', 'Inactiva']" x-effect="$el.value = $store.modal.datos.estado ?? 'Activa'" />
    </x-formulario.fila>
    <x-formulario.campo etiqueta="Contraseña inicial" nombre="contrasena" tipo="password" placeholder="••••••••" ayuda="Déjala vacía al editar para no cambiarla." />
</x-modal>
