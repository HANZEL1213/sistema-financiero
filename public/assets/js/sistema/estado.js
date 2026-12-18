/* ============================================================
   ESTADO DE LA CONEXIÓN Y DE LOS BOTONES DE GUARDAR
   ------------------------------------------------------------
   1. Al enviar un formulario, el botón queda bloqueado con un
      círculo girando y el texto "Guardando…" (evita doble clic).
         · Otro texto:  <x-ui.button type="submit" data-ocupado="Eliminando…">
         · Sin este efecto (el botón maneja su propio estado):  data-sin-estado
   2. Sin internet: aparece un aviso arriba y los formularios no se
      envían (así no parece que se guardó algo que no se guardó).
         · Formularios que funcionan sin internet:  data-local
   3. Conexión muy lenta (2G): aviso amable de que puede tardar.
   4. Con un modal a medio llenar, el navegador pregunta antes de
      cerrar o recargar la pestaña.
   Para quitar todo esto: borrar este archivo y su <script> en
   layouts/scripts.blade.php.
   ============================================================ */
(function () {
    const TEXTO_OCUPADO = 'Guardando…';
    const ESPERA_MS = 700;          // demo: tiempo que dura el estado "Guardando…"
    const ocupados = new Set();

    /* ---------- Aviso de conexión (se crea solo) ---------- */
    let aviso, textoAviso, temporizador;

    function crearAviso() {
        aviso = document.createElement('div');
        aviso.className = 'si-red';
        aviso.setAttribute('role', 'status');
        aviso.setAttribute('aria-live', 'polite');
        aviso.innerHTML = '<span class="si-red__punto"></span><span class="si-red__texto"></span>';
        textoAviso = aviso.querySelector('.si-red__texto');
        document.body.appendChild(aviso);
    }

    function mostrarAviso(tipo, texto, duracion) {
        if (!aviso) crearAviso();
        clearTimeout(temporizador);
        textoAviso.textContent = texto;
        aviso.dataset.tipo = tipo;
        aviso.classList.add('si-red--visible');
        if (duracion) temporizador = setTimeout(() => aviso.classList.remove('si-red--visible'), duracion);
    }

    function sacudirAviso() {
        if (!aviso) return;
        aviso.classList.remove('si-red--sacudir');
        void aviso.offsetWidth;                 // reinicia la animación
        aviso.classList.add('si-red--sacudir');
    }

    function sinConexion() {
        mostrarAviso('error', 'Sin conexión a internet. Nada se enviará hasta que vuelva.');
    }

    window.addEventListener('offline', sinConexion);
    window.addEventListener('online', () => mostrarAviso('ok', 'Conexión restablecida', 2500));

    function iniciar() {
        if (!navigator.onLine) return sinConexion();
        const tipo = navigator.connection && navigator.connection.effectiveType;
        if (tipo === 'slow-2g' || tipo === '2g') {
            mostrarAviso('lento', 'Conexión lenta: algunas pantallas pueden tardar en cargar.', 6000);
        }
    }
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', iniciar);
    else iniciar();

    /* ---------- Formularios: sin internet y doble clic (fase de captura) ---------- */
    function botonDe(evento) {
        return evento.submitter || evento.target.querySelector('[type="submit"]');
    }

    document.addEventListener('submit', (e) => {
        const boton = botonDe(e);
        if (e.target.hasAttribute('data-local') || (boton && boton.hasAttribute('data-local'))) return;

        if (boton && ocupados.has(boton)) {         // ya se está guardando
            e.preventDefault();
            e.stopPropagation();
            return;
        }
        if (!navigator.onLine) {                    // sin internet: no se envía
            e.preventDefault();
            e.stopPropagation();
            sinConexion();
            sacudirAviso();
        }
    }, true);

    /* ---------- Botón "Guardando…" (fase de burbuja: después de la validación de la vista) ---------- */
    function liberar(boton) {
        if (!ocupados.has(boton)) return;
        boton.innerHTML = boton.__original;
        boton.disabled = false;
        boton.removeAttribute('aria-busy');
        ocupados.delete(boton);
    }

    document.addEventListener('submit', (e) => {
        const boton = botonDe(e);
        if (!boton || boton.hasAttribute('data-sin-estado') || boton.hasAttribute('data-local')) return;
        if (e.target.hasAttribute('data-local') || ocupados.has(boton)) return;

        boton.__original = boton.innerHTML;
        boton.innerHTML = '<span class="si-spinner" aria-hidden="true"></span> ' + (boton.dataset.ocupado || TEXTO_OCUPADO);
        boton.disabled = true;
        boton.setAttribute('aria-busy', 'true');
        ocupados.add(boton);

        // Si la página cambia (formulario real), el botón sigue ocupado hasta que cargue la siguiente.
        if (e.defaultPrevented) setTimeout(() => liberar(boton), ESPERA_MS);
    });

    // Al volver con el botón "atrás" del navegador, los botones no deben quedar bloqueados.
    window.addEventListener('pageshow', (e) => {
        if (e.persisted) [...ocupados].forEach(liberar);
    });

    /* ---------- Modal a medias: avisar antes de salir ---------- */
    window.addEventListener('beforeunload', (e) => {
        const modal = window.Alpine && window.Alpine.store('modal');
        if (modal && modal.abierto && modal.sucio) {
            e.preventDefault();
            e.returnValue = '';
        }
    });
})();
