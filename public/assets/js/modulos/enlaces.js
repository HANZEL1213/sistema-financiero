/* ============================================================
   GENERAR ENLACE DE REGISTRO (lado del asesor)
   ------------------------------------------------------------
   Uso: <div x-data="generarEnlace('https://…/registro/TOKEN')"> … </div>
   - Se abre con $store.modal.abrir('generarEnlace')
     o para renovar: $store.modal.abrir('generarEnlace', { para, telefono, renovar: true })
   - Demo: el token se inventa aquí. En el backend lo crea el servidor
     (largo y aleatorio) y guarda solo su huella (hash).
   ============================================================ */
document.addEventListener('alpine:init', () => {
    Alpine.data('generarEnlace', (plantilla) => ({
        para: '',
        telefono: '',
        vigencia: '72',
        renovar: false,
        enlace: '',
        copiado: false,

        /* Se llama cada vez que se abre el modal */
        preparar(datos = {}) {
            this.para = datos.para || '';
            this.telefono = datos.telefono || '';
            this.renovar = !!datos.renovar;
            this.vigencia = '72';
            this.enlace = '';
            this.copiado = false;
        },
        generar() {
            const bytes = crypto.getRandomValues(new Uint8Array(18));
            const token = Array.from(bytes, (b) => b.toString(16).padStart(2, '0')).join('');
            this.enlace = plantilla.replace('TOKEN', token);
        },
        get textoVigencia() {
            return { '24': '24 horas', '72': '3 días', '168': '7 días' }[this.vigencia];
        },
        get mensaje() {
            const saludo = this.para ? `Hola ${this.para.split(' ')[0]}, ` : 'Hola, ';
            return `${saludo}le envío el formulario para iniciar su trámite. `
                + `Tenga a mano su cédula: le va a pedir una foto de los dos lados. `
                + `El enlace sirve por ${this.textoVigencia} y se puede enviar una sola vez:\n${this.enlace}`;
        },
        get urlWhatsapp() {
            const numero = this.telefono.replace(/\D/g, '');
            return `https://wa.me/${numero ? '506' + numero : ''}?text=${encodeURIComponent(this.mensaje)}`;
        },
        copiar() {
            navigator.clipboard?.writeText(this.enlace);
            this.copiado = true;
            setTimeout(() => (this.copiado = false), 2000);
        },
    }));
});
