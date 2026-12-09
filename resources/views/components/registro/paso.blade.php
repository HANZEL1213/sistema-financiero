{{--
    Envoltura de un paso del formulario: título grande + explicación corta.
    Uso: <x-registro.paso numero="1" titulo="Sus datos" explicacion="…"> campos… </x-registro.paso>
--}}
@props(['numero', 'titulo', 'explicacion' => null])
<section x-show="paso === {{ $numero }}" x-cloak aria-labelledby="paso-{{ $numero }}-titulo">
    <h1 id="paso-{{ $numero }}-titulo" class="text-2xl font-bold text-gray-900">{{ $titulo }}</h1>
    @if ($explicacion)<p class="mt-1 text-base text-gray-600">{{ $explicacion }}</p>@endif
    <p class="mt-2 text-sm text-gray-500">Los datos con <span class="text-red-500">*</span> son obligatorios.</p>
    <div class="mt-6 space-y-5">
        {{ $slot }}
    </div>
</section>
