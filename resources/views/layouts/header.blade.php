{{--
    ===== Encabezado superior =====
    Botón del menú, ruta de navegación (migas), título de la página,
    modo oscuro y menú del usuario.
    Cada vista define el título con @section('titulo', '…') y puede
    agregar migas intermedias con @section('migas') … @endsection.
--}}
<header class="sticky top-0 z-40 border-b border-gray-200 bg-white/95 backdrop-blur dark:border-gray-800 dark:bg-gray-900/95">
    <div class="flex items-center justify-between gap-3 px-4 py-3 md:px-6">
        <div class="flex min-w-0 items-center gap-3">
            {{-- Contraer / expandir menú --}}
            <x-ui.button variant="outline" size="icon" class="hidden text-gray-500 xl:inline-flex dark:text-gray-400"
                aria-label="Contraer menú" @click.stop="$store.sidebar.toggleExpanded()">
                <x-svg.menu-two class="size-auto!" />
            </x-ui.button>
            <x-ui.button variant="outline" size="icon" class="text-gray-500 xl:hidden dark:text-gray-400"
                aria-label="Abrir menú" @click.stop="$store.sidebar.toggleMobileOpen()">
                <x-svg.menu-two class="size-auto!" />
            </x-ui.button>

            {{-- Migas y título --}}
            <div class="min-w-0">
                <nav class="flex items-center gap-1.5 text-xs text-gray-500 dark:text-gray-400">
                    <a href="{{ route('dashboard') }}" class="hover:text-brand-500">Inicio</a>
                    @hasSection('migas')
                        <span>/</span> @yield('migas')
                    @endif
                    <span>/</span>
                    <span class="truncate text-gray-700 dark:text-gray-300">@yield('titulo', 'Dashboard')</span>
                </nav>
                <h2 class="truncate text-lg font-semibold text-gray-800 dark:text-white/90">@yield('titulo', 'Dashboard')</h2>
            </div>
        </div>

        <div class="flex items-center gap-2 sm:gap-3">
            <x-etiqueta color="gris" :punto="false" class="hidden sm:inline-flex">{{ $usuario['rol'] }}</x-etiqueta>

            {{-- Modo claro / oscuro --}}
            <x-ui.button variant="outline" size="icon" aria-label="Cambiar tema" @click="$store.theme.toggle()">
                <x-svg.sun x-show="$store.theme.theme === 'dark'" x-cloak class="size-5" />
                <x-svg.moon x-show="$store.theme.theme !== 'dark'" class="size-5" />
            </x-ui.button>

            {{-- Menú del usuario --}}
            <div class="relative" x-data="{ abierto: false }" @click.outside="abierto = false">
                <button type="button" @click="abierto = !abierto" class="flex items-center gap-2 rounded-full p-0.5 pe-2 hover:bg-gray-100 dark:hover:bg-white/5">
                    <x-avatar :nombre="$usuario['nombre']" />
                    <span class="hidden text-start text-sm md:block">
                        <span class="block font-medium text-gray-800 dark:text-white/90">{{ $usuario['nombre'] }}</span>
                        <span class="block text-xs text-gray-500 dark:text-gray-400">{{ $usuario['correo'] }}</span>
                    </span>
                    <x-svg.chevron-down class="size-4 text-gray-500" />
                </button>
                <div x-show="abierto" x-cloak x-transition
                     class="absolute end-0 mt-2 w-56 rounded-2xl border border-gray-200 bg-white p-2 shadow-theme-lg dark:border-gray-800 dark:bg-gray-900">
                    <div class="border-b border-gray-100 px-3 py-2 dark:border-gray-800">
                        <div class="text-sm font-semibold text-gray-800 dark:text-white/90">{{ $usuario['nombre'] }}</div>
                        <div class="text-xs text-gray-500">{{ $usuario['correo'] }}</div>
                    </div>
                    <a href="{{ route('configuracion.index') }}" class="mt-1 flex items-center gap-2 rounded-lg px-3 py-2 text-sm text-gray-700 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-white/5">
                        <x-svg.gear class="size-5" /> Configuración
                    </a>
                    @if (\App\Http\Middleware\AccesoSistema::loginObligatorio())
                        {{-- Cerrar sesión es POST (con @csrf) para que nadie pueda cerrarla con solo un enlace --}}
                        <form action="{{ route('logout') }}" method="post">
                            @csrf
                            <button type="submit" class="flex w-full items-center gap-2 rounded-lg px-3 py-2 text-start text-sm text-red-600 hover:bg-red-50 dark:hover:bg-red-500/10">
                                <x-svg.log-out class="size-5" /> Cerrar sesión
                            </button>
                        </form>
                    @else
                        <p class="px-3 py-2 text-xs text-amber-600">Modo sin inicio de sesión (LOGIN_ACTIVO=false)</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</header>
