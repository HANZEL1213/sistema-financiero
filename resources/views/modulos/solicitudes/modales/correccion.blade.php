{{-- Pedir corrección: se genera un enlace nuevo con lo ya llenado, el cliente solo corrige --}}
@php
    $opcionesCorreccion = [];
    foreach ($fotosFaltan as $lado) {
        $opcionesCorreccion[] = ['Foto ' . ($lado === 'frente' ? 'del frente' : 'de atrás') . ' de la cédula', true];
    }
    $opcionesCorreccion[] = ['Fotos de la cédula (se ven borrosas o cortadas)', false];
    foreach (array_keys($s['secciones']) as $seccion) {
        $completo = collect($s['secciones'][$seccion])->every(fn ($v) => filled($v));
        $opcionesCorreccion[] = [$seccion, ! $completo];
    }
@endphp
<x-modal id="pedirCorreccion" titulo="Pedir corrección" ancho="md" mensaje="Enlace de corrección generado (demo)"
    descripcion="Se le envía un enlace nuevo al cliente con sus datos ya llenados. Solo tiene que corregir lo que marque aquí.">
    <div>
        <x-ui.label class="mb-1.5">¿Qué tiene que corregir o completar?</x-ui.label>
        <div class="space-y-1 rounded-xl border border-gray-200 p-1.5 dark:border-gray-800">
            @foreach ($opcionesCorreccion as [$texto, $marcado])
                <label class="flex cursor-pointer items-center gap-3 rounded-lg p-2.5 text-sm text-gray-700 hover:bg-gray-50 dark:text-gray-300 dark:hover:bg-white/5">
                    <input type="checkbox" @checked($marcado) class="size-4 rounded border-gray-300 text-brand-500">
                    {{ $texto }}
                </label>
            @endforeach
        </div>
    </div>
    <x-formulario.area etiqueta="Mensaje para el cliente" nombre="nota"
        placeholder="Ej.: La foto de atrás de la cédula no se ve. ¿Me la puede enviar de nuevo?" />
    <x-nota color="azul">Al guardar se genera el enlace y se lo puede enviar por WhatsApp. El cliente ve el mensaje al abrirlo.</x-nota>
    <x-slot:pie>
        <x-ui.button variant="outline" @click="$store.modal.cerrar()">Cancelar</x-ui.button>
        <x-ui.button type="submit"><x-svg.link class="size-4" /> Generar enlace de corrección</x-ui.button>
    </x-slot:pie>
</x-modal>
