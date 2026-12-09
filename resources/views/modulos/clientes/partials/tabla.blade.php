{{-- Tabla de clientes. Clic en una fila → ficha del cliente --}}
<x-tabla :columnas="['Cliente', 'Teléfono', 'Socios', 'Carpetas', 'Etapa', 'Estado', 'Acciones']"
         filtrable vacio="No se encontraron clientes">
    @foreach ($clientes as $cliente)
        <x-tabla.fila
            :buscar="$cliente['nombre'] . ' ' . $cliente['cedula']"
            :datos="[
                'etapa' => $cliente['etapa'],
                'socio' => $cliente['socios'] ?: ['Sin asignar'],
                'referidor' => $cliente['esReferidor'] ? 'si' : 'no',
            ]"
            :enlace="route('clientes.show', $cliente['id'])">
            <td>
                <div class="flex items-center gap-3">
                    <x-avatar :nombre="$cliente['nombre']" />
                    <div>
                        <div class="flex items-center gap-2 font-medium text-gray-800 dark:text-white/90">
                            {{ $cliente['nombre'] }}
                            @if ($cliente['esReferidor'])<x-etiqueta color="morado" :punto="false" class="px-2!">Referidor</x-etiqueta>@endif
                        </div>
                        <div class="text-xs text-gray-500">{{ $cliente['id'] }} · {{ $cliente['cedula'] }}</div>
                    </div>
                </div>
            </td>
            <td>{{ $cliente['telefono'] }}</td>
            <td><x-chips-socios :socios="$cliente['socios']" /></td>
            <td>
                @if ($cliente['carpetas'])
                    <x-etiqueta color="azul" :punto="false">{{ $cliente['carpetas'] }} {{ $cliente['carpetas'] === 1 ? 'carpeta' : 'carpetas' }}</x-etiqueta>
                @else
                    <span class="text-gray-400">—</span>
                @endif
            </td>
            <td><x-etiqueta catalogo="etapa" :valor="$cliente['etapa']" /></td>
            <td><x-etiqueta catalogo="estado" :valor="$cliente['estado']" /></td>
            <td>
                <x-acciones-fila eliminar="eliminarCliente" :datos="['nombre' => $cliente['nombre'], 'detalle' => $cliente['id'] . ' · ' . $cliente['cedula']]">
                    <x-ui.button as="a" variant="outline" size="icon-sm" title="WhatsApp" class="text-green-600"
                        href="https://wa.me/506{{ preg_replace('/\D/', '', $cliente['telefono']) }}" target="_blank">
                        <x-svg.chat class="size-4" />
                    </x-ui.button>
                </x-acciones-fila>
            </td>
        </x-tabla.fila>
    @endforeach
</x-tabla>
