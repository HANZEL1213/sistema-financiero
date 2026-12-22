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
<body class="si-fondo-acceso h-full">
    @yield('contenido')

    <x-aviso />

    @include('layouts.scripts')
</body>
</html>
