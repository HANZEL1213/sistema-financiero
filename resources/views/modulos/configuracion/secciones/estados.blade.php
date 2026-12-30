{{-- Configuración: estados internos del cliente (tabla estados_cliente). Crear y editar con el modal "estadoCliente". --}}
@php
    $nuevo = [
        'titulo' => 'Nuevo estado',
        'url'    => route('configuracion.estados.store'),
        'metodo' => 'POST',
        'color'  => 'azul',
        'activo' => '1',
    ];
@endphp
<x-tarjeta titulo="Estados internos" :relleno="false">
    <x-slot:acciones>
        <x-ui.button size="sm" @click="$store.modal.abrir('estadoCliente', {{ \Illuminate\Support\Js::from($nuevo) }})"><x-svg.plus class="size-4" /> Nuevo estado</x-ui.button>
    </x-slot:acciones>
    <div class="p-5 pb-0">
        <x-nota color="azul">
            Los estados con <b>candado</b> los usa el sistema (cliente nuevo, rechazado y registro por enlace):
            no se renombran ni se desactivan. A los demás se les puede cambiar todo; si desactivas uno,
            los clientes que lo tienen lo conservan.
        </x-nota>
    </div>
    <x-tabla :columnas="['Valor', 'Etiqueta', 'Descripción', 'Activo', 'Clientes', 'Acciones']">
        @foreach ($estados as $estado)
            @php
                $datosEstado = [
                    'titulo'      => $estado['reservado'] ? 'Editar estado reservado' : 'Editar estado',
                    'url'         => route('configuracion.estados.update', $estado['id']),
                    'metodo'      => 'PUT',
                    'id'          => $estado['id'],
                    'nombre'      => $estado['nombre'],
                    'descripcion' => $estado['descripcion'],
                    'color'       => $estado['color'],   // tal cual está en la base
                    'activo'      => $estado['activo'] ? '1' : '0',
                    'reservado'   => $estado['reservado'],
                ];
            @endphp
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
                <td><x-acciones-fila editar="estadoCliente" :datos="$datosEstado" /></td>
            </tr>
        @endforeach
    </x-tabla>
</x-tarjeta>
