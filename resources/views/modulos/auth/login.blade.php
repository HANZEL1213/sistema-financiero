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

        {{-- Formulario (solo visual: entra al dashboard) --}}
        <form action="{{ route('dashboard') }}" method="get" class="space-y-4">
            <x-formulario.campo etiqueta="Correo" nombre="correo" tipo="email" valor="admin@si.cr" requerido />
            <x-formulario.campo etiqueta="Contraseña" nombre="contrasena" tipo="password" valor="12345678" requerido />

            <div class="flex items-center justify-between text-sm">
                <label class="flex items-center gap-2 text-gray-600 dark:text-gray-400">
                    <input type="checkbox" class="size-4 rounded border-gray-300 text-brand-500"> Recordarme
                </label>
                <a href="#" class="text-brand-500 hover:underline">¿Olvidaste tu contraseña?</a>
            </div>

            <x-ui.button type="submit" class="w-full" data-ocupado="Entrando…">Iniciar sesión</x-ui.button>
        </form>

        <p class="mt-6 text-center text-xs text-gray-400">Prototipo visual · cualquier dato te deja entrar</p>
    </div>
</div>
@endsection
