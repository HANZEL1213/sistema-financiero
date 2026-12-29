{{-- Tabla de bancos --}}
<x-tabla :columnas="['Banco', 'Tipo', 'Activo', 'Carpetas de clientes', 'Documentos base', 'Acciones']" filtrable vacio="No hay bancos con ese filtro.">
    @forelse ($bancos as $banco)
        @php
            $datos = [
                'titulo'  => 'Editar banco',
                'url'     => route('bancos.update', $banco),
                'metodo'  => 'PUT',
                'banco_id' => $banco->id,
                'nombre'  => $banco->nombre,
                'siglas'  => $banco->siglas,
                'tipo'    => $banco->tipo,
                'activo'  => $banco->activo ? '1' : '0',
                'detalle' => $banco->siglas,
                // El modal de desactivar envía a esta otra dirección.
                'urlDesactivar' => route('bancos.destroy', $banco),
            ];
        @endphp
        <x-tabla.fila :buscar="$banco->nombre . ' ' . $banco->siglas" :datos="['estado' => $banco->activo ? 'activo' : 'inactivo']" x-bind:class="bancoAbierto === {{ $banco->id }} && 'bg-brand-50/60 dark:bg-brand-500/10'">
            <td>
                <div class="flex items-center gap-3">
                    <span class="flex size-10 shrink-0 items-center justify-center overflow-hidden rounded-xl bg-brand-500 text-xs font-bold text-white" @style(['font-size:10px' => mb_strlen($banco->siglas ?? '') > 4])>{{ mb_substr($banco->siglas ?: $banco->nombre, 0, $banco->siglas ? 5 : 4) }}</span>
                    <span class="font-medium text-gray-800 dark:text-white/90">{{ $banco->nombre }}</span>
                </div>
            </td>
            <td>{{ ucfirst($banco->tipo) }}</td>
            <td><x-etiqueta :color="$banco->activo ? 'verde' : 'gris'">{{ $banco->activo ? 'Sí' : 'No' }}</x-etiqueta></td>
            <td>{{ $banco->carpetas_count }}</td>
            <td><x-etiqueta color="azul" :punto="false">{{ $banco->documentos_count }} docs</x-etiqueta></td>
            <td>
                {{-- Un banco ya desactivado no muestra el botón de desactivar; se reactiva desde Editar. --}}
                <x-acciones-fila editar="banco" :eliminar="$banco->activo ? 'desactivarBanco' : null" :datos="$datos">
                    <x-ui.button variant="outline" size="sm" @click="bancoAbierto = bancoAbierto === {{ $banco->id }} ? null : {{ $banco->id }}">
                        <x-svg.file class="size-4" /> Documentos
                    </x-ui.button>
                </x-acciones-fila>
            </td>
        </x-tabla.fila>
    @empty
        <tr><td colspan="6"><x-vacio icono="bank" texto="Todavía no hay bancos." /></td></tr>
    @endforelse
</x-tabla>
