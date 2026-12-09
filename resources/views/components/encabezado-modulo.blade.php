{{--
    Encabezado de cada módulo: ícono, título, descripción y botones a la derecha.
    Uso:
      <x-encabezado-modulo icono="users" titulo="Clientes" descripcion="…">
          <x-ui.button>+ Nuevo cliente</x-ui.button>
      </x-encabezado-modulo>
--}}
@props(['icono' => null, 'titulo', 'descripcion' => null, 'color' => 'azul'])
<div {{ $attributes->merge(['class' => 'mb-6 flex flex-wrap items-start justify-between gap-4']) }}>
    <div class="flex items-center gap-3">
        @if ($icono)
            <div class="flex size-11 shrink-0 items-center justify-center rounded-xl {{ config("sistema.paleta.$color.suave") }}">
                <x-dynamic-component :component="'svg.' . $icono" class="size-6" />
            </div>
        @endif
        <div>
            <h1 class="text-xl font-semibold text-gray-800 dark:text-white/90">{{ $titulo }}</h1>
            @if ($descripcion)
                <p class="mt-0.5 text-sm text-gray-500 dark:text-gray-400">{{ $descripcion }}</p>
            @endif
        </div>
    </div>
    @if ($slot->isNotEmpty())
        <div class="flex flex-wrap items-center gap-2">{{ $slot }}</div>
    @endif
</div>
