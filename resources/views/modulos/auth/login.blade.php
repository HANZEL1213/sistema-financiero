{{-- ============================================================
     LOGIN
     ============================================================ --}}
@extends('layouts.auth')

@section('titulo', 'Iniciar sesión')

@section('contenido')
<div class="flex min-h-screen items-center justify-center p-4">
    <div class="w-full max-w-md rounded-2xl border border-gray-200 bg-white p-8 shadow-theme-lg dark:border-gray-800 dark:bg-gray-900">

        {{-- Marca --}}
        <div class="mb-8 flex items-center gap-3">
            <span class="flex size-12 items-center justify-center rounded-xl bg-brand-500 text-base font-bold text-white">{{ config('sistema.marca.sigla') }}</span>
            <div>
                <h1 class="text-xl font-semibold text-gray-800 dark:text-white/90">{{ config('sistema.marca.nombre') }}</h1>
                <p class="text-sm text-gray-500 dark:text-gray-400">{{ config('sistema.marca.lema') }}</p>
            </div>
        </div>

        {{-- Error de inicio de sesión (mensaje único: no dice si falló el correo o la contraseña) --}}
        @if ($errors->any())
            <div role="alert" class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700 dark:border-red-500/30 dark:bg-red-500/10 dark:text-red-400">
                {{ $errors->first() }}
            </div>
        @endif

        {{-- @csrf agrega el token que protege el formulario contra envíos desde otros sitios --}}
        <form action="{{ route('login.entrar') }}" method="post" class="space-y-4">
            @csrf
            <x-formulario.campo etiqueta="Correo" nombre="correo" tipo="email" :valor="old('correo')" requerido autocomplete="username" autofocus />
            <x-formulario.campo etiqueta="Contraseña" nombre="contrasena" tipo="password" requerido autocomplete="current-password" />

            <x-ui.button type="submit" class="w-full" data-ocupado="Entrando…">Iniciar sesión</x-ui.button>
        </form>

        <p class="mt-6 text-center text-xs text-gray-400">¿Olvidaste tu contraseña? Pídele al asesor que la restablezca.</p>
    </div>
</div>
@endsection
