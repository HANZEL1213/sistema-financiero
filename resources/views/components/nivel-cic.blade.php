{{--
    Nivel del CIC según la SUGEF (Comportamiento de Pago Histórico).
    Uso: <x-nivel-cic :codigo="$registro['cic']" />            → cuadrito + "Bueno"
         <x-nivel-cic :codigo="$registro['cic']" riesgo />     → además la etiqueta de riesgo
    Niveles oficiales: 1 Bueno (bajo) · 2 Aceptable (medio) · 3 Deficiente (alto) · sin historial.
    Mientras los datos usen los códigos viejos: 0 se muestra como nivel 3 y 10 como sin historial.
--}}
@props(['codigo' => null, 'riesgo' => false, 'tamano' => 'md'])
@php
    $niveles = [
        '1' => ['numero' => '1', 'nombre' => 'Bueno',      'riesgo' => 'Bajo'],
        '2' => ['numero' => '2', 'nombre' => 'Aceptable',  'riesgo' => 'Medio'],
        '3' => ['numero' => '3', 'nombre' => 'Deficiente', 'riesgo' => 'Alto'],
        '0' => ['numero' => '3', 'nombre' => 'Deficiente', 'riesgo' => 'Alto'],   // código viejo
    ];
    $nivel = $niveles[(string) $codigo] ?? ['numero' => '—', 'nombre' => 'Sin historial', 'riesgo' => null];
    $suave = $nivel['riesgo']
        ? config('sistema.paleta.' . config('sistema.colores.nivel.' . $nivel['riesgo']) . '.suave')
        : 'bg-gray-100 text-gray-500 dark:bg-white/10';
    $cuadro = $tamano === 'sm' ? 'size-7 text-xs' : 'size-9 text-sm';
@endphp
<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-2']) }} title="Nivel CIC según la SUGEF">
    <span class="inline-flex {{ $cuadro }} shrink-0 items-center justify-center rounded-lg font-bold {{ $suave }}">{{ $nivel['numero'] }}</span>
    <span class="font-medium text-gray-800 dark:text-white/90">{{ $nivel['nombre'] }}</span>
    @if ($riesgo && $nivel['riesgo'])
        <x-etiqueta catalogo="nivel" :valor="$nivel['riesgo']" />
    @endif
</span>
