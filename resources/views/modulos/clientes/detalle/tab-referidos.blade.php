{{-- Pestaña: personas que este cliente ha referido --}}
<x-nota color="verde" class="mb-4">
    <b>Cliente referidor.</b> Estas son las personas que recomendó. Al convertirlas en cliente se conserva el vínculo.
</x-nota>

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

<div class="mt-4">
    <x-ui.button size="sm" variant="outline" @click="$store.modal.abrir('nuevoReferido')">
        <x-svg.plus class="size-4" /> Registrar referido de este cliente
    </x-ui.button>
</div>
