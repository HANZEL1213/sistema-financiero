/* ============================================================
   ESTADO GLOBAL (Alpine stores)
   ------------------------------------------------------------
   - theme   → modo claro / oscuro
   - sidebar → menú lateral expandido, contraído o abierto en celular
   - modal   → qué ventana modal está abierta y con qué datos
   - aviso   → mensaje flotante ("Guardado correctamente")
   Se usan desde las vistas con $store.<nombre>.
   ============================================================ */
document.addEventListener('alpine:init', () => {

    /* ---------- Modo claro / oscuro ---------- */
    Alpine.store('theme', {
        theme: localStorage.getItem('theme') === 'dark' ? 'dark' : 'light',
        toggle() {
            this.theme = this.theme === 'dark' ? 'light' : 'dark';
            localStorage.setItem('theme', this.theme);
            document.documentElement.classList.toggle('dark', this.theme === 'dark');
        },
    });

    /* ---------- Menú lateral ---------- */
    Alpine.store('sidebar', {
        isExpanded: true,
        isMobileOpen: false,
        isHovered: false,

        init() {
            const guardado = localStorage.getItem('sidebarExpanded');
            this.isExpanded = window.innerWidth >= 1280 ? guardado !== 'false' : false;
            window.addEventListener('resize', () => {
                if (window.innerWidth >= 1280) this.isMobileOpen = false;
            });
        },
        toggleExpanded() {
            this.isExpanded = !this.isExpanded;
            localStorage.setItem('sidebarExpanded', this.isExpanded);
        },
        toggleMobileOpen() {
            this.isMobileOpen = !this.isMobileOpen;
        },
        setMobileOpen(valor) {
            this.isMobileOpen = valor;
        },
        setHovered(valor) {
            if (window.innerWidth >= 1280 && !this.isExpanded) this.isHovered = valor;
        },
    });

    /* ---------- Ventanas modales ----------
       Abrir:   $store.modal.abrir('nuevoCliente', { nombre: 'María' })
       Cerrar:  $store.modal.cerrar()
       Leer:    $store.modal.datos.nombre                           */
    Alpine.store('modal', {
        abierto: null,
        datos: {},
        sucio: false,        // true = el usuario escribió algo y aún no guarda (avisa antes de salir)
        guardando: false,    // true = hay un guardado en curso (evita doble clic)

        abrir(id, datos = {}) {
            this.datos = datos;
            this.sucio = false;
            this.abierto = id;
            document.body.classList.add('overflow-hidden');
        },
        cerrar() {
            this.abierto = null;
            this.sucio = false;
            document.body.classList.remove('overflow-hidden');
        },
        esta(id) {
            return this.abierto === id;
        },
        /* Usado por los formularios de los modales (solo frontend).
           Simula la espera del servidor para que se vea el estado "Guardando…".
           En el backend: reemplazar el setTimeout por la petición (fetch/axios)
           y cerrar el modal cuando responda bien. */
        guardar(mensaje = 'Guardado correctamente (demo)') {
            if (this.guardando) return;
            this.guardando = true;
            setTimeout(() => {
                this.guardando = false;
                this.cerrar();
                Alpine.store('aviso').mostrar(mensaje);
            }, 600);
        },
    });

    /* ---------- Aviso flotante ---------- */
    Alpine.store('aviso', {
        visible: false,
        texto: '',
        temporizador: null,
        tipo: 'exito',   // 'exito' (check verde) o 'advertencia' (signo ámbar, dura más)

        mostrar(texto, tipo = 'exito') {
            this.texto = texto;
            this.tipo = tipo;
            this.visible = true;
            clearTimeout(this.temporizador);
            this.temporizador = setTimeout(() => (this.visible = false), tipo === 'advertencia' ? 4500 : 2500);
        },
    });
});
