{{--
    Tarjeta (panel) con título opcional y botones a la derecha.
    Uso:
      <x-tarjeta titulo="Clientes por etapa">
          <x-slot:acciones><x-etiqueta color="azul">5 clientes</x-etiqueta></x-slot:acciones>
          …contenido…
      </x-tarjeta>
    Con :relleno="false" el contenido va pegado a los bordes (ideal para tablas).
--}}
@props(['titulo' => null, 'descripcion' => null, 'relleno' => true])
<div {{ $attributes->merge(['class' => 'rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]']) }}>
    @if ($titulo || isset($acciones))
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-gray-100 px-5 py-4 dark:border-gray-800">
            <div>
                @if ($titulo)<h3 class="text-base font-semibold text-gray-800 dark:text-white/90">{{ $titulo }}</h3>@endif
                @if ($descripcion)<p class="mt-0.5 text-sm text-gray-500 dark:text-gray-400">{{ $descripcion }}</p>@endif
            </div>
            @isset($acciones)
                <div class="flex flex-wrap items-center gap-2">{{ $acciones }}</div>
            @endisset
        </div>
    @endif
    <div @class(['p-5' => $relleno])>
        {{ $slot }}
    </div>
</div>
