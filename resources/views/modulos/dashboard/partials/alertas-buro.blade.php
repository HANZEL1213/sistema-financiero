{{-- Clientes con riesgo en el buró: nivel CIC 2 o 3 de la SUGEF, o con juicios --}}
@php
    /* Igual que <x-nivel-cic>: 1 bajo, 2 medio, 3 alto (código viejo 0 = nivel 3) */
    $riesgoCic = ['1' => 'Bajo', '2' => 'Medio', '3' => 'Alto', '0' => 'Alto'];
    $alertas = collect($buro)
        ->map(fn ($r) => $r + ['riesgoSugef' => $riesgoCic[(string) $r['cic']] ?? null])
        ->filter(fn ($r) => in_array($r['riesgoSugef'], ['Medio', 'Alto']) || $r['juicios'] > 0);
@endphp
<x-tarjeta titulo="Alertas de buró">
    <x-slot:acciones><x-etiqueta color="rojo">críticas</x-etiqueta></x-slot:acciones>

    <ul class="space-y-3">
        @forelse ($alertas as $alerta)
            @php $color = $alerta['riesgoSugef'] ? config('sistema.colores.nivel.' . $alerta['riesgoSugef']) : 'gris'; @endphp
            <li class="flex items-center gap-3 rounded-xl border p-3 {{ config("sistema.paleta.$color.borde") }}">
                <x-nivel-cic :codigo="$alerta['cic']" class="[&>span:last-child]:hidden" />
                <a href="{{ route('clientes.show', $alerta['clienteId']) }}#buro" class="min-w-0 flex-1">
                    <div class="truncate text-sm font-medium text-gray-800 hover:text-brand-500 dark:text-white/90">{{ $alerta['nombre'] }}</div>
                    <div class="text-xs text-gray-500">Nivel CIC {{ $alerta['riesgoSugef'] ? ['Bajo' => 1, 'Medio' => 2, 'Alto' => 3][$alerta['riesgoSugef']] : '—' }} · {{ $alerta['juicios'] }} {{ $alerta['juicios'] === 1 ? 'juicio' : 'juicios' }} · {{ $alerta['riesgoSugef'] ? 'Riesgo ' . mb_strtolower($alerta['riesgoSugef']) : 'Sin historial' }}</div>
                </a>
            </li>
        @empty
            <x-vacio icono="check-circle" texto="Sin alertas" />
        @endforelse
    </ul>
</x-tarjeta>
