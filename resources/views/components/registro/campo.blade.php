{{--
    Campo grande para el formulario del cliente (pensado para celular).
    Va dentro de x-data="registro(…)". Guarda en datos.<modelo>.
    Uso: <x-registro.campo modelo="nombre" etiqueta="Nombre" ejemplo="María" requerido />
    - tipo:    text | email | date | number
    - formato: cedula (1-2345-6789) | telefono (8888-8888) | colones (₡1.250.000)
--}}
@props(['modelo', 'etiqueta', 'tipo' => 'text', 'formato' => null, 'ejemplo' => null, 'ayuda' => null, 'requerido' => false])
@php
    // Qué hace el campo al escribir, según el formato
    $alEscribir = match ($formato) {
        'cedula'   => "cedula(\$event)",
        'telefono' => "telefono('{$modelo}', \$event)",
        'colones'  => "colones('{$modelo}', \$event)",
        default    => null,
    };
    $teclado = match ($formato) {
        'cedula', 'colones' => 'numeric',
        'telefono'          => 'tel',
        default             => $tipo === 'email' ? 'email' : null,
    };
@endphp
<div>
    <label for="campo-{{ $modelo }}" class="mb-2 block text-base font-medium text-gray-800">
        {{ $etiqueta }}
        @if ($requerido)<span class="text-red-500" aria-hidden="true">*</span><span class="sr-only">(obligatorio)</span>@endif
    </label>
    <div class="relative">
        @if ($formato === 'colones')
            <span class="pointer-events-none absolute start-4 top-1/2 -translate-y-1/2 text-lg text-gray-500">₡</span>
        @endif
        <input id="campo-{{ $modelo }}" type="{{ $formato ? 'text' : $tipo }}"
            @if ($alEscribir) :value="datos.{{ $modelo }}" @input="{{ $alEscribir }}"
            @else x-model.trim="datos.{{ $modelo }}" @endif
            @if ($teclado) inputmode="{{ $teclado }}" @endif
            placeholder="{{ $ejemplo }}"
            :class="errores.{{ $modelo }} ? 'border-red-400 bg-red-50' : 'border-gray-300 bg-white focus:border-brand-500'"
            {{ $attributes->merge(['class' => 'h-14 w-full rounded-xl border-2 px-4 text-lg text-gray-900 placeholder:text-gray-400 outline-hidden transition' . ($formato === 'colones' ? ' ps-9' : '')]) }}>
    </div>
    @if ($ayuda)<p class="mt-1.5 text-sm text-gray-500">{{ $ayuda }}</p>@endif
    <p x-show="errores.{{ $modelo }}" x-cloak class="mt-1.5 text-sm font-medium text-red-600" x-text="errores.{{ $modelo }}"></p>
</div>
