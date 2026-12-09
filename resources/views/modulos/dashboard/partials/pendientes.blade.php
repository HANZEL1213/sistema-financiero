{{-- Lista de pendientes del día --}}
<x-tarjeta titulo="Pendientes de hoy" class="h-full">
    <x-slot:acciones><x-etiqueta color="ambar">{{ count($panel['pendientes']) }} tareas</x-etiqueta></x-slot:acciones>

    <ul class="space-y-3">
        @foreach ($panel['pendientes'] as $pendiente)
            <li class="flex items-center gap-3 rounded-xl border border-gray-100 p-3 dark:border-gray-800">
                <span class="flex size-9 shrink-0 items-center justify-center rounded-lg {{ config('sistema.paleta.' . $pendiente['color'] . '.suave') }}">
                    <x-dynamic-component :component="'svg.' . $pendiente['icono']" class="size-5" />
                </span>
                <div class="min-w-0 flex-1">
                    <div class="truncate text-sm font-medium text-gray-800 dark:text-white/90">{{ $pendiente['titulo'] }}</div>
                    <div class="text-xs text-gray-500 dark:text-gray-400">{{ $pendiente['detalle'] }}</div>
                </div>
                <x-etiqueta :color="$pendiente['color']" :punto="false">{{ $pendiente['accion'] }}</x-etiqueta>
            </li>
        @endforeach
    </ul>
</x-tarjeta>
