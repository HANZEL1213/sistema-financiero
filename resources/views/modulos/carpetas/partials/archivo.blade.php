{{-- Fila de un archivo dentro de una carpeta. Necesita $archivo. --}}
@php
    $tipos = [
        'pdf' => ['color' => 'rojo', 'icono' => 'file'],
        'doc' => ['color' => 'azul', 'icono' => 'page'],
        'img' => ['color' => 'verde', 'icono' => 'camera'],
    ];
    $tipo = $tipos[$archivo['tipo']] ?? ['color' => 'gris', 'icono' => 'file'];
@endphp
<div class="flex items-center gap-3 rounded-xl border border-gray-100 p-3 hover:bg-gray-50 dark:border-gray-800 dark:hover:bg-white/[0.02]">
    <span class="flex size-10 shrink-0 items-center justify-center rounded-lg {{ config('sistema.paleta.' . $tipo['color'] . '.suave') }}">
        <x-dynamic-component :component="'svg.' . $tipo['icono']" class="size-5" />
    </span>
    <div class="min-w-0 flex-1">
        <div class="truncate text-sm font-medium text-gray-800 dark:text-white/90">{{ $archivo['nombre'] }}</div>
        <div class="text-xs text-gray-500">
            @if ($archivo['etiqueta']){{ $archivo['etiqueta'] }} · @endif{{ $archivo['tamano'] }} · {{ $archivo['fecha'] }}
        </div>
    </div>
    <x-acciones-fila eliminar="eliminarArchivo" :datos="['nombre' => $archivo['nombre'], 'detalle' => $archivo['tamano']]">
        <x-ui.button variant="outline" size="sm" @click="$store.aviso.mostrar('Vista previa (demo)')">
            <x-svg.eye class="size-4" /> Ver
        </x-ui.button>
    </x-acciones-fila>
</div>
