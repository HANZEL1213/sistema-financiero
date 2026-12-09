{{--
    Tarjeta de una carpeta del cliente.
    Necesita $cliente y $carpeta.
--}}
<a href="{{ route('carpetas.show', [$cliente['id'], $carpeta['id']]) }}"
   class="block rounded-xl border border-gray-200 p-4 transition hover:-translate-y-0.5 hover:border-brand-300 hover:shadow-theme-md dark:border-gray-800">
    <div class="mb-3 flex items-center gap-3">
        <span class="flex size-10 items-center justify-center rounded-xl bg-brand-500 text-xs font-bold text-white">
            {{ $carpeta['banco'] ? mb_strtoupper(mb_substr($carpeta['banco'], 0, 3)) : '📁' }}
        </span>
        <div class="min-w-0">
            <div class="truncate font-semibold text-gray-800 dark:text-white/90">{{ $carpeta['nombre'] }}</div>
            <div class="text-xs text-gray-500">{{ $carpeta['banco'] ?: 'Carpeta libre' }}</div>
        </div>
        <x-etiqueta catalogo="etapa" :valor="$carpeta['etapa']" class="ms-auto" />
    </div>
    <div class="text-sm text-gray-600 dark:text-gray-400">Monto: <b class="text-gray-800 dark:text-white/90">{{ $carpeta['monto'] }}</b></div>
    <div class="mt-3 flex justify-between border-t border-gray-100 pt-3 text-xs text-gray-500 dark:border-gray-800">
        <span class="inline-flex items-center gap-1"><x-svg.file class="size-4" /> {{ $carpeta['documentos'] }} documentos</span>
        <span>{{ $carpeta['actualizado'] }}</span>
    </div>
</a>
