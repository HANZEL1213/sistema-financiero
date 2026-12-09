{{-- Clientes con riesgo en el buró (CIC bajo o con juicios) --}}
@php
    $alertas = collect($buro)->filter(fn ($r) => $r['nivel'] !== 'Bajo' || $r['juicios'] > 0);
@endphp
<x-tarjeta titulo="Alertas de buró">
    <x-slot:acciones><x-etiqueta color="rojo">críticas</x-etiqueta></x-slot:acciones>

    <ul class="space-y-3">
        @forelse ($alertas as $alerta)
            @php $color = config('sistema.colores.nivel.' . $alerta['nivel']); @endphp
            <li class="flex items-center gap-3 rounded-xl border p-3 {{ config("sistema.paleta.$color.borde") }}">
                <span class="flex size-9 shrink-0 items-center justify-center rounded-lg text-sm font-bold {{ config("sistema.paleta.$color.suave") }}">{{ $alerta['cic'] }}</span>
                <a href="{{ route('clientes.show', $alerta['clienteId']) }}#buro" class="min-w-0 flex-1">
                    <div class="truncate text-sm font-medium text-gray-800 hover:text-brand-500 dark:text-white/90">{{ $alerta['nombre'] }}</div>
                    <div class="text-xs text-gray-500">CIC {{ $alerta['cic'] }} · {{ $alerta['juicios'] }} {{ $alerta['juicios'] === 1 ? 'juicio' : 'juicios' }} · Riesgo {{ mb_strtolower($alerta['nivel']) }}</div>
                </a>
            </li>
        @empty
            <x-vacio icono="check-circle" texto="Sin alertas" />
        @endforelse
    </ul>
</x-tarjeta>
