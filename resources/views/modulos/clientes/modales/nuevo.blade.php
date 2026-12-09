{{-- Modal: nuevo cliente (con importación desde Google Forms) --}}
<x-modal id="nuevoCliente" titulo="Nuevo cliente" guardar="Guardar cliente" mensaje="Cliente creado (demo)" ancho="lg">
    <x-nota color="azul">
        <div class="mb-2 font-semibold">📥 Importar desde Google Forms / TXT</div>
        <p class="mb-3 text-xs">Pega la respuesta del formulario (una línea por dato, “Clave: valor”) o sube el archivo .txt/.csv.</p>
        <x-ui.textarea rows="3" placeholder="Nombre: Juan&#10;Apellidos: Pérez Mora&#10;Cédula: 1-1111-2222" class="bg-white dark:bg-gray-900" />
        <div class="mt-3 flex flex-wrap gap-2">
            <x-ui.button variant="outline" size="sm" @click="$store.aviso.mostrar('Datos importados al formulario (demo)')">Procesar texto</x-ui.button>
            <x-ui.button variant="outline" size="sm" as="label" class="cursor-pointer">
                <x-svg.paper-clip class="size-4" /> Subir .txt/.csv
                <input type="file" accept=".txt,.csv" class="hidden" @change="$store.aviso.mostrar('Archivo leído (demo)')">
            </x-ui.button>
        </div>
    </x-nota>

    @include('modulos.clientes.partials.campos-cliente')

    <div>
        <x-ui.label class="mb-1.5">Socios asignados (puedes marcar varios)</x-ui.label>
        @include('modulos.socios.partials.lista-seleccion', ['seleccionados' => []])
    </div>
</x-modal>
