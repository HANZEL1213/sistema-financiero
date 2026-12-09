{{-- Nombre, ID y acciones principales del cliente --}}
<div class="mb-5 flex flex-wrap items-center justify-between gap-4">
    <div class="flex items-center gap-4">
        <x-avatar :nombre="$cliente['nombre']" tamano="lg" />
        <div>
            <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90">{{ $cliente['nombre'] }}</h3>
            <p class="text-sm text-gray-500 dark:text-gray-400">ID {{ $cliente['id'] }} · Registrado {{ $cliente['registrado'] }}</p>
            <div class="mt-1.5 flex flex-wrap gap-1.5">
                <x-etiqueta catalogo="etapa" :valor="$cliente['etapa']" />
                <x-etiqueta catalogo="estado" :valor="$cliente['estado']" />
                @if ($cliente['esReferidor'])<x-etiqueta color="morado">Referidor</x-etiqueta>@endif
            </div>
        </div>
    </div>
    <div class="flex gap-2">
        <x-ui.button variant="outline" size="sm" @click="$store.modal.abrir('editarCliente')">
            <x-svg.pencil class="size-4" /> Editar
        </x-ui.button>
        <x-ui.button variant="destructive" size="sm"
            @click="$store.modal.abrir('eliminarCliente', { nombre: {{ \Illuminate\Support\Js::from($cliente['nombre']) }}, detalle: {{ \Illuminate\Support\Js::from($cliente['id'] . ' · ' . $cliente['cedula']) }} })">
            <x-svg.trash-bin class="size-4" /> Eliminar
        </x-ui.button>
    </div>
</div>
