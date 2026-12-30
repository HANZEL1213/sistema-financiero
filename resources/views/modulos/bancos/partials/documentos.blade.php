{{-- Panel con los documentos base de un banco. Necesita $banco. --}}
<x-tarjeta :titulo="'Documentos de ' . $banco->nombre" :relleno="false">
    <x-slot:acciones>
        <x-ui.button variant="outline" size="sm" @click="bancoAbierto = null">Cerrar</x-ui.button>
        <x-ui.button size="sm" @click="$store.modal.abrir('documentoBanco', {{ \Illuminate\Support\Js::from(['banco' => $banco->nombre, 'banco_id' => $banco->id, 'url' => route('bancos.documentos.store', $banco)]) }})">
            <x-svg.plus class="size-4" /> Agregar documento
        </x-ui.button>
    </x-slot:acciones>

    <x-tabla :columnas="['Documento', 'Actualizado', 'Acciones']">
        @forelse ($banco->documentos as $documento)
            <tr>
                <td>
                    <span class="inline-flex items-center gap-2 font-medium text-gray-800 dark:text-white/90">
                        <x-svg.file class="size-5 text-gray-400" /> {{ $documento->nombre }}
                    </span>
                </td>
                <td>{{ \Illuminate\Support\Carbon::parse($documento->fecha)->format('d/m/Y') }}</td>
                <td>
                    <x-acciones-fila eliminar="eliminarDocumento" :datos="['nombre' => $documento->nombre, 'detalle' => $banco->nombre, 'url' => route('bancos.documentos.destroy', [$banco, $documento])]">
                        <x-ui.button as="a" variant="outline" size="icon-sm" title="Descargar" :href="route('bancos.documentos.show', [$banco, $documento])">
                            <x-svg.arrow-down class="size-4" />
                        </x-ui.button>
                    </x-acciones-fila>
                </td>
            </tr>
        @empty
            <tr><td colspan="3"><x-vacio icono="file" texto="Este banco no tiene documentos base." /></td></tr>
        @endforelse
    </x-tabla>
</x-tarjeta>
