{{-- Paso 6: revisar todo y enviar --}}
@php
    // Resumen: [título, paso al que vuelve, [etiqueta => campo]]
    $resumen = [
        ['Sus datos', 1, ['Nombre' => 'nombre', 'Apellidos' => 'apellidos', 'Cédula' => 'cedula', 'Celular' => 'celular']],
        ['Dónde vive', 2, ['Nacimiento' => 'fechaNacimiento', 'Estado civil' => 'estadoCivil', 'Provincia' => 'provincia',
            'Cantón' => 'canton', 'Distrito' => 'distrito', 'Dirección' => 'direccion', 'Otras señas' => 'otrasSenas',
            'Casa propia' => 'casaPropia', 'Años ahí' => 'aniosDomicilio', 'Vehículo' => 'vehiculo']],
        ['Trabajo e ingresos', 3, ['Estudios' => 'grado', 'Profesión' => 'profesion', 'Tipo de ingreso' => 'tipoIngreso',
            'Lugar de trabajo' => 'lugarTrabajo', 'Actividad' => 'actividad', 'Dirección trabajo' => 'direccionTrabajo',
            'Salario bruto' => 'ingresoBruto', 'Salario neto' => 'ingresoNeto']],
        ['Contacto y banco', 4, ['Correo' => 'correo', 'Tel. casa' => 'telCasa', 'Tel. trabajo' => 'telTrabajo',
            'Banco' => 'banco', 'Pasar salario' => 'trasladoSalario']],
    ];
    $dinero = ['ingresoBruto', 'ingresoNeto'];
@endphp
<x-registro.paso numero="6" titulo="Revise y envíe" explicacion="Revise que todo esté bien. Si algo está mal, toque «Cambiar».">
    @foreach ($resumen as [$titulo, $volverA, $campos])
        <div class="rounded-2xl border border-gray-200 bg-white">
            <div class="flex items-center justify-between border-b border-gray-100 px-4 py-3">
                <h2 class="text-lg font-semibold text-gray-900">{{ $titulo }}</h2>
                <button type="button" @click="irA({{ $volverA }})" class="flex h-10 items-center gap-1 rounded-lg px-3 text-base font-medium text-brand-600 active:bg-brand-50">
                    <x-svg.pencil class="size-4" /> Cambiar
                </button>
            </div>
            <dl class="divide-y divide-gray-100 px-4">
                @foreach ($campos as $etiqueta => $campo)
                    <div class="flex justify-between gap-4 py-2.5 text-base">
                        <dt class="text-gray-500">{{ $etiqueta }}</dt>
                        <dd class="text-end font-medium text-gray-900 break-words"
                            x-text="{{ in_array($campo, $dinero) ? "datos.{$campo} ? '₡' + datos.{$campo} : '—'" : "mostrar('{$campo}')" }}"></dd>
                    </div>
                @endforeach
            </dl>
        </div>
    @endforeach

    {{-- Fotos --}}
    <div class="rounded-2xl border border-gray-200 bg-white">
        <div class="flex items-center justify-between border-b border-gray-100 px-4 py-3">
            <h2 class="text-lg font-semibold text-gray-900">Fotos de la cédula</h2>
            <button type="button" @click="irA(5)" class="flex h-10 items-center gap-1 rounded-lg px-3 text-base font-medium text-brand-600 active:bg-brand-50">
                <x-svg.pencil class="size-4" /> Cambiar
            </button>
        </div>
        <div class="grid grid-cols-2 gap-3 p-4">
            <figure><img :src="fotos.frente" alt="Frente de la cédula" class="aspect-[856/540] w-full rounded-lg bg-gray-100 object-cover"><figcaption class="mt-1 text-center text-sm text-gray-500">Frente</figcaption></figure>
            <figure><img :src="fotos.reverso" alt="Parte de atrás de la cédula" class="aspect-[856/540] w-full rounded-lg bg-gray-100 object-cover"><figcaption class="mt-1 text-center text-sm text-gray-500">Atrás</figcaption></figure>
        </div>
    </div>

    {{-- Autorización (Ley 8968, protección de datos personales) --}}
    <label class="flex cursor-pointer gap-4 rounded-2xl border-2 bg-white p-4"
           :class="errores.acepta ? 'border-red-400 bg-red-50' : (acepta ? 'border-brand-500' : 'border-gray-200')">
        <input type="checkbox" x-model="acepta" class="mt-1 size-7 shrink-0 accent-brand-500">
        <span class="text-base text-gray-700">
            Confirmo que mis datos son reales y autorizo a <strong>{{ config('sistema.marca.sigla') }} {{ config('sistema.marca.nombre') }}</strong>
            a usarlos para gestionar mi trámite de crédito, según la Ley 8968 de Protección de Datos Personales.
        </span>
    </label>
    <p x-show="errores.acepta" x-cloak class="-mt-3 text-sm font-medium text-red-600" x-text="errores.acepta"></p>

    <p class="text-center text-base text-gray-600">Solo se puede enviar <strong>una vez</strong>. Después de enviarlo, el enlace se cierra.</p>
</x-registro.paso>
