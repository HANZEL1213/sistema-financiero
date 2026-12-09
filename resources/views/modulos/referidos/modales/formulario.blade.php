{{--
    Modal: registrar / editar referido.
    Variables: $id (id del modal), $titulo, $referidor (opcional, deja fijo quién refiere)
--}}
@php
    $opcionesReferidor = [
        'María González' => 'María González (cliente referidor)',
        'Roberto Mora'   => 'Roberto Mora (cliente referidor)',
        'María Jiménez'  => 'María Jiménez (socio)',
        'Externo temporal' => 'Externo temporal (manual)',
    ];
@endphp
<x-modal :id="$id" :titulo="$titulo" titulo-dinamico="$store.modal.datos.titulo" guardar="Guardar referido" mensaje="Referido guardado (demo)">
    <x-formulario.seccion titulo="Datos del referido" />
    <x-formulario.campo etiqueta="Nombre completo" nombre="nombre" placeholder="Sofía Rojas" requerido x-bind:value="$store.modal.datos.nombre ?? ''" />
    <x-formulario.fila>
        <x-formulario.campo etiqueta="Cédula" nombre="cedula" placeholder="1-1111-2222" requerido x-bind:value="$store.modal.datos.cedula ?? ''" />
        <x-formulario.campo etiqueta="Teléfono" nombre="telefono" placeholder="8888-0000" x-bind:value="$store.modal.datos.telefono ?? ''" />
    </x-formulario.fila>

    <x-formulario.seccion titulo="Referidor y estado" />
    @if (! empty($referidor))
        <x-formulario.dato etiqueta="Referido por" :valor="$referidor" />
    @else
        <x-formulario.selector etiqueta="Referido por" nombre="referidor" vacio="— Seleccionar —" requerido :opciones="$opcionesReferidor"
            x-effect="$el.value = $store.modal.datos.referidor ?? ''" />
    @endif
    <x-formulario.selector etiqueta="Estado" nombre="estado" :opciones="array_keys(config('sistema.colores.referido'))"
        x-effect="$el.value = $store.modal.datos.estado ?? 'En gestión'" />
    <x-nota color="azul">💡 Al marcar como <b>Convertido</b> se puede generar comisión al referidor.</x-nota>
</x-modal>
