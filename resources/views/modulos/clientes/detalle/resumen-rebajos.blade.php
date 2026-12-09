{{-- Tarjeta lateral: resumen de rebajos --}}
<x-tarjeta titulo="Rebajos">
    @forelse ($rebajos as $rebajo)
        <div class="flex justify-between gap-2 border-b border-gray-100 py-2 text-sm last:border-0 dark:border-gray-800">
            <span class="text-gray-600 dark:text-gray-400">{{ $rebajo['acreedor'] }}</span>
            <x-dinero :monto="$rebajo['monto']" class="font-semibold text-gray-800 dark:text-white/90" />
        </div>
    @empty
        <p class="text-sm text-gray-500">Sin rebajos.</p>
    @endforelse

    @if (count($rebajos))
        <div class="mt-3 flex justify-between border-t-2 border-gray-200 pt-3 font-bold dark:border-gray-700">
            <span>Total rebajo</span>
            <span class="text-red-600">− <x-dinero :monto="$totalRebajos" /></span>
        </div>
        @if ($prestamoAprobado)
            <div class="mt-1 flex justify-between text-sm font-semibold">
                <span>Le queda ({{ $prestamoAprobado['id'] }})</span>
                <x-dinero :monto="$prestamoAprobado['monto'] - $totalRebajos" class="text-green-600" />
            </div>
        @else
            <p class="mt-1 text-xs text-gray-500">Se aplica al aprobarse el préstamo.</p>
        @endif
        <x-ui.button variant="outline" size="sm" class="mt-3 w-full" @click="$dispatch('ir-pestana', 'rebajos'); window.scrollTo({ top: 0, behavior: 'smooth' })">Ver / editar</x-ui.button>
    @endif
</x-tarjeta>
