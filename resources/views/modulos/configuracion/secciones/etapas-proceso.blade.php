{{-- Configuración: etapas del proceso del cliente --}}
<x-tarjeta titulo="Etapas del proceso" :relleno="false">
    <x-slot:acciones>
        <x-ui.button size="sm" @click="$store.modal.abrir('valorCatalogo', { titulo: 'Nueva etapa' })"><x-svg.plus class="size-4" /> Nueva etapa</x-ui.button>
    </x-slot:acciones>
    <x-tabla :columnas="['Valor', 'Etiqueta', 'Activa', 'Acciones']">
        @foreach ($etapasProceso as $etapa)
            <tr>
                <td class="font-medium">{{ $etapa['nombre'] }}</td>
                <td><x-etiqueta :color="$etapa['color']">{{ $etapa['nombre'] }}</x-etiqueta></td>
                <td><x-etiqueta :color="$etapa['activa'] ? 'verde' : 'gris'" :punto="false">{{ $etapa['activa'] ? 'Sí' : 'No' }}</x-etiqueta></td>
                <td><x-acciones-fila editar="valorCatalogo" :datos="$etapa + ['titulo' => 'Editar etapa']" /></td>
            </tr>
        @endforeach
    </x-tabla>
</x-tarjeta>
