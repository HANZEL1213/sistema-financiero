{{-- Paso 5: fotos de la cédula (los dos lados, obligatorias) --}}
<x-registro.paso numero="5" titulo="Fotos de su cédula"
    explicacion="Necesitamos una foto de cada lado de su cédula para confirmar su identidad ante el banco.">

    {{-- Instrucciones claras, con números grandes --}}
    <div class="rounded-2xl border-2 border-amber-300 bg-amber-50 p-5">
        <h2 class="text-lg font-semibold text-amber-900">Cómo tomar bien la foto</h2>
        <ol class="mt-3 space-y-3 text-base text-amber-900">
            <li class="flex gap-3"><span class="flex size-7 shrink-0 items-center justify-center rounded-full bg-amber-500 font-bold text-white">1</span> <span>Ponga la cédula sobre una mesa, en un lugar con buena luz.</span></li>
            <li class="flex gap-3"><span class="flex size-7 shrink-0 items-center justify-center rounded-full bg-amber-500 font-bold text-white">2</span> <span>Que se vean <strong>las 4 esquinas</strong> de la cédula.</span></li>
            <li class="flex gap-3"><span class="flex size-7 shrink-0 items-center justify-center rounded-full bg-amber-500 font-bold text-white">3</span> <span>Sin reflejos de luz y sin dedos tapando los datos.</span></li>
            <li class="flex gap-3"><span class="flex size-7 shrink-0 items-center justify-center rounded-full bg-amber-500 font-bold text-white">4</span> <span>Revise que <strong>se lean bien</strong> las letras. Si salió borrosa, tome otra.</span></li>
        </ol>
    </div>

    <x-registro.foto-cedula lado="frente" titulo="1. Frente de la cédula (con su foto)" ejemplo="assets/images/demo/cedula-frente.svg" />
    <x-registro.foto-cedula lado="reverso" titulo="2. Parte de atrás de la cédula" ejemplo="assets/images/demo/cedula-reverso.svg" />

    <p class="text-center text-sm text-gray-500">Sus fotos solo las ve el asesor que lleva su trámite.</p>
</x-registro.paso>
