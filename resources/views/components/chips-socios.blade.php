{{--
    Lista corta de socios asignados (muestra 2 y el resto como +N).
    Uso: <x-chips-socios :socios="$cliente['socios']" />
--}}
@props(['socios' => []])
<div class="flex flex-wrap gap-1">
    @forelse (array_slice($socios, 0, 2) as $socio)
        <x-etiqueta color="morado" :punto="false">{{ $socio }}</x-etiqueta>
    @empty
        <span class="text-xs italic text-gray-400">Sin asignar</span>
    @endforelse
    @if (count($socios) > 2)
        <x-etiqueta color="morado" :punto="false">+{{ count($socios) - 2 }}</x-etiqueta>
    @endif
</div>
