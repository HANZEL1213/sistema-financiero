{{-- Indicadores principales --}}
@php
    $aprobados  = collect($clientes)->where('etapa', 'Aprobado')->count();
    $pendientes = collect($comisiones)->where('estado', 'Pendiente')->sum('monto');
    $enProceso  = collect($prestamos)->whereIn('etapa', ['Análisis', 'Aprobación'])->count();
@endphp
<div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
    <x-kpi etiqueta="Clientes totales" :valor="count($clientes)" icono="users" color="azul" tendencia="+2" pie="vs. mes anterior" />
    <x-kpi etiqueta="Aprobados" :valor="$aprobados" icono="check-circle" color="verde" :tendencia="'+' . $aprobados" pie="este mes" />
    <x-kpi etiqueta="Préstamos en proceso" :valor="$enProceso" icono="credit-card" color="ambar" pie="en análisis o aprobación" />
    <x-kpi etiqueta="Comisiones pendientes" valor="₡{{ number_format($pendientes, 0, ',', ' ') }}" icono="coins" color="morado" pie="por pagar" />
</div>
