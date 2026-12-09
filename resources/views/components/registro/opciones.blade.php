{{--
    Botones grandes para elegir una opción (en vez de una lista).
    Ideal para Sí / No en celular.
    Uso: <x-registro.opciones modelo="casaPropia" etiqueta="¿Tiene casa propia?" :opciones="['Sí', 'No']" requerido />
--}}
@props(['modelo', 'etiqueta', 'opciones' => ['Sí', 'No'], 'requerido' => false])
<div role="radiogroup" aria-label="{{ $etiqueta }}">
    <div class="mb-2 text-base font-medium text-gray-800">
        {{ $etiqueta }}
        @if ($requerido)<span class="text-red-500" aria-hidden="true">*</span><span class="sr-only">(obligatorio)</span>@endif
    </div>
    <div @class(['grid gap-3', 'grid-cols-2' => count($opciones) === 2, 'grid-cols-1 sm:grid-cols-3' => count($opciones) !== 2])>
        @foreach ($opciones as $opcion)
            <button type="button" role="radio" @click="datos.{{ $modelo }} = @js($opcion)"
                :aria-checked="datos.{{ $modelo }} === @js($opcion)"
                :class="datos.{{ $modelo }} === @js($opcion)
                    ? 'border-brand-500 bg-brand-50 text-brand-700'
                    : (errores.{{ $modelo }} ? 'border-red-400 bg-red-50 text-gray-800' : 'border-gray-300 bg-white text-gray-800')"
                class="flex h-14 items-center justify-center gap-2 rounded-xl border-2 px-4 text-lg font-medium transition">
                <span x-show="datos.{{ $modelo }} === @js($opcion)">✓</span> {{ $opcion }}
            </button>
        @endforeach
    </div>
    <p x-show="errores.{{ $modelo }}" x-cloak class="mt-1.5 text-sm font-medium text-red-600" x-text="errores.{{ $modelo }}"></p>
</div>
