{{--
    Pone varios campos uno al lado del otro (se apilan en celular).
    Uso: <x-formulario.fila columnas="2"> …campos… </x-formulario.fila>
--}}
@props(['columnas' => 2])
@php $grid = ['1' => 'sm:grid-cols-1', '2' => 'sm:grid-cols-2', '3' => 'sm:grid-cols-3', '4' => 'sm:grid-cols-4']; @endphp
<div {{ $attributes->merge(['class' => 'grid grid-cols-1 gap-4 ' . ($grid[(string) $columnas] ?? $grid['2'])]) }}>
    {{ $slot }}
</div>
