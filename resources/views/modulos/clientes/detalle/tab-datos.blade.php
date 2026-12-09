{{-- Pestaña: datos del cliente --}}
<div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
    <x-formulario.dato etiqueta="Cédula" :valor="$cliente['cedula']" />
    <x-formulario.dato etiqueta="Teléfono" :valor="$cliente['telefono']" />
    <x-formulario.dato etiqueta="Correo" :valor="$cliente['correo']" />
    <x-formulario.dato etiqueta="Referido por">
        <span class="inline-flex items-center gap-2">
            <x-etiqueta catalogo="tipoReferidor" :valor="$cliente['tipoReferidor']" />
            {{ $cliente['referidoPor'] }}
        </span>
    </x-formulario.dato>
    <x-formulario.dato etiqueta="Etapa del proceso"><x-etiqueta catalogo="etapa" :valor="$cliente['etapa']" /></x-formulario.dato>
    <x-formulario.dato etiqueta="Estado interno"><x-etiqueta catalogo="estado" :valor="$cliente['estado']" /></x-formulario.dato>
</div>

@forelse ($cliente['datos'] as $seccion => $campos)
    <h4 class="mb-3 mt-7 text-xs font-semibold uppercase tracking-wide text-brand-500">{{ $loop->iteration }}. {{ $seccion }}</h4>
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
        @foreach ($campos as $etiqueta => $valor)
            <x-formulario.dato :etiqueta="$etiqueta" :valor="$valor" />
        @endforeach
    </div>
@empty
    <x-nota color="ambar" class="mt-6">
        Este cliente todavía no tiene completo el formulario de información. Usa <b>Editar</b> para llenarlo.
    </x-nota>
@endforelse
