{{--
    Gráfico de la plantilla (ApexCharts). Cada tipo es un archivo de
    public/assets/js/chunks/<tipo>.js y recibe sus datos en "config".
    Se adapta solo al modo oscuro.

    Tipos disponibles:
      sistema-prestamos-por-mes    área     { categories: […], series: [{ name, data: […] }] }
      sistema-meta-mensual         medidor  { porcentaje: 82.5 }
      sistema-clientes-por-etapa   barras   { categories: […], data: […], colors: ['#465FFF', …] }
      sistema-prestamos-por-banco  barras horizontales { categories: […], data: […] }
      sistema-cartera              dona     { labels: […], series: […], colors: […] }

    Uso: <x-grafico tipo="sistema-cartera" :config="['labels' => …, 'series' => …, 'colors' => …]" />
--}}
@props(['tipo', 'config' => []])
<div {{ $attributes->merge(['class' => 'w-full']) }}
     data-dashboard-chart="{{ $tipo }}"
     data-config='@json($config)'></div>
