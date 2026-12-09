{{--
    Modal: generar (o renovar) el enlace de registro para un cliente.
    Se incluye en Clientes y en Solicitudes. Necesita enlaces.js:
        @push('scripts') <script src="{{ asset('assets/js/modulos/enlaces.js') }}"></script> @endpush
    Abrir:   $store.modal.abrir('generarEnlace')
    Renovar: $store.modal.abrir('generarEnlace', { para: 'Mario', telefono: '8999-1122', renovar: true })
--}}
<x-modal id="generarEnlace" titulo="Enlace de registro" tituloDinamico="$store.modal.datos.renovar ? 'Renovar enlace' : ''"
    descripcion="El cliente llena sus datos desde el celular. El enlace se puede enviar una sola vez.">
    <div x-data="generarEnlace(@js(route('registro.formulario', 'TOKEN')))"
         x-effect="if ($store.modal.esta('generarEnlace')) preparar($store.modal.datos)" class="space-y-4"> 

        {{-- 1. Datos de referencia (opcionales) --}}
        <div x-show="!enlace" class="space-y-4" @keydown.enter.prevent>
            <x-nota color="azul" x-show="renovar">
                Se crea un enlace nuevo y el anterior deja de servir.
                <b>El cliente continúa con lo que ya había llenado.</b>
            </x-nota>
            <x-formulario.fila columnas="2">
                <x-formulario.campo etiqueta="¿Para quién es?" x-model="para" placeholder="Ej.: Karla Solano"
                    ayuda="Solo para que usted lo identifique." />
                <x-formulario.campo etiqueta="WhatsApp del cliente" x-model="telefono" placeholder="8888-8888"
                    ayuda="Opcional. Para abrir el chat directo." />
            </x-formulario.fila>
            <div>
                <span class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">¿Cuánto tiempo sirve el enlace?</span>
                <div class="grid grid-cols-3 gap-2">
                    @foreach (['24' => '24 horas', '72' => '3 días', '168' => '7 días'] as $horas => $texto)
                        <button type="button" @click="vigencia = '{{ $horas }}'"
                            :class="vigencia === '{{ $horas }}' ? 'border-brand-500 bg-brand-50 text-brand-700 dark:bg-brand-500/15 dark:text-brand-400' : 'border-gray-300 text-gray-700 dark:border-gray-700 dark:text-gray-300'"
                            class="h-11 rounded-lg border text-sm font-medium">{{ $texto }}</button>
                    @endforeach
                </div>
            </div>
            <ul class="space-y-1 text-sm text-gray-500 dark:text-gray-400">
                <li>• Al cliente <b>no</b> se le pide referido, socios ni etapa: eso lo completa usted al revisar.</li>
                <li>• Cuando lo envíe, le aparece en <b>Solicitudes</b> para revisarlo.</li>
            </ul>
        </div>

        {{-- 2. Enlace listo --}}
        <div x-show="enlace" x-cloak class="space-y-4" @keydown.enter.prevent>
            <div class="flex items-center gap-3 rounded-xl bg-green-50 p-3 text-sm text-green-800 dark:bg-green-500/15 dark:text-green-400">
                <x-svg.check-circle class="size-5 shrink-0" />
                <span>Enlace listo<span x-show="para" x-text="' para ' + para"></span>. Sirve por <b x-text="textoVigencia"></b>.</span>
            </div>
            <div class="flex gap-2">
                <input type="text" readonly :value="enlace" @focus="$el.select()"
                    class="h-11 w-full min-w-0 rounded-lg border border-gray-300 bg-gray-50 px-3 font-mono text-xs text-gray-700 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300">
                <x-ui.button type="button" variant="outline" @click="copiar()" class="shrink-0">
                    <x-svg.copy class="size-4" /> <span x-text="copiado ? '¡Copiado!' : 'Copiar'"></span>
                </x-ui.button>
            </div>
            <div>
                <span class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">Mensaje que se envía</span>
                <p class="whitespace-pre-line rounded-lg border border-gray-200 bg-white p-3 text-sm text-gray-600 dark:border-gray-800 dark:bg-white/[0.03] dark:text-gray-400" x-text="mensaje"></p>
            </div>
        </div>

        {{-- Botones --}}
        <div class="flex flex-wrap justify-end gap-2 border-t border-gray-100 pt-4 dark:border-gray-800">
            <x-ui.button type="button" variant="outline" @click="$store.modal.cerrar()">Cerrar</x-ui.button>
            <x-ui.button type="button" x-show="!enlace" @click="generar()">
                <x-svg.link class="size-4" /> Generar enlace
            </x-ui.button>
            <a x-show="enlace" x-cloak :href="urlWhatsapp" target="_blank" rel="noopener"
               class="inline-flex h-11 items-center gap-2 rounded-lg bg-green-600 px-4 text-sm font-medium text-white hover:bg-green-700">
                <x-svg.chat class="size-4" /> Enviar por WhatsApp
            </a>
        </div>
    </div>
</x-modal>
