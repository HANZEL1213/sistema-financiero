{{-- ============================================================
     SEGURIDAD Y ACCESO
     ============================================================ --}}
@extends('layouts.app')

@section('titulo', 'Seguridad y acceso')

@section('contenido')
<div x-data="tablaFiltrable({ rol: '' })">
    <x-encabezado-modulo icono="key" color="gris" titulo="Seguridad y acceso" descripcion="Cuentas que pueden entrar al sistema y lo que puede ver cada rol.">
        <x-ui.button @click="$store.modal.abrir('usuario', { titulo: 'Nuevo usuario' })"><x-svg.plus class="size-5" /> Nuevo usuario</x-ui.button>
    </x-encabezado-modulo>

    <x-filtros buscar="Buscar por nombre o correo…">
        <x-formulario.selector x-model="filtros.rol" vacio="Todos los roles" :opciones="['Super admin', 'Socio']" />
    </x-filtros>

    <x-tarjeta titulo="Cuentas y acceso" :relleno="false" class="mb-6">
        <x-tabla :columnas="['Usuario', 'Correo', 'Rol', 'Último acceso', 'Estado', 'Acciones']" filtrable vacio="No se encontraron usuarios">
            @foreach ($usuarios as $cuenta)
                <x-tabla.fila :buscar="$cuenta['nombre'] . ' ' . $cuenta['correo']" :datos="['rol' => $cuenta['rol']]">
                    <td>
                        <div class="flex items-center gap-3">
                            <x-avatar :nombre="$cuenta['nombre']" tamano="sm" :color="$cuenta['rol'] === 'Socio' ? 'morado' : 'azul'" />
                            <span class="font-medium text-gray-800 dark:text-white/90">{{ $cuenta['nombre'] }}</span>
                        </div>
                    </td>
                    <td>{{ $cuenta['correo'] }}</td>
                    <td><x-etiqueta :color="$cuenta['rol'] === 'Socio' ? 'morado' : 'azul'" :punto="false">{{ $cuenta['rol'] }}</x-etiqueta></td>
                    <td>{{ $cuenta['ultimoAcceso'] }}</td>
                    <td><x-etiqueta catalogo="cuenta" :valor="$cuenta['estado']" /></td>
                    <td>
                        <x-acciones-fila editar="usuario" :datos="$cuenta + ['titulo' => 'Editar usuario']">
                            <x-ui.button variant="outline" size="sm" @click="$store.aviso.mostrar('Se envió el enlace para restablecer la contraseña (demo)')">
                                <x-svg.key class="size-4" /> Restablecer
                            </x-ui.button>
                        </x-acciones-fila>
                    </td>
                </x-tabla.fila>
            @endforeach
        </x-tabla>
    </x-tarjeta>

    @include('modulos.seguridad.partials.permisos')
</div>
@endsection

@push('modales')
    @include('modulos.seguridad.modales.usuario')
@endpush
