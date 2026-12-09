{{-- Configuración: etapas del préstamo --}}
<x-tarjeta titulo="Etapas del préstamo" :relleno="false">
    <x-slot:acciones>
        <x-ui.button size="sm" @click="$store.modal.abrir('valorCatalogo', { titulo: 'Nueva etapa del préstamo' })"><x-svg.plus class="size-4" /> Nueva etapa</x-ui.button>
    </x-slot:acciones>
    <div class="p-5 pb-0">
        <x-nota color="azul">
            El orden define la <b>etapa inicial</b> de los préstamos nuevos (la primera activa que no sea final).
            Si desactivas una etapa, los préstamos que la tienen la conservan como <b>etapa obsoleta</b>.
        </x-nota>
    </div>
    <x-tabla :columnas="['Valor', 'Etiqueta', 'Activa', 'Final', 'Aprobación', 'Préstamos', 'Acciones']">
        @foreach ($etapasPrestamo as $etapa)
            <tr>
                <td class="font-medium">{{ $etapa['nombre'] }}</td>
                <td><x-etiqueta :color="$etapa['color']">{{ $etapa['nombre'] }}</x-etiqueta></td>
                <td><x-etiqueta :color="$etapa['activa'] ? 'verde' : 'gris'" :punto="false">{{ $etapa['activa'] ? 'Sí' : 'No' }}</x-etiqueta></td>
                <td>{{ $etapa['final'] ? 'Sí' : 'No' }}</td>
                <td>{{ $etapa['aprobacion'] ? 'Sí' : 'No' }}</td>
                <td>{{ $etapa['prestamos'] }}</td>
                <td><x-acciones-fila editar="valorCatalogo" :datos="$etapa + ['titulo' => 'Editar etapa del préstamo']" /></td>
            </tr>
        @endforeach
    </x-tabla>
</x-tarjeta>
