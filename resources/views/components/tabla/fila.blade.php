{{--
    Fila de tabla que responde a los filtros.
    Uso:
      <x-tabla.fila buscar="maría gonzález 1-1234-5678" :datos="['etapa' => 'Aprobado']" :enlace="route('clientes.show', 'CL-0001')">
          <td>…</td>
      </x-tabla.fila>
    - buscar: texto donde busca el cuadro de búsqueda.
    - datos:  valores que comparan los selectores de filtro (data-etapa, data-socio…).
    - enlace: si se indica, al hacer clic en la fila se abre esa página.
    - filtrable: ponlo en false si la tabla no está dentro de tablaFiltrable().
--}}
@props(['buscar' => '', 'datos' => [], 'enlace' => null, 'filtrable' => true])
<tr data-fila
    data-buscar="{{ mb_strtolower($buscar) }}"
    @foreach ($datos as $clave => $valor) data-{{ $clave }}="{{ is_array($valor) ? implode('|', $valor) : $valor }}" @endforeach
    @if ($filtrable) x-show="visible($el)" @endif
    @if ($enlace) @click="window.location = '{{ $enlace }}'" @endif
    {{ $attributes->class(['transition-colors hover:bg-gray-50 dark:hover:bg-white/[0.02]', 'cursor-pointer' => $enlace]) }}>
    {{ $slot }}
</tr>
