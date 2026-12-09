{{-- Configuración: códigos CIC del buró --}}
<x-tarjeta titulo="Códigos de sujeto CIC" :relleno="false">
    <x-tabla :columnas="['Código', 'Significado', 'Nivel de riesgo', 'Acciones']">
        @foreach ($codigosCic as $codigo)
            <tr>
                <td><span class="inline-flex size-8 items-center justify-center rounded-lg bg-gray-100 font-bold dark:bg-white/10">{{ $codigo['codigo'] }}</span></td>
                <td>{{ $codigo['significado'] }}</td>
                <td>
                    @if ($codigo['nivel'])
                        <x-etiqueta catalogo="nivel" :valor="$codigo['nivel']" />
                    @else
                        <span class="text-gray-400">—</span>
                    @endif
                </td>
                <td><x-acciones-fila editar="valorCatalogo" :datos="['titulo' => 'Editar código CIC', 'nombre' => $codigo['codigo'], 'descripcion' => $codigo['significado']]" /></td>
            </tr>
        @endforeach
    </x-tabla>
</x-tarjeta>
