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
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3 2xl:grid-cols-6">
        @foreach ($accesos as $acceso)
            <a href="{{ route($acceso['ruta']) }}" class="group flex items-center gap-5 rounded-2xl border border-gray-200 p-6 transition hover:-translate-y-0.5 hover:border-brand-300 hover:shadow-theme-md dark:border-gray-800">
                <span class="flex size-16 shrink-0 items-center justify-center rounded-2xl {{ config('sistema.paleta.' . $acceso['color'] . '.suave') }}">
                    <x-dynamic-component :component="'svg.' . $acceso['icono']" class="size-8" />
                </span>
                <span class="min-w-0">
                    <span class="block text-lg font-semibold text-gray-800 group-hover:text-brand-500 dark:text-white/90">{{ $acceso['titulo'] }}</span>
                    <span class="block text-base text-gray-500 dark:text-gray-400">{{ $acceso['texto'] }}</span>
                </span>
            </a>
        @endforeach
    </div>
</x-tarjeta>
