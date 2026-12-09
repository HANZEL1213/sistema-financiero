{{--
    Cuadro de texto de varias líneas (direcciones, señas).
    Uso: <x-registro.area modelo="direccion" etiqueta="Dirección exacta" ejemplo="…" requerido />
--}}
@props(['modelo', 'etiqueta', 'ejemplo' => null, 'ayuda' => null, 'requerido' => false])
<div>
    <label for="campo-{{ $modelo }}" class="mb-2 block text-base font-medium text-gray-800">
        {{ $etiqueta }}
        @if ($requerido)<span class="text-red-500" aria-hidden="true">*</span><span class="sr-only">(obligatorio)</span>@endif
    </label>
    <textarea id="campo-{{ $modelo }}" rows="3" x-model.trim="datos.{{ $modelo }}" placeholder="{{ $ejemplo }}"
        :class="errores.{{ $modelo }} ? 'border-red-400 bg-red-50' : 'border-gray-300 bg-white focus:border-brand-500'"
        class="w-full rounded-xl border-2 px-4 py-3 text-lg text-gray-900 placeholder:text-gray-400 outline-hidden"></textarea>
    @if ($ayuda)<p class="mt-1.5 text-sm text-gray-500">{{ $ayuda }}</p>@endif
    <p x-show="errores.{{ $modelo }}" x-cloak class="mt-1.5 text-sm font-medium text-red-600" x-text="errores.{{ $modelo }}"></p>
</div>
