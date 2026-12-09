{{-- Configuración: estados internos del cliente --}}
<x-tarjeta titulo="Estados internos" :relleno="false">
    <x-tabla :columnas="['Valor', 'Etiqueta', 'Descripción', 'Acciones']">
        @foreach ($estados as $estado)
            <tr>
                <td class="font-medium">{{ $estado['nombre'] }}</td>
                <td><x-etiqueta :color="$estado['color']">{{ $estado['nombre'] }}</x-etiqueta></td>
                <td>{{ $estado['descripcion'] }}</td>
                <td><x-acciones-fila editar="valorCatalogo" :datos="$estado + ['titulo' => 'Editar estado']" /></td>
            </tr>
        @endforeach
    </x-tabla>
</x-tarjeta>
