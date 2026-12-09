{{--
    ============================================================
     LAYOUT PÚBLICO (lo que ve el cliente desde el enlace)
    ------------------------------------------------------------
     Pensado primero para celular: sin menú lateral, letra grande,
     siempre en modo claro. Lo usan: registro/formulario, gracias
     y no-disponible.
    ============================================================
--}}
<!DOCTYPE html>
<html lang="es" class="h-full">
<head>
    @include('layouts.head')
    <meta name="robots" content="noindex, nofollow">
    <meta name="theme-color" content="#ffffff">
</head>
<body class="min-h-full bg-gray-50 text-gray-800 antialiased">
    {{-- Encabezado con la marca --}}
    <header class="sticky top-0 z-30 border-b border-gray-200 bg-white/95 backdrop-blur">
        <div class="mx-auto flex h-16 max-w-xl items-center justify-between px-4">
            <div class="flex items-center gap-3">
                <span class="flex size-10 items-center justify-center rounded-xl bg-brand-500 text-base font-bold text-white">{{ config('sistema.marca.sigla') }}</span>
                <span class="text-lg font-semibold text-gray-900">{{ config('sistema.marca.nombre') }}</span>
            </div>
            <span class="flex items-center gap-1.5 rounded-full bg-green-50 px-3 py-1 text-sm font-medium text-green-700">
                <x-svg.key class="size-4" /> Seguro
            </span>
        </div>
        @yield('debajo-encabezado')
    </header>

    <main class="mx-auto max-w-xl px-4 pb-32 pt-6">
        @yield('contenido')
    </main>

    @include('layouts.scripts')
</body>
</html>
