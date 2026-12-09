{{-- Paso 1: datos básicos --}}
<x-registro.paso numero="1" titulo="Sus datos" explicacion="Escríbalos tal como aparecen en su cédula.">
    <x-registro.campo modelo="nombre" etiqueta="Nombre" ejemplo="Ej.: María José" autocomplete="given-name" requerido />
    <x-registro.campo modelo="apellidos" etiqueta="Apellidos" ejemplo="Ej.: Rodríguez Mora" autocomplete="family-name" requerido />
    <x-registro.campo modelo="cedula" etiqueta="Número de cédula" formato="cedula" ejemplo="1-2345-6789"
        ayuda="Son los 9 números de su cédula. Los guiones se ponen solos." requerido />
    <x-registro.campo modelo="celular" etiqueta="Número de celular" formato="telefono" ejemplo="8888-8888"
        autocomplete="tel-national" requerido />
</x-registro.paso>
