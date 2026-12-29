{{--
    Tabla de préstamos. Se usa en el listado general y en la ficha del cliente.
    Variables:
      $prestamos       lista de préstamos
      $mostrarCliente  true para mostrar la columna Cliente
      $filtrable       true si está dentro de tablaFiltrable()
      $rebajoAplicado  (opcional) ['prestamo' => 'P-0001', 'total' => 300000] para mostrar rebajos y lo que le queda,
                       o 'store' para leerlos de $store.rebajos (ficha del cliente: cambia al elegir el préstamo)
--}}
@php
    $mostrarCliente = $mostrarCliente ?? true;
    $filtrable = $filtrable ?? false;
    $rebajoAplicado = $rebajoAplicado ?? null;
    $columnas = array_merge(
        ['Préstamo'],
        $mostrarCliente ? ['Cliente'] : [],
        ['Banco', 'Fecha', 'Monto'],
        $rebajoAplicado !== null ? ['Rebajos', 'Le queda'] : [],
        ['Etapa', 'Acciones'],
    );
@endphp
<x-tabla :columnas="$columnas" :filtrable="$filtrable" vacio="No se encontraron préstamos">
    @forelse ($prestamos as $prestamo)
        @php $conRebajo = is_array($rebajoAplicado) && $rebajoAplicado['prestamo'] === $prestamo['id'] && $rebajoAplicado['total'] > 0; @endphp
        <x-tabla.fila :filtrable="$filtrable"
            :buscar="$prestamo['id'] . ' ' . $prestamo['cliente'] . ' ' . $prestamo['cedula']"
            :datos="['banco' => $prestamo['banco'], 'etapa' => $prestamo['etapa']]">
            <td class="font-semibold text-gray-800 dark:text-white/90">{{ $prestamo['id'] }}</td>
            @if ($mostrarCliente)
                <td>
                    <a href="{{ route('clientes.show', $prestamo['clienteId']) }}#prestamos" class="font-medium hover:text-brand-500">{{ $prestamo['cliente'] }}</a>
                    <div class="text-xs text-gray-500">{{ $prestamo['cedula'] }}</div>
                </td>
            @endif
            <td>{{ $prestamo['banco'] }}</td>
            <td>{{ $prestamo['fecha'] }}</td>
            <td><x-dinero :monto="$prestamo['monto']" /></td>
            @if ($rebajoAplicado === 'store')
                @php $pid = \Illuminate\Support\Js::from($prestamo['id']); @endphp
                <td>
                    <span x-show="$store.rebajos.totalDe({{ $pid }})" class="font-semibold text-red-600" x-text="'− ' + $store.rebajos.colones($store.rebajos.totalDe({{ $pid }}))"></span>
                    <span x-show="!$store.rebajos.totalDe({{ $pid }})" class="text-gray-400">—</span>
                </td>
                <td>
                    <span x-show="$store.rebajos.totalDe({{ $pid }}) && $store.rebajos.quedaDe({{ $pid }}) !== null" class="font-semibold text-green-600" x-text="$store.rebajos.colones($store.rebajos.quedaDe({{ $pid }}))"></span>
                    <span x-show="!$store.rebajos.totalDe({{ $pid }}) || $store.rebajos.quedaDe({{ $pid }}) === null" class="text-gray-400">—</span>
                </td>
            @elseif ($rebajoAplicado !== null)
                <td>@if ($conRebajo)<span class="font-semibold text-red-600">− <x-dinero :monto="$rebajoAplicado['total']" /></span>@else <span class="text-gray-400">—</span> @endif</td>
                <td>@if ($conRebajo)<x-dinero :monto="$prestamo['monto'] - $rebajoAplicado['total']" class="font-semibold text-green-600" />@else <span class="text-gray-400">—</span> @endif</td>
            @endif
            <td><x-etiqueta catalogo="etapa" :valor="$prestamo['etapa']" /></td>
            <td>
                <x-acciones-fila>
                    <x-ui.button variant="outline" size="sm"
                        @click="$store.modal.abrir('cambiarEtapa', { nombre: {{ \Illuminate\Support\Js::from($prestamo['id']) }}, detalle: {{ \Illuminate\Support\Js::from($prestamo['cliente'] . ' · ' . $prestamo['banco']) }}, etapa: {{ \Illuminate\Support\Js::from($prestamo['etapa']) }} })">
                        Cambiar etapa
                    </x-ui.button>
                    <x-ui.button variant="outline" size="icon-sm" title="Historial"
                        @click="$store.modal.abrir('historialPrestamo', { nombre: {{ \Illuminate\Support\Js::from($prestamo['id']) }}, etapa: {{ \Illuminate\Support\Js::from($prestamo['etapa']) }}, fecha: {{ \Illuminate\Support\Js::from($prestamo['fecha']) }} })">
                        <x-svg.time class="size-4" />
                    </x-ui.button>
                </x-acciones-fila>
            </td>
        </x-tabla.fila>
    @empty
        <tr><td colspan="{{ count($columnas) }}"><x-vacio icono="credit-card" texto="Sin préstamos registrados." /></td></tr>
    @endforelse
</x-tabla>
