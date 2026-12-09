{{-- Accesos directos a los módulos --}}
@php
    $accesos = [
        ['ruta' => 'clientes.index',   'icono' => 'users',     'color' => 'azul',   'titulo' => 'Clientes',   'texto' => 'Ver y gestionar'],
        ['ruta' => 'referidos.index',  'icono' => 'link',      'color' => 'morado', 'titulo' => 'Referidos',  'texto' => 'Gestión de referidos'],
        ['ruta' => 'comisiones.index', 'icono' => 'coins',     'color' => 'verde',  'titulo' => 'Comisiones', 'texto' => 'Pagos y pendientes'],
        ['ruta' => 'buro.index',       'icono' => 'bar-chart', 'color' => 'ambar',  'titulo' => 'Buró',       'texto' => 'Historial de crédito'],
        ['ruta' => 'bancos.index',     'icono' => 'bank',      'color' => 'azul',   'titulo' => 'Bancos',     'texto' => 'Entidades y requisitos'],
        ['ruta' => 'machotes.index',   'icono' => 'page',      'color' => 'morado', 'titulo' => 'Machotes',   'texto' => 'Documentos base'],
    ];
@endphp
<x-tarjeta titulo="Accesos rápidos">
    <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 xl:grid-cols-6">
        @foreach ($accesos as $acceso)
            <a href="{{ route($acceso['ruta']) }}" class="group rounded-xl border border-gray-200 p-4 transition hover:-translate-y-0.5 hover:border-brand-300 hover:shadow-theme-md dark:border-gray-800">
                <span class="mb-3 flex size-10 items-center justify-center rounded-xl {{ config('sistema.paleta.' . $acceso['color'] . '.suave') }}">
                    <x-dynamic-component :component="'svg.' . $acceso['icono']" class="size-5" />
                </span>
                <div class="text-sm font-semibold text-gray-800 dark:text-white/90">{{ $acceso['titulo'] }}</div>
                <div class="text-xs text-gray-500 dark:text-gray-400">{{ $acceso['texto'] }}</div>
            </a>
        @endforeach
    </div>
</x-tarjeta>
