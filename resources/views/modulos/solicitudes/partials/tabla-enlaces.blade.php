{{-- Enlaces generados: estado, avance del cliente y acciones --}}
<x-nota color="azul" class="mb-4">
    Cada enlace sirve para <b>un solo envío</b>. Si venció o el cliente lo perdió, use <b>Renovar</b>:
    se crea uno nuevo, el anterior deja de servir y el cliente sigue con lo que ya había llenado.
</x-nota>

<x-tarjeta :relleno="false">
    <x-tabla :columnas="['Para', 'Generado', 'Vence', 'Avance del cliente', 'Estado', 'Acciones']" ancho="min-w-[860px]">
        @foreach ($enlaces as $e)
            @php
                $abierto = in_array($e['estado'], ['Pendiente', 'En progreso']);
                $renovable = in_array($e['estado'], ['Pendiente', 'En progreso', 'Vencido']);
            @endphp
            <x-tabla.fila :filtrable="false">
                <td>
                    <div class="font-medium text-gray-800 dark:text-white/90">{{ $e['para'] }}</div>
                    <div class="text-xs text-gray-500">{{ $e['id'] }} · {{ $e['telefono'] }}</div>
                </td>
                <td>
                    {{ $e['generado'] }}
                    <div class="text-xs text-gray-500">por {{ $e['por'] }}</div>
                </td>
                <td>{{ $e['vence'] }}</td>
                <td class="w-48">
                    @if ($e['avance'] === 0)
                        <span class="text-gray-400">Aún no lo abre</span>
                    @else
                        <x-barra-progreso :etiqueta="$e['avance'] === 6 ? 'Completo' : 'Paso ' . $e['avance'] . ' de 6'"
                            :porcentaje="round($e['avance'] / 6 * 100)" :color="$e['avance'] === 6 ? 'verde' : 'azul'" />
                    @endif
                </td>
                <td><x-etiqueta catalogo="enlace" :valor="$e['estado']" /></td>
                <td>
                    <div class="flex items-center justify-end gap-1.5">
                        @if ($abierto)
                            <x-ui.button variant="outline" size="icon-sm" title="Copiar enlace"
                                @click="navigator.clipboard?.writeText('{{ route('registro.formulario', $e['token']) }}'); $store.aviso.mostrar('Enlace copiado')">
                                <x-svg.copy class="size-4" />
                            </x-ui.button>
                        @endif
                        @if ($renovable)
                            <x-ui.button variant="outline" size="sm" title="Renovar enlace"
                                @click="$store.modal.abrir('generarEnlace', {{ \Illuminate\Support\Js::from(['para' => $e['para'], 'telefono' => $e['telefono'], 'renovar' => true]) }})">
                                Renovar
                            </x-ui.button>
                        @endif
                        @if ($abierto)
                            <x-ui.button variant="outline" size="icon-sm" title="Anular enlace" class="text-red-500 hover:text-red-600"
                                @click="$store.modal.abrir('anularEnlace', {{ \Illuminate\Support\Js::from(['nombre' => $e['para'], 'detalle' => $e['id']]) }})">
                                <x-svg.x class="size-4" />
                            </x-ui.button>
                        @endif
                        @if ($e['estado'] === 'Enviado')
                            <x-ui.button as="a" variant="outline" size="sm" href="{{ route('solicitudes.index') }}">Ver solicitud</x-ui.button>
                        @endif
                    </div>
                </td>
            </x-tabla.fila>
        @endforeach
    </x-tabla>
</x-tarjeta>
