{{-- ===== <head>: metadatos, título, estilos ===== --}}
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">

<title>@hasSection('titulo')@yield('titulo') · @endif{{ config('sistema.marca.sigla') }} {{ config('sistema.marca.nombre') }}</title>

<link rel="icon" href="{{ asset('favicon.ico') }}">

{{-- Estilos de la plantilla (TailAdmin + clases del sistema) --}}
<link rel="stylesheet" href="{{ asset('assets/css/app.css') }}">
{{-- Estilos propios del sistema --}}
<link rel="stylesheet" href="{{ asset('assets/css/sistema.css') }}">

{{-- Estilos propios de una vista: @push('estilos') --}}
@stack('estilos')

{{-- Aplica el modo oscuro antes de pintar la página (evita el parpadeo) --}}
<script>
    if (localStorage.getItem('theme') === 'dark') {
        document.documentElement.classList.add('dark');
    }
</script>
