{{-- Pestaña: carpetas del cliente (por banco o libres) --}}
<x-nota color="azul" class="mb-4">
    <b>Carpetas del cliente.</b> Cada carpeta puede ser de un banco (trámite con ese banco) o una carpeta libre.
    Haz clic para ver y subir los documentos.
</x-nota>

<div class="mb-4 flex flex-wrap gap-2">
    <x-ui.button size="sm" @click="$store.modal.abrir('asignarBanco')"><x-svg.plus class="size-4" /> Asignar banco</x-ui.button>
    <x-ui.button size="sm" variant="outline" @click="$store.modal.abrir('nuevaCarpeta')"><x-svg.plus class="size-4" /> Nueva carpeta</x-ui.button>
</div>

<div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
    @forelse ($carpetas as $carpeta)
        @include('modulos.carpetas.partials.tarjeta-carpeta')
    @empty
        <div class="sm:col-span-2"><x-vacio icono="file" texto="Este cliente no tiene carpetas." /></div>
    @endforelse
</div>
