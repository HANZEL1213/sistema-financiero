{{-- Página que ve el cliente después de enviar --}}
@extends('layouts.publico')

@section('titulo', '¡Solicitud enviada!')

@section('contenido')
<div class="rounded-2xl border border-gray-200 bg-white p-6 text-center">
    <div class="mx-auto flex size-20 items-center justify-center rounded-full bg-green-100 text-green-600">
        <x-svg.check class="size-10" />
    </div>
    <h1 class="mt-5 text-2xl font-bold text-gray-900">¡Listo, recibimos su solicitud!</h1>
    <p class="mt-3 text-lg text-gray-700">
        Un asesor va a revisar sus datos y lo contactará por WhatsApp o llamada en los próximos días.
    </p>
    <div class="mt-6 rounded-xl bg-gray-50 p-4 text-base text-gray-600">
        Ya puede cerrar esta página. Este enlace ya no se puede volver a usar.
    </div>
    <p class="mt-6 text-base text-gray-600">
        ¿Dudas? WhatsApp <strong>{{ config('sistema.marca.whatsapp') }}</strong>
    </p>
</div>
@endsection
