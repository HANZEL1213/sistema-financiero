{{--
    ============================================================
     LAYOUT PRINCIPAL (pantallas con menú lateral)
    ============================================================
     Cada vista lo usa así:
        @extends('layouts.app')
        @section('titulo', 'Clientes')
        @section('contenido') … @endsection
     Opcionales:
        @push('modales') … @endpush   ← ventanas modales de la vista
        @push('scripts') … @endpush   ← JS propio de la vista
--}}
<!DOCTYPE html>
<html lang="es" class="h-full">
<head>
    @include('layouts.head')
</head>
<body class="h-full bg-gray-50 text-gray-800 dark:bg-gray-950 dark:text-white/90">
    <div class="sidebar-expanded min-h-screen xl:flex" x-data
         :class="{ 'sidebar-expanded': $store.sidebar.isExpanded || $store.sidebar.isHovered || $store.sidebar.isMobileOpen }">

        @include('layouts.sidebar')

        <div class="flex min-h-screen min-w-0 flex-1 flex-col transition-all duration-300 ease-in-out xl:ml-[90px] [.sidebar-expanded_&]:xl:ml-[290px]">
            @include('layouts.header')

            <main class="mx-auto w-full max-w-(--breakpoint-2xl) flex-1 p-4 md:p-6">
                @yield('contenido')
            </main>

            @include('layouts.footer')
        </div>
    </div>

    {{-- Modales de la vista (quedan fuera del contenido para verse encima de todo) --}}
    @stack('modales')

    {{-- Aviso flotante (ej. "Guardado correctamente") --}}
    <x-aviso />

    @include('layouts.scripts')
</body>
</html>
