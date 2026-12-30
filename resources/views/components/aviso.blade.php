{{--
    Aviso flotante abajo a la derecha. Se muestra desde cualquier botón con:
        $store.aviso.mostrar('Cliente guardado')
    Para algo que salió mal: $store.aviso.mostrar('El archivo es muy pesado', 'advertencia')
    Ya viene incluido en los layouts; no hay que agregarlo en cada vista.
--}}
<div x-data x-show="$store.aviso.visible" x-cloak x-transition
     class="fixed bottom-5 end-5 z-[999999] flex items-center gap-2 rounded-xl bg-gray-900 px-4 py-3 text-sm text-white shadow-theme-lg dark:bg-white dark:text-gray-900">
    <span x-show="$store.aviso.tipo === 'exito'"><x-svg.check-circle class="size-5 text-green-400 dark:text-green-600" /></span>
    {{-- Color directo: el CSS compilado no trae clases ámbar --}}
    <span x-show="$store.aviso.tipo === 'advertencia'" style="color: #f59e0b"><x-svg.alert class="size-5" /></span>
    <span x-text="$store.aviso.texto"></span>
</div>
