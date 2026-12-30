{{-- Configuración: estados internos del cliente (tabla estados_cliente). Crear y editar con el modal "estadoCliente". --}}
<x-tarjeta titulo="Estados internos" :relleno="false">
    <x-slot:acciones>
        <x-ui.button size="sm" @click="$store.modal.abrir('estadoCliente', {{ Js::from($nuevoEstado) }})"><x-svg.plus class="size-4" /> Nuevo estado</x-ui.button>
    </x-slot:acciones>
    <div class="p-5 pb-0">
        <x-nota color="azul">
            Es la <b>clasificación</b> que le das a cada cliente. El estado con <b>candado</b> («Sin definir»)
            es el que recibe todo cliente nuevo: no se renombra ni se desactiva. A los demás se les puede
            cambiar todo; si desactivas uno, los clientes que lo tienen lo conservan.
            El avance del registro (por revisar, aprobado, rechazado) no va aquí.
        </x-nota>
    </div>
    <x-tabla :columnas="['Valor', 'Etiqueta', 'Descripción', 'Activo', 'Clientes', 'Acciones']">
        @foreach ($estados as $estado)
            <tr @class(['opacity-60' => ! $estado['activo']])>
                <td>
                    <span class="inline-flex items-center gap-1.5 font-medium">
                        @if ($estado['reservado'])
                            <span title="Reservado: lo usa el sistema" class="text-gray-400"><x-svg.key class="size-3.5" /></span>
                        @endif
                        {{ $estado['nombre'] }}
                    </span>
                </td>
                <td><x-etiqueta :color="$estado['colorEtiqueta']">{{ $estado['nombre'] }}</x-etiqueta></td>
                <td class="!whitespace-normal text-sm text-gray-600 dark:text-gray-400">{{ $estado['descripcion'] ?: '—' }}</td>
                <td><x-etiqueta :color="$estado['activo'] ? 'verde' : 'gris'" :punto="false">{{ $estado['activo'] ? 'Sí' : 'No' }}</x-etiqueta></td>
                <td>{{ $estado['clientes'] }}</td>
                <td><x-acciones-fila editar="estadoCliente" :datos="$estado['formulario']" /></td>
            </tr>
        @endforeach
    </x-tabla>
</x-tarjeta>
