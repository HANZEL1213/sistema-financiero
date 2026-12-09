{{--
    Mensaje para cuando no hay datos.
    Uso: <x-vacio icono="search" texto="No se encontraron clientes" />
--}}
@props(['icono' => 'box', 'texto' => 'Sin datos'])
<div {{ $attributes->merge(['class' => 'flex flex-col items-center justify-center gap-2 px-4 py-10 text-center text-sm text-gray-500 dark:text-gray-400']) }}>
    <span class="flex size-12 items-center justify-center rounded-full bg-gray-100 text-gray-400 dark:bg-white/5">
        <x-dynamic-component :component="'svg.' . $icono" class="size-6" />
    </span>
    {{ $texto }}
</div>
