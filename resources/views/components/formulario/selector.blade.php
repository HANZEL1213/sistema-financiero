{{--
    Lista desplegable (select) con su etiqueta.
    Uso:
      <x-formulario.selector etiqueta="Etapa" nombre="etapa" :opciones="['Análisis', 'Aprobación']" valor="Análisis" />
      <x-formulario.selector x-model="filtros.etapa" vacio="Todas las etapas" :opciones="[…]" />
    - opciones: lista simple ['A', 'B'] o con claves ['valor' => 'Texto visible'].
    - vacio: agrega una primera opción vacía con ese texto.
--}}
@props(['etiqueta' => null, 'nombre' => null, 'opciones' => [], 'valor' => null, 'vacio' => null, 'requerido' => false])
@php $conClaves = ! array_is_list($opciones); @endphp
<div @class(['min-w-[170px]' => ! $etiqueta])>
    @if ($etiqueta)
        <x-ui.label :for="$nombre" class="mb-1.5">{{ $etiqueta }} @if ($requerido)<span class="text-red-500">*</span>@endif</x-ui.label>
    @endif
    <select id="{{ $nombre }}" name="{{ $nombre }}" {{ $attributes->merge(['class' => 'h-11 w-full rounded-[10px] border border-gray-300 bg-white px-4 pe-10 text-sm text-gray-800 shadow-theme-xs outline-hidden focus:border-brand-300 focus:ring-3 focus:ring-brand-500/20 disabled:bg-gray-100 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90']) }}>
        @if ($vacio !== null)<option value="">{{ $vacio }}</option>@endif
        @foreach ($opciones as $clave => $texto)
            @php $valorOpcion = $conClaves ? $clave : $texto; @endphp
            <option value="{{ $valorOpcion }}" @selected((string) $valor === (string) $valorOpcion)>{{ $texto }}</option>
        @endforeach
    </select>
</div>
