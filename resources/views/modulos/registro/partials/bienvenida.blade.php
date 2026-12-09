{{-- Pantalla de bienvenida: qué va a necesitar y cuánto tarda --}}
<div class="rounded-2xl border border-gray-200 bg-white p-6">
    <h1 class="text-2xl font-bold text-gray-900">¡Hola! 👋</h1>
    <p class="mt-2 text-lg text-gray-700">
        Este formulario es para iniciar su trámite con nosotros. Le tomará unos <strong>10 minutos</strong>.
    </p>

    <h2 class="mt-6 text-lg font-semibold text-gray-900">Antes de empezar, tenga a mano:</h2>
    <ul class="mt-3 space-y-3 text-lg text-gray-700">
        <li class="flex gap-3">
            <span class="flex size-9 shrink-0 items-center justify-center rounded-full bg-brand-50 text-brand-600"><x-svg.credit-card class="size-5" /></span>
            <span><strong>Su cédula física.</strong> Le vamos a pedir una foto de los dos lados.</span>
        </li>
        <li class="flex gap-3">
            <span class="flex size-9 shrink-0 items-center justify-center rounded-full bg-brand-50 text-brand-600"><x-svg.coins class="size-5" /></span>
            <span><strong>Cuánto gana al mes</strong> (puede ver su colilla de pago).</span>
        </li>
    </ul>

    <div class="mt-6 rounded-xl bg-blue-50 p-4 text-base text-blue-800">
        <strong>Tranquilo:</strong> lo que vaya escribiendo se guarda en este celular. Si se le cierra la página,
        abra el mismo enlace y continúa donde quedó.
    </div>

    {{-- Si ya había empezado antes en este celular --}}
    <template x-if="hayGuardado">
        <div class="mt-6 rounded-xl border-2 border-green-300 bg-green-50 p-4">
            <p class="text-lg font-semibold text-green-800">Ya había empezado el formulario</p>
            <p class="mt-1 text-base text-green-800">Iba en el <strong x-text="'paso ' + paso + ' de ' + total"></strong>. Puede seguir desde ahí.</p>
        </div>
    </template>

    <button type="button" @click="empezar()"
        class="mt-6 flex h-14 w-full items-center justify-center gap-2 rounded-xl bg-brand-500 text-lg font-semibold text-white active:bg-brand-600">
        <span x-text="hayGuardado ? 'Continuar donde quedé' : 'Empezar'"></span>
        <x-svg.arrow-right class="size-5" />
    </button>
    <button type="button" x-show="hayGuardado" @click="empezarDeNuevo()"
        class="mt-3 h-12 w-full rounded-xl text-base font-medium text-gray-600 underline">
        Borrar lo escrito y empezar de nuevo
    </button>
</div>

<p class="mt-6 text-center text-base text-gray-600">
    ¿Tiene dudas? Escríbanos al WhatsApp <strong class="whitespace-nowrap">{{ config('sistema.marca.whatsapp') }}</strong>
</p>
