{{--
    ============================================================
     FORMULARIO DEL CLIENTE (se abre desde el enlace que se le envía)
    ------------------------------------------------------------
     - Bienvenida → 6 pasos → Enviar → página de gracias.
     - Lógica en public/assets/js/modulos/registro.js
     - Cada paso está en su propio archivo: registro/pasos/*.blade.php
     - Lo que pone el asesor (referido, socios, etapa, estado) NO se
       le pregunta al cliente: se completa al revisar la solicitud.
    ============================================================
--}}
@extends('layouts.publico')

@section('titulo', 'Formulario de registro')


@section('contenido')
<div x-data="registro(@js($token), @js(route('registro.gracias', $token)))">

    {{-- ===== Bienvenida ===== --}}
    <div x-show="!empezado">
        @include('modulos.registro.partials.bienvenida')
    </div>

    {{-- ===== Pasos ===== --}}
    <div x-show="empezado" x-cloak>
        @include('modulos.registro.partials.avance')

        <form @submit.prevent="paso < total ? siguiente() : enviar()" novalidate class="mt-6">
            @include('modulos.registro.pasos.datos')
            @include('modulos.registro.pasos.domicilio')
            @include('modulos.registro.pasos.trabajo')
            @include('modulos.registro.pasos.contacto')
            @include('modulos.registro.pasos.cedula')
            @include('modulos.registro.pasos.revisar')

            @include('modulos.registro.partials.botones')
        </form>
    </div>
</div>
@endsection

@push('scripts')
    <script src="{{ asset('assets/js/modulos/registro.js') }}"></script>
@endpush
