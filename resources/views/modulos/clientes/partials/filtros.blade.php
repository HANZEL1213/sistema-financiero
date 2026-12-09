{{-- Búsqueda y filtros del listado de clientes --}}
<x-filtros buscar="Buscar por nombre, apellido o cédula…">
    <x-formulario.selector x-model="filtros.etapa" vacio="Todas las etapas" :opciones="array_keys(config('sistema.colores.etapa'))" />
    <x-formulario.selector x-model="filtros.socio" vacio="Todos los socios"
        :opciones="array_merge(array_column($socios, 'nombre'), ['Sin asignar'])" />
    <x-formulario.selector x-model="filtros.referidor" vacio="Referidores: todos"
        :opciones="['si' => 'Solo referidores', 'no' => 'No referidores']" />
</x-filtros>
