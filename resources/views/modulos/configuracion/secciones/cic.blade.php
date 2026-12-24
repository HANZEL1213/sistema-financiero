{{--
    Configuración: niveles CIC del buró (FIJOS, no se editan)
    -----------------------------------------------------------
    Los define la SUGEF, no el sistema: el Centro de Información Crediticia (CIC)
    clasifica a cada persona por su Comportamiento de Pago Histórico (CPH) de los
    últimos 48 meses en nivel 1 (bueno), 2 (aceptable) o 3 (deficiente).
    Por eso esta tabla es solo de consulta: sin botones de editar ni eliminar.
--}}
@php
    $nivelesCic = [
        ['codigo' => '1', 'cph' => 'CPH 1', 'nombre' => 'Bueno',          'riesgo' => 'Bajo',  'detalle' => 'Pagó a tiempo o con muy pocos días de atraso.'],
        ['codigo' => '2', 'cph' => 'CPH 2', 'nombre' => 'Aceptable',      'riesgo' => 'Medio', 'detalle' => 'Tuvo algunos atrasos en sus pagos.'],
        ['codigo' => '3', 'cph' => 'CPH 3', 'nombre' => 'Deficiente',     'riesgo' => 'Alto',  'detalle' => 'Atrasos graves o deudas en mora. Puede tardar años en mejorar.'],
        ['codigo' => '—', 'cph' => '—',     'nombre' => 'Sin historial',  'riesgo' => null,    'detalle' => 'No tiene créditos registrados en el CIC. La SUGEF lo trata como nivel 1.'],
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
            revisa cómo ha pagado la persona en los <b>últimos 48 meses (4 años)</b> y le asigna un nivel de
            <b>Comportamiento de Pago Histórico (CPH)</b>. Al registrar el buró de un cliente se elige uno de estos niveles.
        </x-nota>
    </div>

    <div class="mt-4">
        <x-tabla :columnas="['Nivel', 'Significado', 'Qué quiere decir', 'Nivel de riesgo']">
            @foreach ($nivelesCic as $nivel)
                <tr>
                    <td>
                        <div class="flex items-center gap-2">
                            <span class="inline-flex size-9 items-center justify-center rounded-lg text-sm font-bold {{ $nivel['riesgo'] ? config('sistema.paleta.' . config('sistema.colores.nivel.' . $nivel['riesgo']) . '.suave') : 'bg-gray-100 text-gray-500 dark:bg-white/10' }}">{{ $nivel['codigo'] }}</span>
                            <span class="text-xs text-gray-500">{{ $nivel['cph'] }}</span>
                        </div>
                    </td>
                    <td class="font-medium text-gray-800 dark:text-white/90">{{ $nivel['nombre'] }}</td>
                    <td class="!whitespace-normal text-sm text-gray-600 dark:text-gray-400">{{ $nivel['detalle'] }}</td>
                    <td class="text-right">
                        @if ($nivel['riesgo'])
                            <x-etiqueta catalogo="nivel" :valor="$nivel['riesgo']" />
                        @else
                            <span class="text-gray-400">—</span>
                        @endif
                    </td>
                </tr>
            @endforeach
        </x-tabla>
    </div>

    <p class="border-t border-gray-100 px-5 py-3 text-xs text-gray-500 dark:border-gray-800 dark:text-gray-400">
        Fuente: SUGEF, Centro de Información Crediticia (CIC). Si la SUGEF cambia su clasificación, esta tabla se actualiza en el sistema; no desde aquí.
    </p>
</x-tarjeta>
