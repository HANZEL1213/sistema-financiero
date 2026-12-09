{{-- Nombre del cliente + botones de decisión --}}
<div class="mb-6 flex flex-wrap items-start justify-between gap-4">
    <div class="flex items-center gap-4">
        <x-avatar :nombre="$nombreCompleto" tamano="lg" />
        <div>
            <div class="flex flex-wrap items-center gap-2">
                <h1 class="text-xl font-semibold text-gray-800 dark:text-white/90">{{ $nombreCompleto }}</h1>
                <x-etiqueta catalogo="solicitud" :valor="$s['estado']" />
            </div>
            <p class="mt-0.5 text-sm text-gray-500 dark:text-gray-400">
                {{ $s['id'] }} · Cédula {{ $s['cedula'] }} · {{ $s['telefono'] }} · Enviado {{ $s['enviado'] }}
            </p>
        </div>
    </div>
    <div class="flex flex-wrap items-center gap-2">
        <x-ui.button variant="outline" class="text-red-500 hover:text-red-600" @click="$store.modal.abrir('rechazarSolicitud')">
            <x-svg.x class="size-4" /> Rechazar
        </x-ui.button>
        <x-ui.button variant="outline" @click="$store.modal.abrir('pedirCorreccion')">
            <x-svg.pencil class="size-4" /> Pedir corrección
        </x-ui.button>
        <x-ui.button @click="$store.modal.abrir('aprobarSolicitud')">
            <x-svg.check class="size-4" /> Aprobar y crear cliente
        </x-ui.button>
    </div>
</div>
