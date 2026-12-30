{{--
    Configuración: valores del sistema (tabla configuracion)
    -----------------------------------------------------------
    Números que el sistema usa sin reprogramar: días de los pendientes, horas de la
    alerta de inactividad, reglas de bloqueo del login y la meta mensual del dashboard.
    Solo se edita el valor (modal "valorSistema"); las claves las define la base.
--}}
<x-tarjeta titulo="Valores del sistema" descripcion="Números que el sistema usa para avisos, el acceso y el dashboard." :relleno="false">
    <div class="p-5 pb-0">
        <x-nota color="azul">
            Cada valor lo usa el sistema directamente: por ejemplo, <b>a los cuántos días</b> aparece un pendiente
            o <b>cuántos intentos</b> se permiten al iniciar sesión. Aquí solo se cambia el número;
            no se agregan ni se borran valores. Cada cambio queda en la bitácora.
        </x-nota>
    </div>

    @forelse ($valoresSistema as $grupo => $filas)
        <h3 class="px-5 pt-5 text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">{{ $grupo }}</h3>
        <x-tabla :columnas="['Qué controla', 'Valor', 'Último cambio', 'Acciones']">
            @foreach ($filas as $fila)
                <tr>
                    <td class="!whitespace-normal">
                        <p class="font-medium text-gray-800 dark:text-white/90">{{ $fila['descripcion'] ?: $fila['clave'] }}</p>
                        <p class="font-mono text-xs text-gray-400">{{ $fila['clave'] }}</p>
                    </td>
                    <td class="font-semibold text-gray-800 dark:text-white/90">{{ $fila['valorPantalla'] }}</td>
                    <td class="text-xs text-gray-500 dark:text-gray-400">
                        {{ $fila['actualizadoEn'] ?? '—' }}
                        @if ($fila['actualizadoPor'])
                            <span class="block">por {{ $fila['actualizadoPor'] }}</span>
                        @endif
                    </td>
                    <td><x-acciones-fila editar="valorSistema" :datos="$fila['formulario']" /></td>
                </tr>
            @endforeach
        </x-tabla>
    @empty
        <div class="p-5"><x-vacio icono="gear" texto="No hay valores cargados en la base (tabla configuracion)." /></div>
    @endforelse
</x-tarjeta>
