{{-- Pestaña: rebajos (deudas o manchas que se descuentan del préstamo) --}}
<div class="mb-4 flex flex-wrap items-end justify-between gap-3">
    <div>
        <div class="text-xs font-medium uppercase tracking-wide text-gray-500">Total a rebajar</div>
        <x-dinero :monto="$totalRebajos" class="text-2xl font-bold text-red-600" />
    </div>
    <x-ui.button size="sm" @click="$store.modal.abrir('rebajo', { titulo: 'Agregar rebajo' })">
        <x-svg.plus class="size-4" /> Agregar rebajo
    </x-ui.button>
</div>

{{-- Lista de rebajos --}}
<div class="mb-5 space-y-3">
    @forelse ($rebajos as $rebajo)
        <div class="flex items-start gap-3 rounded-xl border border-gray-200 border-s-4 border-s-red-500 p-4 dark:border-gray-800 dark:border-s-red-500">
            <div class="min-w-0 flex-1">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <span class="font-semibold text-gray-800 dark:text-white/90">{{ $rebajo['acreedor'] }}</span>
                    <span class="font-bold text-red-600">− <x-dinero :monto="$rebajo['monto']" /></span>
                </div>
                <p class="mt-1 text-sm text-gray-600 dark:text-gray-400"><span class="font-medium text-gray-500">De qué es:</span> {{ $rebajo['motivo'] }}</p>
                <p class="mt-1 text-xs text-gray-400">Agregado {{ $rebajo['fecha'] }}</p>
            </div>
            <x-acciones-fila editar="rebajo" eliminar="eliminarRebajo" :datos="[
                'titulo' => 'Editar rebajo', 'acreedor' => $rebajo['acreedor'], 'monto' => $rebajo['monto'],
                'motivo' => $rebajo['motivo'], 'nombre' => $rebajo['acreedor'], 'detalle' => '₡' . number_format($rebajo['monto'], 0, ',', ' '),
            ]" />
        </div>
    @empty
        <x-vacio icono="check-circle" texto="Este cliente no tiene rebajos." />
    @endforelse
</div>

{{-- Cálculo automático contra el préstamo aprobado --}}
@if (count($rebajos))
    @include('modulos.clientes.partials.calculo-rebajos')
@endif
