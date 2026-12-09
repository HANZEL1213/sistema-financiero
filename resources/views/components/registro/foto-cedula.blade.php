{{--
    Tarjeta para tomar o subir la foto de un lado de la cédula.
    Uso: <x-registro.foto-cedula lado="frente" titulo="Frente de la cédula" ejemplo="assets/images/demo/cedula-frente.svg" />
--}}
@props(['lado', 'titulo', 'ejemplo'])
<div class="rounded-2xl border-2 bg-white p-4"
     :class="fotos.{{ $lado }} ? 'border-green-400' : (errores.foto_{{ $lado }} ? 'border-red-400' : 'border-gray-200')">
    <div class="mb-3 flex items-center justify-between gap-2">
        <h3 class="text-lg font-semibold text-gray-900">{{ $titulo }}</h3>
        <span x-show="fotos.{{ $lado }}" x-cloak class="shrink-0 whitespace-nowrap rounded-full bg-green-100 px-3 py-1 text-sm font-semibold text-green-700">✓ Lista</span>
    </div>

    {{-- Vista previa (o imagen de ejemplo si todavía no hay foto) --}}
    <div class="relative mb-4 overflow-hidden rounded-xl bg-gray-100">
        <img x-show="fotos.{{ $lado }}" x-cloak :src="fotos.{{ $lado }}" alt="Foto: {{ mb_strtolower($titulo) }}" class="aspect-[856/540] w-full object-cover">
        <div x-show="!fotos.{{ $lado }}">
            <img src="{{ asset($ejemplo) }}" alt="Ejemplo: {{ mb_strtolower($titulo) }}" class="aspect-[856/540] w-full object-cover opacity-60">
            <span class="absolute bottom-2 end-2 rounded-md bg-white/90 px-2 py-0.5 text-xs font-medium text-gray-600">Así debe verse</span>
        </div>
    </div>

    <div class="grid gap-3">
        <label class="flex h-14 cursor-pointer items-center justify-center gap-2 rounded-xl bg-brand-500 px-4 text-lg font-semibold text-white active:bg-brand-600">
            <x-svg.camera class="size-6" />
            <span x-text="fotos.{{ $lado }} ? 'Tomar otra foto' : 'Tomar foto'"></span>
            <input type="file" accept="image/*" capture="environment" class="sr-only" @change="ponerFoto('{{ $lado }}', $event)">
        </label>
        <label class="flex h-12 cursor-pointer items-center justify-center gap-2 rounded-xl border-2 border-gray-300 bg-white px-4 text-base font-medium text-gray-700">
            <x-svg.upload class="size-5" /> Elegir de la galería
            <input type="file" accept="image/*" class="sr-only" @change="ponerFoto('{{ $lado }}', $event)">
        </label>
    </div>
    <p x-show="errores.foto_{{ $lado }}" x-cloak class="mt-2 text-sm font-medium text-red-600" x-text="errores.foto_{{ $lado }}"></p>
</div>
