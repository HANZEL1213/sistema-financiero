{{--
    Barra de búsqueda y filtros de un listado.
    Va dentro de x-data="tablaFiltrable({ … })". El cuadro de búsqueda usa "filtros.q".
    Uso:
      <x-filtros buscar="Buscar por nombre o cédula…">
          <x-formulario.selector x-model="filtros.etapa" vacio="Todas las etapas" :opciones="[…]" />
      </x-filtros>
--}}
@props(['buscar' => 'Buscar…'])
<div {{ $attributes->merge(['class' => 'mb-4 flex flex-wrap items-center gap-3 rounded-2xl border border-gray-200 bg-white p-3 dark:border-gray-800 dark:bg-white/[0.03]']) }}>
    <div class="relative min-w-[220px] flex-1">
        <x-svg.search class="pointer-events-none absolute start-3.5 top-1/2 size-5 -translate-y-1/2 text-gray-400" />
        <x-ui.input type="search" x-model="filtros.q" placeholder="{{ $buscar }}" class="ps-11" />
    </div>
    {{ $slot }}
    <x-ui.button variant="outline" size="sm" class="h-11" @click="limpiar()">Limpiar</x-ui.button>
</div>
