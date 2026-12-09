{{--
    Círculo con las iniciales de una persona.
    Uso: <x-avatar nombre="María González" />   tamanos: sm | md | lg
--}}
@props(['nombre' => '', 'tamano' => 'md', 'color' => 'azul'])
@php
    $iniciales = collect(preg_split('/\s+/', trim($nombre)))->filter()->take(2)
        ->map(fn ($parte) => mb_strtoupper(mb_substr($parte, 0, 1)))->implode('');
    $tamanos = ['sm' => 'size-8 text-xs', 'md' => 'size-10 text-sm', 'lg' => 'size-12 text-base'];
    $paleta = config("sistema.paleta.$color");
@endphp
<span {{ $attributes->merge(['class' => 'inline-flex shrink-0 items-center justify-center rounded-full font-semibold ' . ($tamanos[$tamano] ?? $tamanos['md']) . ' ' . $paleta['suave']]) }}>{{ $iniciales }}</span>
