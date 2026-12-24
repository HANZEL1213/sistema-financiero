{{-- Pestaña: personas que este cliente ha referido --}}
{{-- Encabezado: resumen a la izquierda, botón a la derecha (igual que Préstamos y Rebajos) --}}
<div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between sm:gap-4">
    <div class="min-w-0 flex-1">
        <div class="text-sm font-semibold text-gray-800 dark:text-white/90">
            {{ count($referidos) }} {{ count($referidos) === 1 ? 'persona referida' : 'personas referidas' }}
        </div>
        <p class="text-sm text-gray-500 dark:text-gray-400">Personas que recomendó este cliente. Al convertirlas en cliente se conserva el vínculo.</p>
    </div>
    <x-ui.button size="sm" class="shrink-0 self-start" @click="$store.modal.abrir('nuevoReferido')">
        <x-svg.plus class="size-4" /> Registrar referido
    </x-ui.button>
</div>

<div class="-mx-5 border-t border-gray-100 dark:border-gray-800">
    <x-tabla :columnas="['Persona referida', 'Cédula', 'Fecha', 'Estado', 'Comisión']">
        @forelse ($referidos as $referido)
            <tr>
                <td class="font-medium">{{ $referido['nombre'] }}</td>
                <td>{{ $referido['cedula'] }}</td>
                <td>{{ $referido['fecha'] }}</td>
                <td><x-etiqueta catalogo="referido" :valor="$referido['estado']" /></td>
                <td class="text-right"><x-dinero :monto="$referido['comision']" /></td>
            </tr>
        @empty
            <tr><td colspan="5"><x-vacio icono="link" texto="Este cliente aún no ha referido a nadie." /></td></tr>
        @endforelse
    </x-tabla>
</div>

