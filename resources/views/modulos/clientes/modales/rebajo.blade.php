{{--
    Modal: agregar o editar un rebajo.
    Agregar: $store.modal.abrir('rebajo', { titulo: 'Agregar rebajo' })
    Editar:  $store.modal.abrir('rebajo', { titulo: 'Editar rebajo', acreedor: …, monto: …, motivo: … })
--}}
<x-modal id="rebajo" titulo="Agregar rebajo" titulo-dinamico="$store.modal.datos.titulo" guardar="Guardar" mensaje="Rebajo guardado (demo)">
    <x-nota color="azul">Se rebaja solo del préstamo cuando se le aprueba al cliente.</x-nota>
    <x-formulario.fila>
        <x-formulario.campo etiqueta="¿A quién se le paga?" nombre="acreedor" list="acreedores" placeholder="Ej. Gollo" requerido
            x-bind:value="$store.modal.datos.acreedor ?? ''" />
        <x-formulario.campo etiqueta="Monto (₡)" nombre="monto" tipo="number" min="0" placeholder="300000" requerido
            x-bind:value="$store.modal.datos.monto ?? ''" />
    </x-formulario.fila>
    <datalist id="acreedores">
        @foreach (['Gollo', 'Importadora Monge', 'Instacredit', 'Credix', 'Tienda Extra', 'BAC Credomatic', 'Banco Nacional', 'BCR', 'Popular'] as $acreedor)
            <option value="{{ $acreedor }}"></option>
        @endforeach
    </datalist>
    <x-formulario.area etiqueta="¿De qué es?" nombre="motivo" filas="3" placeholder="Ej. Cuenta en cobro con Gollo, aparece en el CIC." requerido
        x-bind:value="$store.modal.datos.motivo ?? ''" />
</x-modal>
