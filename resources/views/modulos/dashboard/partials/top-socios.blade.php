{{-- Socios con más comisión --}}
<x-tarjeta titulo="Top socios">
    <ul class="space-y-3">
        @foreach (collect($socios)->sortByDesc('comision') as $socio)
            <li class="flex items-center gap-3">
                <span class="w-4 text-sm font-bold text-gray-400">{{ $loop->iteration }}</span>
                <x-avatar :nombre="$socio['nombre']" color="morado" />
                <div class="min-w-0 flex-1">
                    <div class="truncate text-sm font-medium text-gray-800 dark:text-white/90">{{ $socio['nombre'] }}</div>
                    <div class="text-xs text-gray-500">{{ $socio['clientes'] }} clientes asignados</div>
                </div>
                <x-dinero :monto="$socio['comision']" class="text-sm font-semibold text-gray-800 dark:text-white/90" />
            </li>
        @endforeach
    </ul>
</x-tarjeta>
