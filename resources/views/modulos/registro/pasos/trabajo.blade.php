{{-- Paso 3: trabajo e ingresos --}}
<x-registro.paso numero="3" titulo="Trabajo e ingresos" explicacion="Esto nos ayuda a saber qué opciones de crédito le sirven.">
    <x-registro.selector modelo="grado" etiqueta="Último estudio que terminó" :opciones="$opciones['grados']" requerido />
    <x-registro.campo modelo="profesion" etiqueta="Profesión u oficio" ejemplo="Ej.: Docente, chofer, comerciante" requerido />
    <x-registro.opciones modelo="tipoIngreso" etiqueta="¿Cómo recibe sus ingresos?" :opciones="['Asalariado', 'Independiente']" requerido />
    <p x-show="datos.tipoIngreso" x-cloak class="-mt-2 text-sm text-gray-500"
       x-text="datos.tipoIngreso === 'Asalariado' ? 'Asalariado: trabaja para una empresa o institución y le pagan un salario.' : 'Independiente: tiene su propio negocio o trabaja por su cuenta.'"></p>
    <x-registro.campo modelo="lugarTrabajo" etiqueta="Lugar de trabajo" ejemplo="Ej.: MEP, Escuela de Pacuarito" requerido />
    <x-registro.campo modelo="actividad" etiqueta="¿A qué se dedica la empresa o su negocio?" ejemplo="Ej.: Educación" />
    <x-registro.area modelo="direccionTrabajo" etiqueta="Dirección del trabajo" ejemplo="Ej.: Siquirres centro, frente al parque" />
    <x-registro.campo modelo="ingresoBruto" etiqueta="Salario bruto al mes" formato="colones" ejemplo="0"
        ayuda="Lo que gana antes de rebajos (CCSS, préstamos, etc.). Si no lo sabe, déjelo en blanco." />
    <x-registro.campo modelo="ingresoNeto" etiqueta="Salario neto al mes" formato="colones" ejemplo="0"
        ayuda="Lo que realmente le depositan. Si no lo sabe, déjelo en blanco: su asesor se lo consulta." />
</x-registro.paso>
