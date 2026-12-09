{{-- Línea de tiempo de actividad reciente --}}
<x-tarjeta titulo="Actividad reciente">
    <x-slot:acciones>
        <a href="{{ route('clientes.index') }}" class="text-xs font-medium text-brand-500 hover:underline">Ver todo</a>
    </x-slot:acciones>

    <ol class="relative space-y-4 border-s border-gray-200 ps-5 dark:border-gray-800">
        @foreach ($panel['actividad'] as $evento)
            <li class="relative">
                <span class="absolute -start-[26px] top-1 size-2.5 rounded-full ring-4 ring-white dark:ring-gray-900 {{ config('sistema.paleta.' . $evento['color'] . '.punto') }}"></span>
                <p class="text-sm text-gray-700 dark:text-gray-300 [&_b]:font-semibold [&_b]:text-gray-800 dark:[&_b]:text-white/90">{!! $evento['texto'] !!}</p>
                <span class="text-xs text-gray-400">{{ $evento['hace'] }}</span>
            </li>
        @endforeach
    </ol>
</x-tarjeta>
