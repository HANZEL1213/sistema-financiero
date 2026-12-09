{{-- Pestaña: buró de crédito (CIC) --}}
<x-nota color="azul" class="mb-5">Los códigos CIC se administran en <b>Configuración → Códigos CIC</b>.</x-nota>

@if ($buro)
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
        <x-formulario.dato etiqueta="Código de sujeto CIC">
            <span class="inline-flex items-center gap-2">
                <span class="inline-flex size-7 items-center justify-center rounded-lg bg-gray-100 text-sm font-bold dark:bg-white/10">{{ $buro['cic'] }}</span>
                <x-etiqueta catalogo="nivel" :valor="$buro['nivel']" /> riesgo
            </span>
        </x-formulario.dato>
        <x-formulario.dato etiqueta="Referencias" :valor="$buro['positivas'] . ' positivas · ' . $buro['negativas'] . ' negativas'" />
        <x-formulario.dato etiqueta="Juicios" :valor="$buro['juicios'] ? $buro['juicios'] . ' juicio(s)' : 'Ninguno'" />
        <x-formulario.dato etiqueta="Entidades con deuda" :valor="$buro['entidades']" />
    </div>
@else
    <x-vacio icono="bar-chart" texto="Sin registro en el buró." />
@endif
