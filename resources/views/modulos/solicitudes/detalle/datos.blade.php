{{-- Datos que envió el cliente, editables por el asesor. Los vacíos se marcan en amarillo --}}
@php
    $basicos = ['Nombre' => $s['nombre'], 'Apellidos' => $s['apellidos'], 'Cédula' => $s['cedula'], 'Celular' => $s['telefono']];
    $secciones = ['Datos básicos' => $basicos] + $s['secciones'];
@endphp

@foreach ($secciones as $titulo => $campos)
    <x-tarjeta :titulo="$titulo">
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            @foreach ($campos as $etiqueta => $valor)
                <x-formulario.campo :etiqueta="$etiqueta" :valor="$valor"
                    :placeholder="blank($valor) ? 'El cliente no lo llenó' : null"
                    :class="blank($valor) ? 'border-amber-300! bg-amber-50! dark:bg-amber-500/10!' : null" />
            @endforeach
        </div>
    </x-tarjeta>
@endforeach
