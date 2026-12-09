{{--
    Lista de socios con casillas para marcar.
    Uso: @include('modulos.socios.partials.lista-seleccion', ['seleccionados' => ['María Jiménez']])
    Necesita la variable $socios.
--}}
<div class="max-h-60 space-y-1 overflow-y-auto rounded-xl border border-gray-200 p-1.5 dark:border-gray-800">
    @foreach ($socios as $socio)
        <label class="flex cursor-pointer items-center gap-3 rounded-lg p-2.5 hover:bg-gray-50 dark:hover:bg-white/5">
            <input type="checkbox" name="socios[]" value="{{ $socio['nombre'] }}" @checked(in_array($socio['nombre'], $seleccionados ?? []))
                   class="size-4 rounded border-gray-300 text-brand-500">
            <x-avatar :nombre="$socio['nombre']" color="morado" tamano="sm" />
            <span>
                <span class="block text-sm font-medium text-gray-800 dark:text-white/90">{{ $socio['nombre'] }}</span>
                <span class="block text-xs text-gray-500">{{ $socio['correo'] }}</span>
            </span>
        </label>
    @endforeach
</div>
