{{-- Configuración: porcentajes de comisión por defecto --}}
<x-tarjeta titulo="% de comisión por defecto">
    <form @submit.prevent="$store.aviso.mostrar('Porcentajes guardados (demo)')" class="space-y-5">
        <x-formulario.fila>
            <x-formulario.campo etiqueta="% para socio" nombre="porcentaje_socio" tipo="number" step="0.1" valor="1.5" />
            <x-formulario.campo etiqueta="% para referidor (cliente)" nombre="porcentaje_referidor" tipo="number" step="0.1" valor="0.5" />
        </x-formulario.fila>
        <x-ui.button type="submit">Guardar</x-ui.button>
    </form>
</x-tarjeta>
