{{--
    Modal: nuevo / editar socio (un solo formulario para las dos cosas).
    Nuevo:  $store.modal.abrir('socio', { titulo: 'Nuevo socio' })
    Editar: $store.modal.abrir('socio', { titulo: 'Editar socio', nombre: …, correo: … })
--}}
<x-modal id="socio" titulo="Nuevo socio" titulo-dinamico="$store.modal.datos.titulo" guardar="Guardar socio" mensaje="Socio guardado (demo)">
    <x-formulario.seccion titulo="Datos personales" />
    <x-formulario.campo etiqueta="Nombre completo" nombre="nombre" placeholder="María Jiménez" requerido x-bind:value="$store.modal.datos.nombre ?? ''" />
    <x-formulario.fila>
        <x-formulario.campo etiqueta="Cédula" nombre="cedula" placeholder="3-0456-0789" requerido x-bind:value="$store.modal.datos.cedula ?? ''" />
        <x-formulario.campo etiqueta="Teléfono" nombre="telefono" placeholder="8888-0000" requerido x-bind:value="$store.modal.datos.telefono ?? ''" />
    </x-formulario.fila>
    <x-formulario.campo etiqueta="Correo" nombre="correo" tipo="email" placeholder="maria@si.cr" requerido x-bind:value="$store.modal.datos.correo ?? ''" />

    <x-formulario.seccion titulo="Acceso" />
    <x-formulario.fila>
        <x-formulario.campo etiqueta="Contraseña inicial" nombre="contrasena" tipo="password" placeholder="••••••••" ayuda="Solo al crear el socio." />
        <x-formulario.selector etiqueta="Estado" nombre="estado" :opciones="['Activa', 'Inactiva']"
            x-effect="$el.value = $store.modal.datos.estado ?? 'Activa'" />
    </x-formulario.fila>
    <x-nota color="azul">💡 Cambiar el estado a <b>Inactiva</b> no elimina al socio; solo deja de asignarse a nuevos clientes.</x-nota>
</x-modal>
