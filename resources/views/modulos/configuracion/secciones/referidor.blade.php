{{--
    Configuración: tipos de referidor (FIJOS, solo lectura)
    -----------------------------------------------------------
    No tienen tabla propia: la base los define con una columna por tipo en la tabla
    clientes (referidor_usuario_id, referidor_cliente_id, referidor_externo_id), y un
    cliente solo puede tener uno. Las comisiones usan los mismos tres tipos.
    Los conteos salen de la base (ConfiguracionController@tiposReferidor).
--}}
<x-tarjeta titulo="Tipos de referidor" descripcion="Quién puede recomendar un cliente." :relleno="false">
    <x-slot:acciones>
        <span class="inline-flex items-center gap-1 rounded-full bg-gray-100 px-2.5 py-1 text-xs font-medium text-gray-600 dark:bg-white/10 dark:text-gray-300">
            <x-svg.key class="size-3.5" /> Fijo · no se edita
        </span>
    </x-slot:acciones>

    <div class="px-5 pt-4">
        <x-nota color="azul">
            Estos tipos los define la <b>estructura de la base</b>: cada cliente guarda quién lo refirió en una
            columna según el tipo, y solo puede tener <b>uno</b>. Por eso no se agregan ni se editan desde aquí.
        </x-nota>
    </div>

    <div class="mt-4">
        <x-tabla :columnas="['Tipo', '¿Inicia sesión?', 'Quién puede ser', 'Clientes referidos']">
            @foreach ($tiposReferidor as $tipo)
                <tr>
                    <td>
                        <x-etiqueta :color="$tipo['color']">{{ $tipo['tipo'] }}</x-etiqueta>
                        <p class="mt-1 font-mono text-xs text-gray-400">{{ $tipo['columna'] }}</p>
                    </td>
                    <td><x-etiqueta :color="$tipo['cuenta'] ? 'verde' : 'gris'" :punto="false">{{ $tipo['cuenta'] ? 'Sí' : 'No' }}</x-etiqueta></td>
                    <td class="!whitespace-normal text-sm text-gray-600 dark:text-gray-400">
                        {{ $tipo['descripcion'] }}
                        @if ($tipo['externos'] !== null)
                            <span class="mt-1 block text-xs text-gray-500">{{ $tipo['externos'] }} {{ $tipo['externos'] === 1 ? 'persona registrada' : 'personas registradas' }} (activas)</span>
                        @endif
                    </td>
                    <td class="font-semibold text-gray-800 dark:text-white/90">{{ $tipo['clientes'] }}</td>
                </tr>
            @endforeach
        </x-tabla>
    </div>

    <p class="border-t border-gray-100 px-5 py-3 text-xs text-gray-500 dark:border-gray-800 dark:text-gray-400">
        Fuente: tabla clientes (columnas referidor_*) y tabla referidores_externos.
    </p>
</x-tarjeta>
