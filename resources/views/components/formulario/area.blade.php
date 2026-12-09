{{--
    Área de texto con su etiqueta.
    Uso: <x-formulario.area etiqueta="Motivo" nombre="motivo" filas="3" placeholder="…" />
--}}
@props(['etiqueta' => null, 'nombre' => null, 'filas' => 3, 'valor' => null, 'requerido' => false])
<div>
    @if ($etiqueta)
        <x-ui.label :for="$nombre" class="mb-1.5">{{ $etiqueta }} @if ($requerido)<span class="text-red-500">*</span>@endif</x-ui.label>
    @endif
    <x-ui.textarea :id="$nombre" :name="$nombre" :rows="$filas" {{ $attributes }}>{{ $valor }}</x-ui.textarea>
</div>
