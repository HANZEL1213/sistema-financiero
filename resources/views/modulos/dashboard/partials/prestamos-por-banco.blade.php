{{-- Gráfico de barras horizontales: préstamos por banco --}}
@php $porBanco = collect($prestamos)->countBy('banco')->sortDesc(); @endphp
<x-tarjeta titulo="Préstamos por banco" class="h-full">
    <x-slot:acciones><span class="text-xs text-gray-500">total registrado</span></x-slot:acciones>

    <x-grafico tipo="sistema-prestamos-por-banco" :config="[
        'categories' => $porBanco->keys()->all(),
        'data' => $porBanco->values()->all(),
    ]" />
</x-tarjeta>
