{{-- Saludo y botones principales --}}
<div class="mb-6 flex flex-wrap items-start justify-between gap-4">
    <div>
        <h1 class="text-2xl font-semibold text-gray-800 dark:text-white/90">Hola, {{ strtok($usuario['nombre'], ' ') }} 👋</h1>
        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
            Resumen general del negocio · {{ now()->locale('es')->translatedFormat('l j \d\e F \d\e Y') }}
        </p>
    </div>
    <div class="flex flex-wrap items-center gap-2">
        <x-ui.button as="a" variant="outline" href="{{ route('clientes.index') }}">
            <x-svg.users class="size-5" /> Ver clientes
        </x-ui.button>
        <x-ui.button as="a" href="{{ route('clientes.index') }}#nuevo">
            <x-svg.plus class="size-5" /> Nuevo cliente
        </x-ui.button>
    </div>
</div>
