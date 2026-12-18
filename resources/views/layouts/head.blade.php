{{-- ===== <head>: metadatos, título, estilos ===== --}}
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">

<title>@hasSection('titulo')@yield('titulo') · @endif{{ config('sistema.marca.sigla') }} {{ config('sistema.marca.nombre') }}</title>

<link rel="icon" href="{{ asset('favicon.ico') }}">

{{-- Fuente: se precarga para que el texto aparezca de una vez --}}
<link rel="preload" href="{{ asset('assets/fonts/outfit.woff2') }}" as="font" type="font/woff2" crossorigin>

{{-- Estilos de la plantilla (TailAdmin + clases del sistema) --}}
{{-- Se usa la versión reducida (app.min.css) si existe. Para volver a la original:
     poner SISTEMA_CSS_MIN=false en .env (o borrar public/assets/css/app.min.css) --}}
@php
    $cssApp = config('sistema.css_min') && file_exists(public_path('assets/css/app.min.css')) ? 'app.min.css' : 'app.css';
@endphp
<link rel="stylesheet" href="{{ asset('assets/css/' . $cssApp) }}?v={{ filemtime(public_path('assets/css/' . $cssApp)) }}">
{{-- Estilos propios del sistema --}}
<link rel="stylesheet" href="{{ asset('assets/css/sistema.css') }}?v={{ filemtime(public_path('assets/css/sistema.css')) }}">

{{-- Navegación rápida: el navegador precarga la página al pasar el mouse por un enlace.
     Apagar: SISTEMA_PRECARGA=false en .env (Firefox/Safari: assets/js/sistema/navegacion.js) --}}
@if (config('sistema.precarga'))
<script type="speculationrules">
{
    "prerender": [{
        "where": { "and": [
            { "href_matches": "/*" },
            { "not": { "href_matches": "/logout" } },
            { "not": { "selector_matches": "[target=_blank], [download], [data-sin-precarga]" } }
        ]},
        "eagerness": "moderate"
    }]
}
</script>
@endif

{{-- Estilos propios de una vista: @push('estilos') --}}
@stack('estilos')

{{-- Aplica el modo oscuro antes de pintar la página (evita el parpadeo) --}}
<script>
    if (localStorage.getItem('theme') === 'dark') {
        document.documentElement.classList.add('dark');
    }
</script>
