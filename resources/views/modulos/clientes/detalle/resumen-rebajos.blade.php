{{-- Tarjeta lateral: resumen de rebajos y a qué préstamo se aplica cada uno ($store.rebajos) --}}
<x-tarjeta titulo="Rebajos">
    @forelse ($rebajos as $rebajo)
        @php $rid = \Illuminate\Support\Js::from($rebajo['id']); @endphp
        <div class="border-b border-gray-100 py-2 text-sm last:border-0 dark:border-gray-800">
            <div class="flex justify-between gap-2">
                <span class="text-gray-600 dark:text-gray-400">{{ $rebajo['acreedor'] }}</span>
                <x-dinero :monto="$rebajo['monto']" class="font-semibold text-gray-800 dark:text-white/90" />
            </div>
            <span class="mt-1 inline-block rounded-full px-2 py-0.5 text-xs font-medium"
                  :class="{{ \Illuminate\Support\Js::from($coloresSuaves) }}[$store.rebajos.estado({{ $rid }}).color]"
                  x-text="$store.rebajos.estado({{ $rid }}).texto"></span>
        </div>
    @empty
        <p class="text-sm text-gray-500">Sin rebajos.</p>
    @endforelse

    @if (count($rebajos))
        <div class="mt-3 flex justify-between border-t-2 border-gray-200 pt-3 font-bold dark:border-gray-700">
            <span>Total rebajo</span>
            <span class="text-red-600">− <x-dinero :monto="$totalRebajos" /></span>
        </div>
        <x-ui.button variant="outline" size="sm" class="mt-3 w-full" @click="$dispatch('ir-pestana', 'rebajos'); window.scrollTo({ top: 0, behavior: 'smooth' })">Ver / editar</x-ui.button>
    @endif
</x-tarjeta>
