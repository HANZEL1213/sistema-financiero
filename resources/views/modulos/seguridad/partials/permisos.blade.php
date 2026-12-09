{{-- Qué módulos puede usar cada rol --}}
@php
    $permisos = [
        'Dashboard'          => ['Super admin' => true, 'Socio' => true],
        'Clientes'           => ['Super admin' => true, 'Socio' => 'Solo sus clientes'],
        'Préstamos'          => ['Super admin' => true, 'Socio' => 'Solo ver'],
        'Socios'             => ['Super admin' => true, 'Socio' => false],
        'Referidos'          => ['Super admin' => true, 'Socio' => true],
        'Comisiones'         => ['Super admin' => true, 'Socio' => 'Solo las suyas'],
        'Catálogos'          => ['Super admin' => true, 'Socio' => 'Solo ver'],
        'Configuración'      => ['Super admin' => true, 'Socio' => false],
        'Seguridad y acceso' => ['Super admin' => true, 'Socio' => false],
    ];
@endphp
<x-tarjeta titulo="Permisos por rol" descripcion="Referencia de lo que puede usar cada rol." :relleno="false">
    <x-tabla :columnas="['Módulo', 'Super admin', 'Socio']" ancho="min-w-[480px]">
        @foreach ($permisos as $modulo => $roles)
            <tr>
                <td class="font-medium">{{ $modulo }}</td>
                @foreach ($roles as $permiso)
                    <td @class(['text-right' => $loop->last])>
                        @if ($permiso === true)
                            <x-etiqueta color="verde">Completo</x-etiqueta>
                        @elseif ($permiso === false)
                            <x-etiqueta color="gris">Sin acceso</x-etiqueta>
                        @else
                            <x-etiqueta color="ambar">{{ $permiso }}</x-etiqueta>
                        @endif
                    </td>
                @endforeach
            </tr>
        @endforeach
    </x-tabla>
</x-tarjeta>
