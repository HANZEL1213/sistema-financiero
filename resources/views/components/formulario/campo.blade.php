{{--
    Campo de texto con su etiqueta.
    Uso: <x-formulario.campo etiqueta="Nombre" nombre="nombre" requerido placeholder="María" />
    tipo: text | email | number | password | date | tel …
--}}
@props(['etiqueta' => null, 'nombre' => null, 'tipo' => 'text', 'valor' => null, 'requerido' => false, 'ayuda' => null])
<div>
    @if ($etiqueta)
        <x-ui.label :for="$nombre" class="mb-1.5">{{ $etiqueta }} @if ($requerido)<span class="text-red-500">*</span>@endif</x-ui.label>
    @endif
    <x-ui.input :type="$tipo" :id="$nombre" :name="$nombre" :value="$valor" {{ $attributes }} />
    @if ($ayuda)<p class="mt-1 text-xs text-gray-500 dark:text-gray-400">{{ $ayuda }}</p>@endif
</div>
