{{-- Fotos de la cédula que subió el cliente --}}
<x-tarjeta titulo="Fotos de la cédula" descripcion="Toque una foto para verla en grande.">
    <div class="grid grid-cols-2 gap-3 xl:grid-cols-1">
        @foreach (['frente' => 'Frente', 'reverso' => 'Atrás'] as $lado => $texto)
            <div>
                <div class="mb-1.5 text-xs font-medium text-gray-500 dark:text-gray-400">{{ $texto }}</div>
                @if ($s['fotos'][$lado])
                    <a href="{{ asset($s['fotos'][$lado]) }}" target="_blank" class="block overflow-hidden rounded-xl border border-gray-200 dark:border-gray-800">
                        <img src="{{ asset($s['fotos'][$lado]) }}" alt="Cédula: {{ mb_strtolower($texto) }}" class="aspect-[856/540] w-full object-cover">
                    </a>
                @else
                    <label class="flex aspect-[856/540] cursor-pointer flex-col items-center justify-center gap-1 rounded-xl border-2 border-dashed border-red-300 bg-red-50 text-center text-sm text-red-600 dark:border-red-500/40 dark:bg-red-500/10">
                        <x-svg.upload class="size-6" />
                        <span class="font-medium">Falta esta foto</span>
                        <span class="text-xs">Subirla usted</span>
                        <input type="file" accept="image/*" class="sr-only">
                    </label>
                @endif
            </div>
        @endforeach
    </div>
</x-tarjeta>
