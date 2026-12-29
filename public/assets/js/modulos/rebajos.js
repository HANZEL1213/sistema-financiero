/* ============================================================
   REBAJOS DEL CLIENTE · a qué préstamo se aplica cada uno
   ------------------------------------------------------------
   Store compartido: lo usan la pestaña Rebajos, la pestaña
   Préstamos y la tarjeta lateral "Rebajos" de la ficha del cliente.

   Los datos llegan desde la vista (clientes/show) en:
     window.rebajosCliente = { prestamos: [...], rebajos: [...], primero: 'P-0002' }

   Regla: cada rebajo se descuenta del préstamo que elija el asesor.
   Si no se ha elegido, se propone el PRIMER préstamo aprobado.

   Solo visual (demo): al recargar vuelve a lo que diga la base de datos.
   En el backend: cada rebajo guarda su prestamo_id.
   ============================================================ */
document.addEventListener('alpine:init', () => {
    const datos = window.rebajosCliente || { prestamos: [], rebajos: [], primero: null };

    const colones = (monto) => '₡' + Math.round(monto || 0).toLocaleString('es-CR').replace(/\./g, ' ');

    Alpine.store('rebajos', {
        prestamos: datos.prestamos,
        rebajos: datos.rebajos,
        primero: datos.primero,
        asignado: Object.fromEntries(datos.rebajos.map((r) => [r.id, r.prestamo ?? datos.primero ?? ''])),
        cambiado: null,   // id del préstamo que se acaba de tocar (para resaltarlo)

        colones,

        /* ---------- Asignar ---------- */
        aplicar(rebajoId, prestamoId) {
            this.asignado[rebajoId] = prestamoId;
            this.cambiado = prestamoId;
            clearTimeout(this._t);
            this._t = setTimeout(() => (this.cambiado = null), 1200);
            const p = this.prestamo(prestamoId);
            Alpine.store('aviso')?.mostrar?.(p ? `Rebajo aplicado a ${p.id} (demo)` : 'Rebajo sin aplicar (demo)');
        },

        /* ---------- Consultas ---------- */
        prestamo(id) {
            return this.prestamos.find((p) => p.id === id) || null;
        },
        rebajosDe(prestamoId) {
            return this.rebajos.filter((r) => this.asignado[r.id] === prestamoId);
        },
        totalDe(prestamoId) {
            return this.rebajosDe(prestamoId).reduce((suma, r) => suma + Number(r.monto), 0);
        },
        quedaDe(prestamoId) {
            const p = this.prestamo(prestamoId);
            return p && p.monto != null ? p.monto - this.totalDe(prestamoId) : null;
        },
        get sinAplicar() {
            return this.rebajos.filter((r) => !this.prestamo(this.asignado[r.id]));
        },
        get total() {
            return this.rebajos.reduce((suma, r) => suma + Number(r.monto), 0);
        },

        /* Estado de un rebajo para la etiqueta: { texto, color } */
        estado(rebajoId) {
            const p = this.prestamo(this.asignado[rebajoId]);
            if (!p) return { texto: 'Sin aplicar', color: 'ambar' };
            if (p.etapa === 'Aprobado') return { texto: `Aplicado a ${p.id}`, color: 'verde' };
            if (p.etapa === 'No aprobado') return { texto: `${p.id} no fue aprobado`, color: 'rojo' };
            return { texto: `Se aplica a ${p.id} al aprobarse`, color: 'azul' };
        },
    });
});
