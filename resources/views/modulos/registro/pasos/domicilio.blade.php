{{-- Paso 2: dónde vive --}}
<x-registro.paso numero="2" titulo="Dónde vive" explicacion="Necesitamos su dirección para el trámite con el banco.">
    <x-registro.campo modelo="fechaNacimiento" etiqueta="Fecha de nacimiento" tipo="date" requerido />
    <x-registro.selector modelo="estadoCivil" etiqueta="Estado civil" :opciones="$opciones['estadoCivil']" requerido />
    <x-registro.selector modelo="provincia" etiqueta="Provincia" :opciones="$opciones['provincias']" requerido />
    <x-formulario.fila columnas="2">
        <x-registro.campo modelo="canton" etiqueta="Cantón" ejemplo="Ej.: Siquirres" requerido />
        <x-registro.campo modelo="distrito" etiqueta="Distrito" ejemplo="Ej.: Pacuarito" requerido />
    </x-formulario.fila>
    <x-registro.area modelo="direccion" etiqueta="Dirección exacta" ejemplo="Ej.: Barrio El Mangal, 200 m norte de la escuela" requerido />
    <x-registro.area modelo="otrasSenas" etiqueta="Otras señas" ejemplo="Ej.: casa verde con portón negro" />
    <x-registro.opciones modelo="casaPropia" etiqueta="¿La casa donde vive es propia?" requerido />
    <x-registro.campo modelo="aniosDomicilio" etiqueta="¿Cuántos años tiene de vivir ahí?" tipo="number" inputmode="numeric" min="0" ejemplo="Ej.: 5" requerido />
    <x-registro.opciones modelo="vehiculo" etiqueta="¿Tiene vehículo propio?" requerido />
</x-registro.paso>
