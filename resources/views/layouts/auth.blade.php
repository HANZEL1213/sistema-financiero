{{--
    ============================================================
     LAYOUT DE ACCESO (login, sin menú lateral)
    ============================================================
--}}
<!DOCTYPE html>
<html lang="es" class="h-full">
<head>
    @include('layouts.head')
</head>
<body class="h-full bg-gray-50 dark:bg-gray-950">
    @yield('contenido')

    <x-aviso />

    @include('layouts.scripts')
</body>
</html>
