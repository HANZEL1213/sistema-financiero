{{-- Paso 4: contacto y banco --}}
<x-registro.paso numero="4" titulo="Contacto y banco" explicacion="Por si necesitamos comunicarnos con usted.">
    <x-registro.campo modelo="correo" etiqueta="Correo electrónico" tipo="email" ejemplo="nombre@gmail.com" autocomplete="email" />
    <x-registro.campo modelo="telCasa" etiqueta="Teléfono de la casa" formato="telefono" ejemplo="2222-2222" />
    <x-registro.campo modelo="telTrabajo" etiqueta="Teléfono del trabajo" formato="telefono" ejemplo="2222-2222" />
    <x-registro.selector modelo="banco" etiqueta="¿En qué banco le depositan el salario?" :opciones="$opciones['bancos']" requerido />
    <x-registro.opciones modelo="trasladoSalario" etiqueta="Si el trámite lo pide, ¿podría pasar su salario a otro banco?"
        :opciones="['Sí', 'No', 'No estoy seguro']" requerido />
</x-registro.paso>
