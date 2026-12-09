{{--
    Desglose automático: monto aprobado − rebajos = lo que le queda al cliente.
    Necesita $rebajos, $totalRebajos y $prestamoAprobado (ver clientes/show).
--}}
@if ($prestamoAprobado)
    @php $neto = $prestamoAprobado['monto'] - $totalRebajos; @endphp
    <div class="rounded-xl border border-gray-200 bg-gray-50 p-4 dark:border-gray-800 dark:bg-white/[0.02]">
        <h4 class="text-sm font-semibold text-gray-800 dark:text-white/90">🧮 Rebajo aplicado al préstamo {{ $prestamoAprobado['id'] }}</h4>
        <p class="mb-3 text-xs text-gray-500">{{ $prestamoAprobado['banco'] }} · aprobado {{ $prestamoAprobado['fecha'] }}</p>

        <div class="divide-y divide-gray-200 text-sm dark:divide-gray-800">
            <div class="flex justify-between py-2"><span>Monto aprobado</span><x-dinero :monto="$prestamoAprobado['monto']" /></div>
            @foreach ($rebajos as $rebajo)
                <div class="flex justify-between py-2">
                    <span>− {{ $rebajo['acreedor'] }}</span>
                    <span class="font-medium text-red-600">− <x-dinero :monto="$rebajo['monto']" /></span>
                </div>
            @endforeach
        </div>
        <div class="mt-1 flex justify-between border-t-2 border-gray-800 pt-3 text-base font-bold dark:border-gray-300">
            <span>Le queda al cliente</span>
            <x-dinero :monto="$neto" :class="$neto >= 0 ? 'text-green-600' : 'text-red-600'" />
        </div>
        @if ($neto < 0)
            <x-nota color="ambar" class="mt-3">⚠️ Los rebajos superan el monto aprobado.</x-nota>
        @endif
    </div>
@else
    <x-nota color="azul">
        <b>⏳ Esperando aprobación.</b> Cuando se apruebe el préstamo, se le rebajan
        <b><x-dinero :monto="$totalRebajos" /></b> automáticamente.
    </x-nota>
@endif
