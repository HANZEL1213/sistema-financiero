{{-- Tabla de bancos --}}
<x-tabla :columnas="['Banco', 'Activo', 'Clientes con carpeta', 'Documentos base', 'Acciones']">
    @foreach ($bancos as $banco)
        <tr class="hover:bg-gray-50 dark:hover:bg-white/[0.02]" :class="bancoAbierto === @js($banco['id']) && 'bg-brand-50/60 dark:bg-brand-500/10'">
            <td>
                <div class="flex items-center gap-3">
                    <span class="flex size-10 items-center justify-center rounded-xl bg-brand-500 text-xs font-bold text-white">{{ $banco['id'] }}</span>
                    <span class="font-medium text-gray-800 dark:text-white/90">{{ $banco['nombre'] }}</span>
                </div>
            </td>
            <td><x-etiqueta :color="$banco['activo'] ? 'verde' : 'gris'">{{ $banco['activo'] ? 'Sí' : 'No' }}</x-etiqueta></td>
            <td>{{ $banco['clientes'] }}</td>
            <td><x-etiqueta color="azul" :punto="false">{{ count($banco['documentos']) }} docs</x-etiqueta></td>
            <td>
                <x-acciones-fila editar="banco" eliminar="eliminarBanco"
                    :datos="['titulo' => 'Editar banco', 'nombre' => $banco['nombre'], 'sigla' => $banco['id'], 'activo' => $banco['activo'] ? 'Sí' : 'No', 'detalle' => $banco['id']]">
                    <x-ui.button variant="outline" size="sm" @click="bancoAbierto = bancoAbierto === {{ \Illuminate\Support\Js::from($banco['id']) }} ? null : {{ \Illuminate\Support\Js::from($banco['id']) }}">
                        <x-svg.file class="size-4" /> Documentos
                    </x-ui.button>
                </x-acciones-fila>
            </td>
        </tr>
    @endforeach
</x-tabla>
