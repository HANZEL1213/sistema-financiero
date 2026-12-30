{{--
    Ventana modal. Se abre desde cualquier botón con:
        @click="$store.modal.abrir('nuevoCliente')"
    Uso:
      <x-modal id="nuevoCliente" titulo="Nuevo cliente" guardar="Guardar cliente" ancho="lg">
    - servidor: el formulario se envía de verdad (POST con CSRF). Hay que pasar
      action="..." o x-bind:action="...". Sin esto, el guardado es simulado.
          …campos…
      </x-modal>
    - guardar: texto del botón principal (si no se indica, no aparece el pie por defecto).
    - Se puede reemplazar el pie con <x-slot:pie>…</x-slot:pie>.
    - ancho: sm | md | lg | xl
    - tituloDinamico: expresión de Alpine para cambiar el título al abrir
      (ej. "$store.modal.datos.titulo"); si viene vacía se usa "titulo".
--}}
@props(['id', 'titulo', 'tituloDinamico' => null, 'descripcion' => null, 'guardar' => null, 'mensaje' => 'Guardado correctamente (demo)', 'ancho' => 'md', 'servidor' => false])
@php
    $anchos = ['sm' => 'max-w-md', 'md' => 'max-w-xl', 'lg' => 'max-w-3xl', 'xl' => 'max-w-5xl'];
@endphp
<div x-data x-show="$store.modal.esta('{{ $id }}')" x-cloak
     x-transition.opacity
     @keydown.escape.window="$store.modal.cerrar()"
     class="fixed inset-0 z-[99999] flex items-start justify-center overflow-y-auto bg-gray-900/50 p-4 backdrop-blur-[2px] sm:items-center">
    <div class="absolute inset-0" @click="$store.modal.cerrar()"></div>
    {{-- Al enviar de verdad se quita "sucio" para que el navegador no pregunte si salir de la página. --}}
    <form @if ($servidor) method="POST" @submit="$store.modal.sucio = false" @else @submit.prevent="$store.modal.guardar(@js($mensaje))" @endif
          @input="$store.modal.sucio = true"
          class="relative my-8 w-full {{ $anchos[$ancho] ?? $anchos['md'] }} rounded-2xl bg-white shadow-theme-xl dark:bg-gray-900"
          {{ $attributes }}>
        @if ($servidor) @csrf @endif
        <div class="flex items-start justify-between gap-4 border-b border-gray-100 px-6 py-4 dark:border-gray-800">
            <div>
                <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90"
                    @if ($tituloDinamico) x-text="{{ $tituloDinamico }} || @js($titulo)" @endif>{{ $titulo }}</h3>
                @if ($descripcion)<p class="mt-0.5 text-sm text-gray-500 dark:text-gray-400">{{ $descripcion }}</p>@endif
            </div>
            <button type="button" @click="$store.modal.cerrar()" class="rounded-lg p-1 text-gray-400 hover:bg-gray-100 hover:text-gray-600 dark:hover:bg-white/5" aria-label="Cerrar">
                <x-svg.x class="size-5" />
            </button>
        </div>
        <div class="max-h-[70vh] space-y-4 overflow-y-auto px-6 py-5">
            {{ $slot }}
        </div>
        @if (isset($pie))
            <div class="flex flex-wrap justify-end gap-2 border-t border-gray-100 px-6 py-4 dark:border-gray-800">{{ $pie }}</div>
        @elseif ($guardar)
            <div class="flex flex-wrap justify-end gap-2 border-t border-gray-100 px-6 py-4 dark:border-gray-800">
                <x-ui.button variant="outline" @click="$store.modal.cerrar()">Cancelar</x-ui.button>
                <x-ui.button type="submit">{{ $guardar }}</x-ui.button>
            </div>
        @endif
    </form>
</div>
