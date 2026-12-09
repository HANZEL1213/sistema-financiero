{{--
    ===== Menú lateral =====
    Las opciones se configuran en config/sistema.php → 'menu'.
    Se contrae/expande con el botón del encabezado ($store.sidebar).
--}}
@php $abierto = '$store.sidebar.isExpanded || $store.sidebar.isHovered || $store.sidebar.isMobileOpen'; @endphp

{{-- Fondo oscuro detrás del menú en celular --}}
<div x-show="$store.sidebar.isMobileOpen" x-cloak x-transition.opacity
     @click="$store.sidebar.setMobileOpen(false)"
     class="fixed inset-0 z-[100] bg-gray-900/50 xl:hidden"></div>

<aside
    class="fixed start-0 top-0 z-[101] flex h-screen w-[290px] flex-col border-e border-gray-200 bg-white px-5 transition-all duration-300 ease-in-out dark:border-gray-800 dark:bg-gray-900 xl:z-50 xl:w-[90px] [.sidebar-expanded_&]:xl:w-[290px]"
    :class="$store.sidebar.isMobileOpen ? 'translate-x-0' : 'max-xl:-translate-x-full'"
    @mouseenter="$store.sidebar.setHovered(true)"
    @mouseleave="$store.sidebar.setHovered(false)">

    {{-- Marca --}}
    <a href="{{ route('dashboard') }}" class="flex items-center gap-3 py-7"
       :class="({{ $abierto }}) ? 'justify-start' : 'xl:justify-center'">
        <span class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-brand-500 text-sm font-bold text-white shadow-theme-xs">
            {{ config('sistema.marca.sigla') }}
        </span>
        <span x-show="{{ $abierto }}" class="leading-tight">
            <span class="block text-base font-semibold text-gray-800 dark:text-white/90">{{ config('sistema.marca.nombre') }}</span>
            <span class="block text-xs text-gray-500 dark:text-gray-400">{{ $usuario['rol'] }}</span>
        </span>
    </a>

    {{-- Opciones --}}
    <nav class="no-scrollbar flex flex-1 flex-col gap-6 overflow-y-auto pb-6">
        @foreach (config('sistema.menu') as $grupo => $opciones)
            <div>
                <h2 class="mb-3 flex text-xs uppercase leading-5 text-gray-400"
                    :class="({{ $abierto }}) ? 'justify-start' : 'xl:justify-center'">
                    <span x-show="{{ $abierto }}">{{ $grupo }}</span>
                    <x-svg.horizontal-dots x-show="!({{ $abierto }})" class="size-6" />
                </h2>
                <ul class="flex flex-col gap-1">
                    @foreach ($opciones as $opcion)
                        @php $activo = request()->routeIs($opcion['activo']); @endphp
                        <li>
                            <a href="{{ route($opcion['ruta']) }}"
                               title="{{ $opcion['texto'] }}"
                               class="menu-item group {{ $activo ? 'menu-item-active' : 'menu-item-inactive' }}"
                               :class="({{ $abierto }}) ? 'justify-start' : 'xl:justify-center'">
                                <span class="{{ $activo ? 'menu-item-icon-active' : 'menu-item-icon-inactive' }}">
                                    <x-dynamic-component :component="'svg.' . $opcion['icono']" class="size-6" />
                                </span>
                                <span x-show="{{ $abierto }}" class="menu-item-text">{{ $opcion['texto'] }}</span>
                                @if (! empty($opcion['contador']) && ! empty($contadores[$opcion['contador']]))
                                    <span x-show="{{ $abierto }}" class="ms-auto inline-flex min-w-5 items-center justify-center rounded-full bg-red-500 px-1.5 text-[10px] font-bold text-white">{{ $contadores[$opcion['contador']] }}</span>
                                @endif
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endforeach
    </nav>
</aside>
