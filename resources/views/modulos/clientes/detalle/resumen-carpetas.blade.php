{{-- Tarjeta lateral: resumen de carpetas --}}
<x-tarjeta titulo="Resumen de carpetas">
    @forelse ($carpetas as $carpeta)
        <a href="{{ route('carpetas.show', [$cliente['id'], $carpeta['id']]) }}"
           class="flex justify-between gap-2 border-b border-gray-100 py-2 text-sm last:border-0 hover:text-brand-500 dark:border-gray-800">
            <span>{{ $carpeta['nombre'] }}</span>
            <b>{{ $carpeta['documentos'] }} docs</b>
        </a>
    @empty
        <p class="text-sm text-gray-500">Sin carpetas.</p>
    @endforelse
</x-tarjeta>
