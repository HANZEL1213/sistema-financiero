{{--
    Tabla con estilo del sistema.
    Uso:
      <x-tabla :columnas="['Cliente', 'Cédula', 'Etapa', 'Acciones']" filtrable vacio="No se encontraron clientes">
          <x-tabla.fila …> <td>…</td> </x-tabla.fila>
      </x-tabla>
    - La última columna se alinea a la derecha (para los botones de acción).
    - ancho: ancho mínimo antes de que aparezca la barra horizontal (por defecto 720px).
    - "filtrable" muestra el mensaje de vacío cuando los filtros no encuentran nada
      (solo funciona dentro de x-data="tablaFiltrable()").
--}}
@props(['columnas' => [], 'filtrable' => false, 'vacio' => 'No se encontraron resultados', 'ancho' => 'min-w-[720px]'])
<div class="overflow-x-auto">
    <table {{ $attributes->merge(['class' => 'w-full text-left text-sm ' . $ancho]) }}>
        <thead>
            <tr class="border-b border-gray-100 bg-gray-50/70 dark:border-gray-800 dark:bg-white/[0.02]">
                @foreach ($columnas as $columna)
                    <th @class([
                        'px-5 py-3 text-xs font-medium uppercase tracking-wide text-gray-500 dark:text-gray-400',
                        'text-right' => $loop->last && count($columnas) > 1,
                    ])>{{ $columna }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100 dark:divide-gray-800 [&_td]:whitespace-nowrap [&_td]:px-5 [&_td]:py-3.5 [&_td]:text-gray-700 dark:[&_td]:text-gray-300">
            {{ $slot }}
        </tbody>
    </table>
</div>
@if ($filtrable)
    <div x-show="cantidad === 0" x-cloak>
        <x-vacio icono="search" :texto="$vacio" />
    </div>
@endif
