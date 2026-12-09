/* ============================================================
   COMPONENTES REUTILIZABLES (Alpine.data)
   ------------------------------------------------------------
   - tablaFiltrable → búsqueda y filtros de cualquier listado
   - pestanas       → cambiar entre pestañas de una pantalla
   ============================================================ */
document.addEventListener('alpine:init', () => {

    /* ---------- Listado con búsqueda y filtros ----------
       Uso en la vista:
         <div x-data="tablaFiltrable({ etapa: '', socio: '' })">
             <x-filtros> … selects con x-model="filtros.etapa" … </x-filtros>
             <x-tabla filtrable> <x-tabla.fila buscar="…" :datos="['etapa' => …]"> … </x-tabla>
             <span x-text="cantidad"></span>   ← cantidad de filas visibles
         </div>
       Cada fila compara su data-<filtro> con el valor elegido.
       Si la fila tiene varios valores (ej. socios) van separados por "|". */
    Alpine.data('tablaFiltrable', (filtrosExtra = {}) => ({
        filtros: { q: '', ...filtrosExtra },
        iniciales: { q: '', ...filtrosExtra },

        filas() {
            return Array.from(this.$root.querySelectorAll('[data-fila]'));
        },
        visible(fila) {
            const texto = this.filtros.q.trim().toLowerCase();
            if (texto && !(fila.dataset.buscar || '').includes(texto)) return false;

            return Object.entries(this.filtros).every(([clave, valor]) => {
                if (clave === 'q' || valor === '' || valor === null) return true;
                const valores = (fila.dataset[clave] || '').split('|');
                return valores.includes(String(valor));
            });
        },
        get cantidad() {
            return this.filas().filter((fila) => this.visible(fila)).length;
        },
        limpiar() {
            this.filtros = { ...this.iniciales };
        },
    }));

    /* ---------- Pestañas ----------
       Uso: <div x-data="pestanas('datos')">
                <x-pestanas :pestanas="[…]" />
                <div x-show="actual === 'datos'">…</div>
            </div>
       La pestaña abierta queda en la URL (#rebajos) para poder compartirla. */
    Alpine.data('pestanas', (inicial) => ({
        actual: window.location.hash ? window.location.hash.slice(1) : inicial,

        ir(pestana) {
            this.actual = pestana;
            history.replaceState(null, '', '#' + pestana);
        },
    }));
});
