{{-- Solicitudes enviadas por los clientes. Clic en una fila → revisar --}}
<x-tarjeta :relleno="false">
    @if (count($solicitudes))
        <x-tabla :columnas="['Cliente', 'Teléfono', 'Enviado', 'Fotos de cédula', 'Estado', '']">
            @foreach ($solicitudes as $s)
                @php $fotos = count(array_filter($s['fotos'])); @endphp
                <x-tabla.fila :filtrable="false" :enlace="route('solicitudes.show', $s['id'])">
                    <td>
                        <div class="flex items-center gap-3">
                            <x-avatar :nombre="$s['nombre'] . ' ' . $s['apellidos']" />
                            <div>
                                <div class="font-medium text-gray-800 dark:text-white/90">{{ $s['nombre'] }} {{ $s['apellidos'] }}</div>
                                <div class="text-xs text-gray-500">{{ $s['id'] }} · {{ $s['cedula'] }}</div>
                            </div>
                        </div>
                    </td>
                    <td>{{ $s['telefono'] }}</td>
                    <td>{{ $s['enviado'] }}</td>
                    <td>
                        @if ($fotos === 2)
                            <x-etiqueta color="verde">Completas</x-etiqueta>
                        @else
                            <x-etiqueta color="rojo">Falta {{ 2 - $fotos }}</x-etiqueta>
                        @endif
                    </td>
                    <td><x-etiqueta catalogo="solicitud" :valor="$s['estado']" /></td>
                    <td>
                        <div class="flex justify-end">
                            <x-ui.button as="a" size="sm" :href="route('solicitudes.show', $s['id'])">Revisar</x-ui.button>
                        </div>
                    </td>
                </x-tabla.fila>
            @endforeach
        </x-tabla>
    @else
        <x-vacio icono="envelope" texto="No hay solicitudes por revisar" />
    @endif
</x-tarjeta>
