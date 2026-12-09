{{-- ============================================================
     DASHBOARD
     Cada bloque está en dashboard/partials para poder moverlo o
     reutilizarlo por separado. Los gráficos usan <x-grafico>.
     ============================================================ --}}
@extends('layouts.app')

@section('titulo', 'Dashboard')

@section('contenido')
    @include('modulos.dashboard.partials.bienvenida')
    @include('modulos.dashboard.partials.kpis')

    <div class="mb-6 grid grid-cols-1 gap-6 xl:grid-cols-5">
        <div class="xl:col-span-3">@include('modulos.dashboard.partials.prestamos-por-mes')</div>
        <div class="xl:col-span-2">@include('modulos.dashboard.partials.meta-mensual')</div>
    </div>

    <div class="mb-6 grid grid-cols-1 gap-6 xl:grid-cols-5">
        <div class="xl:col-span-3">@include('modulos.dashboard.partials.clientes-por-etapa')</div>
        <div class="xl:col-span-2">@include('modulos.dashboard.partials.pendientes')</div>
    </div>

    <div class="mb-6 grid grid-cols-1 gap-6 xl:grid-cols-5">
        <div class="xl:col-span-3">@include('modulos.dashboard.partials.prestamos-por-banco')</div>
        <div class="xl:col-span-2">@include('modulos.dashboard.partials.cartera')</div>
    </div>

    <div class="mb-6 grid grid-cols-1 gap-6 lg:grid-cols-3">
        @include('modulos.dashboard.partials.actividad')
        @include('modulos.dashboard.partials.top-socios')
        @include('modulos.dashboard.partials.alertas-buro')
    </div>

    @include('modulos.dashboard.partials.accesos-rapidos')
@endsection
