{{-- ===== Scripts al final de la página ===== --}}

{{-- 1. Piezas globales del sistema (se registran antes de que arranque Alpine) --}}
<script src="{{ asset('assets/js/sistema/stores.js') }}"></script>
<script src="{{ asset('assets/js/sistema/componentes.js') }}"></script>

{{-- Precarga de páginas al pasar el mouse (Firefox/Safari) --}}
@if (config('sistema.precarga'))
<script src="{{ asset('assets/js/sistema/navegacion.js') }}" defer></script>
@endif

{{-- 2. JS propio de cada vista: @push('scripts') --}}
@stack('scripts')

{{-- 3. JS de la plantilla (Alpine.js, gráficos, menús). Arranca Alpine. --}}
<script type="module" src="{{ asset('assets/js/app.js') }}"></script>
