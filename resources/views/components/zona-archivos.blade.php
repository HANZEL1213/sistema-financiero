{{--
    Zona para subir archivos.
    - Sin "nombre" la subida es simulada (pantallas que aún no tienen backend).
    - Con "nombre" el archivo viaja en el formulario (que necesita enctype="multipart/form-data"),
      se avisa si pesa más de "maxMb" y es obligatorio salvo que "requerido"
      (expresión de Alpine) diga lo contrario.
    Uso: <x-zona-archivos nombre="archivo" accept=".pdf" :max-mb="10" ayuda="PDF · máx 10 MB" />
--}}
@props(['texto' => 'Arrastra archivos aquí o haz clic para subir', 'ayuda' => null, 'nombre' => null, 'accept' => null, 'maxMb' => 10, 'requerido' => 'true'])
<label x-data="{ elegido: '' }" {{ $attributes->merge(['class' => 'flex cursor-pointer flex-col items-center justify-center gap-2 rounded-2xl border-2 border-dashed border-gray-300 bg-gray-50 px-6 py-8 text-center text-sm text-gray-600 transition hover:border-brand-400 hover:bg-brand-50/50 dark:border-gray-700 dark:bg-white/[0.02] dark:text-gray-400']) }}>
    <span class="flex size-12 items-center justify-center rounded-full bg-white text-brand-500 shadow-theme-xs dark:bg-gray-800">
        <x-svg.upload class="size-6" />
    </span>
    <span class="font-medium" x-text="elegido || @js($texto)">{{ $texto }}</span>
    @if ($ayuda)<span class="text-xs text-gray-400">{{ $ayuda }}</span>@endif
    @if ($nombre)
        {{-- sr-only y no hidden: así el navegador puede avisar que falta el archivo.
             Al abrir otro modal (cambian los datos) se limpia la selección. --}}
        <input type="file" class="sr-only" name="{{ $nombre }}" accept="{{ $accept }}" x-bind:required="{{ $requerido }}"
            x-effect="$store.modal.datos; $el.value = ''; elegido = ''"
            @change="
                const archivo = $el.files[0];
                if (archivo && archivo.size > {{ (int) $maxMb }} * 1024 * 1024) {
                    $el.value = '';
                    elegido = '';
                    $store.aviso.mostrar('El archivo pesa más de {{ (int) $maxMb }} MB', 'advertencia');
                } else {
                    elegido = archivo ? archivo.name : '';
                }
            ">
    @else
        <input type="file" class="hidden" @change="$store.aviso.mostrar('Archivo listo para subir (demo)')">
    @endif
</label>
