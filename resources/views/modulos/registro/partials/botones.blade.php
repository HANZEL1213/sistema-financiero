{{-- Botones Atrás / Siguiente (fijos abajo, a mano del pulgar) --}}
<div class="fixed inset-x-0 bottom-0 z-30 border-t border-gray-200 bg-white/95 backdrop-blur" style="padding-bottom: env(safe-area-inset-bottom)">
    <div class="mx-auto flex max-w-xl gap-3 px-4 py-3">
        <button type="button" @click="atras()" :disabled="enviando"
            class="flex h-14 w-28 shrink-0 items-center justify-center gap-1 rounded-xl border-2 border-gray-300 bg-white text-lg font-medium text-gray-700 disabled:opacity-50">
            <x-svg.arrow-left class="size-5" /> Atrás
        </button>

        {{-- Pasos 1 a 5 --}}
        <button type="submit" data-local x-show="paso < total"
            class="flex h-14 flex-1 items-center justify-center gap-2 rounded-xl bg-brand-500 text-lg font-semibold text-white active:bg-brand-600">
            Siguiente <x-svg.arrow-right class="size-5" />
        </button>

        {{-- Paso 6: enviar (se bloquea al tocarlo para que no se mande dos veces) --}}
        <button type="submit" data-sin-estado x-show="paso === total" x-cloak :disabled="enviando"
            class="flex h-14 flex-1 items-center justify-center gap-2 rounded-xl bg-green-600 text-lg font-semibold text-white active:bg-green-700 disabled:opacity-70">
            <template x-if="!enviando"><span class="flex items-center gap-2"><x-svg.send class="size-5" /> Enviar solicitud</span></template>
            <template x-if="enviando">
                <span class="flex items-center gap-2">
                    <span class="size-5 animate-spin rounded-full border-2 border-white border-t-transparent"></span> Enviando…
                </span>
            </template>
        </button>
    </div>
</div>
