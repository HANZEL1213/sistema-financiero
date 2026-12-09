{{-- Configuración: tipos de referidor --}}
<x-tarjeta titulo="Tipos de referidor" :relleno="false">
    <x-tabla :columnas="['Tipo', '¿Tiene cuenta?', 'Descripción']">
        @foreach ($tiposReferidor as $tipo)
            <tr>
                <td class="font-medium">{{ $tipo['tipo'] }}</td>
                <td><x-etiqueta :color="$tipo['cuenta'] ? $tipo['color'] : 'gris'">{{ $tipo['cuenta'] ? 'Sí' : 'No' }}</x-etiqueta></td>
                <td>{{ $tipo['descripcion'] }}</td>
            </tr>
        @endforeach
    </x-tabla>
</x-tarjeta>
