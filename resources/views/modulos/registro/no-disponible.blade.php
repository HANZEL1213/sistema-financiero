{{--
    Se muestra cuando el enlace ya no sirve.
    $motivo: usado | vencido | anulado
--}}
@extends('layouts.publico')

@php
    $textos = [
        'usado'   => ['Este formulario ya fue enviado', 'Ya recibimos sus datos con este enlace. No hace falta enviarlo otra vez.', 'check', 'bg-green-100 text-green-600'],
        'vencido' => ['Este enlace venció', 'Por seguridad, los enlaces duran pocos días. Pídale a su asesor uno nuevo: lo que ya había escrito no se pierde.', 'time', 'bg-amber-100 text-amber-600'],
        'anulado' => ['Este enlace ya no está activo', 'Comuníquese con su asesor para que le envíe uno nuevo.', 'octagon-alert', 'bg-red-100 text-red-600'],
    ];
    [$titulo, $mensaje, $icono, $colores] = $textos[$motivo] ?? $textos['anulado'];
@endphp

@section('titulo', $titulo)

@section('contenido')
<div class="rounded-2xl border border-gray-200 bg-white p-6 text-center">
    <div class="mx-auto flex size-20 items-center justify-center rounded-full {{ $colores }}">
        <x-dynamic-component :component="'svg.' . $icono" class="size-10" />
    </div>
    <h1 class="mt-5 text-2xl font-bold text-gray-900">{{ $titulo }}</h1>
    <p class="mt-3 text-lg text-gray-700">{{ $mensaje }}</p>

    @php $whatsapp = preg_replace('/\D/', '', config('sistema.marca.whatsapp')); @endphp
    <a href="https://wa.me/506{{ $whatsapp }}" target="_blank" rel="noopener"
       class="mt-6 flex h-14 w-full items-center justify-center gap-2 rounded-xl bg-green-600 text-lg font-semibold text-white active:bg-green-700">
        <x-svg.chat class="size-5" /> Escribir por WhatsApp
    </a>
    <p class="mt-3 text-base text-gray-500">{{ config('sistema.marca.whatsapp') }}</p>
</div>
@endsection
