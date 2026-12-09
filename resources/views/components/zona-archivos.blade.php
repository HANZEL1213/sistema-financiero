{{--
    Zona para subir archivos (simulada en el frontend).
    Uso: <x-zona-archivos texto="Arrastra archivos aquí o haz clic para subir" ayuda="PDF o DOCX · máx 10 MB" />
--}}
@props(['texto' => 'Arrastra archivos aquí o haz clic para subir', 'ayuda' => null])
<label {{ $attributes->merge(['class' => 'flex cursor-pointer flex-col items-center justify-center gap-2 rounded-2xl border-2 border-dashed border-gray-300 bg-gray-50 px-6 py-8 text-center text-sm text-gray-600 transition hover:border-brand-400 hover:bg-brand-50/50 dark:border-gray-700 dark:bg-white/[0.02] dark:text-gray-400']) }}>
    <span class="flex size-12 items-center justify-center rounded-full bg-white text-brand-500 shadow-theme-xs dark:bg-gray-800">
        <x-svg.upload class="size-6" />
    </span>
    <span class="font-medium">{{ $texto }}</span>
    @if ($ayuda)<span class="text-xs text-gray-400">{{ $ayuda }}</span>@endif
    <input type="file" class="hidden" @change="$store.aviso.mostrar('Archivo listo para subir (demo)')">
</label>
