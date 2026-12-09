{{--
    Etiqueta de color (estado, etapa, tipo…).
    Uso:
      <x-etiqueta color="verde">Activa</x-etiqueta>
      <x-etiqueta catalogo="etapa" :valor="$cliente['etapa']" />   ← toma el color de config/sistema.php
--}}
@props(['color' => null, 'catalogo' => null, 'valor' => null, 'punto' => true])
@php
    $color = $color ?? ($catalogo ? config("sistema.colores.$catalogo.$valor", 'gris') : 'gris');
    $paleta = config("sistema.paleta.$color", config('sistema.paleta.gris'));
@endphp
<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-1.5 whitespace-nowrap rounded-full px-2.5 py-0.5 text-xs font-medium ' . $paleta['suave']]) }}>
    @if ($punto)<span class="size-1.5 rounded-full {{ $paleta['punto'] }}"></span>@endif
    {{ $valor ?? $slot }}
</span>
