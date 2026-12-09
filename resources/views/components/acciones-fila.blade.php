{{--
    Botones de Editar / Eliminar al final de una fila.
    Uso:
      <x-acciones-fila editar="editarSocio" eliminar="eliminarSocio"
          :datos="['nombre' => $socio['nombre'], 'detalle' => $socio['correo']]" />
    Se puede agregar más botones dentro del componente (van antes de Editar).
--}}
@props(['editar' => null, 'eliminar' => null, 'datos' => []])
<div class="flex items-center justify-end gap-1.5" @click.stop>
    {{ $slot }}
    @if ($editar)
        <x-ui.button variant="outline" size="icon-sm" title="Editar"
            @click="$store.modal.abrir('{{ $editar }}', {{ \Illuminate\Support\Js::from($datos) }})">
            <x-svg.pencil class="size-4" />
        </x-ui.button>
    @endif
    @if ($eliminar)
        <x-ui.button variant="outline" size="icon-sm" title="Eliminar" class="text-red-500 hover:text-red-600"
            @click="$store.modal.abrir('{{ $eliminar }}', {{ \Illuminate\Support\Js::from($datos) }})">
            <x-svg.trash-bin class="size-4" />
        </x-ui.button>
    @endif
</div>
