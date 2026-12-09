{{-- Avisos para el asesor antes de aprobar --}}
@if ($s['cedulaRepetida'])
    <x-nota color="rojo" class="mb-4">
        <b>Ya existe un cliente con la cédula {{ $s['cedula'] }}.</b> Revise que no sea un duplicado antes de aprobar.
    </x-nota>
@endif

@if ($fotosFaltan)
    <x-nota color="rojo" class="mb-4">
        <b>Falta la foto {{ in_array('frente', $fotosFaltan) ? 'del frente' : '' }}{{ count($fotosFaltan) === 2 ? ' y ' : '' }}{{ in_array('reverso', $fotosFaltan) ? 'de atrás' : '' }} de la cédula.</b>
        Puede subirla usted o usar <b>Pedir corrección</b> para que el cliente la envíe.
    </x-nota>
@endif

@if ($vacios)
    <x-nota color="ambar" class="mb-4">
        Hay <b>{{ $vacios }} {{ $vacios === 1 ? 'dato vacío' : 'datos vacíos' }}</b> (marcados en amarillo).
        Si los sabe, escríbalos usted mismo; si no, pida corrección.
    </x-nota>
@endif
