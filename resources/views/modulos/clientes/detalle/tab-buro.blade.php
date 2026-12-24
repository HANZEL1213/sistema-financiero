{{-- Pestaña: buró de crédito (CIC) --}}
<x-nota color="azul" class="mb-5">El nivel CIC lo define la <b>SUGEF</b> (1 bueno, 2 aceptable, 3 deficiente). Ver <b>Configuración → Niveles CIC (SUGEF)</b>.</x-nota>

@if ($buro)
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
        <x-formulario.dato etiqueta="Nivel CIC (SUGEF)">
            <x-nivel-cic :codigo="$buro['cic']" riesgo tamano="sm" />
        </x-formulario.dato>
        <x-formulario.dato etiqueta="Referencias" :valor="$buro['positivas'] . ' positivas · ' . $buro['negativas'] . ' negativas'" />
        <x-formulario.dato etiqueta="Juicios" :valor="$buro['juicios'] ? $buro['juicios'] . ' juicio(s)' : 'Ninguno'" />
        <x-formulario.dato etiqueta="Entidades con deuda" :valor="$buro['entidades']" />
    </div>
@else
    <x-vacio icono="bar-chart" texto="Sin registro en el buró." />
@endif
