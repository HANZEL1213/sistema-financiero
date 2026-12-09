{{--
    Lista desplegable grande para el formulario del cliente.
    Uso: <x-registro.selector modelo="provincia" etiqueta="Provincia" :opciones="$opciones['provincias']" requerido />
--}}
@props(['modelo', 'etiqueta', 'opciones' => [], 'requerido' => false])
<div>
    <label for="campo-{{ $modelo }}" class="mb-2 block text-base font-medium text-gray-800">
        {{ $etiqueta }}
        @if ($requerido)<span class="text-red-500" aria-hidden="true">*</span><span class="sr-only">(obligatorio)</span>@endif
    </label>
    <select id="campo-{{ $modelo }}" x-model="datos.{{ $modelo }}"
        :class="errores.{{ $modelo }} ? 'border-red-400 bg-red-50' : 'border-gray-300 bg-white focus:border-brand-500'"
        class="h-14 w-full rounded-xl border-2 px-4 text-lg text-gray-900 outline-hidden">
        <option value="">Seleccione…</option>
        @foreach ($opciones as $opcion)
            <option value="{{ $opcion }}">{{ $opcion }}</option>
        @endforeach
    </select>
    <p x-show="errores.{{ $modelo }}" x-cloak class="mt-1.5 text-sm font-medium text-red-600" x-text="errores.{{ $modelo }}"></p>
</div>
