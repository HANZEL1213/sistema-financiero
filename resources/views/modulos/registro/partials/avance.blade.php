{{-- Barra "Paso X de 6" + aviso de guardado --}}
<div class="sticky top-16 z-20 -mx-4 border-b border-gray-200 bg-gray-50/95 px-4 py-3 backdrop-blur">
    <div class="flex items-center justify-between text-base">
        <span class="font-semibold text-gray-900">Paso <span x-text="paso"></span> de <span x-text="total"></span></span>
        <span class="text-sm text-gray-500" :class="guardado && 'text-green-600'">
            <span x-show="guardado" x-cloak>✓ Guardado</span>
            <span x-show="!guardado">Se guarda solo</span>
        </span>
    </div>
    <div class="mt-2 h-2.5 w-full overflow-hidden rounded-full bg-gray-200" role="progressbar" :aria-valuenow="porcentaje" aria-valuemin="0" aria-valuemax="100">
        <div class="h-full rounded-full bg-brand-500 transition-all duration-300" :style="`width: ${porcentaje}%`"></div>
    </div>
</div>
