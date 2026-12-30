{{--
    Configuración: niveles CIC del buró (tabla buro_rangos · SOLO LECTURA)
    -----------------------------------------------------------
    Los define la SUGEF, no el sistema: el Centro de Información Crediticia (CIC)
    calcula el puntaje del Comportamiento de Pago Histórico (CPH) de los últimos
    48 meses y lo ubica en nivel 1, 2 o 3. Los rangos de puntaje salen de la base;
    aquí solo se muestran (sin editar ni eliminar).
    El significado y el riesgo de cada nivel son los de la SUGEF (texto fijo).
--}}
@php
    $significado = [
        1 => ['nombre' => 'Bueno',      'riesgo' => 'Bajo',  'detalle' => 'Pagó a tiempo o con muy pocos días de atraso.'],
        2 => ['nombre' => 'Aceptable',  'riesgo' => 'Medio', 'detalle' => 'Tuvo algunos atrasos en sus pagos.'],
        3 => ['nombre' => 'Deficiente', 'riesgo' => 'Alto',  'detalle' => 'Atrasos graves o deudas en mora. Puede tardar años en mejorar.'],
    ];
@endphp

<x-tarjeta titulo="Niveles del CIC (SUGEF)" descripcion="Comportamiento de Pago Histórico (CPH) de los últimos 48 meses." :relleno="false">
    <x-slot:acciones>
        <span class="inline-flex items-center gap-1 rounded-full bg-gray-100 px-2.5 py-1 text-xs font-medium text-gray-600 dark:bg-white/10 dark:text-gray-300">
            <x-svg.key class="size-3.5" /> Fijo · no se edita
        </span>
    </x-slot:acciones>

    <div class="px-5 pt-4">
        <x-nota color="azul">
            Estos niveles los define la <b>SUGEF</b>, no el sistema. El Centro de Información Crediticia (CIC)
            revisa cómo ha pagado la persona en los <b>últimos 48 meses (4 años)</b> y le da un <b>puntaje CPH</b>;
            según el puntaje queda en nivel 1, 2 o 3. Al registrar el buró de un cliente se usa este puntaje.
        </x-nota>
    </div>

    <div class="mt-4">
        <x-tabla :columnas="['Nivel', 'Significado', 'Puntaje SUGEF', 'Qué quiere decir', 'Nivel de riesgo']">
            @forelse ($nivelesCic as $rango)
                @php $info = $significado[$rango['nivel']] ?? ['nombre' => $rango['nombre'], 'riesgo' => null, 'detalle' => '']; @endphp
                <tr>
                    <td>
                        <div class="flex items-center gap-2">
                            <span class="inline-flex size-9 items-center justify-center rounded-lg text-sm font-bold {{ config('sistema.paleta.' . $rango['colorEtiqueta'] . '.suave') }}">{{ $rango['nivel'] }}</span>
                            <span class="text-xs text-gray-500">CPH {{ $rango['nivel'] }}</span>
                        </div>
                    </td>
                    <td class="font-medium text-gray-800 dark:text-white/90">{{ $info['nombre'] }}</td>
                    <td class="font-mono text-sm">
                        @if ($rango['puntajeDesde'] === null)
                            Hasta {{ $rango['puntajeHasta'] }}
                        @else
                            Más de {{ $rango['puntajeDesde'] }} y hasta {{ $rango['puntajeHasta'] }}
                        @endif
                    </td>
                    <td class="!whitespace-normal text-sm text-gray-600 dark:text-gray-400">{{ $info['detalle'] }}</td>
                    <td class="text-right">
                        @if ($info['riesgo'])
                            <x-etiqueta catalogo="nivel" :valor="$info['riesgo']" />
                        @else
                            <span class="text-gray-400">—</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="5"><x-vacio icono="bar-chart" texto="No hay niveles cargados en la base (tabla buro_rangos)." /></td></tr>
            @endforelse
            {{-- Sin historial: según la base, puntaje 0.00, que cae en el nivel 1 --}}
            <tr>
                <td>
                    <div class="flex items-center gap-2">
                        <span class="inline-flex size-9 items-center justify-center rounded-lg bg-gray-100 text-sm font-bold text-gray-500 dark:bg-white/10">—</span>
                        <span class="text-xs text-gray-500">—</span>
                    </div>
                </td>
                <td class="font-medium text-gray-800 dark:text-white/90">Sin historial</td>
                <td class="font-mono text-sm">0.00</td>
                <td class="!whitespace-normal text-sm text-gray-600 dark:text-gray-400">No tiene créditos registrados en el CIC. Cuenta como nivel 1.</td>
                <td class="text-right"><span class="text-gray-400">—</span></td>
            </tr>
        </x-tabla>
    </div>

    <p class="border-t border-gray-100 px-5 py-3 text-xs text-gray-500 dark:border-gray-800 dark:text-gray-400">
        Fuente: SUGEF, Centro de Información Crediticia (CIC). Los rangos de puntaje están guardados en la base (tabla buro_rangos).
    </p>
</x-tarjeta>
