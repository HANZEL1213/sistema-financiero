{{-- Configuración: etapas del préstamo (tabla etapas_prestamo). Crear y editar con el modal "etapaPrestamo". --}}
@php
    $nueva = [
        'titulo' => 'Nueva etapa del préstamo',
        'url'    => route('configuracion.etapas.store'),
        'metodo' => 'POST',
        'orden'  => collect($etapasPrestamo)->max('orden') + 1,   // por defecto, al final
        'color'  => 'azul',
        'activa' => '1',
    ];
@endphp
<x-tarjeta titulo="Etapas del préstamo" :relleno="false">
    <x-slot:acciones>
        <x-ui.button size="sm" @click="$store.modal.abrir('etapaPrestamo', {{ \Illuminate\Support\Js::from($nueva) }})"><x-svg.plus class="size-4" /> Nueva etapa</x-ui.button>
    </x-slot:acciones>
    <div class="p-5 pb-0">
        <x-nota color="azul">
            El orden define la <b>etapa inicial</b> de los préstamos nuevos (la primera activa que no sea final).
            Si desactivas una etapa, los préstamos que la tienen la conservan como <b>etapa obsoleta</b>.
        </x-nota>
    </div>
    <x-tabla :columnas="['#', 'Valor', 'Etiqueta', 'Activa', 'Final', 'Aprobación', 'Préstamos', 'Acciones']">
        @foreach ($etapasPrestamo as $etapa)
            @php
                $datosEtapa = [
                    'titulo'      => 'Editar etapa del préstamo',
                    'url'         => route('configuracion.etapas.update', $etapa['id']),
                    'metodo'      => 'PUT',
                    'id'          => $etapa['id'],
                    'nombre'      => $etapa['nombre'],
                    'descripcion' => $etapa['descripcion'],
                    'orden'       => $etapa['orden'],
                    'color'       => $etapa['color'],   // tal cual está en la base
                    'activa'      => $etapa['activa'] ? '1' : '0',
                    'reservada'   => in_array(mb_strtolower($etapa['nombre']), \App\Http\Requests\EtapaPrestamoRequest::RESERVADAS),
                ];
            @endphp
            <tr @class(['opacity-60' => ! $etapa['activa']])>
                <td class="text-gray-500">{{ $etapa['orden'] }}</td>
                <td>
                    <div class="font-medium">{{ $etapa['nombre'] }}</div>
                    @if ($etapa['descripcion'])<div class="text-xs text-gray-500">{{ $etapa['descripcion'] }}</div>@endif
                </td>
                <td><x-etiqueta :color="$etapa['colorEtiqueta']">{{ $etapa['nombre'] }}</x-etiqueta></td>
                <td><x-etiqueta :color="$etapa['activa'] ? 'verde' : 'gris'" :punto="false">{{ $etapa['activa'] ? 'Sí' : 'No' }}</x-etiqueta></td>
                <td>{{ $etapa['final'] ? 'Sí' : 'No' }}</td>
                <td>{{ $etapa['aprobacion'] ? 'Sí' : 'No' }}</td>
                <td>{{ $etapa['prestamos'] }}</td>
                <td><x-acciones-fila editar="etapaPrestamo" :datos="$datosEtapa" /></td>
            </tr>
        @endforeach
    </x-tabla>
</x-tarjeta>
